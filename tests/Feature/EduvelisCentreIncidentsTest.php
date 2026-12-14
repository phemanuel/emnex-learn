<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};

final class EduvelisCentreIncidentsTest extends TestCase {
    use RefreshDatabase;
    protected function beforeRefreshingDatabase():void {
        if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');
    }
    public function test_incident_reporting_hall_scope_review_and_exports_without_monitoring():void {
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
        $a=$assignments['A'];$b=$assignments['B'];$path='/t/attendance-school/admin/cbt/my-duties/'.$duties['A'].'/incidents';
        $other='/t/attendance-school/admin/cbt/my-duties/'.$duties['B'].'/incidents';$adminPath='/super-admin/organisations/attendance-school/cbt/centres/'.$schedule.'/incidents';
        $this->actingAs($staff)->get($path)->assertOk()->assertSee('Examination incidents and reports');
        $this->get($other)->assertNotFound();$this->get($path.'/print')->assertForbidden();$this->get($path.'/csv')->assertForbidden();
        $this->get('/t/attendance-school/admin/cbt/centres/'.$schedule.'/incidents')->assertForbidden();
        $data=['target'=>'candidate','candidate_number'=>'CAND-A','category'=>'technical','severity'=>'medium','description'=>'Candidate A screen issue'];
        $this->post($path,array_replace($data,['candidate_number'=>'CAND-B']))->assertSessionHasErrors('candidate_number');
        $this->post($path,array_replace($data,['target'=>'hall','hall_id'=>$hallIds['B']]))->assertNotFound();
        $this->post($path,array_replace($data,['target'=>'schedule']))->assertForbidden();$this->assertDatabaseCount('exam_centre_incidents',0);
        $this->post($path,$data)->assertRedirect()->assertSessionHasNoErrors();$this->assertDatabaseCount('exam_attempts',0);
        $this->assertDatabaseHas('exam_centre_incidents',['tenant_id'=>$tenant,'exam_assignment_id'=>$a,'exam_hall_id'=>$hallIds['A'],'status'=>'open','reported_by_user_id'=>$staff->id,'revision'=>1]);
        $incident=DB::table('exam_centre_incidents')->where('exam_assignment_id',$a)->value('id');
        $this->assertDatabaseHas('activity_logs',['tenant_id'=>$tenant,'action'=>'incident_reported','actor_membership_id'=>$member]);
        $this->post($path,array_replace($data,['target'=>'hall','hall_id'=>$hallIds['A'],'description'=>'Hall A equipment issue']))->assertSessionHasNoErrors();
        $this->post($path.'/review',['incident_id'=>$incident,'revision'=>1,'status'=>'resolved','review_note'=>'Fixed'])->assertForbidden();
        $grant('cbt.exam_centres.incident_export');
        $this->get($path.'/print')->assertOk()->assertSee('CAND-A')->assertDontSee('CAND-B')->assertSee('Attendance not included');
        $csv=$this->get($path.'/csv')->assertOk()->streamedContent();$this->assertStringContainsString('CAND-A',$csv);$this->assertStringNotContainsString('CAND-B',$csv);$this->assertStringContainsString('Not included',$csv);
        $grant('cbt.exam_centres.attendance_view');$grant('cbt.exam_centres.attendance_export');
        $this->get($path.'/print')->assertOk()->assertSee('Not recorded');
        // Existing attempt events are read directly; the incident table is not duplicated.
        foreach(['A','B'] as $name){$attempt=$insert('exam_attempts',['examination_id'=>$exam,'membership_id'=>$members[$name],'exam_schedule_id'=>$schedule,'exam_assignment_id'=>$assignments[$name],'attempt_number'=>1,'status'=>'in_progress','started_at'=>$opens,'expires_at'=>$closes,'settings_snapshot'=>'{}','total_marks'=>10]);$insert('attempt_events',['exam_attempt_id'=>$attempt,'event_type'=>'invigilator_flag','occurred_at'=>$opens,'metadata'=>json_encode(['reason'=>'Flag in hall '.$name,'actor_id'=>$staff->id])]);}
        $this->get($path)->assertOk()->assertSee('Flag in hall A')->assertDontSee('Flag in hall B');
        $this->actingAs($admin)->get($adminPath.'/print')->assertOk()->assertSee('CAND-A')->assertSee('CAND-B')->assertSee('Flag in hall B');
        $this->post($adminPath.'/review',['incident_id'=>$incident,'revision'=>1,'status'=>'resolved','review_note'=>'Equipment replaced'])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('exam_centre_incidents',['id'=>$incident,'status'=>'resolved','revision'=>2,'reviewed_by_user_id'=>$admin->id]);
        $this->assertDatabaseHas('activity_logs',['tenant_id'=>$tenant,'action'=>'incident_reviewed']);
        $this->post($adminPath.'/review',['incident_id'=>$incident,'revision'=>1,'status'=>'dismissed','review_note'=>'Stale review'])->assertSessionHasErrors('incident');
        $this->assertDatabaseHas('exam_centre_incidents',['id'=>$incident,'status'=>'resolved','revision'=>2]);
        $this->post($adminPath,array_replace($data,['target'=>'candidate','candidate_number'=>'CAND-B','description'=>'Private hall B incident']))->assertSessionHasNoErrors();
        $this->actingAs($staff)->get($path)->assertOk()->assertDontSee('Private hall B incident');
        $this->get($path.'/print')->assertOk()->assertDontSee('Private hall B incident');
        $this->assertDatabaseCount('exam_centre_incidents',3);
        DB::table('invigilator_assignments')->where('id',$duties['A'])->delete();$this->get($path)->assertNotFound();
    }
}
