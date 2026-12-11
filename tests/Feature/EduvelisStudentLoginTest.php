<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use App\Services\Authorization\StudentLoginIdentity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB,Hash};
final class EduvelisStudentLoginTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void{if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');}
 private function student(string $slug,string $password,?string $email=null):array {
  $t=DB::table('tenants')->insertGetId(['name'=>$slug,'slug'=>$slug,'status'=>'active']);
  $u=User::factory()->create(['email'=>$email,'password'=>Hash::make($password),'status'=>'active','must_change_password'=>false]);
  $m=DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$t,'user_id'=>$u->id,'status'=>'active']);
  $c=DB::table('candidate_profiles')->insertGetId(['tenant_id'=>$t,'membership_id'=>$m,'candidate_number'=>'ST001','status'=>'active']);
  app(StudentLoginIdentity::class)->allocate((int)$u->id,'ST001');
  return [$u->refresh(),$c,$m,$t];
 }
 public function test_duplicate_school_numbers_receive_distinct_global_login_ids():void{
  [$a]=$this->student('school-a','StudentPasswordA!');[$b]=$this->student('school-b','StudentPasswordB!');
  $this->assertSame('ST001',$a->student_login_id);$this->assertNotSame($a->student_login_id,$b->student_login_id);
  $this->assertNull($a->email);$this->assertNull($b->email);
  $this->post('/login/student',['identifier'=>$b->student_login_id,'password'=>'StudentPasswordA!'])->assertSessionHasErrors('identifier');$this->assertGuest();
  $this->post('/login/student',['identifier'=>strtolower($b->student_login_id),'password'=>'StudentPasswordB!'])->assertRedirect(route('workspace.index'));$this->assertAuthenticatedAs($b);
 }
 public function test_disabled_profiles_and_memberships_cannot_resolve():void{
  [$a,$c,$m,$t]=$this->student('school-a','StudentPasswordA!');$resolver=app(StudentLoginIdentity::class);
  $this->assertSame($a->id,$resolver->resolve('ST001'));$this->assertNull($resolver->resolve('unknown'));
  DB::table('candidate_profiles')->where('id',$c)->update(['status'=>'inactive']);$this->assertNull($resolver->resolve('ST001'));
  DB::table('candidate_profiles')->where('id',$c)->update(['status'=>'active']);DB::table('tenant_memberships')->where('id',$m)->update(['status'=>'inactive']);$this->assertNull($resolver->resolve('ST001'));
  DB::table('tenant_memberships')->where('id',$m)->update(['status'=>'active']);DB::table('tenants')->where('id',$t)->update(['status'=>'inactive']);$this->assertNull($resolver->resolve('ST001'));
 }
 public function test_login_id_remains_stable_after_number_change():void{
  [$a,$c]=$this->student('school-a','StudentPasswordA!');DB::table('candidate_profiles')->where('id',$c)->update(['candidate_number'=>'NEW001']);
  $this->assertSame('ST001',app(StudentLoginIdentity::class)->allocate($a->id,'NEW001'));
 }
 public function test_existing_email_login_and_temporary_password_requirement():void{
  [$a]=$this->student('school-a','StudentPasswordA!','student-a@example.test');$a->forceFill(['must_change_password'=>true])->save();
  $this->post('/login',['email'=>'student-a@example.test','password'=>'StudentPasswordA!'])->assertRedirect(route('password.change'));$this->assertAuthenticatedAs($a);
 }
 public function test_login_choice_and_dedicated_screens():void{
  $this->get('/login')->assertOk()->assertSee('Student sign in')->assertSee('Administrator sign in');
  $this->get('/login/student')->assertOk()->assertSee('Email address or student login ID')->assertDontSee('name="institution"',false)->assertDontSee('name="login_method"',false);
  $this->get('/login/admin')->assertOk()->assertSee('Administrator email address')->assertDontSee('name="institution"',false);
  $this->get('/login?institution=school-a')->assertRedirect(route('login.student'));
 }
 public function test_student_form_infers_login_id_without_institution():void{
  [$a]=$this->student('school-a','StudentPasswordA!');
  $this->post('/login/student',['identifier'=>'ST001','password'=>'StudentPasswordA!'])->assertRedirect(route('workspace.index'));$this->assertAuthenticatedAs($a);
 }
 public function test_student_form_infers_email_without_institution():void{
  [$a]=$this->student('school-a','StudentPasswordA!','student@example.test');
  $this->post('/login/student',['identifier'=>'student@example.test','password'=>'StudentPasswordA!'])->assertRedirect(route('workspace.index'));$this->assertAuthenticatedAs($a);
 }
 public function test_admin_form_rejects_student_number():void{
  [$a]=$this->student('school-a','StudentPasswordA!');
  $this->post('/login/admin',['identifier'=>'ST001','institution'=>'school-a','password'=>'StudentPasswordA!'])->assertSessionHasErrors('identifier');$this->assertGuest();
 }
 public function test_admin_email_form_retains_shared_authentication():void{
  $a=User::factory()->create(['email'=>'admin@example.test','password'=>Hash::make('AdminPasswordA!'),'status'=>'active','must_change_password'=>false]);
  $this->post('/login/admin',['identifier'=>'admin@example.test','password'=>'AdminPasswordA!'])->assertRedirect(route('workspace.index'));$this->assertAuthenticatedAs($a);
 }
}
