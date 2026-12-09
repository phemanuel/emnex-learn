<?php
namespace App\Services\Platform;

use Illuminate\Support\Facades\DB;
use App\Services\Audit\ActivityLogService;
use App\Models\PlatformSetting;

final class PlatformSettings
{
    private const KEY = 'eduvelis.general.v1';
    public function defaults(): array
    {
        return ['support_email'=>'', 'support_phone'=>'', 'announcement'=>'',
            'default_timezone'=>'Africa/Lagos', 'default_organisation_type'=>'school', 'default_billing_cycle'=>'monthly'];
    }
    public function get(): array
    {
        $value = PlatformSetting::query()->where('key', self::KEY)->first()?->value;
        return array_replace($this->defaults(), array_intersect_key(is_array($value) ? $value : [], $this->defaults()));
    }
    public function save(array $values): void
    {
        DB::transaction(function () use ($values) {
            DB::table('platform_settings')->insertOrIgnore(['key'=>self::KEY, 'value'=>json_encode($this->defaults(), JSON_THROW_ON_ERROR), 'created_at'=>now(), 'updated_at'=>now()]);
            $record = PlatformSetting::query()->where('key',self::KEY)->lockForUpdate()->firstOrFail();
            $old = array_replace($this->defaults(), array_intersect_key((array)$record->value, $this->defaults()));
            $new = array_replace($old, array_intersect_key($values, $this->defaults()));
            foreach (['support_email','support_phone','announcement'] as $key) $new[$key] = $new[$key] ?? '';
            if ($old === $new) return;
            $record->forceFill(['value'=>$new])->save();
            app(ActivityLogService::class)->record('settings','updated','Platform settings updated',$record,$old,$new);
        },3);
    }
}
