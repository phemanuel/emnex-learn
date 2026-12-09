<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use App\Services\Authorization\{PermissionRegistry,AccessService};
use App\Models\User;
class EduvelisPermissionRegistryTest extends TestCase {
 use RefreshDatabase;
 public function test_sync_covers_catalogue_and_preserves_assignments(): void {
  $this->seed(\Database\Seeders\EmnexCatalogSeeder::class);
  $registry=app(PermissionRegistry::class);$registry->sync();
  foreach(DB::table('features')->pluck('code') as $code)$this->assertDatabaseHas('permissions',['feature_code'=>$code,'scope'=>'tenant','is_implemented'=>false]);
  $id=DB::table('permissions')->where('code','modules.view')->value('id');
  $role=DB::table('platform_roles')->insertGetId(['code'=>'test_viewer','name'=>'Test viewer']);
  DB::table('platform_role_permissions')->insert(['platform_role_id'=>$role,'permission_id'=>$id]);
  $result=$registry->sync();$this->assertSame(0,$result['created']);$this->assertSame(0,$result['updated']);
  $this->assertDatabaseHas('platform_role_permissions',['platform_role_id'=>$role,'permission_id'=>$id]);
 }
 public function test_planned_and_cross_scope_permissions_are_denied(): void {
  $this->seed(\Database\Seeders\EmnexAccessSeeder::class);app(PermissionRegistry::class)->sync();
  $u=User::factory()->create();DB::table('platform_role_assignments')->insert(['user_id'=>$u->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);
  $access=app(AccessService::class);$this->assertTrue($access->platform($u,'modules.view'));$this->assertTrue($access->platform($u,'clients.create'));$this->assertFalse($access->platform($u,'payments.refund'));$this->assertFalse($access->platform($u,'cbt.question_bank.view'));
  $this->actingAs($u)->get('/super-admin/roles/create')->assertOk();$this->get('/super-admin/permissions?scope=tenant')->assertOk();
  $this->post('/super-admin/roles',['name'=>'Invalid','code'=>'invalid','is_active'=>1,'permissions'=>[DB::table('permissions')->where('code','cbt.question_bank.view')->value('id')]])->assertSessionHasErrors('permissions.0');
 }
}
