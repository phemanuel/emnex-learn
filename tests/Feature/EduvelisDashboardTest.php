<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\EmnexAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EduvelisDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_real_client_counts_and_is_protected(): void
    {
        $this->get('/super-admin/dashboard')->assertRedirect('/login');
        $user = User::factory()->create();
        $this->actingAs($user)->get('/super-admin/dashboard')->assertForbidden();
        $this->seed(EmnexAccessSeeder::class);
        $this->seed(\Database\Seeders\EduvelisPermissionSeeder::class);
        DB::table('platform_role_assignments')->insert(['user_id'=>$user->id,'platform_role_id'=>DB::table('platform_roles')->where('code','super_admin')->value('id'),'created_at'=>now(),'updated_at'=>now()]);
        DB::table('tenants')->insert(['name'=>'Dashboard Test Academy','slug'=>'dashboard-test','status'=>'active','created_at'=>now(),'updated_at'=>now()]);
        $this->get('/super-admin/dashboard')->assertOk()->assertSee('Dashboard Test Academy')->assertViewHas('stats', fn($stats) => $stats['clients'] === 1 && $stats['active_clients'] === 1);
    }
}
