<?php
namespace App\Services\Cbt;
use App\Models\{Tenant,User,TenantMembership,CandidateProfile};
use App\Services\Tenancy\TenantContext;
use App\Services\Authorization\ModuleAccess;
use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Support\Str;
final class CandidateService {
 public function __construct(private TenantContext $context,private ModuleAccess $access){}
 private function id():int{return (int)$this->context->tenant()->id;}
 public function locked(string $action,callable $fn){return DB::transaction(function()use($action,$fn){Tenant::query()->lockForUpdate()->findOrFail($this->id());$this->access->require('admin.dashboard','cbt.candidates.view','cbt.candidates.'.$action);return $fn();},3);}
 public function limit():?int{$raw=DB::table('tenant_features as tf')->join('features as f','f.id','=','tf.feature_id')->join('subscription_items as si',function($j){$j->on('si.id','=','tf.subscription_item_id')->on('si.tenant_id','=','tf.tenant_id')->on('si.feature_id','=','tf.feature_id');})->where('tf.tenant_id',$this->id())->where('f.code','cbt.candidates')->value('si.limits');$limits=json_decode($raw??'{}',true,512,JSON_THROW_ON_ERROR);return isset($limits['limit'])?(int)$limits['limit']:null;}
 public function remaining():?int{$limit=$this->limit();return $limit===null?null:max(0,$limit-DB::table('candidate_profiles')->where('tenant_id',$this->id())->where('status','active')->count());}
 // Called inside the tenant-locked transaction after validation/capacity checks.
 public function register(string $name,?string $email,string $number):CandidateProfile {
  if(DB::transactionLevel()===0)throw new \LogicException('Registration requires a transaction');
  $u=new User;$u->forceFill(['name'=>$name,'email'=>$email!==null&&trim($email)!==''?trim($email):null,'password'=>Hash::make(Str::random(64)),'status'=>'active'])->save();
  $m=new TenantMembership;$m->forceFill(['tenant_id'=>$this->id(),'user_id'=>$u->id,'status'=>'active','joined_at'=>now()])->save();
  $c=new CandidateProfile;$c->forceFill(['tenant_id'=>$this->id(),'membership_id'=>$m->id,'candidate_number'=>$number,'status'=>'active'])->save();app(\App\Services\Authorization\StudentLoginIdentity::class)->allocate((int)$u->id,$number);return $c;
 }
}
