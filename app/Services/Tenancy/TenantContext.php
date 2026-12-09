<?php
namespace App\Services\Tenancy;
use App\Models\Tenant;
use App\Models\TenantMembership;
final class TenantContext {
    private ?Tenant $tenant = null;
    private ?TenantMembership $membership = null;
    public function set(Tenant $tenant, TenantMembership $membership): void {
        $this->tenant = $tenant; $this->membership = $membership;
    }
    public function tenant(): Tenant { return $this->tenant ?? throw new \LogicException('Tenant not resolved'); }
    public function membership(): TenantMembership { return $this->membership ?? throw new \LogicException('Membership not resolved'); }
    public function clear(): void { $this->tenant = null; $this->membership = null; }
}
