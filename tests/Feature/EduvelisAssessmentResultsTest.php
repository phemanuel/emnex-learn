<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Services\Cbt\AttemptFinalizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
final class EduvelisAssessmentResultsTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 public function test_candidate_attempt_snapshot_authorization_and_finalization():void{
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $features=DB::table('features')->whereIn('code',['cbt.core','cbt.candidates','cbt.question_bank','cbt.scheduled_exams'])->pluck('id','code');foreach($features as $fid)DB::table('feature_prices')->insert(['feature_id'=>$fid,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>0,'effective_at'=>now()->subMinute()]);
  $selection=['cycle'=>'monthly','features'=>[$features['cbt.scheduled_exams']]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');$this->post('/super-admin/clients',$selection+['name'=>'Exam School','slug'=>'candidate-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'candidate-owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $t=DB::table('tenants')->where('slug','candidate-school')->value('id');$insert=fn($table,$data)=>DB::table($table)->insertGetId(['tenant_id'=>$t]+$data);
  $candidate=User::factory()->create(['status'=>'active']);$m=$insert('tenant_memberships',['user_id'=>$candidate->id,'status'=>'active']);$cid=$insert('candidate_profiles',['membership_id'=>$m,'candidate_number'=>'C001']);
  $other=User::factory()->create(['status'=>'active']);$om=$insert('tenant_memberships',['user_id'=>$other->id,'status'=>'active']);$insert('candidate_profiles',['membership_id'=>$om,'candidate_number'=>'C002']);
  $subject=$insert('subjects',['name'=>'Mathematics','code'=>'MATH']);$bank=$insert('question_banks',['subject_id'=>$subject,'name'=>'Math']);$q=$insert('questions',['question_bank_id'=>$bank,'status'=>'active','difficulty'=>'easy']);$v=$insert('question_versions',['question_id'=>$q,'version'=>1,'type'=>'single_choice','body'=>'2+2?','marks'=>2,'explanation'=>'PRIVATE_EXPLANATION_SENTINEL','grading_config'=>json_encode(['negative_marks'=>0.5])]);
  $right=$insert('question_options',['question_version_id'=>$v,'body'=>'4','position'=>1,'is_correct'=>true]);$wrong=$insert('question_options',['question_version_id'=>$v,'body'=>'5','position'=>2,'is_correct'=>false]);
  $e=$insert('examinations',['code'=>'MATH1','title'=>'Math exam','mode'=>'scheduled','status'=>'published','duration_seconds'=>120,'max_attempts'=>2,'pass_mark'=>50,'settings'=>json_encode(['allow_backtracking'=>false,'negative_marking'=>true])]);$section=$insert('exam_sections',['examination_id'=>$e,'title'=>'A','position'=>1]);$pool=$insert('exam_question_pools',['exam_section_id'=>$section,'question_bank_id'=>$bank,'question_count'=>1,'marks'=>3,'negative_marks'=>0.75]);$insert('exam_pool_versions',['pool_id'=>$pool,'question_version_id'=>$v]);
  $schedule=$insert('exam_schedules',['examination_id'=>$e,'status'=>'scheduled','opens_at'=>now('UTC')->subMinute(),'closes_at'=>now('UTC')->addHour()]);$insert('exam_assignments',['examination_id'=>$e,'candidate_profile_id'=>$cid,'exam_schedule_id'=>$schedule]);
  $url='/t/candidate-school/candidate';$this->actingAs($candidate)->withSession(['eduvelis_credential_version'=>0]);$this->get('/workspaces')->assertRedirect($url);$this->get($url)->assertOk()->assertSee('CBT &amp; Examinations',false)->assertSee('E-learning');$this->get($url.'/cbt')->assertOk()->assertSee('Math exam');$this->get($url.'/learning')->assertOk()->assertSee('E-learning is not available yet');$this->get('/t/candidate-school/admin/cbt/exams')->assertForbidden();
  $detail=$url.'/assessments/'.$e;$oldSchedule=DB::table('exam_schedules')->where('id',$schedule)->first();DB::table('exam_schedules')->where('id',$schedule)->update(['opens_at'=>now('UTC')->subHour(),'closes_at'=>now('UTC')->subMinute()]);$this->get($detail)->assertOk()->assertSee('Examination window closed')->assertDontSee('Start examination');$this->post($detail.'/start')->assertSessionHasErrors('assessment');$this->assertDatabaseCount('exam_attempts',0);
  $this->actingAs($admin)->post('/super-admin/organisations/candidate-school/cbt/exams/'.$e.'/action',['action'=>'reschedule','schedule_id'=>$schedule,'opens_at'=>now('Africa/Lagos')->subMinutes(5)->format('Y-m-d\TH:i'),'closes_at'=>now('Africa/Lagos')->addHour()->format('Y-m-d\TH:i'),'reason'=>'Reopen unused window'])->assertSessionHasNoErrors();$this->actingAs($candidate)->get($detail)->assertOk()->assertSee('Available now')->assertSee('Start examination');
  $this->post($url.'/assessments/'.$e.'/start')->assertRedirect()->assertSessionHasNoErrors();$id=DB::table('exam_attempts')->where('membership_id',$m)->value('id');$aq=DB::table('attempt_questions')->where('exam_attempt_id',$id)->value('id');
  $deadline=DB::table('exam_attempts')->where('id',$id)->value('expires_at');$opening=DB::table('exam_schedules')->where('id',$schedule)->value('opens_at');$adminAction='/super-admin/organisations/candidate-school/cbt/exams/'.$e.'/action';$this->actingAs($admin)->post($adminAction,['action'=>'reschedule','schedule_id'=>$schedule,'opens_at'=>now('Africa/Lagos')->subHour()->format('Y-m-d\TH:i'),'closes_at'=>now('Africa/Lagos')->addHours(2)->format('Y-m-d\TH:i'),'reason'=>'Illegal opening change'])->assertSessionHasErrors('exam');$this->post($adminAction,['action'=>'reschedule','schedule_id'=>$schedule,'opens_at'=>\Carbon\CarbonImmutable::parse($opening,'UTC')->setTimezone('Africa/Lagos')->format('Y-m-d\TH:i'),'closes_at'=>now('Africa/Lagos')->addHours(2)->format('Y-m-d\TH:i'),'reason'=>'Extend for later candidates'])->assertSessionHasNoErrors();$this->assertDatabaseHas('exam_attempts',['id'=>$id,'expires_at'=>$deadline]);$this->actingAs($candidate);
  $this->post($url.'/assessments/'.$e.'/start')->assertRedirect();$this->assertDatabaseCount('exam_attempts',1);$this->assertDatabaseHas('attempt_questions',['id'=>$aq,'marks'=>3]);$this->assertSame(0.75,(float)json_decode(DB::table('attempt_questions')->where('id',$aq)->value('grading_snapshot'),true)['negative_marks']);$this->get($url.'/attempts/'.$id)->assertOk()->assertSee('2+2?')->assertDontSee('PRIVATE_EXPLANATION_SENTINEL')->assertDontSee('grading_snapshot');
  $save=$url.'/attempts/'.$id.'/save';$this->postJson($save,['question'=>$aq,'revision'=>0,'response'=>[999999999],'action'=>'save'])->assertUnprocessable();$this->postJson($save,['question'=>$aq,'revision'=>0,'response'=>[$right],'action'=>'save'])->assertOk()->assertJson(['revision'=>1]);$this->postJson($save,['question'=>$aq,'revision'=>0,'response'=>[$wrong],'action'=>'save'])->assertUnprocessable();
  $this->actingAs($other)->get($url.'/attempts/'.$id)->assertNotFound();$this->post($url.'/assessments/'.$e.'/start')->assertNotFound();
  $this->actingAs($candidate)->post($url.'/attempts/'.$id.'/submit')->assertRedirect();$this->post($url.'/attempts/'.$id.'/submit')->assertRedirect();$this->assertDatabaseCount('exam_results',1);$this->assertDatabaseHas('exam_results',['exam_attempt_id'=>$id,'score'=>3,'status'=>'graded','published_at'=>null]);
  $report='/super-admin/organisations/candidate-school/cbt/results/scheduled';$studentResult=$url.'/results/scheduled/'.$id;
  $this->get($studentResult)->assertOk()->assertSee('not made the results available')->assertDontSee('3/3')->assertDontSee('PRIVATE_EXPLANATION_SENTINEL');
  $this->get($url.'/results')->assertOk()->assertSee('not made the results available')->assertDontSee('3/3');
  $this->get('/t/candidate-school/admin/cbt/results/scheduled')->assertForbidden();
  $this->actingAs($other)->get($studentResult)->assertNotFound();
  $this->actingAs($admin)->get($report.'?exam='.$e)->assertOk()->assertSee('3/3')->assertSee('Withheld');
  $this->post($report.'/release',['ids'=>[$id],'operation'=>'release','reason'=>'Approved'])->assertRedirect()->assertSessionHasNoErrors();
  $this->actingAs($candidate)->get($studentResult)->assertOk()->assertSee('3/3')->assertSee('100%')->assertSee('1/1')->assertDontSee('PRIVATE_EXPLANATION_SENTINEL');
  $this->actingAs($admin)->post($report.'/release',['ids'=>[$id],'operation'=>'withdraw','reason'=>'Review'])->assertRedirect()->assertSessionHasNoErrors();
  $this->actingAs($candidate)->get($studentResult)->assertOk()->assertDontSee('3/3')->assertSee('not made the results available');
  $this->actingAs($admin)->post($report.'/exams/'.$e.'/policy',['immediate'=>1,'breakdown'=>1,'review'=>1,'reason'=>'Enable immediate results'])->assertRedirect()->assertSessionHasNoErrors();
  $this->actingAs($candidate)->get($studentResult)->assertOk()->assertSee('3/3')->assertDontSee('PRIVATE_EXPLANATION_SENTINEL');

  $this->actingAs($admin)->post($report.'/exams/'.$e.'/policy',['immediate'=>1,'breakdown'=>1,'review'=>1,'responses'=>1,'reason'=>'Permit own response review'])->assertRedirect()->assertSessionHasNoErrors();
  $this->actingAs($candidate)->get($studentResult)->assertOk()->assertSee('Submitted responses only')->assertSee('2+2?')->assertSee('Your answer')->assertDontSee('PRIVATE_EXPLANATION_SENTINEL')->assertDontSee('Correct / accepted answer(s)');
  $this->actingAs($other)->get($studentResult)->assertNotFound();
  $this->actingAs($candidate);
  $this->post($url.'/assessments/'.$e.'/start')->assertRedirect();$second=DB::table('exam_attempts')->where('membership_id',$m)->max('id');DB::table('exam_attempts')->where('id',$second)->update(['expires_at'=>now('UTC')->subSecond()]);$this->artisan('eduvelis:attempts:expire')->assertSuccessful();$this->assertDatabaseHas('exam_attempts',['id'=>$second,'status'=>'submitted']);$this->assertDatabaseHas('exam_results',['exam_attempt_id'=>$second,'score'=>0]);
  $this->assertNotNull(DB::table('exam_results')->where('exam_attempt_id',$second)->value('published_at'));
  $this->get($url.'/results/scheduled/'.$second)->assertOk()->assertSee('0/3')->assertSee('0/1');
  $this->actingAs($admin)->post($report.'/exams/'.$e.'/policy',['immediate'=>0,'breakdown'=>1,'review'=>0,'reason'=>'Withhold again'])->assertRedirect()->assertSessionHasNoErrors();
  $this->assertDatabaseHas('exam_results',['exam_attempt_id'=>$id,'published_at'=>null]);$this->assertDatabaseHas('exam_results',['exam_attempt_id'=>$second,'published_at'=>null]);
  $this->actingAs($candidate)->get($studentResult)->assertOk()->assertDontSee('3/3');
$this->post($url.'/assessments/'.$e.'/start')->assertSessionHasErrors('assessment');
 }
 public function test_scoring_rules():void{
  $q=['type'=>'multiple_choice'];$g=['correct'=>[10,12],'negative_marks'=>.5];$this->assertSame(20000,AttemptFinalizer::score($q,$g,[12,10],20000,true));$this->assertSame(-5000,AttemptFinalizer::score($q,$g,[10],20000,true));$this->assertSame(0,AttemptFinalizer::score($q,$g,[],20000,true));$this->assertSame(10000,AttemptFinalizer::score(['type'=>'fill_blank'],['accepted'=>['Lagos']], ' LAGOS ',10000,false));$this->assertNull(AttemptFinalizer::score(['type'=>'essay'],[],'An answer',20000,true));
 }
}
