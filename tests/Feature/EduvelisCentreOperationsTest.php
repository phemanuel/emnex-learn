<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};

final class EduvelisCentreOperationsTest extends TestCase {
    use RefreshDatabase;
    protected function beforeRefreshingDatabase():void {
        if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');
    }
    public function test_dashboard_scope_permissions_and_latest_attempts_without_monitoring():void {
        $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);$this->seed(EmnexCatalogSeeder::class);
        $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
        $features=DB::table('features')->whereIn('code',['cbt.core','cbt.candidates','cbt.question_bank','cbt.scheduled_exams','cbt.exam_centres'])->pluck('id','code');
        foreach($features as $fid)DB::table('feature_prices')->insert(['feature_id'=>$fid,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>0,'effective_at'=>now()->subMinute()]);
        $selection=['cycle'=>'monthly','features'=>[$features['cbt.exam_centres']]];$token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');
        $this->post('/super-admin/clients',$selection+['name'=>'Attendance School','slug'=>'attendance-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner','admin_email'=>'attendance-owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
        $tenant=DB::table('tenants')->where('slug','attendance-school')->value('id');
        $insert=fn($table,$data)=>DB::table($table)->insertGetId(['tenant_id'=>$tenant]+$data);
        $staff=User::factory()->create(['status'=>'active','name'=>'Invigilator A']);$member=$insert('tenant_memberships',['user_id'=>$staff->id,'status'=>'active']);
        $role=$insert('roles',['code'=>'attendance_staff','name'=>'Attendance staff']);$insert('role_assignments',['membership_id'=>$member,'role_id'=>$role]);
        $grant=function(string $permission)use($tenant,$role){DB::table('role_permissions')->insert(['tenant_id'=>$tenant,'role_id'=>$role,'permission_id'=>DB::table('permissions')->where('code',$permission)->value('id')]);};
        foreach(['admin.dashboard','cbt.exam_centres.duty_view','cbt.exam_centres.incident_view','cbt.exam_centres.incident_record'] as $permission)$grant($permission);
        $exam=$insert('examinations',['title'=>'Attendance test','code'=>'ATTEND','mode'=>'scheduled','status'=>'published','duration_seconds'=>1800]);
        $opens=now('UTC')->subMinutes(5)->format('Y-m-d H:i:s');$closes=now('UTC')->addHour()->format('Y-m-d H:i:s');
        $schedule=$insert('exam_schedules',['examination_id'=>$exam,'opens_at'=>$opens,'closes_at'=>$closes]);
        $centre=$insert('exam_centres',['name'=>'Centre','code'=>'CENTRE']);$assignments=[];$duties=[];$hallIds=[];$members=[];
        foreach(['A','B'] as $name){
            $hall=$insert('exam_halls',['exam_centre_id'=>$centre,'name'=>'Hall '.$name,'capacity'=>10]);$hallIds[$name]=$hall;$batch=$insert('exam_batches',['exam_schedule_id'=>$schedule,'exam_hall_id'=>$hall,'name'=>'Batch '.$name,'starts_at'=>$opens,'ends_at'=>$closes,'capacity'=>10,'is_logistical'=>true]);
            $candidate=User::factory()->create(['status'=>'active','name'=>'Candidate '.$name]);$candidateMember=$insert('tenant_memberships',['user_id'=>$candidate->id,'status'=>'active']);$members[$name]=$candidateMember;$profile=$insert('candidate_profiles',['membership_id'=>$candidateMember,'candidate_number'=>'CAND-'.$name,'status'=>'active']);$assignments[$name]=$insert('exam_assignments',['examination_id'=>$exam,'exam_schedule_id'=>$schedule,'exam_batch_id'=>$batch,'candidate_profile_id'=>$profile]);
            $invigilator=$name==='A'?$member:$insert('tenant_memberships',['user_id'=>User::factory()->create(['status'=>'active'])->id,'status'=>'active']);$duties[$name]=$insert('invigilator_assignments',['exam_schedule_id'=>$schedule,'exam_hall_id'=>$hall,'membership_id'=>$invigilator]);
        }
        $path='/t/attendance-school/admin/cbt/centres/operations';
        $adminPath='/super-admin/organisations/attendance-school/cbt/centres/operations';
        $this->actingAs($staff)->get($path)->assertForbidden();
        $grant('cbt.exam_centres.view');
        $this->get($path.'?schedule='.$schedule)->assertOk()->assertSee('Candidate allocation and venue capacity')->assertSee('Attendance statistics require attendance management access')->assertSee('Incident statistics require incident management access')->assertDontSee('Live Monitoring (whole exam)');
        $this->get($path.'?schedule=999999')->assertNotFound();
        $grant('cbt.exam_centres.attendance_manage');$grant('cbt.exam_centres.incident_manage');
        $first=$insert('exam_attempts',['examination_id'=>$exam,'membership_id'=>$members['A'],'exam_schedule_id'=>$schedule,'exam_assignment_id'=>$assignments['A'],'attempt_number'=>1,'status'=>'submitted','started_at'=>$opens,'expires_at'=>$closes,'settings_snapshot'=>'{}','total_marks'=>10]);
        $insert('exam_attempts',['examination_id'=>$exam,'membership_id'=>$members['A'],'exam_schedule_id'=>$schedule,'exam_assignment_id'=>$assignments['A'],'attempt_number'=>2,'status'=>'in_progress','started_at'=>$opens,'expires_at'=>$closes,'settings_snapshot'=>'{}','total_marks'=>10]);
        $insert('exam_attendance',['exam_assignment_id'=>$assignments['A'],'exam_schedule_id'=>$schedule,'recorded_by_user_id'=>$staff->id,'status'=>'present','checked_in_at'=>$opens,'recorded_at'=>$opens]);
        $insert('exam_centre_incidents',['exam_schedule_id'=>$schedule,'exam_hall_id'=>$hallIds['A'],'category'=>'technical','severity'=>'critical','description'=>'Test issue','status'=>'open','reported_at'=>$opens,'reported_by_user_id'=>$staff->id]);
        // Same-tenant inconsistent references must not inflate the selected roster or overwrite its latest status.
        $wrongExam=$insert('examinations',['title'=>'Other examination','code'=>'WRONG','mode'=>'scheduled','status'=>'published','duration_seconds'=>1800]);
        $wrongSchedule=$insert('exam_schedules',['examination_id'=>$exam,'opens_at'=>$opens,'closes_at'=>$closes]);
        $profileB=DB::table('candidate_profiles')->where('tenant_id',$tenant)->where('membership_id',$members['B'])->value('id');
        $insert('exam_assignments',['examination_id'=>$wrongExam,'exam_schedule_id'=>$schedule,'candidate_profile_id'=>$profileB]);
        $insert('exam_attempts',['examination_id'=>$exam,'membership_id'=>$members['A'],'exam_schedule_id'=>$wrongSchedule,'exam_assignment_id'=>$assignments['A'],'attempt_number'=>3,'status'=>'submitted','started_at'=>$opens,'expires_at'=>$closes,'settings_snapshot'=>'{}','total_marks'=>10]);
        $response=$this->get($path.'?schedule='.$schedule)->assertOk()->assertViewHas('attempts',['Not started'=>1,'In progress'=>1,'Submitted'=>0,'Other'=>0])->assertViewHas('attendanceStats',['assigned'=>2,'present'=>1,'absent'=>0,'pending'=>1])->assertViewHas('incidentStats',fn($v)=>$v['Critical unresolved']===1)->assertViewHas('metrics',fn($m)=>$m['assigned']===2&&$m['allocated']===2&&$m['uncovered']===1);
        $this->actingAs($admin)->get($adminPath.'?schedule='.$schedule)->assertOk()->assertSee('Examination centre operational dashboard');
        $this->get('/super-admin/organisations/attendance-school/cbt/centres?schedule='.$schedule.'&tab=allocations&filter=all')->assertOk()->assertViewHas('roster',fn($r)=>$r->total()===2&&$r->getCollection()->firstWhere('id',$assignments['A'])->attempt_status==='in_progress');
        DB::table('exam_schedules')->where('id',$schedule)->update(['closes_at'=>now('UTC')->subSecond()->format('Y-m-d H:i:s')]);
        $this->get($adminPath.'?schedule='.$schedule.'&filter=all')->assertOk()->assertSee('Post-examination summary');
        // A foreign tenant's schedule must not be visible, even by guessing its ID.
        $token=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');
        $this->post('/super-admin/clients',$selection+['name'=>'Other School','slug'=>'other-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'other@example.test','admin_name'=>'Other Owner','admin_email'=>'other-owner@example.test','quote_token'=>$token,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
        $otherTenant=DB::table('tenants')->where('slug','other-school')->value('id');
        $otherExam=DB::table('examinations')->insertGetId(['tenant_id'=>$otherTenant,'title'=>'Other test','code'=>'OTHER','mode'=>'scheduled','status'=>'published','duration_seconds'=>1800]);
        $otherSchedule=DB::table('exam_schedules')->insertGetId(['tenant_id'=>$otherTenant,'examination_id'=>$otherExam,'opens_at'=>$opens,'closes_at'=>$closes]);
        $this->get($adminPath.'?schedule='.$otherSchedule)->assertNotFound();
        $this->actingAs($staff)->get($path.'?schedule='.$otherSchedule)->assertNotFound();
    }
}
