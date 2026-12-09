<?php
namespace App\Services\Billing;
use App\Models\{Subscription,Tenant};
use App\Services\Feature\CatalogService;
use App\Services\Audit\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class SubscriptionLifecycle {
 public function __construct(private SubscriptionQuote $quotes,private CatalogService $catalog,private ActivityLogService $audit){}
 private function fail(string $message): never {throw ValidationException::withMessages(['features'=>$message]);}
 public function quote(Subscription $old,array $features,string $cycle,string $mode): array {
  if(!in_array($mode,['renew','modify'],true))$this->fail('Invalid operation.');
  if(!in_array($old->status,['active','expired'],true)||!$old->current_period_end)$this->fail('This agreement cannot be replaced.');
  if($mode==='renew' && $old->current_period_end->isFuture())$this->fail('Renewal becomes available when the current period ends.');
  if($mode==='modify' && ($old->status!=='active'||!$old->current_period_end->isFuture()))$this->fail('Expired agreements must be renewed.');
  if(DB::table('subscriptions')->where('tenant_id',$old->tenant_id)->where('id','>',$old->id)->exists())$this->fail('Use the latest subscription.');
  if(DB::table('subscriptions')->where('tenant_id',$old->tenant_id)->where('id','<>',$old->id)->where('status','active')->where('current_period_end','>',now())->exists())$this->fail('Another active subscription exists.');
  $q=$this->quotes->calculate($features,$cycle);
  // Setup is charged only for features never present in an earlier activated agreement.
  $history=DB::table('subscription_items as i')->join('subscriptions as s',function($j){$j->on('s.id','=','i.subscription_id')->on('s.tenant_id','=','i.tenant_id');})->where('i.tenant_id',$old->tenant_id)->whereNotNull('s.starts_at')->where('s.status','<>','draft')->pluck('i.feature_id')->map(fn($x)=>(int)$x)->all();
  $q['setup_minor']=0;
  foreach($q['items'] as &$item){if(in_array($item['feature_id'],$history,true))$item['setup_minor']=0;$q['setup_minor']+=$item['setup_minor'];}unset($item);
  $q['total_minor']=$q['recurring_minor']+$q['setup_minor'];unset($q['token']);
  $q['previous_id']=$old->id;$q['mode']=$mode;$q['previous_end']=$old->current_period_end->format('Y-m-d H:i:s');
  $q['token']=hash_hmac('sha256',json_encode($q,JSON_THROW_ON_ERROR),config('app.key'));return $q;
 }
 public function replace(Subscription $old,array $data,string $mode): Subscription {
  return $this->catalog->mutate(function()use($old,$data,$mode){
   $tenant=Tenant::query()->lockForUpdate()->findOrFail($old->tenant_id);
   $old=Subscription::forTenant($tenant->id)->lockForUpdate()->findOrFail($old->id);
   if($tenant->status!=='active')$this->fail('Reactivate the organisation first.');
   $q=$this->quote($old,$data['features'],$data['cycle'],$mode);
   if(!hash_equals($q['token'],$data['quote_token']))$this->fail('Quote changed. Review again.');
   $start=now()->startOfSecond();$end=$q['cycle']==='annual'?$start->copy()->addYearNoOverflow():$start->copy()->addMonthNoOverflow();
   $before=$old->only(['status','current_period_start','current_period_end']);
   // Preserve original dates and price snapshots. Status terminates old entitlement.
   $old->forceFill(['status'=>$mode==='renew'?'expired':'superseded'])->save();
   $next=new Subscription;$next->forceFill(['tenant_id'=>$tenant->id,'status'=>'active','currency'=>'NGN','billing_cycle'=>$q['cycle'],'starts_at'=>$start,'current_period_start'=>$start,'current_period_end'=>$end])->save();
   DB::table('tenant_features')->where('tenant_id',$tenant->id)->update(['is_enabled'=>false,'disabled_at'=>$start,'updated_at'=>$start]);
   foreach($q['items'] as $item){
    $id=DB::table('subscription_items')->insertGetId(['tenant_id'=>$tenant->id,'subscription_id'=>$next->id,'feature_id'=>$item['feature_id'],'feature_price_id'=>$item['price_id'],'feature_name'=>$item['name'],'recurring_minor'=>$item['recurring_minor'],'setup_minor'=>$item['setup_minor'],'quantity'=>1,'limits'=>json_encode(['unit'=>$item['unit'],'limit'=>$item['limit']],JSON_THROW_ON_ERROR),'starts_at'=>$start,'ends_at'=>$end,'created_at'=>$start,'updated_at'=>$start]);
    $key=['tenant_id'=>$tenant->id,'feature_id'=>$item['feature_id']];$values=['subscription_item_id'=>$id,'is_enabled'=>true,'enabled_at'=>$start,'disabled_at'=>null,'updated_at'=>$start];
    if(DB::table('tenant_features')->where($key)->exists())DB::table('tenant_features')->where($key)->update($values);else DB::table('tenant_features')->insert($key+$values+['created_at'=>$start]);
   }
   DB::table('subscription_changes')->insert(['tenant_id'=>$tenant->id,'subscription_id'=>$old->id,'status'=>'applied','changes'=>json_encode(['mode'=>$mode,'successor_id'=>$next->id,'previous'=>$before,'quote'=>$q['items'],'total_minor'=>$q['total_minor']],JSON_THROW_ON_ERROR),'effective_at'=>$start,'created_at'=>$start,'updated_at'=>$start]);
   $this->audit->record('subscriptions',$mode==='renew'?'renewed':'modified','Successor subscription manually activated; payment not recorded',$next,$before+['previous_id'=>$old->id],['previous_id'=>$old->id,'tenant_id'=>$tenant->id,'items'=>$q['items'],'total_minor'=>$q['total_minor']]);return $next;
  });
 }
}
