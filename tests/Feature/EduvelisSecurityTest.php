<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder};
class EduvelisSecurityTest extends TestCase {
 use RefreshDatabase;
 private function admin(): User {$this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$u=User::factory()->create();DB::table('platform_role_assignments')->insert(['user_id'=>$u->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);return $u;}
 public function test_regular_user_cannot_access_admin(): void {$this->actingAs(User::factory()->create())->get('/super-admin/users')->assertForbidden();}
 public function test_admin_can_view_security_pages(): void {$this->actingAs($this->admin());foreach(['users','roles','permissions','activity-logs'] as $path)$this->get('/super-admin/'.$path)->assertOk();}
 public function test_self_suspension_rejected(): void {$u=$this->admin();$this->actingAs($u)->put(route('super-admin.users.update',$u),['name'=>$u->name,'email'=>$u->email,'status'=>'suspended'])->assertSessionHasErrors('roles');$this->assertDatabaseHas('users',['id'=>$u->id,'status'=>'active']);}
 public function test_login_and_module_mutation_audited(): void {$u=$this->admin();$this->post('/login',['email'=>$u->email,'password'=>'password'])->assertRedirect();$this->assertDatabaseHas('platform_activity_logs',['module'=>'authentication','action'=>'login']);$this->post('/super-admin/modules',['name'=>'Audit example','code'=>'audit_example','sort_order'=>0,'is_active'=>1])->assertRedirect();$this->assertDatabaseHas('platform_activity_logs',['module'=>'modules','action'=>'created']);}
 public function test_read_only_role_cannot_mutate_catalogue(): void {$this->admin();$u=User::factory()->create();$role=DB::table('platform_roles')->insertGetId(['name'=>'Viewer','code'=>'viewer']);DB::table('platform_role_assignments')->insert(['user_id'=>$u->id,'platform_role_id'=>$role]);foreach(['dashboard.view','modules.view'] as $code)DB::table('platform_role_permissions')->insert(['platform_role_id'=>$role,'permission_id'=>DB::table('permissions')->where('code',$code)->value('id')]);$this->actingAs($u)->get('/super-admin/modules')->assertOk()->assertDontSee('Add module');$this->post('/super-admin/modules',[])->assertForbidden();$this->get('/super-admin/users')->assertForbidden();}
}
