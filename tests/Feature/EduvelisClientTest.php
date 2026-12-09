<?php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Services\Authorization\FeatureEntitlementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Database\Seeders\{EmnexAccessSeeder,EduvelisPermissionSeeder,EmnexCatalogSeeder};

final class EduvelisClientTest extends TestCase
{
    use RefreshDatabase;
    private function admin(): User
    {
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(EduvelisPermissionSeeder::class);
        $this->seed(EmnexCatalogSeeder::class);
        $u=User::factory()->create();
        DB::table('platform_role_assignments')->insert(['user_id'=>$u->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id')]);
        return $u;
    }
    private function feature(string $code): int {return (int)DB::table('features')->where('code',$code)->value('id');}
    private function price(int $id,int $recurring,int $setup=0): void
    {
        DB::table('feature_prices')->insert(['feature_id'=>$id,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>$recurring,'setup_minor'=>$setup,'effective_at'=>now()->subMinute()]);
    }
    private function payload(int $feature,string $token): array
    {
        return ['name'=>'Demo School','slug'=>'demo-school','organisation_type'=>'school','timezone'=>'Africa/Lagos','contact_email'=>'contact@example.test','admin_name'=>'Demo Owner','admin_email'=>'owner@example.test','cycle'=>'monthly','features'=>[$feature],'quote_token'=>$token,'confirm_activation'=>1];
    }
    public function test_unprivileged_user_cannot_quote_or_provision(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/super-admin/clients/quote',[])->assertForbidden();
        $this->post('/super-admin/clients',[])->assertForbidden();
    }
    public function test_dependencies_snapshot_and_cancellation(): void
    {
        $this->actingAs($this->admin());
        $core=$this->feature('cbt.core'); $bank=$this->feature('cbt.question_bank'); $import=$this->feature('cbt.question_import');
        $this->price($core,500000);$this->price($bank,250000,10000);$this->price($import,150000);
        $response=$this->postJson('/super-admin/clients/quote',['cycle'=>'monthly','features'=>[$import]])->assertOk()->assertJsonPath('total_minor','910000')->assertJsonCount(3,'items');
        $this->post('/super-admin/clients',$this->payload($import,$response->json('token')))->assertRedirect()->assertSessionHasNoErrors();
        $tenant=DB::table('tenants')->where('slug','demo-school')->first();
        $subscription=DB::table('subscriptions')->where('tenant_id',$tenant->id)->first();
        $this->assertDatabaseCount('subscription_items',3);
        $this->assertDatabaseHas('subscription_items',['feature_id'=>$bank,'recurring_minor'=>250000]);
        $this->assertDatabaseHas('platform_activity_logs',['module'=>'clients','action'=>'created']);
        $this->assertDatabaseHas('platform_activity_logs',['module'=>'subscriptions','action'=>'created']);
        $this->assertTrue(app(FeatureEntitlementService::class)->allows($tenant->id,'cbt.question_import'));
        $this->get('/super-admin/clients/'.$tenant->id)->assertOk();
        $this->get('/super-admin/subscriptions/'.$subscription->id)->assertOk();
        $this->patch('/super-admin/subscriptions/'.$subscription->id.'/cancel',['confirm'=>1])->assertRedirect();
        $this->assertFalse(app(FeatureEntitlementService::class)->allows($tenant->id,'cbt.question_import'));
        $this->assertDatabaseHas('platform_activity_logs',['module'=>'subscriptions','action'=>'cancelled']);
        $this->assertDatabaseCount('payments',0);
    }
    public function test_missing_price_and_changed_quote_are_rejected(): void
    {
        $this->actingAs($this->admin());$core=$this->feature('cbt.core');
        $this->postJson('/super-admin/clients/quote',['cycle'=>'monthly','features'=>[$core]])->assertUnprocessable();
        $this->price($core,100);$token=$this->postJson('/super-admin/clients/quote',['cycle'=>'monthly','features'=>[$core]])->assertOk()->json('token');
        DB::table('feature_prices')->where('feature_id',$core)->update(['retired_at'=>now()]);
        DB::table('feature_prices')->insert(['feature_id'=>$core,'currency'=>'NGN','billing_cycle'=>'monthly','recurring_minor'=>200,'setup_minor'=>0,'effective_at'=>now()]);
        $this->post('/super-admin/clients',$this->payload($core,$token))->assertSessionHasErrors('features');
        $this->assertDatabaseMissing('tenants',['slug'=>'demo-school']);
    }
    public function test_owner_cannot_be_an_existing_account(): void
    {
        $this->actingAs($this->admin());$core=$this->feature('cbt.core');$this->price($core,0);
        $token=$this->postJson('/super-admin/clients/quote',['cycle'=>'monthly','features'=>[$core]])->assertOk()->json('token');
        User::factory()->create(['email'=>'owner@example.test']);
        $this->post('/super-admin/clients',$this->payload($core,$token))->assertSessionHasErrors('admin_email');
        $this->assertDatabaseMissing('tenants',['slug'=>'demo-school']);
    }
}
