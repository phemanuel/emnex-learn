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
        return $this->mutate(function () use ($feature,$data) {
            $now = now()->startOfSecond();
            $query = FeaturePrice::where('feature_id',$feature->id)->where('currency',$data['currency'])->where('billing_cycle',$data['billing_cycle']);
            if ((clone $query)->where('effective_at','>=',$now)->exists()) {
                throw ValidationException::withMessages(['recurring'=>'A price already starts now or in the future. Retry after the current second; scheduled prices must be resolved separately.']);
            }
            $old=(clone $query)->whereNull('retired_at')->first()?->getAttributes()??[];
            $query->whereNull('retired_at')->update(['retired_at'=>$now]);
            $price = new FeaturePrice;
            $price->forceFill(['feature_id'=>$feature->id,'currency'=>$data['currency'],'billing_cycle'=>$data['billing_cycle'],'recurring_minor'=>self::minor($data['recurring']),'setup_minor'=>self::minor($data['setup']),'effective_at'=>$now])->save();
            app(\App\Services\Audit\ActivityLogService::class)->record('pricing','published','Feature price published',$price,$old,$price->getAttributes());
            return $price;
        });
    }
}
