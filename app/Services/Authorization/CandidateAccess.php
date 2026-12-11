<?php
namespace App\Services\Authorization;
use App\Services\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
final class CandidateAccess {
 public function __construct(private TenantContext $ctx,private FeatureEntitlementService $features){}
 public function cbtEnabled(int $tenant):bool{return $this->features->allows($tenant,'cbt.core')&&$this->features->allows($tenant,'cbt.candidates');}
 public function learningEnabled(int $tenant):bool{return $this->features->allows($tenant,'elearning.core');}
 public function enabled(int $tenant):bool{return $this->cbtEnabled($tenant)||$this->learningEnabled($tenant);}
 public function modeEnabled(int $tenant,string $mode):bool{return $this->cbtEnabled($tenant)&&in_array($mode,['scheduled','practice'],true)&&$this->features->allows($tenant,$mode==='scheduled'?'cbt.scheduled_exams':'cbt.practice_tests');}
 public function profile(){
  $t=$this->ctx->tenant()->id;$m=$this->ctx->membership();
  abort_unless(auth()->check()&&(int)$m->user_id===(int)auth()->id()&&$this->ctx->platformActor()===null&&$this->enabled($t),403);
  abort_unless(DB::table('tenant_memberships')->where('tenant_id',$t)->where('id',$m->id)->where('user_id',auth()->id())->where('status','active')->exists()&&DB::table('users')->where('id',auth()->id())->where('status','active')->where('must_change_password',false)->where('credential_version',(int)request()->session()->get('eduvelis_credential_version',0))->exists(),403);
  return DB::table('candidate_profiles')->where('tenant_id',$t)->where('membership_id',$m->id)->where('status','active')->firstOrFail();
 }
}
