<?php
namespace Tests\Feature;

use App\Models\{User,TenantMembership};
use App\Services\Authorization\AdministrativeDirectory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

final class EduvelisAdministrativeDirectoryTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        if (!app()->environment('testing') || config('database.default') !== 'mysql'
            || DB::connection()->getDatabaseName() !== 'eduvelis_testing') {
            throw new \RuntimeException('Use the disposable MySQL eduvelis_testing database only.');
        }
    }

    public function test_administrative_directory_excludes_learners_without_deleting_accounts(): void
    {
        $a=DB::table('tenants')->insertGetId(['name'=>'A','slug'=>'directory-a']);
        $b=DB::table('tenants')->insertGetId(['name'=>'B','slug'=>'directory-b']);
        $owner=User::factory()->create();
        $candidate=User::factory()->create();
        $student=User::factory()->create();
        $dual=User::factory()->create();
        $standalone=User::factory()->create();
        $inactive=User::factory()->create();
        $member=fn($t,$u,$status='active')=>DB::table('tenant_memberships')->insertGetId(['tenant_id'=>$t,'user_id'=>$u->id,'status'=>$status]);
        $ownerId=$member($a,$owner);
        $candidateId=$member($a,$candidate);
        $studentId=$member($a,$student);
        $dualLearner=$member($a,$dual);
        $dualStaff=$member($b,$dual);
        $inactiveId=$member($a,$inactive,'inactive');
        foreach ([[$candidateId,'C1','active'],[$dualLearner,'C2','active'],[$inactiveId,'C3','inactive']] as [$id,$number,$status]) {
            DB::table('candidate_profiles')->insert(['tenant_id'=>$a,'membership_id'=>$id,'candidate_number'=>$number,'status'=>$status]);
        }
        DB::table('student_profiles')->insert(['tenant_id'=>$a,'membership_id'=>$studentId,'student_number'=>'S1']);
        $this->assertEqualsCanonicalizing([$ownerId],AdministrativeDirectory::memberships(DB::table('tenant_memberships as tm'))->where('tm.tenant_id',$a)->pluck('tm.id')->all());
        $this->assertEqualsCanonicalizing([$dualStaff],AdministrativeDirectory::memberships(DB::table('tenant_memberships as tm'))->where('tm.tenant_id',$b)->pluck('tm.id')->all());
        $ids=AdministrativeDirectory::accounts(User::query())->whereIn('users.id',[$owner->id,$candidate->id,$student->id,$dual->id,$standalone->id,$inactive->id])->pluck('users.id')->all();
        $this->assertEqualsCanonicalizing([$owner->id,$dual->id,$standalone->id],$ids);
        AdministrativeDirectory::requireMembership(TenantMembership::findOrFail($ownerId));
        AdministrativeDirectory::requireAccount($dual);
        foreach ([fn()=>AdministrativeDirectory::requireMembership(TenantMembership::findOrFail($candidateId)),fn()=>AdministrativeDirectory::requireAccount($student),fn()=>AdministrativeDirectory::requireAccount($inactive)] as $guard) {
            try {$guard();$this->fail('Learner account was not blocked.');}
            catch (HttpException $e) {$this->assertSame(404,$e->getStatusCode());}
        }
        $this->assertDatabaseHas('candidate_profiles',['tenant_id'=>$a,'membership_id'=>$candidateId]);
        $this->assertDatabaseHas('users',['id'=>$candidate->id]);
    }
}
