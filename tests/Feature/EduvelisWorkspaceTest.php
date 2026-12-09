<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\EmnexAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EduvelisWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    private function platformAdmin(User $user): void
    {
        DB::table('platform_role_assignments')->insert(['user_id'=>$user->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id'),'created_at'=>now(),'updated_at'=>now()]);
    }

    private function membership(User $user, string $slug, bool $allowed = true, string $status = 'active', string $tenantStatus = 'active'): void
    {
        $tenant = DB::table('tenants')->insertGetId(['name'=>ucfirst($slug),'slug'=>$slug,'status'=>$tenantStatus]);
        $member = DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$tenant,'user_id'=>$user->id,'status'=>$status]);
        if (!$allowed) return;
        $role = DB::table('roles')->insertGetId(['tenant_id'=>$tenant,'name'=>'Admin','code'=>'admin']);
        DB::table('role_assignments')->insert(['tenant_id'=>$tenant,'membership_id'=>$member,'role_id'=>$role]);
        DB::table('role_permissions')->insert(['tenant_id'=>$tenant,'role_id'=>$role,'permission_id'=>DB::table('permissions')->where('code','admin.dashboard')->value('id')]);
    }

    public function test_single_platform_workspace_redirects(): void
    {
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(\Database\Seeders\EduvelisPermissionSeeder::class);
        $user = User::factory()->create(); $this->platformAdmin($user);
        $this->post('/login',['email'=>$user->email,'password'=>'password'])->assertRedirect(route('workspace.index'));
        $this->get('/workspaces')->assertRedirect(route('super-admin.dashboard'));
        $this->get('/super-admin/dashboard')->assertOk()->assertDontSee('Switch workspace');
    }

    public function test_single_authorised_tenant_redirects_and_unpermitted_membership_is_ignored(): void
    {
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(\Database\Seeders\EduvelisPermissionSeeder::class); $user = User::factory()->create();
        $this->membership($user,'allowed'); $this->membership($user,'denied',false);
        $this->actingAs($user)->get('/workspaces')->assertRedirect(route('admin.dashboard',['tenantSlug'=>'allowed']));
        $this->get('/t/denied/admin/dashboard')->assertForbidden();
    }

    public function test_multiple_workspaces_display_only_authorised_cards(): void
    {
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(\Database\Seeders\EduvelisPermissionSeeder::class); $user = User::factory()->create();
        $this->platformAdmin($user); $this->membership($user,'allowed'); $this->membership($user,'denied',false); $this->membership($user,'suspended',true,'suspended'); $this->membership($user,'closed',true,'active','suspended');
        $this->actingAs($user)->get('/workspaces')->assertOk()->assertSee('Platform administration')->assertSee('Allowed')->assertSee('2 available workspaces')->assertDontSee('Denied')->assertDontSee('Suspended')->assertDontSee('Closed');
        $this->get('/super-admin/dashboard')->assertOk()->assertSee('Switch workspace');
    }

    public function test_no_workspace_has_safe_empty_state(): void
    {
        $this->actingAs(User::factory()->create())->get('/workspaces')->assertOk()->assertSee('No available workspaces');
    }

    public function test_guest_cannot_open_workspace_selector(): void
    {
        $this->get('/workspaces')->assertRedirect(route('login'));
    }

    public function test_password_recovery_pages_use_configured_brand(): void
    {
        config(['app.name'=>'Eduvelis']);
        $this->get('/forgot-password')->assertOk()->assertSee('Eduvelis');
        $this->get('/reset-password/example-token?email=test%40example.com')->assertOk()->assertSee('Eduvelis');
    }
}
