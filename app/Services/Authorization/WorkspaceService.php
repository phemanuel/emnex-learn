<?php
namespace App\Services\Authorization;

use App\Models\User;
use App\Models\TenantMembership;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

final class WorkspaceService
{
    public function __construct(private AccessService $access) {}

    public function available(User $user): Collection
    {
        $items = collect();
        if (Route::has('super-admin.dashboard') && $this->access->platform($user,'dashboard.view')) {
            $items->push([
                'title' => 'Platform administration', 'role' => $this->access->isSuperAdmin($user) ? 'Super administrator' : 'Platform staff',
                'description' => 'Manage clients, features, subscriptions and platform operations.',
                'icon' => 'layers', 'tone' => 'indigo', 'action' => 'Open dashboard',
                'url' => route('super-admin.dashboard'),
            ]);
        }
        if (!Route::has('admin.dashboard')) return $items;
        $memberships = TenantMembership::query()
            ->join('tenants as t', 't.id', '=', 'tenant_memberships.tenant_id')
            ->where('tenant_memberships.user_id', $user->id)
            ->where('tenant_memberships.status', 'active')->where('t.status', 'active')
            ->orderBy('t.name')->select('tenant_memberships.*', 't.name as workspace_name', 't.slug as workspace_slug')->get();
        foreach ($memberships as $member) {
            if (Route::has('candidate.home') && app(CandidateAccess::class)->enabled((int)$member->tenant_id) && DB::table('candidate_profiles')->where('tenant_id',$member->tenant_id)->where('membership_id',$member->id)->where('status','active')->exists()) {
                $items->push(['title'=>$member->workspace_name,'role'=>'Candidate','description'=>'View assigned examinations and practice tests.','icon'=>'building','tone'=>'indigo','action'=>'Open candidate portal','url'=>route('candidate.home',['tenantSlug'=>$member->workspace_slug])]);
            }
            if (!$this->access->allows($member, 'admin.dashboard')) continue;
            $roles = DB::table('role_assignments as a')->join('roles as r', function ($join) {
                $join->on('r.id', '=', 'a.role_id')->on('r.tenant_id', '=', 'a.tenant_id');
            })->where('a.tenant_id', $member->tenant_id)->where('a.membership_id', $member->id)
                ->orderBy('r.name')->pluck('r.name')->unique()->implode(', ');
            $items->push([
                'title' => $member->workspace_name, 'role' => $roles ?: 'Organisation member',
                'description' => 'Access your organisation and its available education services.',
                'icon' => 'building', 'tone' => 'blue', 'action' => 'Open workspace',
                'url' => route('admin.dashboard', ['tenantSlug' => $member->workspace_slug]),
            ]);
        }
        return $items;
    }
}
