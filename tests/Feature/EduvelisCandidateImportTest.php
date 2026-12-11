<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Services\Authorization\FeatureEntitlementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
final class EduvelisCandidateImportTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 private function provision(): array {
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $core=(int)DB::table('features')->where('code','cbt.core')->value('id');$bank=(int)DB::table('features')->where('code','cbt.candidates')->value('id');
  foreach([$core,$bank] as $id)DB::table('feature_prices')->insert(['feature_id'=>$id,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>1000,'effective_at'=>now()->subMinute()]);
  $selection=['cycle'=>'monthly','features'=>[$bank]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');
  $this->post('/super-admin/clients',$selection+['name'=>'Test School','slug'=>'test-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $tenant=DB::table('tenants')->where('slug','test-school')->first();$subscription=DB::table('subscriptions')->where('tenant_id',$tenant->id)->first();$owner=User::where('email','owner@example.test')->firstOrFail();return [$admin,$tenant,$subscription,$owner,$core,$bank];
 }

 public function test_preview_import_rejected_rows_and_replay():void {
  [$admin,$tenant,$subscription,$owner]=$this->provision();$path='/t/test-school/admin/cbt';$this->actingAs($owner);
  $this->post($path.'/groups',['name'=>'Batch A','code'=>'A'])->assertRedirect()->assertSessionHasNoErrors();
  $file=\Illuminate\Http\UploadedFile::fake()->createWithContent('candidates.csv',"Full Name,Email,Candidate Number,Group\nCandidate One,one@example.test,,A\nCandidate Two,two@example.test,C002,UNKNOWN\n");
  $this->post($path.'/candidates/import/preview',['file'=>$file])->assertRedirect()->assertSessionHasNoErrors();
  $key='eduvelis_candidate_import_'.$tenant->id.'_'.$owner->id;$batch=session($key);$this->assertCount(2,$batch['rows']);$this->assertEmpty($batch['rows'][0]['errors']);$this->assertNotEmpty($batch['rows'][1]['errors']);
  $this->get($path.'/candidates/import')->assertOk();$this->assertDatabaseMissing('users',['email'=>'one@example.test']);
  $this->post($path.'/candidates/import/confirm',['token'=>$batch['token']])->assertRedirect()->assertSessionHasNoErrors();$this->assertDatabaseHas('users',['email'=>'one@example.test']);$this->assertDatabaseMissing('users',['email'=>'two@example.test']);$this->assertDatabaseHas('candidate_group_members',['tenant_id'=>$tenant->id]);$this->assertDatabaseHas('activity_logs',['tenant_id'=>$tenant->id,'action'=>'imported']);
  $this->post($path.'/candidates/import/confirm',['token'=>$batch['token']])->assertSessionHasErrors('file');
 }
 public function test_capacity_rechecked_at_confirmation():void {
  [$admin,$tenant,$subscription,$owner,$core,$feature]=$this->provision();$path='/t/test-school/admin/cbt/candidates/import';$this->actingAs($owner);
  $file=\Illuminate\Http\UploadedFile::fake()->createWithContent('candidates.csv',"Full Name,Email,Candidate Number,Group\nCandidate One,one@example.test,C001,\n");
  $this->post($path.'/preview',['file'=>$file])->assertRedirect()->assertSessionHasNoErrors();$batch=session('eduvelis_candidate_import_'.$tenant->id.'_'.$owner->id);
  DB::table('subscription_items')->where('tenant_id',$tenant->id)->where('feature_id',$feature)->update(['limits'=>json_encode(['limit'=>0])]);
  $this->post($path.'/confirm',['token'=>$batch['token']])->assertSessionHasErrors('file');$this->assertDatabaseMissing('users',['email'=>'one@example.test']);
  DB::table('tenant_features')->where('tenant_id',$tenant->id)->where('feature_id',$feature)->update(['is_enabled'=>false]);$this->get($path)->assertForbidden();
 }
 public function test_bulk_status_and_group():void {
  [$admin,$tenant,$subscription,$owner]=$this->provision();$path='/t/test-school/admin/cbt';$this->actingAs($owner);
  $this->post($path.'/candidates',['name'=>'Candidate','email'=>'candidate@example.test','candidate_number'=>'C001'])->assertRedirect()->assertSessionHasNoErrors();$id=DB::table('candidate_profiles')->where('tenant_id',$tenant->id)->value('id');
  $this->post($path.'/candidates/bulk',['ids'=>[$id],'operation'=>'deactivate'])->assertRedirect()->assertSessionHasNoErrors();$this->assertDatabaseHas('candidate_profiles',['id'=>$id,'status'=>'inactive']);
  $this->post($path.'/candidates/bulk',['ids'=>[$id],'operation'=>'activate'])->assertRedirect()->assertSessionHasNoErrors();$this->assertDatabaseHas('candidate_profiles',['id'=>$id,'status'=>'active']);
 }
 public function test_email_less_manual_registration_and_import():void {
  [$admin,$tenant,$subscription,$owner]=$this->provision();$path='/t/test-school/admin/cbt/candidates';$this->actingAs($owner)->withSession(['eduvelis_credential_version'=>(int)$owner->credential_version]);
  $this->post($path,['name'=>'No email manual','candidate_number'=>'NOEMAIL01'])->assertRedirect()->assertSessionHasNoErrors();
  $file=\Illuminate\Http\UploadedFile::fake()->createWithContent('candidates.csv',"Full Name,Email,Candidate Number,Group Code\nNo email import A,,NOEMAIL02,\nNo email import B,,NOEMAIL03,\n");
  $this->post($path.'/import/preview',['file'=>$file])->assertRedirect()->assertSessionHasNoErrors();$batch=session('eduvelis_candidate_import_'.$tenant->id.'_'.$owner->id);$this->assertCount(2,$batch['rows']);foreach($batch['rows'] as $row)$this->assertEmpty($row['errors']);
  $this->post($path.'/import/confirm',['token'=>$batch['token']])->assertRedirect()->assertSessionHasNoErrors();
  $this->assertSame(3,DB::table('users')->whereNull('email')->whereIn('name',['No email manual','No email import A','No email import B'])->count());
  $this->assertSame(3,DB::table('candidate_profiles')->where('tenant_id',$tenant->id)->whereIn('candidate_number',['NOEMAIL01','NOEMAIL02','NOEMAIL03'])->count());
 }
}
