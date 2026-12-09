<?php
namespace Tests\Feature;
use App\Models\User;
use Database\Seeders\EmnexAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class EmnexCoreAccessTest extends TestCase {
    use RefreshDatabase;
    public function test_guest_and_unprivileged_user_cannot_access_platform(): void {
        $this->get('/super-admin/dashboard')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/super-admin/dashboard')->assertForbidden();
    }
    public function test_platform_admin_can_access_dashboard(): void {
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(\Database\Seeders\EduvelisPermissionSeeder::class);
        $user=User::factory()->create();
        DB::table('platform_role_assignments')->insert(['user_id'=>$user->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id'),'created_at'=>now(),'updated_at'=>now()]);
        $this->actingAs($user)->get('/super-admin/dashboard')->assertOk();
    }
    public function test_tenant_membership_and_permission_are_required(): void {
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(\Database\Seeders\EduvelisPermissionSeeder::class);
        $user=User::factory()->create();
        $tenant=DB::table('tenants')->insertGetId(['name'=>'Demo','slug'=>'demo','status'=>'active']);
        $this->actingAs($user)->get('/t/demo/admin/dashboard')->assertNotFound();
        $member=DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$tenant,'user_id'=>$user->id,'status'=>'active']);
        $this->get('/t/demo/admin/dashboard')->assertForbidden();
        $role=DB::table('roles')->insertGetId(['tenant_id'=>$tenant,'name'=>'Admin','code'=>'admin']);
        DB::table('role_assignments')->insert(['tenant_id'=>$tenant,'membership_id'=>$member,'role_id'=>$role]);
        DB::table('role_permissions')->insert(['tenant_id'=>$tenant,'role_id'=>$role,'permission_id'=>DB::table('permissions')->where('code','admin.dashboard')->value('id')]);
        $this->get('/t/demo/admin/dashboard')->assertOk();
        DB::table('tenant_memberships')->where('id',$member)->update(['status'=>'suspended']);
        $this->get('/t/demo/admin/dashboard')->assertNotFound();
    }
}
