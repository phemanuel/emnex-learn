<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
final class EduvelisPracticeTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 public function test_practice_publication_requires_practice_enabled_questions():void{
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $features=DB::table('features')->whereIn('code',['cbt.core','cbt.candidates','cbt.question_bank','cbt.practice_tests'])->pluck('id','code');foreach($features as $fid)DB::table('feature_prices')->insert(['feature_id'=>$fid,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>0,'effective_at'=>now()->subMinute()]);
  $selection=['cycle'=>'monthly','features'=>[$features['cbt.practice_tests']]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');$this->post('/super-admin/clients',$selection+['name'=>'Exam School','slug'=>'exam-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'exam-owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $tenant=DB::table('tenants')->where('slug','exam-school')->value('id');$other=DB::table('tenants')->insertGetId(['name'=>'Other','slug'=>'other','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);$foreign=DB::table('subjects')->insertGetId(['tenant_id'=>$other,'name'=>'Foreign','code'=>'F']);
  $subject=DB::table('subjects')->insertGetId(['tenant_id'=>$tenant,'name'=>'Mathematics','code'=>'MATH']);$bank=DB::table('question_banks')->insertGetId(['tenant_id'=>$tenant,'subject_id'=>$subject,'name'=>'Math']);$q=DB::table('questions')->insertGetId(['tenant_id'=>$tenant,'question_bank_id'=>$bank,'status'=>'active','difficulty'=>'easy']);$v=DB::table('question_versions')->insertGetId(['tenant_id'=>$tenant,'question_id'=>$q,'version'=>1,'type'=>'true_false','body'=>'2+2=4','marks'=>1]);
  $candidate=User::factory()->create(['status'=>'active']);$member=DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$tenant,'user_id'=>$candidate->id,'status'=>'active']);$cid=DB::table('candidate_profiles')->insertGetId(['tenant_id'=>$tenant,'membership_id'=>$member,'candidate_number'=>'C001']);
  $url='/super-admin/organisations/exam-school/cbt/practice';
  $data=['code'=>'PRACTICE1','title'=>'Math practice','practice_mode'=>'learning','duration'=>0,'max_attempts'=>0,'pass_mark'=>50,'bank_id'=>$bank,'question_count'=>1,'marks'=>1,'audience'=>'all'];
  $this->post($url,$data)->assertRedirect()->assertSessionHasNoErrors();
  $id=DB::table('examinations')->where('tenant_id',$tenant)->where('mode','practice')->value('id');$action=$url.'/'.$id.'/action';
  $this->getJson($url.'/availability?bank_id='.$bank)->assertOk()->assertJsonPath('eligible',0)->assertJsonPath('excluded.access',1)->assertJsonMissingPath('versions');
  $this->post($action,['action'=>'publish'])->assertSessionHasErrors('practice');$this->assertDatabaseCount('exam_pool_versions',0);
  DB::table('questions')->where('id',$q)->update(['access_mode'=>'both']);
  $this->getJson($url.'/availability?bank_id='.$bank)->assertOk()->assertJsonPath('eligible',1);
  DB::table('subjects')->where('id',$subject)->update(['is_enabled'=>false]);
  $this->getJson($url.'/availability?bank_id='.$bank)->assertOk()->assertJsonPath('eligible',0)->assertJsonPath('excluded.disabled',1);
  DB::table('subjects')->where('id',$subject)->update(['is_enabled'=>true]);
  $foreignBank=DB::table('question_banks')->insertGetId(['tenant_id'=>$other,'subject_id'=>$foreign,'name'=>'Foreign bank']);
  $this->getJson($url.'/availability?bank_id='.$foreignBank)->assertNotFound();
  $this->getJson($url.'/availability?bank_id='.$bank.'&difficulty=hard')->assertOk()->assertJsonPath('filtered_out',1)->assertJsonPath('eligible',0);
  $this->post($action,['action'=>'publish'])->assertSessionHasNoErrors();$this->assertDatabaseHas('examinations',['id'=>$id,'status'=>'published','mode'=>'practice']);$this->assertDatabaseHas('exam_pool_versions',['question_version_id'=>$v]);
  $this->put($url.'/'.$id,$data)->assertSessionHasErrors('practice');
  $this->post($action,['action'=>'disable'])->assertSessionHasNoErrors();$this->assertDatabaseHas('examinations',['id'=>$id,'status'=>'suspended']);
  $this->get($url.'/'.$id)->assertOk()->assertSee('Math practice');$this->actingAs($candidate)->get($url)->assertForbidden();
 }
}
