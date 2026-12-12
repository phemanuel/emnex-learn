<?php
namespace App\Services\Feature;

use App\Models\{Module,Feature,FeaturePrice,FeatureDependency};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CatalogService
{
    // All catalogue writes acquire the same locks in a consistent order.
    public function mutate(callable $callback): mixed
    {
        return DB::transaction(function () use ($callback) {
            Module::query()->orderBy('id')->lockForUpdate()->get();
            Feature::query()->orderBy('id')->lockForUpdate()->get();
            return $callback();
        }, 3);
    }

    public function saveFeature(?Feature $feature, array $data): Feature
    {
        return $this->mutate(function () use ($feature, $data) {
            $feature = $feature ? Feature::findOrFail($feature->id) : new Feature;
            $old=$feature->exists?$feature->getAttributes():[]; $old['dependencies']=$feature->exists?FeatureDependency::where('feature_id',$feature->id)->pluck('required_feature_id')->all():[]; $new=!$feature->exists;
            $ids = array_map('intval', $data['dependencies'] ?? []);
            unset($data['dependencies']);
            if ($feature->exists) unset($data['code']);
            $feature->forceFill($data)->save();
            $graph = FeatureDependency::all()->groupBy('feature_id')->map(fn($rows) => $rows->pluck('required_feature_id')->map(fn($id) => (int)$id)->all())->all();
            $graph[$feature->id] = $ids;
            $visiting = []; $done = [];
            $visit = function ($id) use (&$visit, &$visiting, &$done, $graph) {
                if (isset($visiting[$id])) throw ValidationException::withMessages(['dependencies'=>'Dependencies cannot form a cycle.']);
                if (isset($done[$id])) return;
                $visiting[$id] = true;
                foreach ($graph[$id] ?? [] as $next) $visit($next);
                unset($visiting[$id]); $done[$id] = true;
            };
            foreach (array_keys($graph) as $id) $visit($id);
            FeatureDependency::where('feature_id',$feature->id)->delete();
            foreach ($ids as $id) (new FeatureDependency)->forceFill(['feature_id'=>$feature->id,'required_feature_id'=>$id])->save();
            app(\App\Services\Audit\ActivityLogService::class)->record('features',$new?'created':'updated','Feature and dependencies saved',$feature,$old,$feature->getAttributes()+['dependencies'=>$ids]);
            return $feature;
        });
    }

    public static function minor(string $amount): int
    {
        [$whole,$fraction] = array_pad(explode('.', $amount, 2),2,'');
        return (int)$whole * 100 + (int)str_pad($fraction,2,'0');
    }

    public function publishPrice(Feature $feature, array $data): FeaturePrice
    {
        return $this->changePrice($feature, $data);
    }

    public function changePrice(Feature $feature, array $data): FeaturePrice
    {
        return $this->mutate(function () use ($feature, $data) {
            $now = now()->startOfSecond();
            $stamp = $now->format('Y-m-d H:i:s');
            $action = $data['action'] ?? 'publish';
            $fail = static function (string $message): never {
                throw ValidationException::withMessages(['pricing' => $message]);
            };
            $query = FeaturePrice::where('feature_id', $feature->id)->where('currency', $data['currency'])->where('billing_cycle', $data['billing_cycle']);
            $rows = (clone $query)->lockForUpdate()->get();
            $status = static fn($p) => PriceTimeline::status($p->effective_at->format('Y-m-d H:i:s'), $p->retired_at?->format('Y-m-d H:i:s'), $stamp);
            $current = $rows->filter(fn($p) => $status($p) === 'Current')->values();
            $future = $rows->filter(fn($p) => $status($p) === 'Scheduled')->values();
            if ($current->count() > 1 || $future->count() > 1) $fail('Overlapping or multiple scheduled prices exist. Contact platform support before changing this billing cycle.');
            $active = $current->first(); $pending = $future->first();
            $target = isset($data['price_id']) ? $rows->firstWhere('id', (int)$data['price_id']) : null;
            if (isset($data['price_id']) && !$target) $fail('Price not found for this feature and billing cycle.');
            if ($target && isset($data['version']) && $data['version'] !== self::priceVersion($target)) $fail('This price changed since you opened the form. Refresh and review it again.');
            $before = $rows->map(fn($p) => $p->getAttributes())->all();
            $reason = trim($data['reason'] ?? '');
            if ($reason === '') $fail('Enter a reason for the pricing change.');
            if ($action === 'cancel' || $action === 'edit_scheduled') {
                if (!$pending || !$target || $pending->id !== $target->id) $fail('This price is no longer scheduled. Refresh the page.');
                if ($target->subscriptionItems()->exists()) $fail('A subscription references this price. It cannot be changed or cancelled.');
                $oldStart = $target->effective_at->copy();
                $previous = $rows->filter(fn($p) => $p->id !== $target->id && $p->effective_at->lt($oldStart) && $p->retired_at && $p->retired_at->eq($oldStart));
                if ($previous->count() > 1) $fail('Price history is inconsistent. Contact platform support.');
                if ($action === 'cancel') {
                    $target->forceFill(['retired_at'=>$oldStart])->save();
                    if ($previous->first()) $previous->first()->forceFill(['retired_at'=>null])->save();
                } else {
                    $start = $this->priceStart($data, $now, true);
                    if ($rows->contains(fn($p) => $p->id !== $target->id && $p->effective_at->eq($start))) $fail('A historical price already uses that effective time. Choose another time.');
                    $target->forceFill(['effective_at'=>$start, 'recurring_minor'=>self::minor($data['recurring']), 'setup_minor'=>self::minor($data['setup'])])->save();
                    if ($previous->first()) $previous->first()->forceFill(['retired_at'=>$start])->save();
                }
                $price = $target;
            } elseif ($action === 'retire') {
                if (!$active || !$target || $active->id !== $target->id) $fail('Only the current price can be retired.');
                if ($pending) $fail('Cancel the scheduled replacement before retiring this price.');
                if ($active->effective_at->gte($now)) $fail('Wait until the next second and retry.');
                $active->forceFill(['retired_at'=>$now])->save(); $price = $active;
            } elseif ($action === 'publish' || $action === 'revise') {
                if ($action === 'revise' && (!$active || !$target || $active->id !== $target->id)) $fail('The selected price is no longer current. Refresh and review the latest price.');
                if ($action === 'publish' && $active) $fail('A current price already exists. Use Revise price in price history.');
                if ($pending) $fail('A replacement is already scheduled. Edit or cancel it first.');
                $start = $this->priceStart($data, $now, false);
                if ($rows->contains(fn($p) => $p->effective_at->eq($start))) $fail('That effective time is already in price history. Choose another time or retry after the current second.');
                if ($active && $active->effective_at->gte($start)) $fail('The revised price must start after the current price.');
                if ($active) $active->forceFill(['retired_at'=>$start])->save();
                $price = new FeaturePrice;
                $price->forceFill(['feature_id'=>$feature->id,'currency'=>$data['currency'],'billing_cycle'=>$data['billing_cycle'],'recurring_minor'=>self::minor($data['recurring']),'setup_minor'=>self::minor($data['setup']),'effective_at'=>$start])->save();
            } else $fail('Unknown pricing action.');
            $after = (clone $query)->get();
            // Validate the complete interval history before committing any change.
            foreach ($after as $i=>$a) foreach ($after as $j=>$b) {
                if ($j <= $i) continue;
                if (PriceTimeline::overlaps($a->effective_at->format('Y-m-d H:i:s'),$a->retired_at?->format('Y-m-d H:i:s'),$b->effective_at->format('Y-m-d H:i:s'),$b->retired_at?->format('Y-m-d H:i:s'))) $fail('Pricing intervals would overlap. No changes were saved.');
            }
            app(\App\Services\Audit\ActivityLogService::class)->record('pricing',$action,'Feature price '.$action.': '.$reason,$price,['prices'=>$before],['prices'=>$after->map(fn($p)=>$p->getAttributes())->all(),'reason'=>$reason]);
            return $price;
        });
    }
    public static function priceVersion(FeaturePrice $price): string
    {
        return hash('sha256', json_encode($price->getAttributes(), JSON_THROW_ON_ERROR));
    }
    private function priceStart(array $data, $now, bool $scheduled)
    {
        if (!$scheduled && ($data['timing'] ?? 'now') === 'now') return $now;
        try {
            $input = $data['effective_at'] ?? '';
            $start = \Illuminate\Support\Carbon::createFromFormat('!Y-m-d\TH:i', $input, config('app.timezone'));
            if (!$start || $start->format('Y-m-d\TH:i') !== $input || $start->lte($now)) throw new \InvalidArgumentException();
            return $start;
        } catch (\Throwable $e) {
            throw ValidationException::withMessages(['effective_at'=>'Choose a valid future date and time in the displayed platform timezone.']);
        }
    }
}
