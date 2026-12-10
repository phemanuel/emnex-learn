<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder};
final class EduvelisFlexibleAcademicTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 public function test_academy_with_no_sessions_levels_or_periods():void{
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $tenant=DB::table('tenants')->insertGetId(['name'=>'Academy','slug'=>'academy','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);$base=['tenant_id'=>$tenant];$url='/super-admin/organisations/academy/academic';
  $config=['structure'=>'professional','subject_label'=>'Module','programme_label'=>'Programme','level_label'=>'Level','period_label'=>'Period','components_configured'=>1];
  $this->post($url.'/configure',$config+['components'=>['academic_periods']])->assertSessionHasErrors('components');
  $this->post($url.'/configure',$config+['components'=>['programmes','curriculum']])->assertSessionHasNoErrors();
  $p=DB::table('programmes')->insertGetId($base+['code'=>'WEB','name'=>'Web Development']);$subject=DB::table('subjects')->insertGetId($base+['code'=>'PHP','name'=>'PHP Fundamentals']);
  $this->post($url.'/records/programme_subjects',['programme_id'=>$p,'subject_id'=>$subject,'status'=>'active'])->assertSessionHasNoErrors();
  $this->post($url.'/records/programme_subjects',['programme_id'=>$p,'subject_id'=>$subject,'status'=>'active'])->assertSessionHasErrors('subject_id');
  $map=DB::table('programme_subjects')->where('tenant_id',$tenant)->first();$this->assertNull($map->academic_period_id);$this->assertNull($map->academic_session_id);$this->assertNull($map->level_id);
  $ids=[];foreach([1,2] as $i){$u=User::factory()->create(['status'=>'active']);$m=DB::table('tenant_memberships')->insertGetId($base+['user_id'=>$u->id,'status'=>'active']);$ids[]=DB::table('candidate_profiles')->insertGetId($base+['membership_id'=>$m,'candidate_number'=>'A00'.$i]);}
  $csv="Candidate Number,Programme Code,Level Code,Academic Session Name,Academic Period Name,Subject Code\nA001,WEB,,,,PHP\nA002,WEB,,,,\n";
  $preview=$this->post($url.'/import/preview',['file'=>UploadedFile::fake()->createWithContent('academic.csv',$csv)]);$preview->assertOk()->assertSee('Confirm import');$token=$preview->viewData('token');$this->post($url.'/import/confirm',['token'=>$token])->assertSessionHasNoErrors();
  $this->assertDatabaseCount('candidate_academic_enrolments',2);$this->assertDatabaseCount('candidate_subject_registrations',1);
  $enrol=DB::table('candidate_academic_enrolments')->where('candidate_profile_id',$ids[1])->first();$this->assertNull($enrol->academic_session_id);$this->get($url.'/enrolments')->assertOk()->assertSee('A002');
  $this->post($url.'/enrolments/bulk',['ids'=>[$enrol->id],'action'=>'register_all','confirm'=>1])->assertSessionHasNoErrors();$this->assertDatabaseCount('candidate_subject_registrations',2);
  $this->post($url.'/configure',$config+['components'=>['programmes','curriculum','academic_sessions']])->assertSessionHasErrors('components');
  $this->assertDatabaseCount('candidate_subject_registrations',2);
 }
}
