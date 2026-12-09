<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
final class EduvelisExaminationTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 public function test_publication_freezes_pool_and_rejects_foreign_records():void{
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $features=DB::table('features')->whereIn('code',['cbt.core','cbt.candidates','cbt.question_bank','cbt.scheduled_exams'])->pluck('id','code');foreach($features as $fid)DB::table('feature_prices')->insert(['feature_id'=>$fid,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>0,'effective_at'=>now()->subMinute()]);
  $selection=['cycle'=>'monthly','features'=>[$features['cbt.scheduled_exams']]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');$this->post('/super-admin/clients',$selection+['name'=>'Exam School','slug'=>'exam-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'exam-owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $tenant=DB::table('tenants')->where('slug','exam-school')->value('id');$other=DB::table('tenants')->insertGetId(['name'=>'Other','slug'=>'other','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);$foreign=DB::table('subjects')->insertGetId(['tenant_id'=>$other,'name'=>'Foreign','code'=>'F']);
  $subject=DB::table('subjects')->insertGetId(['tenant_id'=>$tenant,'name'=>'Mathematics','code'=>'MATH']);$bank=DB::table('question_banks')->insertGetId(['tenant_id'=>$tenant,'subject_id'=>$subject,'name'=>'Math']);$q=DB::table('questions')->insertGetId(['tenant_id'=>$tenant,'question_bank_id'=>$bank,'status'=>'active','difficulty'=>'easy']);$v=DB::table('question_versions')->insertGetId(['tenant_id'=>$tenant,'question_id'=>$q,'version'=>1,'type'=>'true_false','body'=>'2+2=4','marks'=>1]);
  $candidate=User::factory()->create(['status'=>'active']);$member=DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$tenant,'user_id'=>$candidate->id,'status'=>'active']);$cid=DB::table('candidate_profiles')->insertGetId(['tenant_id'=>$tenant,'membership_id'=>$member,'candidate_number'=>'C001']);
  $url='/super-admin/organisations/exam-school/cbt/exams';$this->post($url,['code'=>'MATH1','title'=>'Math exam','type'=>'academic','duration'=>30,'max_attempts'=>1,'pass_mark'=>50])->assertRedirect()->assertSessionHasNoErrors();$id=DB::table('examinations')->where('tenant_id',$tenant)->value('id');$action=$url.'/'.$id.'/action';
  $this->post($action,['action'=>'section','title'=>'Foreign','subject_id'=>$foreign])->assertNotFound();$this->post($action,['action'=>'section','title'=>'Section A','subject_id'=>$subject])->assertSessionHasNoErrors();$sec=DB::table('exam_sections')->where('examination_id',$id)->value('id');$this->post($action,['action'=>'pool','section'=>$sec,'question_bank_id'=>$bank,'question_count'=>1,'marks'=>1])->assertSessionHasNoErrors();
  $this->post($action,['action'=>'publish'])->assertSessionHasErrors('exam');$this->assertDatabaseCount('exam_pool_versions',0);
  $this->post($action,['action'=>'sch','opens_at'=>now('Africa/Lagos')->addDay()->format('Y-m-d\TH:i'),'closes_at'=>now('Africa/Lagos')->addDay()->addHour()->format('Y-m-d\TH:i')])->assertSessionHasNoErrors();$schedule=DB::table('exam_schedules')->where('examination_id',$id)->value('id');foreach(range(1,2) as $i)$this->post($action,['action'=>'assign','schedule_id'=>$schedule,'method'=>'all'])->assertSessionHasNoErrors();$this->assertDatabaseCount('exam_assignments',1);
  $this->post($action,['action'=>'publish'])->assertSessionHasNoErrors();$this->assertDatabaseHas('examinations',['id'=>$id,'status'=>'published']);$this->assertDatabaseHas('exam_pool_versions',['question_version_id'=>$v]);$this->post($action,['action'=>'section','title'=>'Late section'])->assertSessionHasErrors('exam');
  $this->get($url.'/'.$id)->assertOk()->assertSee('Math exam');$this->actingAs($candidate)->get($url)->assertForbidden();
 }
}
