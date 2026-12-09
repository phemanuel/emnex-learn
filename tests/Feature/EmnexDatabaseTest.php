<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Tests\TestCase;
use Database\Seeders\EmnexCatalogSeeder;
class EmnexDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_seeder_is_repeatable(): void
    {
        $this->seed(EmnexCatalogSeeder::class);
        $count = DB::table('features')->count();
        $this->seed(EmnexCatalogSeeder::class);
        $this->assertGreaterThan(0, $count);
        $this->assertSame($count, DB::table('features')->count());
        $this->assertSame(0, DB::table('feature_prices')->count());
    }

    public function test_cross_tenant_topic_reference_is_rejected(): void
    {
        $a = DB::table('tenants')->insertGetId(['name'=>'A','slug'=>'a']);
        $b = DB::table('tenants')->insertGetId(['name'=>'B','slug'=>'b']);
        $subject = DB::table('subjects')->insertGetId(['tenant_id'=>$a,'name'=>'Math','code'=>'M']);
        $this->expectException(QueryException::class);
        DB::table('topics')->insert(['tenant_id'=>$b,'subject_id'=>$subject,'name'=>'Algebra']);
    }

    public function test_duplicate_attempt_number_is_rejected(): void
    {
        $tenant = DB::table('tenants')->insertGetId(['name'=>'A','slug'=>'a']);
        $user = \App\Models\User::factory()->create();
        $member = DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$tenant,'user_id'=>$user->id]);
        $exam = DB::table('examinations')->insertGetId(['tenant_id'=>$tenant,'title'=>'Test','duration_seconds'=>60]);
        $attempt = ['tenant_id'=>$tenant,'examination_id'=>$exam,'membership_id'=>$member,'attempt_number'=>1,'started_at'=>now(),'expires_at'=>now()->addMinute(),'settings_snapshot'=>'{}','total_marks'=>10];
        DB::table('exam_attempts')->insert($attempt);
        $this->expectException(QueryException::class);
        DB::table('exam_attempts')->insert($attempt);
    }
}
