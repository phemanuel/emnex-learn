<?php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\{User,TenantMembership};
use App\Services\Authorization\{AccessService,ClientNavigation,FeatureEntitlementService};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB,Hash};
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};

final class EduvelisPlatformIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        if (!app()->environment('testing') || config('database.default') !== 'mysql'
            || DB::connection()->getDatabaseName() !== 'eduvelis_testing') {
            throw new \RuntimeException('Use the disposable MySQL eduvelis_testing database only.');
        }
    }

    private function admin(): User
    {
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(EmnexCatalogSeeder::class);
        $this->seed(EduvelisPermissionSeeder::class);
        $admin = User::factory()->create(['status'=>'active','password'=>Hash::make('IntegrationPassword123!')]);
        DB::table('platform_role_assignments')->insert(['user_id'=>$admin->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);
        $core = DB::table('features')->where('code','cbt.core')->value('id');
        DB::table('feature_prices')->insert(['feature_id'=>$core,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>10000,'setup_minor'=>1000,'effective_at'=>now()->subMinute()]);
        return $admin;
    }

    private function provision(string $slug): array
    {
        $core = (int) DB::table('features')->where('code','cbt.core')->value('id');
        $selection=['cycle'=>'monthly','features'=>[$core]];
        $quote=$this->postJson('/super-admin/clients/quote',$selection)->assertOk()->json('token');
        $email=$slug.'@example.test';
        $this->post('/super-admin/clients',$selection+['name'=>$slug,'slug'=>$slug,'organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Owner '.$slug,'admin_email'=>$email,'quote_token'=>$quote,'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
        $tenant=DB::table('tenants')->where('slug',$slug)->first();
        $owner=User::where('email',$email)->firstOrFail();
        $subscription=DB::table('subscriptions')->where('tenant_id',$tenant->id)->first();
        return [$tenant,$owner,$subscription];
    }

    public function test_full_login_provisioning_and_tenant_boundary(): void
    {
        $admin=$this->admin();
        $this->post('/login',['email'=>$admin->email,'password'=>'IntegrationPassword123!'])->assertRedirect(route('workspace.index'));
        $this->get('/workspaces')->assertRedirect(route('super-admin.dashboard'));
        foreach (['dashboard','modules','features','users','roles','permissions','activity-logs','clients','subscriptions'] as $page) {
            $this->get('/super-admin/'.$page)->assertOk();
        }
        [$a,$owner,$subscription]=$this->provision('integration-a');
        [$b,$other]=$this->provision('integration-b');
        $this->assertDatabaseHas('platform_activity_logs',['module'=>'clients','action'=>'created']);
        $this->assertDatabaseHas('platform_activity_logs',['module'=>'authentication','action'=>'login']);
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $owner->forceFill(['password'=>Hash::make('IntegrationPassword123!')])->save();
        $this->post('/login',['email'=>$owner->email,'password'=>'IntegrationPassword123!'])->assertRedirect(route('workspace.index'));
        $this->get('/workspaces')->assertRedirect(route('admin.dashboard',['tenantSlug'=>'integration-a']));
        $base='/t/integration-a/admin';
        foreach (['dashboard','users','roles','activity-logs','settings','users/create','roles/create'] as $page) {
            $this->get($base.'/'.$page)->assertOk();
        }
        $this->get('/t/integration-b/admin/dashboard')->assertNotFound();
        $this->get('/super-admin/dashboard')->assertForbidden();
        $foreignRole=DB::table('roles')->where('tenant_id',$b->id)->first();
        $this->post($base.'/users',['name'=>'Cross tenant','email'=>'cross@example.test','roles'=>[$foreignRole->id]])->assertSessionHasErrors('roles');
        $this->assertDatabaseMissing('users',['email'=>'cross@example.test']);
        $pid=DB::table('permissions')->where('code','admin.dashboard')->value('id');
        $this->post($base.'/roles',['name'=>'Viewer','code'=>'integration_viewer','permissions'=>[$pid]])->assertRedirect()->assertSessionHasNoErrors();
        $role=DB::table('roles')->where('tenant_id',$a->id)->where('code','integration_viewer')->first();
        $this->post($base.'/users',['name'=>'Viewer','email'=>'viewer-integration@example.test','roles'=>[$role->id]])->assertRedirect()->assertSessionHasNoErrors();
        $viewer=User::where('email','viewer-integration@example.test')->firstOrFail();
        $member=TenantMembership::where('tenant_id',$a->id)->where('user_id',$viewer->id)->firstOrFail();
        $routes=collect(app(ClientNavigation::class)->groups($member))->flatten(1)->pluck('route')->all();
        $this->assertSame(['admin.dashboard'],$routes);
        $this->actingAs($viewer)->get($base.'/dashboard')->assertOk();
        $this->get($base.'/users')->assertForbidden();
        $this->post($base.'/roles',['name'=>'Escalation','code'=>'escalation','permissions'=>[$pid]])->assertForbidden();
        $this->assertDatabaseMissing('roles',['tenant_id'=>$a->id,'code'=>'escalation']);
        $this->actingAs($owner)->put($base.'/users/'.$member->id,['status'=>'suspended','roles'=>[$role->id]])->assertRedirect()->assertSessionHasNoErrors();
        $this->actingAs($viewer)->get($base.'/dashboard')->assertNotFound();
        $this->assertDatabaseHas('activity_logs',['tenant_id'=>$a->id,'module'=>'tenant.users','action'=>'updated']);
        $this->assertDatabaseMissing('activity_logs',['tenant_id'=>$b->id,'module'=>'tenant.users','action'=>'updated']);
    }

    public function test_entitlements_expire_and_cancellation_does_not_record_payment(): void
    {
        $admin=$this->admin(); $this->actingAs($admin);
        [$tenant,$owner,$subscription]=$this->provision('integration-billing');
        $entitlements=app(FeatureEntitlementService::class);
        $this->assertTrue($entitlements->allows($tenant->id,'cbt.core'));
        $this->assertFalse($entitlements->allows($tenant->id,'elearning.core'));
        $member=TenantMembership::where('tenant_id',$tenant->id)->where('user_id',$owner->id)->firstOrFail();
        $this->assertFalse(app(AccessService::class)->allows($member,'cbt.core.access')); // planned functionality
        $this->travel(32)->days();
        $this->assertFalse($entitlements->allows($tenant->id,'cbt.core'));
        $path='/super-admin/subscriptions/'.$subscription->id.'/renew';
        $selection=['cycle'=>'monthly','features'=>[(int)DB::table('features')->where('code','cbt.core')->value('id')]];
        $quote=$this->postJson($path.'/quote',$selection)->assertOk()->assertJsonPath('setup_minor','0')->json();
        $this->post($path,$selection+['quote_token'=>$quote['token'],'confirm_activation'=>1])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertTrue($entitlements->allows($tenant->id,'cbt.core'));
        $latest=DB::table('subscriptions')->where('tenant_id',$tenant->id)->orderByDesc('id')->first();
        $this->assertNotEquals($subscription->id,$latest->id);
        $this->postJson($path.'/quote',$selection)->assertUnprocessable();
        $this->patch('/super-admin/subscriptions/'.$latest->id.'/cancel',['confirm'=>1])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertFalse($entitlements->allows($tenant->id,'cbt.core'));
        $this->assertDatabaseCount('payments',0);
    }
}
