<?php
namespace App\Services\Authorization;

use App\Models\TenantMembership;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/** Keep the shared identity store separate from administrative account directories. */
final class AdministrativeDirectory
{
    // $membershipAlias is an internal, fixed SQL identifier, never request input.
    public static function memberships($query, string $membershipAlias = 'tm')
    {
        foreach (['candidate_profiles', 'student_profiles'] as $table) {
            $query->whereNotExists(function ($sub) use ($table, $membershipAlias) {
                $sub->selectRaw('1')->from($table.' as learner')
                    ->whereColumn('learner.tenant_id', $membershipAlias.'.tenant_id')
                    ->whereColumn('learner.membership_id', $membershipAlias.'.id');
            });
        }
        return $query;
    }

    // Global admin accounts, including accounts with a separate staff membership.
    // Preserve roleless standalone platform accounts so they can be repaired.
    public static function accounts($query)
    {
        return $query->where(function ($outer) {
            $outer->whereExists(function ($sub) {
                $sub->selectRaw('1')->from('platform_role_assignments as pa')
                    ->whereColumn('pa.user_id', 'users.id');
            })->orWhereExists(function ($sub) {
                self::memberships($sub->selectRaw('1')->from('tenant_memberships as staff')
                    ->whereColumn('staff.user_id', 'users.id'), 'staff');
            })->orWhereNotExists(function ($sub) {
                $sub->selectRaw('1')->from('tenant_memberships as tm')
                    ->whereColumn('tm.user_id', 'users.id');
            });
        });
    }

    public static function requireMembership(TenantMembership $membership): void
    {
        abort_unless(self::memberships(DB::table('tenant_memberships as tm'))
            ->where('tm.tenant_id', $membership->tenant_id)->where('tm.id', $membership->id)->exists(), 404);
    }

    public static function requireAccount(User $user): void
    {
        abort_unless(self::accounts(User::query())->where('users.id', $user->id)->exists(), 404);
    }
}
