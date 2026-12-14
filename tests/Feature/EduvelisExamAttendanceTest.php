<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};

final class EduvelisExamAttendanceTest extends TestCase {
    use RefreshDatabase;
    protected function beforeRefreshingDatabase():void {
        if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');
    }
    public function test_hall_scope_attendance_audit_and_permissions_without_monitoring():void {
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
        foreach(['admin.dashboard','cbt.exam_centres.duty_view','cbt.exam_centres.attendance_view','cbt.exam_centres.attendance_record','cbt.exam_centres.attendance_export'] as $permission)$grant($permission);
        $exam=$insert('examinations',['title'=>'Attendance test','code'=>'ATTEND','mode'=>'scheduled','status'=>'published','duration_seconds'=>1800]);
        $opens=now('UTC')->subMinutes(5)->format('Y-m-d H:i:s');$closes=now('UTC')->addHour()->format('Y-m-d H:i:s');
        $schedule=$insert('exam_schedules',['examination_id'=>$exam,'opens_at'=>$opens,'closes_at'=>$closes]);
        $centre=$insert('exam_centres',['name'=>'Centre','code'=>'CENTRE']);$assignments=[];$duties=[];
        foreach(['A','B'] as $name){
            $hall=$insert('exam_halls',['exam_centre_id'=>$centre,'name'=>'Hall '.$name,'capacity'=>10]);$batch=$insert('exam_batches',['exam_schedule_id'=>$schedule,'exam_hall_id'=>$hall,'name'=>'Batch '.$name,'starts_at'=>$opens,'ends_at'=>$closes,'capacity'=>10,'is_logistical'=>true]);
            $candidate=User::factory()->create(['status'=>'active','name'=>'Candidate '.$name]);$candidateMember=$insert('tenant_memberships',['user_id'=>$candidate->id,'status'=>'active']);$profile=$insert('candidate_profiles',['membership_id'=>$candidateMember,'candidate_number'=>'CAND-'.$name,'status'=>'active']);$assignments[$name]=$insert('exam_assignments',['examination_id'=>$exam,'exam_schedule_id'=>$schedule,'exam_batch_id'=>$batch,'candidate_profile_id'=>$profile]);
            $invigilator=$name==='A'?$member:$insert('tenant_memberships',['user_id'=>User::factory()->create(['status'=>'active'])->id,'status'=>'active']);$duties[$name]=$insert('invigilator_assignments',['exam_schedule_id'=>$schedule,'exam_hall_id'=>$hall,'membership_id'=>$invigilator]);
        }
        $a=$assignments['A'];$b=$assignments['B'];$path='/t/attendance-school/admin/cbt/my-duties/'.$duties['A'].'/attendance';
        $other='/t/attendance-school/admin/cbt/my-duties/'.$duties['B'].'/attendance';$adminPath='/super-admin/organisations/attendance-school/cbt/centres/'.$schedule.'/attendance';
        $this->actingAs($staff)->get($path)->assertOk()->assertSee('CAND-A')->assertDontSee('CAND-B');$this->get($other)->assertNotFound();$this->get($path.'/print')->assertOk()->assertSee('CAND-A')->assertDontSee('CAND-B');
        $this->get('/t/attendance-school/admin/cbt/centres/'.$schedule.'/attendance')->assertForbidden();
        $this->post($path,['assignments'=>[$a,$b],'versions'=>[$a=>0,$b=>0],'status'=>'present','reason'=>'Physical check'])->assertNotFound();$this->assertDatabaseCount('exam_attendance',0);
        $data=['assignments'=>[$a],'versions'=>[$a=>0],'status'=>'present','reason'=>'Physical check'];$this->post($path,$data)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('exam_attendance',['exam_assignment_id'=>$a,'status'=>'present','revision'=>1,'recorded_by_user_id'=>$staff->id]);$this->assertDatabaseCount('exam_attempts',0);$this->assertDatabaseHas('activity_logs',['tenant_id'=>$tenant,'action'=>'attendance_changed','actor_membership_id'=>$member]);
        $this->post($path,$data)->assertSessionHasErrors('attendance');$this->post($path,['assignments'=>[$a],'versions'=>[$a=>1],'status'=>'absent','reason'=>'Correction'])->assertSessionHasErrors('attendance');
        $grant('cbt.exam_centres.attendance_correct');$this->post($path,['assignments'=>[$a],'versions'=>[$a=>1],'status'=>'absent','reason'=>'Correction'])->assertSessionHasNoErrors();$this->assertDatabaseHas('exam_attendance',['exam_assignment_id'=>$a,'status'=>'absent','revision'=>2,'checked_in_at'=>null]);
        $csv=$this->get($path.'/csv')->assertOk()->streamedContent();$this->assertStringContainsString('CAND-A',$csv);$this->assertStringNotContainsString('CAND-B',$csv);
        $this->actingAs($admin)->get($adminPath)->assertOk()->assertSee('CAND-A')->assertSee('CAND-B');
        DB::table('invigilator_assignments')->where('id',$duties['A'])->delete();$this->actingAs($staff)->get($path)->assertNotFound();
    }
}
