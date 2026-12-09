<?php
namespace App\Services\Authorization;
use App\Models\TenantMembership;
use Illuminate\Support\Facades\Route;
final class ClientNavigation {
 public function __construct(private AccessService $access,private FeatureEntitlementService $entitlements){}
 public function groups(TenantMembership $member): array {
  $groups=[];
  foreach(config('eduvelis-client-navigation',[]) as $item){
   if(!Route::has($item['route'])||!$this->access->allows($member,$item['permission']))continue;
   if($item['feature']&&!$this->entitlements->allows((int)$member->tenant_id,$item['feature']))continue;
   $groups[$item['group']][]=$item;
  }return $groups;
 }
}
