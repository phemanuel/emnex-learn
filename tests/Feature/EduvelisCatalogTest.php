<?php
namespace Tests\Feature;
use App\Models\{User,Module,Feature,FeaturePrice};
use App\Services\Feature\CatalogService;
use Database\Seeders\{EmnexAccessSeeder,EmnexCatalogSeeder};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class EduvelisCatalogTest extends TestCase
{
    use RefreshDatabase;
    private function admin(): void
    {
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(EmnexCatalogSeeder::class);
        $user = User::factory()->create();
        DB::table('platform_role_assignments')->insert(['user_id'=>$user->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id'),'created_at'=>now(),'updated_at'=>now()]);
        $this->actingAs($user);
    }
    public function test_catalogue_is_protected(): void
    {
        $this->get('/super-admin/modules')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/super-admin/features')->assertForbidden();
        $this->post('/super-admin/modules',[])->assertForbidden();
    }
    public function test_admin_can_manage_catalogue_and_prices(): void
    {
        $this->admin();
        $this->get('/super-admin/modules')->assertOk();
        $this->get('/super-admin/features')->assertOk();
        $this->post('/super-admin/modules',['name'=>'Test module','code'=>'test_module','sort_order'=>1,'is_active'=>1])->assertRedirect(route('super-admin.modules.index'));
        $module=Module::where('code','test_module')->firstOrFail();
        $this->post('/super-admin/features',['module_id'=>$module->id,'code'=>'test_module.example','name'=>'Example','sort_order'=>0,'is_active'=>1,'is_required'=>0])->assertRedirect();
        $feature=Feature::where('code','test_module.example')->firstOrFail();
        $url=route('super-admin.features.prices.store',$feature);
        $this->get($url)->assertOk();
        $this->post($url,['action'=>'publish','currency'=>'NGN','billing_cycle'=>'monthly','recurring'=>'2500.25','setup'=>'100','timing'=>'now','reason'=>'Initial test price'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('feature_prices',['feature_id'=>$feature->id,'recurring_minor'=>250025,'setup_minor'=>10000]);
        $this->travel(2)->seconds();
        $first=FeaturePrice::where('feature_id',$feature->id)->firstOrFail();
        $this->post($url,['action'=>'revise','price_id'=>$first->id,'version'=>CatalogService::priceVersion($first),'currency'=>'NGN','billing_cycle'=>'monthly','recurring'=>'3000','setup'=>'0','timing'=>'now','reason'=>'Immediate revision'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertEquals(2,FeaturePrice::where('feature_id',$feature->id)->count());
        $this->assertEquals(1,FeaturePrice::where('feature_id',$feature->id)->whereNull('retired_at')->count());
        $this->assertNotNull(FeaturePrice::where('feature_id',$feature->id)->where('recurring_minor',250025)->firstOrFail()->retired_at);
    }
    public function test_future_revision_and_cancellation_preserve_current_quote(): void
    {
        $this->admin();
        $this->travelTo(\Illuminate\Support\Carbon::parse('2027-01-01 10:00:00',config('app.timezone')));
        $module=new Module; $module->forceFill(['code'=>'price_test','name'=>'Price test','is_active'=>true])->save();
        $feature=new Feature; $feature->forceFill(['module_id'=>$module->id,'code'=>'price_test.optional','name'=>'Price test optional','is_active'=>true,'is_required'=>false])->save();
        $url=route('super-admin.features.prices.store',$feature);
        $base=['currency'=>'NGN','billing_cycle'=>'monthly','reason'=>'Pricing regression'];
        $this->post($url,$base+['action'=>'publish','recurring'=>'5000','setup'=>'0','timing'=>'now'])->assertSessionHasNoErrors();
        $first=$feature->featurePrices()->firstOrFail();
        $quote=app(\App\Services\Billing\SubscriptionQuote::class);
        $before=$quote->calculate([$feature->id],'monthly');
        $start=now()->addDay()->format('Y-m-d\TH:i');
        $this->post($url,$base+['action'=>'revise','price_id'=>$first->id,'version'=>CatalogService::priceVersion($first),'recurring'=>'7500','setup'=>'0','timing'=>'future','effective_at'=>$start])->assertSessionHasNoErrors();
        $this->assertSame($before['token'],$quote->calculate([$feature->id],'monthly')['token']);
        $scheduled=$feature->featurePrices()->where('id','<>',$first->id)->firstOrFail();
        $this->post($url,$base+['action'=>'cancel','price_id'=>$scheduled->id,'version'=>CatalogService::priceVersion($scheduled)])->assertSessionHasNoErrors();
        $this->assertNull($first->fresh()->retired_at);
        $this->assertSame($scheduled->fresh()->effective_at->format('Y-m-d H:i:s'),$scheduled->fresh()->retired_at->format('Y-m-d H:i:s'));
        $next=now()->addDays(2)->format('Y-m-d\TH:i');
        $this->post($url,$base+['action'=>'revise','price_id'=>$first->id,'version'=>CatalogService::priceVersion($first->fresh()),'recurring'=>'8000','setup'=>'0','timing'=>'future','effective_at'=>$next])->assertSessionHasNoErrors();
        $this->travel(2)->days();
        $this->assertSame(800000,$quote->calculate([$feature->id],'monthly')['recurring_minor']);
        $this->assertSame(500000,$first->fresh()->recurring_minor);
        $this->travelBack();
    }
    public function test_cycle_is_rejected_and_changes_rolled_back(): void
    {
        $this->admin();
        $core=Feature::where('code','cbt.core')->firstOrFail();
        $bank=Feature::where('code','cbt.question_bank')->firstOrFail();
        $this->put(route('super-admin.features.update',$core),['name'=>'Should not save','sort_order'=>0,'is_active'=>1,'is_required'=>0,'dependencies'=>[$bank->id]])->assertSessionHasErrors('dependencies');
        $this->assertNotEquals('Should not save',$core->fresh()->name);
    }
    public function test_money_conversion_is_exact(): void
    {
        $this->assertSame(250025,CatalogService::minor('2500.25'));
        $this->assertSame(10,CatalogService::minor('0.1'));
    }
}
