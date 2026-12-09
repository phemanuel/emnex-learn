<?php

namespace App\Services\Billing;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class SubscriptionQuote
{
    public function calculate(array $requested, string $cycle): array
    {
        if (!in_array($cycle, ['monthly', 'annual'], true) || !$requested) {
            throw ValidationException::withMessages(['features' => 'Choose at least one feature and a valid billing cycle.']);
        }
        $features = DB::table('features as f')->join('modules as m', 'm.id', '=', 'f.module_id')
            ->select('f.*', 'm.is_active as module_active')->get()->keyBy('id');
        $dependencies = DB::table('feature_dependencies')->get()->groupBy('feature_id');
        $selected = array_values(array_unique(array_map('intval', $requested)));
        $resolved = []; $visiting = [];
        $visit = function (int $id) use (&$visit, &$resolved, &$visiting, $features, $dependencies) {
            if (isset($visiting[$id])) throw ValidationException::withMessages(['features' => 'Circular feature dependency detected.']);
            if (isset($resolved[$id])) return;
            $feature = $features->get($id);
            if (!$feature || !$feature->is_active || !$feature->module_active) {
                throw ValidationException::withMessages(['features' => 'A selected or required feature is unavailable.']);
            }
            $visiting[$id] = true;
            foreach ($dependencies->get($id, collect()) as $dependency) $visit((int) $dependency->required_feature_id);
            unset($visiting[$id]);
            $resolved[$id] = $feature;
        };
        foreach ($selected as $id) $visit($id);
        // Required features apply to selected modules, not every module in the catalogue.
        do {
            $count = count($resolved);
            $modules = array_unique(array_map(fn($f) => (int) $f->module_id, $resolved));
            foreach ($features as $f) {
                if ($f->is_required && in_array((int) $f->module_id, $modules, true)) $visit((int) $f->id);
            }
        } while ($count !== count($resolved));
        ksort($resolved); sort($selected);
        $now = now(); $items = []; $recurring = 0; $setup = 0;
        foreach ($resolved as $id => $feature) {
            $prices = DB::table('feature_prices')->where('feature_id', $id)->where('currency', 'NGN')
                ->where('billing_cycle', $cycle)->where('effective_at', '<=', $now)
                ->where(fn($q) => $q->whereNull('retired_at')->orWhere('retired_at', '>', $now))->get();
            if ($prices->count() !== 1) {
                throw ValidationException::withMessages(['features' => "{$feature->name} must have exactly one current {$cycle} NGN price."]);
            }
            $price = $prices->first();
            $r = (int) $price->recurring_minor; $s = (int) $price->setup_minor;
            // Reject out-of-range catalogue values and totals before integer overflow.
            if ($r < 0 || $s < 0 || $r > PHP_INT_MAX - $recurring || $s > PHP_INT_MAX - $setup) {
                throw ValidationException::withMessages(['features' => 'Catalogue total exceeds the supported range.']);
            }
            $recurring += $r; $setup += $s;
            $items[] = ['feature_id'=>(int)$id, 'name'=>$feature->name, 'code'=>$feature->code,
                'price_id'=>(int)$price->id, 'recurring_minor'=>$r, 'setup_minor'=>$s,
                'limit'=>$feature->default_limit === null ? null : (int)$feature->default_limit,
                'unit'=>$feature->unit, 'automatic'=>!in_array((int)$id, $selected, true)];
        }
        if ($setup > PHP_INT_MAX - $recurring) throw ValidationException::withMessages(['features'=>'Catalogue total exceeds the supported range.']);
        $quote = ['currency'=>'NGN', 'cycle'=>$cycle, 'selected'=>$selected, 'items'=>$items,
            'recurring_minor'=>$recurring, 'setup_minor'=>$setup, 'total_minor'=>$recurring+$setup];
        $quote['token'] = hash_hmac('sha256', json_encode($quote, JSON_THROW_ON_ERROR), config('app.key'));
        return $quote;
    }
}
