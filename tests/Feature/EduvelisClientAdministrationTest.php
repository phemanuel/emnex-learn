<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Services\Authorization\FeatureEntitlementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
final class EduvelisClientAdministrationTest extends TestCase {
 use RefreshDatabase;
 private function provision(): array {
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $core=(int)DB::table('features')->where('code','cbt.core')->value('id');$bank=(int)DB::table('features')->where('code','cbt.question_bank')->value('id');
  foreach([$core,$bank] as $id)DB::table('feature_prices')->insert(['feature_id'=>$id,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>1000,'effective_at'=>now()->subMinute()]);
  $selection=['cycle'=>'monthly','features'=>[$core]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');
  $this->post('/super-admin/clients',$selection+['name'=>'Test School','slug'=>'test-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $tenant=DB::table('tenants')->where('slug','test-school')->first();$subscription=DB::table('subscriptions')->where('tenant_id',$tenant->id)->first();$owner=User::where('email','owner@example.test')->firstOrFail();return [$admin,$tenant,$subscription,$owner,$core,$bank];
 }
 public function test_modify_preserves_history_and_waives_previously_configured_setup():void {
  [$admin,$tenant,$old,$owner,$core,$bank]=$this->provision();$path='/super-admin/subscriptions/'.$old->id.'/modify';$d=['cycle'=>'monthly','features'=>[$bank]];
  $q=$this->postJson($path.'/quote',$d)->assertOk()->assertJsonPath('setup_minor','1000')->json();
  $this->post($path,$d+['quote_token'=>$q['token'],'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $this->assertDatabaseHas('subscriptions',['id'=>$old->id,'status'=>'superseded']);$this->assertDatabaseHas('subscription_items',['subscription_id'=>$old->id,'feature_id'=>$core,'setup_minor'=>1000]);
  $this->assertTrue(app(FeatureEntitlementService::class)->allows($tenant->id,'cbt.question_bank'));
  $this->assertDatabaseHas('subscription_changes',['subscription_id'=>$old->id,'status'=>'applied']);$this->postJson($path.'/quote',$d)->assertUnprocessable();$this->assertDatabaseCount('payments',0);
 }
 public function test_expired_renewal_and_tenant_owner_permissions():void {
  [$admin,$tenant,$old,$owner,$core]=$this->provision();$path='/super-admin/subscriptions/'.$old->id.'/renew';$d=['cycle'=>'monthly','features'=>[$core]];
  $this->postJson($path.'/quote',$d)->assertUnprocessable();$this->travel(32)->days();$q=$this->postJson($path.'/quote',$d)->assertOk()->assertJsonPath('setup_minor','0')->json();$this->post($path,$d+['quote_token'=>$q['token'],'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $this->assertDatabaseHas('subscriptions',['id'=>$old->id,'status'=>'expired']);$this->actingAs($owner)->get('/t/test-school/admin/dashboard')->assertOk();$this->get('/t/test-school/admin/users')->assertOk();
  $pid=DB::table('permissions')->where('code','admin.dashboard')->value('id');$this->post('/t/test-school/admin/roles',['name'=>'Viewer','code'=>'viewer','permissions'=>[$pid]])->assertRedirect()->assertSessionHasNoErrors();
  $role=DB::table('roles')->where('tenant_id',$tenant->id)->where('code','viewer')->first();$this->post('/t/test-school/admin/users',['name'=>'Viewer','email'=>'viewer@example.test','roles'=>[$role->id]])->assertRedirect()->assertSessionHasNoErrors();
  $this->assertDatabaseHas('activity_logs',['tenant_id'=>$tenant->id,'module'=>'tenant.roles','action'=>'created']);$viewer=User::where('email','viewer@example.test')->firstOrFail();$this->actingAs($viewer)->get('/t/test-school/admin/dashboard')->assertOk();$this->get('/t/test-school/admin/users')->assertForbidden();$this->post('/t/test-school/admin/roles',['name'=>'Attack','code'=>'organisation_owner'])->assertForbidden();
 }
 public function test_foreign_role_and_audit_ids_are_not_accessible():void {
  [$admin,$tenant,$old,$owner]=$this->provision();$other=DB::table('tenants')->insertGetId(['name'=>'Other','slug'=>'other','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);$role=DB::table('roles')->insertGetId(['tenant_id'=>$other,'name'=>'Other','code'=>'other']);$log=DB::table('activity_logs')->insertGetId(['tenant_id'=>$other,'module'=>'test','action'=>'test']);
  $this->actingAs($owner)->get('/t/test-school/admin/roles/'.$role.'/edit')->assertNotFound();$this->get('/t/test-school/admin/activity-logs/'.$log)->assertNotFound();$this->get('/t/other/admin/dashboard')->assertNotFound();
 }
}
