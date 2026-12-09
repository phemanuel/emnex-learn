<?php
namespace App\Services\Authorization;
use Illuminate\Support\Facades\DB;
final class FeatureEntitlementService {
 public function allows(int $tenantId,string $code,array $ancestors=[]): bool {
  if(in_array($code,$ancestors,true))return false;
  $now=now();
  $id=DB::table('tenant_features as tf')->join('features as f','f.id','=','tf.feature_id')->join('modules as m','m.id','=','f.module_id')
   ->join('subscription_items as si',function($j){$j->on('si.id','=','tf.subscription_item_id')->on('si.tenant_id','=','tf.tenant_id')->on('si.feature_id','=','tf.feature_id');})
   ->join('subscriptions as s',function($j){$j->on('s.id','=','si.subscription_id')->on('s.tenant_id','=','si.tenant_id');})
   ->join('tenants as t','t.id','=','tf.tenant_id')->where('t.status','active')->where('tf.tenant_id',$tenantId)->where('f.code',$code)->where('tf.is_enabled',true)->where('f.is_active',true)->where('m.is_active',true)->where('s.status','active')
   ->where(fn($q)=>$q->whereNull('tf.enabled_at')->orWhere('tf.enabled_at','<=',$now))->where(fn($q)=>$q->whereNull('tf.disabled_at')->orWhere('tf.disabled_at','>',$now))
   ->where(fn($q)=>$q->whereNull('s.starts_at')->orWhere('s.starts_at','<=',$now))->where(fn($q)=>$q->whereNull('s.current_period_start')->orWhere('s.current_period_start','<=',$now))->where('s.current_period_end','>',$now)
   ->where(fn($q)=>$q->whereNull('si.starts_at')->orWhere('si.starts_at','<=',$now))->where(fn($q)=>$q->whereNull('si.ends_at')->orWhere('si.ends_at','>',$now))->value('f.id');
  if(!$id)return false;
  foreach(DB::table('feature_dependencies as d')->join('features as f','f.id','=','d.required_feature_id')->where('d.feature_id',$id)->pluck('f.code') as $required)if(!$this->allows($tenantId,$required,[...$ancestors,$code]))return false;
  return true;
 }
}
