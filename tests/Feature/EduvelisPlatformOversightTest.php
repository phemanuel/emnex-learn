<?php
namespace Tests\Feature;

use App\Models\User;
use App\Services\Platform\PlatformSettings;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class EduvelisPlatformOversightTest extends TestCase
{
    use RefreshDatabase;
    protected function beforeRefreshingDatabase():void
    {
        if (!app()->environment('testing') || config('database.default')!=='mysql' || DB::connection()->getDatabaseName()!=='eduvelis_testing') throw new \RuntimeException('Use disposable eduvelis_testing only.');
    }
    private function staff(array $permissions=[], bool $super=false):User
    {
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(EduvelisCatalogSeeder::class);
        $this->seed(EduvelisPermissionSeeder::class);
        $user=User::factory()->create(['status'=>'active']);
        $role=$super?DB::table('platform_roles')->where('code','super_admin')->value('id'):DB::table('platform_roles')->insertGetId(['code'=>'oversight_test_'.\Illuminate\Support\Str::random(12),'name'=>'Test staff','is_active'=>true]);
        foreach ($permissions as $code) DB::table('platform_role_permissions')->insert(['platform_role_id'=>$role,'permission_id'=>DB::table('permissions')->where('code',$code)->value('id')]);
        DB::table('platform_role_assignments')->insert(['user_id'=>$user->id,'platform_role_id'=>$role]);
        return $user;
    }
    private function candidate(string $slug,string $name):int
    {
        $tenant=DB::table('tenants')->insertGetId(['name'=>$slug,'slug'=>$slug,'status'=>'active','timezone'=>'Africa/Lagos','currency'=>'NGN']);
        $user=User::factory()->create(['name'=>$name,'status'=>'active']);
        $member=DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$tenant,'user_id'=>$user->id,'status'=>'active']);
        DB::table('candidate_profiles')->insert(['tenant_id'=>$tenant,'membership_id'=>$member,'candidate_number'=>'CBT001','status'=>'active']);
        return $tenant;
    }
    private function values():array
    {
        return ['support_email'=>'support@example.test','support_phone'=>'+234 800 000 0000','announcement'=>'Scheduled update','default_timezone'=>'Europe/London','default_organisation_type'=>'academy','default_billing_cycle'=>'annual'];
    }
    public function test_settings_saved_with_audit_and_new_client_defaults():void
    {
        $this->actingAs($this->staff(super:true));
        $this->get('/super-admin/settings')->assertOk();
        $this->put('/super-admin/settings',$this->values())->assertRedirect(route('super-admin.settings.index'))->assertSessionHasNoErrors();
        $this->assertSame($this->values(),app(PlatformSettings::class)->get());
        $this->assertDatabaseHas('platform_activity_logs',['module'=>'settings','action'=>'updated']);
        $this->get('/super-admin/clients/create')->assertOk()->assertSee('value="annual" selected',false)->assertSee('value="Europe/London" selected',false)->assertSee('value="academy" selected',false);
        $this->put('/super-admin/settings',array_replace($this->values(),['default_timezone'=>'Not/AZone']))->assertSessionHasErrors('default_timezone');
        $this->assertSame('Europe/London',app(PlatformSettings::class)->get()['default_timezone']);
    }
    public function test_settings_view_permission_does_not_grant_edit():void
    {
        $this->actingAs($this->staff(['dashboard.view','settings.view']));
        $this->get('/super-admin/settings')->assertOk();
        $this->put('/super-admin/settings',$this->values())->assertForbidden();
        $this->assertSame('monthly',app(PlatformSettings::class)->get()['default_billing_cycle']);
    }
    public function test_super_admin_all_and_filtered_candidates_are_audited():void
    {
        $this->actingAs($this->staff(super:true));
        $a=$this->candidate('demo-a','Unique Candidate Alpha');
        $b=$this->candidate('demo-b','Unique Candidate Beta');
        $this->get('/super-admin/oversight')->assertOk()->assertSee('demo-a')->assertSee('demo-b');
        $this->get('/super-admin/oversight/clients/'.$a)->assertOk();
        $this->get('/super-admin/candidates')->assertOk()->assertSee('Unique Candidate Alpha')->assertSee('Unique Candidate Beta');
        $this->get('/super-admin/candidates?tenant='.$a)->assertOk()->assertSee('Unique Candidate Alpha')->assertDontSee('Unique Candidate Beta');
        $this->get('/super-admin/candidates?tenant='.$b)->assertOk()->assertSee('Unique Candidate Beta')->assertDontSee('Unique Candidate Alpha');
        $this->assertDatabaseHas('platform_activity_logs',['module'=>'oversight','action'=>'candidates_viewed']);
        $this->assertSame(3,DB::table('platform_activity_logs')->where('module','oversight')->where('action','candidates_viewed')->count());
        $this->post('/super-admin/candidates',[])->assertStatus(405);
    }
    public function test_summary_permission_does_not_grant_candidate_directory():void
    {
        $this->actingAs($this->staff(['dashboard.view','oversight.view']));
        $id=$this->candidate('demo-a','Private Candidate');
        $this->get('/super-admin/oversight/clients/'.$id)->assertOk()->assertDontSee('Private Candidate');
        $this->get('/super-admin/candidates?tenant='.$id)->assertForbidden();
        $this->get('/super-admin/settings')->assertForbidden();
    }
    public function test_tenant_user_without_platform_role_cannot_access_oversight():void
    {
        $this->seed(EmnexAccessSeeder::class);$this->seed(EduvelisPermissionSeeder::class);
        $id=$this->candidate('demo-a','Private Candidate');
        $member=DB::table('tenant_memberships')->where('tenant_id',$id)->first();
        $this->actingAs(User::findOrFail($member->user_id));
        $this->get('/super-admin/oversight')->assertForbidden();
        $this->get('/super-admin/candidates?tenant='.$id)->assertForbidden();
    }
}
