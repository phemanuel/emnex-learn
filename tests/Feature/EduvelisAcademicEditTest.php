<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder};
final class EduvelisAcademicEditTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 public function test_academic_edits_preserve_identity_and_reject_cross_tenant_updates():void{
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);
  $admin=User::factory()->create(['status'=>'active']);DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);$this->actingAs($admin);
  $tenant=DB::table('tenants')->insertGetId(['name'=>'College','slug'=>'college','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);$other=DB::table('tenants')->insertGetId(['name'=>'Other','slug'=>'other','status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);$url='/super-admin/organisations/college/academic';
  $this->post($url.'/configure',['structure'=>'tertiary','subject_label'=>'Course','programme_label'=>'Programme','level_label'=>'Level','period_label'=>'Semester'])->assertRedirect()->assertSessionHasNoErrors();
  foreach(['BA'=>'Business Administration','ACC'=>'Accounting'] as $code=>$name)$this->post($url.'/records/programmes',['code'=>$code,'name'=>$name,'status'=>'active'])->assertRedirect()->assertSessionHasNoErrors();
  $this->post($url.'/records/subjects',['code'=>'GST101','name'=>'Use of English'])->assertRedirect()->assertSessionHasNoErrors();
  $this->post($url.'/records/academic_levels',['code'=>'100L','name'=>'100 Level','status'=>'active'])->assertRedirect()->assertSessionHasNoErrors();
  $this->post($url.'/records/academic_sessions',['name'=>'2026/2027','starts_on'=>'2026-09-01','ends_on'=>'2027-08-31','status'=>'active'])->assertRedirect()->assertSessionHasNoErrors();
  $session=DB::table('academic_sessions')->where('tenant_id',$tenant)->value('id');$this->post($url.'/records/academic_periods',['academic_session_id'=>$session,'name'=>'First Semester','starts_on'=>'2026-09-01','ends_on'=>'2027-01-31'])->assertRedirect()->assertSessionHasNoErrors();
  $subject=DB::table('subjects')->where('tenant_id',$tenant)->value('id');$level=DB::table('academic_levels')->where('tenant_id',$tenant)->value('id');$period=DB::table('academic_periods')->where('tenant_id',$tenant)->value('id');
  foreach(DB::table('programmes')->where('tenant_id',$tenant)->pluck('id') as $programme)$this->post($url.'/records/programme_subjects',['programme_id'=>$programme,'subject_id'=>$subject,'level_id'=>$level,'academic_period_id'=>$period,'status'=>'active'])->assertRedirect()->assertSessionHasNoErrors();
  $ba=DB::table('programmes')->where('tenant_id',$tenant)->where('code','BA')->value('id');
  $this->get($url.'?kind=programmes&edit='.$ba)->assertOk()->assertSee('Save changes');
  $this->put($url.'/records/programmes/'.$ba,['code'=>'BADMIN','name'=>'Business Administration (revised)','status'=>'active'])->assertRedirect()->assertSessionHasNoErrors();
  $this->assertDatabaseHas('programmes',['id'=>$ba,'code'=>'BADMIN','name'=>'Business Administration (revised)']);
  $this->assertDatabaseHas('programme_subjects',['programme_id'=>$ba,'subject_id'=>$subject]);
  $this->put($url.'/records/programmes/'.$ba,['code'=>'ACC','name'=>'Duplicate','status'=>'active'])->assertSessionHasErrors('name');
  $foreignProgramme=DB::table('programmes')->insertGetId(['tenant_id'=>$other,'code'=>'OTHER','name'=>'Other','status'=>'active']);
  $this->put($url.'/records/programmes/'.$foreignProgramme,['code'=>'NO','name'=>'No','status'=>'active'])->assertNotFound();
  $this->put($url.'/records/academic_sessions/'.$session,['name'=>'2026/2027','starts_on'=>'2026-10-01','ends_on'=>'2027-08-31','status'=>'active'])->assertSessionHasErrors('starts_on');
  $this->get($url.'?kind=programmes')->assertOk()->assertSee('Help &amp; User Guide',false);
  $this->assertDatabaseCount('subjects',1);$this->assertDatabaseCount('programme_subjects',2);
  $foreign=DB::table('subjects')->insertGetId(['tenant_id'=>$other,'code'=>'FOREIGN','name'=>'Foreign','status'=>'active']);$this->post($url.'/records/programme_subjects',['programme_id'=>$programme,'subject_id'=>$foreign,'level_id'=>$level,'academic_period_id'=>$period,'status'=>'active'])->assertNotFound();
  $this->get($url.'?kind=programme_subjects')->assertOk()->assertSee('Use of English');
  $this->actingAs(User::factory()->create(['status'=>'active']))->get($url)->assertForbidden();
 }
}
