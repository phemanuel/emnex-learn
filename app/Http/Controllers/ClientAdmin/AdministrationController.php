<?php
namespace App\Http\Controllers\ClientAdmin;
use App\Http\Controllers\Controller;
use App\Models\{User,Tenant,TenantMembership,Role};
use App\Services\Tenancy\TenantContext;
use App\Services\Authorization\{AccessService,FeatureEntitlementService,ClientNavigation,AdministrativeDirectory};
use App\Services\Audit\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Support\Str;
use Illuminate\Validation\{Rule,ValidationException};
final class AdministrationController extends Controller {
 public function __construct(private TenantContext $context,private AccessService $access,private ActivityLogService $audit){}
 private function id():int{return (int)$this->context->tenant()->id;}
 private function member():TenantMembership{return $this->context->membership();}
 private function owner():void{abort_unless($this->access->owner($this->member()),403);}
 private function locked(callable $fn){return DB::transaction(function()use($fn){$tenant=Tenant::query()->lockForUpdate()->findOrFail($this->id());abort_unless($tenant->status==='active',403);$member=TenantMembership::forTenant($tenant->id)->findOrFail($this->member()->id);abort_unless($this->access->allows($member,'admin.dashboard')&&$this->access->owner($member),403);return $fn();},3);}
 private function table(string $name){return DB::table($name)->where('tenant_id',$this->id());}
 private function role(int $id):Role{return Role::forTenant($this->id())->findOrFail($id);}
 private function target(int $id):TenantMembership{return TenantMembership::forTenant($this->id())->findOrFail($id);}
 private function add(string $table,array $values):int{return DB::table($table)->insertGetId(['tenant_id'=>$this->id()]+$values+['created_at'=>now(),'updated_at'=>now()]);}
 private function redirectTo(string $name){return redirect()->route('admin.'.$name,['tenantSlug'=>$this->context->tenant()->slug])->with('success','Changes saved.');}
 public function home(){
  $tenant=$this->context->tenant();$member=$this->member();$groups=app(ClientNavigation::class)->groups($member);
  $features=DB::table('tenant_features as tf')->join('features as f','f.id','=','tf.feature_id')->join('modules as m','m.id','=','f.module_id')->where('tf.tenant_id',$tenant->id)->where('tf.is_enabled',true)->select('f.code','f.name','m.name as module')->get()->filter(fn($f)=>app(FeatureEntitlementService::class)->allows($tenant->id,$f->code))->groupBy('module');
  $staffCount=$this->access->allows($member,'tenant.users.view')?AdministrativeDirectory::memberships(DB::table('tenant_memberships as tm'))->where('tm.tenant_id',$tenant->id)->where('tm.status','active')->count():null;
  $subscription=$this->access->owner($member)?$this->table('subscriptions')->orderByDesc('id')->first():null;
  return view('client-admin.home',compact('tenant','groups','features','staffCount','subscription'));
 }
 public function users(Request $r){$q=$r->validate(['q'=>'nullable|string|max:150'])['q']??'';$rows=AdministrativeDirectory::memberships(DB::table('tenant_memberships as tm'))->join('users as u','u.id','=','tm.user_id')->where('tm.tenant_id',$this->id())->when($q,fn($b)=>$b->where(fn($b)=>$b->where('u.name','like',"%$q%")->orWhere('u.email','like',"%$q%")))->select('tm.id','tm.status','u.name','u.email')->orderBy('u.name')->paginate(20)->withQueryString();$assignments=DB::table('role_assignments as a')->join('roles as r',function($j){$j->on('r.id','=','a.role_id')->on('r.tenant_id','=','a.tenant_id');})->where('a.tenant_id',$this->id())->whereIn('a.membership_id',$rows->pluck('id'))->select('a.membership_id','r.name','r.code')->get()->groupBy('membership_id');return view('client-admin.users',compact('rows','q','assignments'));}
 private function rolesForAssignment(){return $this->table('roles')->where('code','<>','organisation_owner')->orderBy('name')->get();}
 public function userForm(string $tenantSlug,?int $membership=null){$this->owner();$target=$membership===null?null:$this->target($membership);if($target)AdministrativeDirectory::requireMembership($target);if($target)abort_if($this->access->owner($target)||$target->id===$this->member()->id,403);$user=$target?User::findOrFail($target->user_id):null;$roles=$this->rolesForAssignment();$selected=$target?$this->table('role_assignments')->where('membership_id',$target->id)->pluck('role_id')->map(fn($x)=>(int)$x)->all():[];return view('client-admin.user-form',compact('target','user','roles','selected'));}
 private function roleIds(array $ids):array{$ids=array_map('intval',$ids);$valid=$this->rolesForAssignment()->pluck('id')->map(fn($x)=>(int)$x)->all();if(array_diff($ids,$valid))throw ValidationException::withMessages(['roles'=>'Choose roles belonging to this organisation.']);return $ids;}
 private function assign(TenantMembership $target,array $ids):void{$this->table('role_assignments')->where('membership_id',$target->id)->delete();foreach($ids as $id)$this->add('role_assignments',['membership_id'=>$target->id,'role_id'=>$id]);}
 public function storeUser(Request $r){
  $this->owner();
  $d=$r->validate(['name'=>'required|string|max:150','email'=>'required|email|max:255|unique:users,email','roles'=>'required|array|min:1|max:100','roles.*'=>'required|integer|distinct']);
  $setup=\App\Services\Authorization\StaffPasswordSetup::validate($r);
  $u=$this->locked(function()use($d,$setup){
   $ids=$this->roleIds($d['roles']);
   if(User::where('email',$d['email'])->exists())throw ValidationException::withMessages(['email'=>'This address cannot be provisioned. Use a new account.']);
   $u=new User;
   $u->forceFill(['name'=>$d['name'],'email'=>$d['email'],'status'=>'active']+\App\Services\Authorization\StaffPasswordSetup::attributes($setup))->save();
   $id=$this->add('tenant_memberships',['user_id'=>$u->id,'status'=>'active','joined_at'=>now()]);
   $target=$this->target($id);$this->assign($target,$ids);
   $this->audit->record('tenant.users','created','Organisation member provisioned',$target,[],['user_id'=>$u->id,'roles'=>$ids,'onboarding_method'=>$setup['method']]);
   return $u;
  });
  return \App\Services\Authorization\StaffPasswordSetup::response($u,$setup,route('admin.users.index',['tenantSlug'=>$this->context->tenant()->slug]));
 }
 public function updateUser(Request $r,string $tenantSlug,int $membership){$this->owner();$d=$r->validate(['status'=>'required|in:active,suspended,inactive','roles'=>'required|array|min:1|max:100','roles.*'=>'required|integer|distinct']);$this->locked(function()use($d,$membership){$target=$this->target($membership);AdministrativeDirectory::requireMembership($target);abort_if($this->access->owner($target)||$target->id===$this->member()->id,403);$ids=$this->roleIds($d['roles']);$old=['status'=>$target->status,'roles'=>$this->table('role_assignments')->where('membership_id',$target->id)->pluck('role_id')->all()];$target->forceFill(['status'=>$d['status']])->save();$this->assign($target,$ids);$this->audit->record('tenant.users','updated','Membership status and roles updated',$target,$old,['status'=>$target->status,'roles'=>$ids]);});return $this->redirectTo('users.index');}
 public function roles(){$rows=$this->table('roles')->orderBy('name')->paginate(20);return view('client-admin.roles',compact('rows'));}
 private function eligible(){return DB::table('permissions')->where('scope','tenant')->where('is_implemented',true)->whereNotIn('code',config('eduvelis-owner-only',[]))->orderBy('module_code')->orderBy('feature_code')->orderBy('action_code')->get()->filter(fn($p)=>!$p->feature_code||app(FeatureEntitlementService::class)->allows($this->id(),$p->feature_code));}
 public function roleForm(string $tenantSlug,?int $role=null){$this->owner();$model=$role===null?null:$this->role($role);abort_if($model&&$model->code==='organisation_owner',403);$permissions=$this->eligible()->groupBy(fn($p)=>$p->feature_code?:$p->module_code);$selected=$model?$this->table('role_permissions')->where('role_id',$model->id)->pluck('permission_id')->map(fn($x)=>(int)$x)->all():[];return view('client-admin.role-form',compact('model','permissions','selected'));}
 public function storeRole(Request $r){return $this->saveRole($r,null);}
 public function updateRole(Request $r,string $tenantSlug,int $role){return $this->saveRole($r,$role);}
 private function saveRole(Request $r,?int $id){$this->owner();$rules=['name'=>'required|string|max:150','description'=>'nullable|string|max:1000','permissions'=>'nullable|array|max:500','permissions.*'=>'integer|distinct'];/* Role codes are generated server-side within the tenant lock. */$d=$r->validate($rules);$this->locked(function()use($d,$id){$model=$id===null?new Role:$this->role($id);abort_if($model->exists&&$model->code==='organisation_owner',403);$ids=array_map('intval',$d['permissions']??[]);$eligible=$this->eligible()->pluck('id')->map(fn($x)=>(int)$x)->all();if(array_diff($ids,$eligible))throw ValidationException::withMessages(['permissions'=>'A selected permission is unavailable in your subscription or scope.']);$before=$model->exists?$model->only(['name','description']):[];$old=$model->exists?$this->table('role_permissions')->where('role_id',$model->id)->pluck('permission_id')->map(fn($x)=>(int)$x)->all():[];$model->forceFill(['tenant_id'=>$this->id(),'name'=>$d['name'],'description'=>$d['description']??null]+($id===null?['code'=>\App\Services\Authorization\RoleCode::generate($d['name'],$this->table('roles')->orderBy('id')->lockForUpdate()->pluck('code'))]:[]))->save();
  // Preserve dormant grants, but reject new grants outside the implemented entitlement set.
  $ids=array_values(array_unique(array_merge($ids,array_diff($old,$eligible))));$this->table('role_permissions')->where('role_id',$model->id)->delete();foreach($ids as $p)$this->add('role_permissions',['role_id'=>$model->id,'permission_id'=>$p]);$this->audit->record('tenant.roles',$id===null?'created':'updated','Organisation role saved',$model,$before+['permissions'=>$old],$model->only(['name','description'])+['permissions'=>$ids]);});return $this->redirectTo('roles.index');}
 public function logs(Request $r){$filters=$r->validate(['module'=>'nullable|string|max:100','action'=>'nullable|string|max:100','date'=>'nullable|date_format:Y-m-d']);$rows=$this->table('activity_logs')->when($filters['module']??null,fn($q,$v)=>$q->where('module',$v))->when($filters['action']??null,fn($q,$v)=>$q->where('action',$v))->when($filters['date']??null,fn($q,$v)=>$q->whereDate('created_at',$v))->orderByDesc('id')->paginate(30)->withQueryString();return view('client-admin.logs',compact('rows','filters'));}
 public function log(string $tenantSlug,int $log){$row=$this->table('activity_logs')->where('id',$log)->first();abort_unless($row,404);return view('client-admin.log',compact('row'));}
 public function settings(){$this->owner();return view('client-admin.settings',['tenant'=>$this->context->tenant()]);}
 public function updateSettings(Request $r){$this->owner();$d=$r->validate(['name'=>'required|string|max:150','timezone'=>'required|timezone','contact_email'=>'required|email|max:255','contact_phone'=>'nullable|string|max:40','address'=>'nullable|string|max:500']);$this->locked(function()use($d){$t=Tenant::findOrFail($this->id());$before=$t->only(['name','timezone','settings']);$t->forceFill(['name'=>$d['name'],'timezone'=>$d['timezone'],'settings'=>array_merge($t->settings??[],array_intersect_key($d,array_flip(['contact_email','contact_phone','address'])))])->save();$this->audit->record('tenant.settings','updated','Organisation settings updated',$t,$before,$t->only(['name','timezone','settings']));});return $this->redirectTo('settings.edit');}
}
