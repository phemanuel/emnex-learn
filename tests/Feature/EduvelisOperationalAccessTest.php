<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Services\Authorization\FeatureEntitlementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
final class EduvelisOperationalAccessTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void {if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 private function provision(): array {
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $core=(int)DB::table('features')->where('code','cbt.core')->value('id');$bank=(int)DB::table('features')->where('code','cbt.candidates')->value('id');
  foreach([$core,$bank] as $id)DB::table('feature_prices')->insert(['feature_id'=>$id,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>1000,'effective_at'=>now()->subMinute()]);
  $selection=['cycle'=>'monthly','features'=>[$bank]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');
  $this->post('/super-admin/clients',$selection+['name'=>'Test School','slug'=>'test-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $tenant=DB::table('tenants')->where('slug','test-school')->first();$subscription=DB::table('subscriptions')->where('tenant_id',$tenant->id)->first();$owner=User::where('email','owner@example.test')->firstOrFail();return [$admin,$tenant,$subscription,$owner,$core,$bank];
 }
 public function test_support_registration_audited_and_client_visible():void {
  [$admin,$tenant,$subscription,$owner]=$this->provision();$path='/super-admin/organisations/test-school/cbt';
  $this->actingAs($admin)->get($path.'/candidates')->assertOk()->assertSee('Platform support');
  $this->post($path.'/candidates',['name'=>'Support Candidate','email'=>'support-candidate@example.test','candidate_number'=>'S001'])->assertRedirect($path.'/candidates')->assertSessionHasNoErrors();
  $this->assertDatabaseHas('candidate_profiles',['tenant_id'=>$tenant->id,'candidate_number'=>'S001']);
  $log=DB::table('activity_logs')->where('tenant_id',$tenant->id)->where('action','created')->where('module','cbt.candidates')->first();
  $this->assertNull($log->actor_membership_id);$this->assertSame((int)$admin->id,json_decode($log->metadata,true)['platform_actor_user_id']);
  $this->assertDatabaseHas('platform_activity_logs',['request_id'=>$log->request_id,'actor_user_id'=>$admin->id,'action'=>'created']);
  $this->actingAs($owner)->get('/t/test-school/admin/cbt/candidates')->assertOk()->assertSee('Support Candidate');
  $this->get($path.'/candidates')->assertForbidden();
 }
 public function test_support_import_and_capacity():void {
  [$admin,$tenant,$subscription,$owner,$core,$feature]=$this->provision();$path='/super-admin/organisations/test-school/cbt/candidates/import';
  $file=\Illuminate\Http\UploadedFile::fake()->createWithContent('candidates.csv',"Full Name,Email,Candidate Number,Group\nImported Candidate,imported@example.test,I001,\n");
  $this->post($path.'/preview',['file'=>$file])->assertRedirect($path)->assertSessionHasNoErrors();
  $key='eduvelis_candidate_import_'.$tenant->id.'_'.$admin->id.'_platform';$batch=session($key);$this->assertNotEmpty($batch['token']);
  DB::table('subscription_items')->where('tenant_id',$tenant->id)->where('feature_id',$feature)->update(['limits'=>json_encode(['limit'=>0])]);
  $this->post($path.'/confirm',['token'=>$batch['token']])->assertSessionHasErrors('file');$this->assertDatabaseMissing('users',['email'=>'imported@example.test']);
  DB::table('subscription_items')->where('tenant_id',$tenant->id)->where('feature_id',$feature)->update(['limits'=>json_encode(['limit'=>10])]);
  $this->post($path.'/confirm',['token'=>$batch['token']])->assertRedirect($path)->assertSessionHasNoErrors();
  $this->assertDatabaseHas('candidate_profiles',['tenant_id'=>$tenant->id,'candidate_number'=>'I001']);
  $this->post($path.'/confirm',['token'=>$batch['token']])->assertSessionHasErrors('file');
  DB::table('tenant_features')->where('tenant_id',$tenant->id)->where('feature_id',$feature)->update(['is_enabled'=>false]);
  $this->get($path)->assertForbidden();$this->get('/super-admin/candidates?tenant='.$tenant->id)->assertOk()->assertSee('Imported Candidate');
 }
 public function test_foreign_ids_rejected_even_for_super_admin():void {
  [$admin,$tenant]=$this->provision();$other=DB::table('tenants')->insertGetId(['name'=>'Other','slug'=>'other','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);
  $u=User::factory()->create(['status'=>'active']);$m=DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$other,'user_id'=>$u->id,'status'=>'active']);
  $id=DB::table('candidate_profiles')->insertGetId(['tenant_id'=>$other,'membership_id'=>$m,'candidate_number'=>'OTHER','status'=>'active']);
  $g=DB::table('candidate_groups')->insertGetId(['tenant_id'=>$other,'name'=>'Other','code'=>'O']);$path='/super-admin/organisations/test-school/cbt';
  $this->get($path.'/candidates/'.$id.'/edit')->assertNotFound();$this->patch($path.'/candidates/'.$id.'/status',['status'=>'inactive'])->assertNotFound();$this->get($path.'/groups/'.$g)->assertNotFound();
  $this->post($path.'/candidates/bulk',['ids'=>[$id],'operation'=>'deactivate'])->assertNotFound();$this->get($path.'/candidates/'.$id.'/reset-password')->assertNotFound();
  $this->assertDatabaseHas('candidate_profiles',['id'=>$id,'status'=>'active']);
 }
}
