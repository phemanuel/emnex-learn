<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\{User,Tenant,TenantMembership,CandidateProfile};
use App\Services\Authorization\{AccessService,PasswordManagementService,AdministrativeDirectory};
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class AdministrativePasswordController extends Controller {
 public function __construct(private AccessService $access,private PasswordManagementService $passwords,private TenantContext $context){}
 private function target(Request $r,bool $lock=false): array {
  $actor=$r->user();$scope=$r->route()->defaults['passwordScope'];
  $query=User::query();if($lock)$query->lockForUpdate();
  if($scope==='platform'){
   abort_unless($this->access->isSuperAdmin($actor)&&$this->access->platform($actor,'users.reset_password'),403);
   $user=$query->findOrFail((int)$r->route('user'));AdministrativeDirectory::requireAccount($user);$back=route('super-admin.users.index');
  }elseif($scope==='client'){
   abort_unless($this->access->isSuperAdmin($actor)&&$this->access->platform($actor,'clients.reset_password'),403);
   $tenant=Tenant::findOrFail((int)$r->route('tenant'));
   $member=TenantMembership::forTenant($tenant->id)->findOrFail((int)$r->route('membership'));
   abort_unless($this->access->owner($member),403);
   $user=$query->findOrFail($member->user_id);$back=route('super-admin.clients.show',$tenant);
  }elseif($scope==='platform_candidate'){
   $tenant=$this->context->tenant();
   abort_unless($this->context->platformActor()===(int)$actor->id,403);
   app(\App\Services\Authorization\ModuleAccess::class)->require('cbt.candidates.reset_password');
   $candidate=CandidateProfile::forTenant($tenant->id)->findOrFail((int)$r->route('candidate'));
   $member=TenantMembership::forTenant($tenant->id)->findOrFail($candidate->membership_id);
   $user=$query->findOrFail($member->user_id);
   abort_if($this->access->owner($member)||DB::table('tenant_memberships')->where('user_id',$user->id)->where('tenant_id','<>',$tenant->id)->exists()||DB::table('platform_role_assignments')->where('user_id',$user->id)->exists(),403,'This account must use global password recovery.');
   $back=route('super-admin.operational.cbt.candidates.index',[$tenant->slug]);
  }else{
   $tenant=$this->context->tenant();$actorMember=$this->context->membership();
   $permission=$scope==='candidate'?'cbt.candidates.reset_password':'tenant.users.reset_password';
   abort_unless($this->access->owner($actorMember)&&$this->access->allows($actorMember,$permission),403);
   if($scope==='candidate'){
    $candidate=CandidateProfile::forTenant($tenant->id)->findOrFail((int)$r->route('candidate'));
    $member=TenantMembership::forTenant($tenant->id)->findOrFail($candidate->membership_id);
    $back=route('admin.cbt.candidates.index',[$tenant->slug]);
   }else{
    $member=TenantMembership::forTenant($tenant->id)->findOrFail((int)$r->route('membership'));
    AdministrativeDirectory::requireMembership($member);
    $back=route('admin.users.index',[$tenant->slug]);
   }
   $user=$query->findOrFail($member->user_id);
   // A global account must not be reset by a tenant if it belongs to another tenant or platform staff.
   abort_if($this->access->owner($member)||DB::table('tenant_memberships')->where('user_id',$user->id)->where('tenant_id','<>',$tenant->id)->exists()||DB::table('platform_role_assignments')->where('user_id',$user->id)->exists(),403,'This account must use global password recovery.');
  }
  abort_if((int)$user->id===(int)$actor->id,403,'Use Change password for your own account.');
  return [$user,$back];
 }
 public function form(Request $r){[$target,$back]=$this->target($r);return response()->view('auth.admin-password-reset',compact('target','back'))->header('Cache-Control','no-store, private');}
 public function reset(Request $r){
  $data=$r->validate(['current_password'=>'required|string|max:1024','confirm'=>'accepted']);
  [$target,$back,$temporary]=DB::transaction(function()use($r,$data){
   if(in_array($r->route()->defaults['passwordScope'],['member','candidate','platform_candidate'],true)) Tenant::query()->lockForUpdate()->findOrFail($this->context->tenant()->id);
   $actor=User::query()->findOrFail($r->user()->id);$this->passwords->confirm($actor,$data['current_password']);
   [$target,$back]=$this->target($r,true);$temporary=$this->passwords->resetLocked($target);return [$target,$back,$temporary];
  },3);
  return response()->view('auth.temporary-password',compact('target','back','temporary'))->header('Cache-Control','no-store, private')->header('Referrer-Policy','no-referrer');
 }
}
