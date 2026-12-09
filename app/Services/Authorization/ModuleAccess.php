<?php
namespace App\Services\Authorization;
use App\Services\Tenancy\TenantContext;
use App\Models\TenantMembership;
use Illuminate\Support\Facades\DB;
final class ModuleAccess {
 public function __construct(private TenantContext $context,private AccessService $access,private FeatureEntitlementService $features){}
 public function allows(string $permission):bool {
  $id=(int)$this->context->tenant()->id;
  if($this->context->platformActor()===null){$m=TenantMembership::forTenant($id)->findOrFail($this->context->membership()->id);return $this->access->allows($m,$permission);}
  $actor=auth()->user();
  if(!$actor||(int)$actor->id!==$this->context->platformActor()||!$this->access->isSuperAdmin($actor)||!$this->access->platform($actor,'oversight.operate')||!$this->access->platform($actor,'dashboard.view'))return false;
  $registered=DB::table('permissions')->where('scope','tenant')->where('code',$permission)->where('is_implemented',true)->first();
  return $registered && DB::table('tenants')->where('id',$id)->where('status','active')->exists() && (!$registered->feature_code||$this->features->allows($id,$registered->feature_code));
 }
 public function require(string ...$permissions):void {foreach($permissions as $p)abort_unless($this->allows($p),403);}
}
