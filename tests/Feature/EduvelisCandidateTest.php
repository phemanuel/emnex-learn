<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Services\Authorization\FeatureEntitlementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
final class EduvelisCandidateTest extends TestCase {
 use RefreshDatabase;
 private function provision(): array {
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $core=(int)DB::table('features')->where('code','cbt.core')->value('id');$bank=(int)DB::table('features')->where('code','cbt.candidates')->value('id');
  foreach([$core,$bank] as $id)DB::table('feature_prices')->insert(['feature_id'=>$id,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>1000,'effective_at'=>now()->subMinute()]);
  $selection=['cycle'=>'monthly','features'=>[$bank]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');
  $this->post('/super-admin/clients',$selection+['name'=>'Test School','slug'=>'test-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $tenant=DB::table('tenants')->where('slug','test-school')->first();$subscription=DB::table('subscriptions')->where('tenant_id',$tenant->id)->first();$owner=User::where('email','owner@example.test')->firstOrFail();return [$admin,$tenant,$subscription,$owner,$core,$bank];
 }
 public function test_candidate_registration_and_groups():void {
  [$admin,$tenant,$subscription,$owner]=$this->provision();$path='/t/test-school/admin/cbt';$this->actingAs($owner)->get($path.'/candidates')->assertOk();
  $data=['name'=>'Candidate One','email'=>'candidate@example.test','candidate_number'=>'C001'];$this->post($path.'/candidates',$data)->assertRedirect()->assertSessionHasNoErrors();$c=DB::table('candidate_profiles')->where('tenant_id',$tenant->id)->first();$this->assertDatabaseHas('candidate_profiles',['id'=>$c->id,'status'=>'active']);
  $this->post($path.'/candidates',array_merge($data,['email'=>'duplicate@example.test']))->assertSessionHasErrors('candidate_number');
  $this->post($path.'/groups',['name'=>'Batch A','code'=>'A'])->assertRedirect()->assertSessionHasNoErrors();$g=DB::table('candidate_groups')->where('tenant_id',$tenant->id)->first();$this->put($path.'/groups/'.$g->id.'/members',['visible'=>[$c->id],'selected'=>[$c->id]])->assertRedirect()->assertSessionHasNoErrors();$this->assertDatabaseHas('candidate_group_members',['tenant_id'=>$tenant->id,'candidate_profile_id'=>$c->id,'candidate_group_id'=>$g->id]);
  $this->patch($path.'/candidates/'.$c->id.'/status',['status'=>'inactive'])->assertRedirect();$this->assertDatabaseHas('candidate_profiles',['id'=>$c->id,'status'=>'inactive']);$this->assertDatabaseHas('activity_logs',['tenant_id'=>$tenant->id,'module'=>'cbt.candidates','action'=>'created']);
  $this->actingAs(User::where('email',$data['email'])->firstOrFail())->get($path.'/candidates')->assertForbidden();
 }
 public function test_feature_limit_and_entitlement():void {
  [$admin,$tenant,$subscription,$owner,$core,$feature]=$this->provision();$path='/t/test-school/admin/cbt/candidates';$this->actingAs($owner);DB::table('subscription_items')->where('tenant_id',$tenant->id)->where('feature_id',$feature)->update(['limits'=>json_encode(['unit'=>'candidates','limit'=>0])]);$this->post($path,['name'=>'Candidate','email'=>'limit@example.test','candidate_number'=>'L001'])->assertSessionHasErrors('candidate_number');$this->assertDatabaseMissing('users',['email'=>'limit@example.test']);DB::table('tenant_features')->where('tenant_id',$tenant->id)->where('feature_id',$feature)->update(['is_enabled'=>false]);$this->get($path)->assertForbidden();
 }
 public function test_foreign_candidate_and_group_are_not_accessible():void {
  [$admin,$tenant,$subscription,$owner]=$this->provision();$other=DB::table('tenants')->insertGetId(['name'=>'Other','slug'=>'other','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);$u=User::factory()->create(['status'=>'active']);$m=DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$other,'user_id'=>$u->id,'status'=>'active']);$c=DB::table('candidate_profiles')->insertGetId(['tenant_id'=>$other,'membership_id'=>$m,'candidate_number'=>'FOREIGN','status'=>'active']);$g=DB::table('candidate_groups')->insertGetId(['tenant_id'=>$other,'name'=>'Other','code'=>'other']);$path='/t/test-school/admin/cbt';$this->actingAs($owner)->get($path.'/candidates/'.$c.'/edit')->assertNotFound();$this->get($path.'/groups/'.$g)->assertNotFound();$this->patch($path.'/candidates/'.$c.'/status',['status'=>'inactive'])->assertNotFound();$this->assertDatabaseHas('candidate_profiles',['id'=>$c,'status'=>'active']);
 }
}