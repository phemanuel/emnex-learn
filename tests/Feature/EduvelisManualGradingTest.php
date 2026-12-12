<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Services\Cbt\AttemptFinalizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
final class EduvelisManualGradingTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 public function test_manual_grading_and_analytics():void{
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $features=DB::table('features')->whereIn('code',['cbt.core','cbt.candidates','cbt.question_bank','cbt.scheduled_exams','cbt.advanced_results'])->pluck('id','code');foreach($features as $fid)DB::table('feature_prices')->insert(['feature_id'=>$fid,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>0,'effective_at'=>now()->subMinute()]);
  $selection=['cycle'=>'monthly','features'=>[$features['cbt.scheduled_exams'],$features['cbt.advanced_results']]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');$this->post('/super-admin/clients',$selection+['name'=>'Exam School','slug'=>'candidate-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'candidate-owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $t=DB::table('tenants')->where('slug','candidate-school')->value('id');$insert=fn($table,$data)=>DB::table($table)->insertGetId(['tenant_id'=>$t]+$data);
  $candidate=User::factory()->create(['status'=>'active']);$m=$insert('tenant_memberships',['user_id'=>$candidate->id,'status'=>'active']);$cid=$insert('candidate_profiles',['membership_id'=>$m,'candidate_number'=>'C001']);
  $other=User::factory()->create(['status'=>'active']);$om=$insert('tenant_memberships',['user_id'=>$other->id,'status'=>'active']);$insert('candidate_profiles',['membership_id'=>$om,'candidate_number'=>'C002']);
  $subject=$insert('subjects',['name'=>'Mathematics','code'=>'MATH']);$bank=$insert('question_banks',['subject_id'=>$subject,'name'=>'Math']);$q=$insert('questions',['question_bank_id'=>$bank,'status'=>'active','difficulty'=>'easy']);$v=$insert('question_versions',['question_id'=>$q,'version'=>1,'type'=>'single_choice','body'=>'2+2?','marks'=>2,'explanation'=>'PRIVATE_EXPLANATION_SENTINEL','grading_config'=>json_encode(['negative_marks'=>0.5])]);
  $right=$insert('question_options',['question_version_id'=>$v,'body'=>'4','position'=>1,'is_correct'=>true]);$wrong=$insert('question_options',['question_version_id'=>$v,'body'=>'5','position'=>2,'is_correct'=>false]);
  $e=$insert('examinations',['code'=>'MATH1','title'=>'Math exam','mode'=>'scheduled','status'=>'published','duration_seconds'=>120,'max_attempts'=>2,'pass_mark'=>50,'settings'=>json_encode(['allow_backtracking'=>false,'negative_marking'=>true])]);$section=$insert('exam_sections',['examination_id'=>$e,'title'=>'A','position'=>1]);$pool=$insert('exam_question_pools',['exam_section_id'=>$section,'question_bank_id'=>$bank,'question_count'=>1,'marks'=>3,'negative_marks'=>0.75]);$insert('exam_pool_versions',['pool_id'=>$pool,'question_version_id'=>$v]);
  $schedule=$insert('exam_schedules',['examination_id'=>$e,'status'=>'scheduled','opens_at'=>now('UTC')->subMinute(),'closes_at'=>now('UTC')->addHour()]);$insert('exam_assignments',['examination_id'=>$e,'candidate_profile_id'=>$cid,'exam_schedule_id'=>$schedule]);
  $essay=$insert('questions',['question_bank_id'=>$bank,'status'=>'active','difficulty'=>'easy']);$ev=$insert('question_versions',['question_id'=>$essay,'version'=>1,'type'=>'essay','body'=>'Explain addition','marks'=>4,'explanation'=>'Marking guidance']);
  $id=$insert('exam_attempts',['examination_id'=>$e,'membership_id'=>$m,'exam_schedule_id'=>$schedule,'attempt_number'=>1,'status'=>'in_progress','started_at'=>now('UTC')->subMinute(),'expires_at'=>now('UTC')->addMinute(),'settings_snapshot'=>json_encode(['pass_mark'=>50,'negative_marking'=>true]),'total_marks'=>7]);
  $q1=$insert('attempt_questions',['exam_attempt_id'=>$id,'question_version_id'=>$v,'exam_section_id'=>$section,'position'=>1,'question_snapshot'=>json_encode(['type'=>'single_choice','body'=>'2+2?','options'=>[['id'=>$right,'body'=>'4'],['id'=>$wrong,'body'=>'5']]]),'grading_snapshot'=>json_encode(['correct'=>[$right],'negative_marks'=>0.75]),'marks'=>3]);
  $q2=$insert('attempt_questions',['exam_attempt_id'=>$id,'question_version_id'=>$ev,'exam_section_id'=>$section,'position'=>2,'question_snapshot'=>json_encode(['type'=>'essay','body'=>'Explain addition']),'grading_snapshot'=>json_encode(['explanation'=>'Marking guidance']),'marks'=>4]);
  $insert('attempt_answers',['attempt_question_id'=>$q1,'response'=>json_encode(['value'=>[$right]])]);$insert('attempt_answers',['attempt_question_id'=>$q2,'response'=>json_encode(['value'=>'Combine quantities.'])]);
  DB::transaction(function()use($t,$id){DB::table('tenants')->where('id',$t)->lockForUpdate()->firstOrFail();app(AttemptFinalizer::class)->finish($t,$id,'test');});
  $this->assertDatabaseHas('exam_results',['exam_attempt_id'=>$id,'status'=>'pending','published_at'=>null]);
  $base='/super-admin/organisations/candidate-school/cbt/results';$url=$base.'/grading/'.$id;$token=function()use($q2){$a=DB::table('attempt_answers')->where('attempt_question_id',$q2)->first();$a->id=$q2;return \App\Services\Cbt\ManualGrading::token($a);};$old=$token();
  $this->actingAs($candidate)->post($url,['grades'=>[$q2=>['token'=>$old,'score'=>'2']],'reason'=>'Mark'])->assertForbidden();
  $this->actingAs($admin)->get($url)->assertOk()->assertSee('Combine quantities.');$this->post($url,['grades'=>[$q2=>['token'=>$old,'score'=>'5']],'reason'=>'Invalid mark'])->assertSessionHasErrors('grades');
  $this->post($url,['grades'=>[$q2=>['token'=>$old,'score'=>'2','feedback'=>'Good start']],'reason'=>'First grading'])->assertRedirect()->assertSessionHasNoErrors();$this->assertDatabaseHas('exam_results',['exam_attempt_id'=>$id,'score'=>5,'status'=>'graded','published_at'=>null]);$this->assertDatabaseHas('attempt_answers',['attempt_question_id'=>$q1,'score'=>3]);
  $this->post($base.'/scheduled/release',['ids'=>[$id],'operation'=>'release','reason'=>'Approved'])->assertRedirect()->assertSessionHasNoErrors();$this->assertNotNull(DB::table('exam_results')->where('exam_attempt_id',$id)->value('published_at'));
  $this->post($url,['grades'=>[$q2=>['token'=>$old,'score'=>'1']],'reason'=>'Stale'])->assertSessionHasErrors('grades');
  $this->post($url,['grades'=>[$q2=>['token'=>$token(),'score'=>'1','feedback'=>'Moderated']],'reason'=>'Moderation'])->assertRedirect()->assertSessionHasNoErrors();$this->assertDatabaseHas('exam_results',['exam_attempt_id'=>$id,'score'=>4,'published_at'=>null]);
  $this->get($base.'/scheduled/analytics?exam='.$e)->assertOk()->assertSee('Question performance');
  $this->get($base.'/scheduled/analytics/export?exam='.$e)->assertOk();
 }
}
