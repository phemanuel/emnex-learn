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
        $this->seed(\Database\Seeders\EduvelisPermissionSeeder::class);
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
        $this->post($url,['currency'=>'NGN','billing_cycle'=>'monthly','recurring'=>'2500.25','setup'=>'100'])->assertRedirect();
        $this->assertDatabaseHas('feature_prices',['feature_id'=>$feature->id,'recurring_minor'=>250025,'setup_minor'=>10000]);
        $this->travel(2)->seconds();
        $this->post($url,['currency'=>'NGN','billing_cycle'=>'monthly','recurring'=>'3000','setup'=>'0'])->assertRedirect();
        $this->assertEquals(2,FeaturePrice::where('feature_id',$feature->id)->count());
        $this->assertEquals(1,FeaturePrice::where('feature_id',$feature->id)->whereNull('retired_at')->count());
        $this->assertNotNull(FeaturePrice::where('feature_id',$feature->id)->where('recurring_minor',250025)->firstOrFail()->retired_at);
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
