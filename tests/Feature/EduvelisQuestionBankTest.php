<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
final class EduvelisQuestionBankTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 private function setupBank():array{
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $features=DB::table('features')->whereIn('code',['cbt.core','cbt.question_bank','cbt.question_import'])->pluck('id','code');foreach($features as $id)DB::table('feature_prices')->insert(['feature_id'=>$id,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>0,'effective_at'=>now()->subMinute()]);
  $selection=['cycle'=>'monthly','features'=>[$features['cbt.question_bank'],$features['cbt.question_import']]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');
  $this->post('/super-admin/clients',$selection+['name'=>'Question School','slug'=>'question-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'question-owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
  $tenant=DB::table('tenants')->where('slug','question-school')->first();$owner=User::where('email','question-owner@example.test')->firstOrFail();$p='/super-admin/organisations/question-school/cbt/questions';
  $this->post($p.'/taxonomy/subjects',['name'=>'Mathematics','code'=>'MATH','status'=>'active'])->assertRedirect()->assertSessionHasNoErrors();$subject=DB::table('subjects')->where('tenant_id',$tenant->id)->value('id');
  $this->post($p.'/taxonomy/banks',['name'=>'General Mathematics','subject_id'=>$subject,'status'=>'active'])->assertRedirect()->assertSessionHasNoErrors();$bank=DB::table('question_banks')->where('tenant_id',$tenant->id)->value('id');
  return [$admin,$owner,$tenant,$p,$bank,$features];
 }
 private function question(int $bank):array{return ['bank_id'=>$bank,'type'=>'single_choice','body'=>'What is 2 + 3?','difficulty'=>'easy','marks'=>'1','negative_marks'=>'0','options'=>['4','5'],'correct'=>[2],'status'=>'active'];}
 public function test_versions_shared_views_and_cross_tenant_guards():void{
  [$admin,$owner,$tenant,$p,$bank]=$this->setupBank();$d=$this->question($bank);$this->post($p,$d)->assertRedirect($p)->assertSessionHasNoErrors();$q=DB::table('questions')->where('tenant_id',$tenant->id)->first();$this->put($p.'/'.$q->id,array_replace($d,['body'=>'What is 2 + 4?','options'=>['5','6'],'version'=>1]))->assertRedirect($p)->assertSessionHasNoErrors();$this->assertDatabaseHas('question_versions',['question_id'=>$q->id,'version'=>1,'body'=>'What is 2 + 3?']);$this->assertDatabaseHas('question_versions',['question_id'=>$q->id,'version'=>2,'body'=>'What is 2 + 4?']);
  $this->put($p.'/'.$q->id,$d+['version'=>1])->assertSessionHasErrors('version');$this->get($p.'/'.$q->id.'?version=1')->assertOk()->assertSee('What is 2 + 3?');
  $other=DB::table('tenants')->insertGetId(['name'=>'Other','slug'=>'other','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);$foreign=DB::table('question_banks')->insertGetId(['tenant_id'=>$other,'name'=>'Foreign','status'=>'active']);$this->post($p,array_replace($d,['bank_id'=>$foreign]))->assertSessionHasErrors('bank_id');
  $this->actingAs($owner)->get('/t/question-school/admin/cbt/questions/directory/banks/'.$bank)->assertOk()->assertSee('What is 2 + 4?');$this->get($p)->assertForbidden();
 }
 public function test_import_preview_capacity_replay_and_audit():void{
  [$admin,$owner,$tenant,$p,$bank,$features]=$this->setupBank();$headers=implode(',',\App\Services\Cbt\QuestionImportReader::HEADERS);$csv=$headers."\nMATH,General Mathematics,,single_choice,What is 3 + 3?,easy,1,0,5|6,2,,,draft\nMATH,General Mathematics,,single_choice,Invalid question,easy,1,0,1|2,3,,,draft\n";
  $this->post($p.'/import/preview',['file'=>UploadedFile::fake()->createWithContent('questions.csv',$csv)])->assertRedirect($p.'/import')->assertSessionHasNoErrors();$batch=session('eduvelis_question_import_'.$tenant->id.'_'.$admin->id.'_platform');$this->assertCount(2,$batch['rows']);$this->assertEmpty($batch['rows'][0]['errors']);$this->assertNotEmpty($batch['rows'][1]['errors']);
  DB::table('subscription_items')->where('tenant_id',$tenant->id)->where('feature_id',$features['cbt.question_bank'])->update(['limits'=>json_encode(['limit'=>0])]);$this->post($p.'/import/confirm',['token'=>$batch['token']])->assertSessionHasErrors('capacity');$this->assertDatabaseCount('questions',0);
  DB::table('subscription_items')->where('tenant_id',$tenant->id)->where('feature_id',$features['cbt.question_bank'])->update(['limits'=>json_encode(['limit'=>10])]);$this->post($p.'/import/confirm',['token'=>$batch['token']])->assertRedirect($p.'/import')->assertSessionHasNoErrors();$this->assertDatabaseCount('questions',1);$this->assertDatabaseCount('question_import_receipts',1);$this->post($p.'/import/confirm',['token'=>$batch['token']])->assertSessionHasErrors('file');$this->assertDatabaseCount('questions',1);
  $log=DB::table('activity_logs')->where('tenant_id',$tenant->id)->where('module','cbt.question_bank')->where('action','imported')->first();$this->assertNotNull($log);$this->assertDatabaseHas('platform_activity_logs',['request_id'=>$log->request_id,'actor_user_id'=>$admin->id]);
 }
 public function test_grouped_repository_lock_and_safe_purge():void{
  [$admin,$owner,$tenant,$p,$bank]=$this->setupBank();$d=$this->question($bank);$this->post($p,$d)->assertSessionHasNoErrors();$id=DB::table('questions')->where('tenant_id',$tenant->id)->value('id');
  $this->get($p.'?kind=banks')->assertOk()->assertSee('General Mathematics')->assertDontSee('What is 2 + 3?');$this->get($p.'/directory/banks/'.$bank)->assertOk()->assertSee('What is 2 + 3?');
  $this->post($p.'/manage/banks/'.$bank,['action'=>'lock'])->assertSessionHasNoErrors();$this->post($p,$d)->assertSessionHasErrors('repository');$this->put($p.'/'.$id,$d+['version'=>1])->assertSessionHasErrors('repository');
  $this->post($p.'/manage/banks/'.$bank,['action'=>'disable'])->assertSessionHasNoErrors();$this->assertDatabaseHas('question_banks',['id'=>$bank,'is_locked'=>true,'is_enabled'=>false]);
  $this->post($p.'/manage/banks/'.$bank,['action'=>'purge','confirm'=>'DELETE'])->assertSessionHasNoErrors();$this->assertDatabaseHas('questions',['id'=>$id]);
  $this->post($p.'/manage/banks/'.$bank,['action'=>'unlock'])->assertSessionHasNoErrors();$this->post($p.'/manage/banks/'.$bank,['action'=>'purge','confirm'=>'DELETE','selected_only'=>1])->assertSessionHasErrors('ids');
  $this->post($p.'/manage/questions/'.$id,['action'=>'purge','confirm'=>'DELETE'])->assertSessionHasNoErrors();$this->assertDatabaseMissing('questions',['id'=>$id]);$this->assertDatabaseMissing('question_versions',['question_id'=>$id]);
 }
 public function test_exam_reference_prevents_deletion_of_all_versions():void{
  [$admin,$owner,$tenant,$p,$bank]=$this->setupBank();$this->post($p,$this->question($bank))->assertSessionHasNoErrors();$id=DB::table('questions')->where('tenant_id',$tenant->id)->value('id');$version=DB::table('question_versions')->where('question_id',$id)->value('id');
  $exam=DB::table('examinations')->insertGetId(['tenant_id'=>$tenant->id,'title'=>'Test exam','duration_seconds'=>600]);$section=DB::table('exam_sections')->insertGetId(['tenant_id'=>$tenant->id,'examination_id'=>$exam,'title'=>'Section A','position'=>1]);DB::table('exam_questions')->insert(['tenant_id'=>$tenant->id,'exam_section_id'=>$section,'question_version_id'=>$version,'position'=>1,'marks'=>1]);
  $this->post($p.'/manage/questions/'.$id,['action'=>'purge','confirm'=>'DELETE'])->assertSessionHasNoErrors();$this->assertDatabaseHas('questions',['id'=>$id]);$this->assertDatabaseHas('question_versions',['id'=>$version]);
 }
}
