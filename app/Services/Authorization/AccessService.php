<?php
namespace App\Services\Authorization;
use App\Models\User;
use App\Models\TenantMembership;
use Illuminate\Support\Facades\DB;
final class AccessService {
    public function isSuperAdmin(User $user): bool {
        if (!$this->active($user)) return false;
        return DB::table('platform_role_assignments as a')->join('platform_roles as r','r.id','=','a.platform_role_id')->where('a.user_id',$user->id)->where('r.code','super_admin')->where('r.is_active',true)->exists();
    }
    public function active(User $user): bool { return DB::table('users')->where('id',$user->id)->where('status','active')->exists(); }
    public function platform(User $user,string $code): bool {
        if (!$this->active($user)) return false;
        if (!DB::table('permissions')->where('scope','platform')->where('code',$code)->where('is_implemented',true)->exists()) return false;
        if ($this->isSuperAdmin($user)) return true;
        return DB::table('platform_role_assignments as a')->join('platform_roles as r','r.id','=','a.platform_role_id')->join('platform_role_permissions as rp','rp.platform_role_id','=','r.id')->join('permissions as p','p.id','=','rp.permission_id')->where('a.user_id',$user->id)->where('r.is_active',true)->where('p.scope','platform')->where('p.code',$code)->exists();
    }
    public function owner(TenantMembership $membership): bool {
        return DB::table('role_assignments as a')->join('roles as r',function($j){$j->on('r.id','=','a.role_id')->on('r.tenant_id','=','a.tenant_id');})
            ->where('a.tenant_id',$membership->tenant_id)->where('a.membership_id',$membership->id)->where('r.code','organisation_owner')->exists();
    }
    public function allows(TenantMembership $membership, string $permission): bool {
        if (!DB::table('tenant_memberships')->where('id',$membership->id)->where('tenant_id',$membership->tenant_id)->where('user_id',$membership->user_id)->where('status','active')->exists() || !DB::table('tenants')->where('id',$membership->tenant_id)->where('status','active')->exists()) return false;
        $registered=DB::table('permissions')->where('scope','tenant')->where('code',$permission)->where('is_implemented',true)->first();
        if (!$registered || ($registered->feature_code && !app(FeatureEntitlementService::class)->allows((int)$membership->tenant_id,$registered->feature_code))) return false;
        if ($membership->status !== 'active' || !DB::table('users')->where('id',$membership->user_id)->where('status','active')->exists()) return false;
        if ($this->owner($membership)) return true;
        if (in_array($permission,config('eduvelis-owner-only',[]),true)) return false;
        return DB::table('role_assignments as a')
            ->join('role_permissions as rp',function ($join) { $join->on('rp.role_id','=','a.role_id')->on('rp.tenant_id','=','a.tenant_id'); })
            ->join('permissions as p','p.id','=','rp.permission_id')
            ->where('a.tenant_id',$membership->tenant_id)->where('a.membership_id',$membership->id)->where('p.scope','tenant')->where('p.code',$permission)->exists();
    }
}
