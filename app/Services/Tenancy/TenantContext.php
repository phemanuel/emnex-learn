<?php
namespace App\Services\Tenancy;
use App\Models\{Tenant,TenantMembership};
final class TenantContext {
 private ?Tenant $tenant=null;
 private ?TenantMembership $membership=null;
 private ?int $platformActor=null;
 public function set(Tenant $tenant,TenantMembership $membership):void {$this->clear();$this->tenant=$tenant;$this->membership=$membership;}
 public function setPlatform(Tenant $tenant,int $actor):void {$this->clear();$this->tenant=$tenant;$this->platformActor=$actor;}
 public function tenant():Tenant {return $this->tenant??throw new \LogicException('Tenant not resolved');}
 public function membership():TenantMembership {return $this->membership??throw new \LogicException('Membership not resolved');}
 public function platformActor():?int {return $this->platformActor;}
 public function clear():void {$this->tenant=null;$this->membership=null;$this->platformActor=null;}
 public function routeName(string $name):string {return $this->platformActor!==null?'super-admin.operational.'.substr($name,6):$name;}
 public function layout():string {return $this->platformActor!==null?'layouts.eduvelis-admin':'layouts.eduvelis-client';}
}
