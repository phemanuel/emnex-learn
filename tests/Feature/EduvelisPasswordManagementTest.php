<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB,Hash};
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder};
final class EduvelisPasswordManagementTest extends TestCase {
 use RefreshDatabase;
 protected function beforeRefreshingDatabase():void {
  if(!app()->environment('testing')||config('database.default')!=='mysql'||DB::connection()->getDatabaseName()!=='eduvelis_testing')throw new \RuntimeException('Use disposable eduvelis_testing only.');
 }
 private function admin():User {
  $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);
  $u=User::factory()->create(['status'=>'active','password'=>Hash::make('AdminPassword123!')]);
  DB::table('platform_role_assignments')->insert(['user_id'=>$u->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);return $u;
 }
 public function test_generated_reset_requires_confirmation_and_forces_change():void {
  $admin=$this->admin();$target=User::factory()->create(['status'=>'active','password'=>Hash::make('OldPassword123!')]);
  $path='/super-admin/users/'.$target->id.'/reset-password';$this->actingAs($admin);
  $this->post($path,['current_password'=>'wrong','confirm'=>1])->assertSessionHasErrors('current_password');
  $this->assertTrue(Hash::check('OldPassword123!',$target->fresh()->password));
  $response=$this->post($path,['current_password'=>'AdminPassword123!','confirm'=>1])->assertOk()->assertViewIs('auth.temporary-password');
  $temporary=$response->viewData('temporary');$fresh=$target->fresh();$this->assertSame(20,strlen($temporary));$this->assertTrue(Hash::check($temporary,$fresh->password));$this->assertTrue((bool)$fresh->must_change_password);$this->assertSame(1,(int)$fresh->credential_version);
  $log=DB::table('platform_activity_logs')->where('action','administrative_password_reset')->latest('id')->first();$this->assertNotNull($log);$this->assertStringNotContainsString($temporary,json_encode($log));
  $this->post('/logout')->assertRedirect();$this->post('/login',['email'=>$target->email,'password'=>'OldPassword123!'])->assertSessionHasErrors('email');
  $this->post('/login',['email'=>$target->email,'password'=>$temporary])->assertRedirect(route('password.change'));
  $this->get('/workspaces')->assertRedirect(route('password.change'));
  $this->post('/account/change-password',['current_password'=>$temporary,'password'=>'Replacement123!','password_confirmation'=>'Replacement123!'])->assertRedirect(route('workspace.index'));
  $this->assertFalse((bool)$target->fresh()->must_change_password);$this->assertTrue(Hash::check('Replacement123!',$target->fresh()->password));
 }
 public function test_old_session_and_unprivileged_reset_denied():void {
  $admin=$this->admin();$target=User::factory()->create(['status'=>'active']);$this->actingAs($target);
  $this->post('/super-admin/users/'.$admin->id.'/reset-password',['current_password'=>'password','confirm'=>1])->assertForbidden();
  $target->forceFill(['credential_version'=>1,'must_change_password'=>true])->save();
  $this->withSession(['eduvelis_credential_version'=>0])->get('/workspaces')->assertRedirect(route('login'));
 }
}
