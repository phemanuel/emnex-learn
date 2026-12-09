<?php
namespace App\Services\Audit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use App\Services\Tenancy\TenantContext;
final class ActivityLogService {
 public function record(string $module,string $action,string $description,?Model $subject=null,array $oldValues=[],array $newValues=[],string $outcome='success',?int $actorId=null): void {
  // Explicit allowlist: callers must pass only business fields, never raw request payloads.
  $safe = function(array $values) use (&$safe): array { $result=[]; foreach($values as $k=>$v){if(preg_match('/password|token|secret|authorization|cookie|answer|credential/i',(string)$k)) continue; $result[$k]=is_array($v)?$safe($v):$v;} return $result; };
  $request=app()->runningInConsole() && !app()->runningUnitTests() ? null : request();
  $id=$request?->attributes->get('eduvelis_audit_id') ?? (string)Str::uuid(); $request?->attributes->set('eduvelis_audit_id',$id);
  $metadata=['subject_type'=>$subject?->getTable(),'subject_id'=>$subject?->getKey(),'old'=>$safe($oldValues),'new'=>$safe($newValues),'ip'=>$request?->ip()];
  $row=['module'=>$module,'action'=>$action,'description'=>$description,'metadata'=>json_encode($metadata,JSON_THROW_ON_ERROR),'request_id'=>$id,'user_agent'=>Str::limit((string)$request?->userAgent(),490,''),'outcome'=>$outcome,'created_at'=>now(),'updated_at'=>now()];
  $context=app(TenantContext::class); try {$tenant=$context->tenant(); $member=$context->platformActor()===null?$context->membership():null;} catch(\LogicException) {$tenant=null;$member=null;}
  if($tenant && $context->platformActor()!==null){$metadata['platform_actor_user_id']=$context->platformActor();$metadata['access_scope']='platform_support';$metadata['tenant_id']=$tenant->id;$row['metadata']=json_encode($metadata,JSON_THROW_ON_ERROR);$row['description']='[Platform support] '.$description;DB::transaction(function()use($row,$tenant,$context,$subject,$request){DB::table('platform_activity_logs')->insert($row+['actor_user_id'=>$context->platformActor()]);DB::table('activity_logs')->insert($row+['tenant_id'=>$tenant->id,'actor_membership_id'=>null,'subject_type'=>$subject?->getTable(),'subject_id'=>$subject?->getKey(),'ip_address'=>$request?->ip()]);});return;}
  if($tenant) DB::table('activity_logs')->insert($row+['tenant_id'=>$tenant->id,'actor_membership_id'=>$member?->id,'subject_type'=>$subject?->getTable(),'subject_id'=>$subject?->getKey(),'ip_address'=>$request?->ip()]);
  else DB::table('platform_activity_logs')->insert($row+['actor_user_id'=>$actorId ?? auth()->id()]);
 }
}
