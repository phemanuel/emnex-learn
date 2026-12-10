<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder};
final class EduvelisEnrolmentManagementTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 public function test_enrolment_management_and_excel_preview():void{
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $tenant=DB::table('tenants')->insertGetId(['name'=>'College','slug'=>'college','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);$base=['tenant_id'=>$tenant];$url='/super-admin/organisations/college/academic/enrolments';
  $p=DB::table('programmes')->insertGetId($base+['code'=>'BA','name'=>'Business Administration']);$p2=DB::table('programmes')->insertGetId($base+['code'=>'ACC','name'=>'Accounting']);$l=DB::table('academic_levels')->insertGetId($base+['code'=>'100L','name'=>'100 Level']);$l2=DB::table('academic_levels')->insertGetId($base+['code'=>'200L','name'=>'200 Level']);$s=DB::table('academic_sessions')->insertGetId($base+['name'=>'2026/2027','starts_on'=>'2026-09-01','ends_on'=>'2027-08-31','status'=>'active']);$s2=DB::table('academic_sessions')->insertGetId($base+['name'=>'2027/2028','starts_on'=>'2027-09-01','ends_on'=>'2028-08-31','status'=>'active']);$period=DB::table('academic_periods')->insertGetId($base+['academic_session_id'=>$s,'name'=>'First Semester','starts_on'=>'2026-09-01','ends_on'=>'2027-01-31']);$subject=DB::table('subjects')->insertGetId($base+['code'=>'MATH','name'=>'Mathematics']);$map=DB::table('programme_subjects')->insertGetId($base+['programme_id'=>$p,'level_id'=>$l,'academic_period_id'=>$period,'subject_id'=>$subject]);
  $ids=[];foreach([1,2] as $i){$u=User::factory()->create(['status'=>'active']);$m=DB::table('tenant_memberships')->insertGetId($base+['user_id'=>$u->id,'status'=>'active']);$c=DB::table('candidate_profiles')->insertGetId($base+['membership_id'=>$m,'candidate_number'=>'C00'.$i]);$ids[]=DB::table('candidate_academic_enrolments')->insertGetId($base+['candidate_profile_id'=>$c,'programme_id'=>$p,'level_id'=>$l,'academic_session_id'=>$s]);}
  $this->get($url)->assertOk()->assertSee('C001');$post=fn($data)=>$this->post($url.'/bulk',$data+['confirm'=>1]);
  $post(['ids'=>[$ids[1]],'action'=>'correct','programme_id'=>$p2])->assertSessionHasNoErrors();$this->assertDatabaseHas('candidate_academic_enrolments',['id'=>$ids[1],'programme_id'=>$p2]);
  $post(['ids'=>$ids,'action'=>'register_all','period_id'=>$period])->assertSessionHasErrors();$this->assertDatabaseCount('candidate_subject_registrations',0);
  $post(['ids'=>[$ids[0]],'action'=>'register','period_id'=>$period,'subject_ids'=>[$subject]])->assertSessionHasNoErrors();$post(['ids'=>[$ids[0]],'action'=>'register_all','period_id'=>$period])->assertSessionHasNoErrors();$this->assertDatabaseCount('candidate_subject_registrations',1);
  $post(['ids'=>[$ids[0]],'action'=>'correct','programme_id'=>$p2])->assertSessionHasErrors('action');
  $post(['ids'=>[$ids[0]],'action'=>'promote','level_id'=>$l2,'session_id'=>$s2])->assertSessionHasNoErrors();$this->assertDatabaseHas('candidate_academic_enrolments',['id'=>$ids[0],'status'=>'active']);$this->assertDatabaseHas('candidate_academic_enrolments',['level_id'=>$l2,'academic_session_id'=>$s2]);
  $post(['ids'=>[$ids[1]],'action'=>'transfer','programme_id'=>$p])->assertSessionHasNoErrors();$this->assertDatabaseHas('candidate_academic_enrolments',['id'=>$ids[1],'status'=>'inactive']);
  $new=DB::table('candidate_academic_enrolments')->where('candidate_profile_id',DB::table('candidate_profiles')->where('candidate_number','C002')->value('id'))->where('status','active')->value('id');$csv="Enrolment ID,Candidate Number,Action,Programme Code,Level Code,Academic Session Name,Academic Period Name,Subject Code\n$new,C002,register_all,,,,First Semester,\n";
  $this->post($url.'/preview',['file'=>UploadedFile::fake()->createWithContent('update.csv',$csv)])->assertOk()->assertSee('Confirm all updates');$this->assertDatabaseCount('candidate_subject_registrations',1);$this->assertDatabaseMissing('candidate_subject_registrations',['enrolment_id'=>$new]);
  $this->actingAs(User::factory()->create(['status'=>'active']))->get($url)->assertForbidden();
 }
}
