<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PlatformRole;
use App\Services\Audit\ActivityLogService;
use App\Services\Authorization\AdministrativeDirectory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class SecurityController extends Controller {
 public function users(Request $request){$q=$request->validate(['q'=>'nullable|string|max:150'])['q']??'';$rows=AdministrativeDirectory::accounts(User::query())->when($q,fn($b)=>$b->where(fn($b)=>$b->where('name','like','%'.$q.'%')->orWhere('email','like','%'.$q.'%')))->orderBy('name')->paginate(20)->withQueryString();return view('super-admin.security.users',compact('rows','q'));}
 public function userForm(?User $user=null){$user=$user??new User;if($user->exists)AdministrativeDirectory::requireAccount($user);$roles=DB::table('platform_roles')->where('is_active',true)->orderBy('name')->get();$selected=$user->exists?DB::table('platform_role_assignments')->where('user_id',$user->id)->pluck('platform_role_id')->all():[];return view('super-admin.security.user-form',compact('user','roles','selected'));}
 public function createUser(){return $this->userForm();}
 public function editUser(User $user){return $this->userForm($user);}
 public function storeUser(Request $r){return $this->saveUser($r,new User);}
 public function updateUser(Request $r,User $user){return $this->saveUser($r,$user);}
 private function saveUser(Request $r,User $user){
  $data=$r->validate(['name'=>'required|string|max:150','email'=>['required','email','max:255',Rule::unique('users')->ignore($user->id)],'status'=>'required|in:active,suspended,inactive','roles'=>'nullable|array','roles.*'=>['integer','distinct',Rule::exists('platform_roles','id')->where('is_active',true)]]);
  $setup=null;
  if($user->exists) $r->validate(['password'=>'prohibited','password_confirmation'=>'prohibited','password_setup'=>'prohibited']);
  else $setup=\App\Services\Authorization\StaffPasswordSetup::validate($r,$r->filled('password')?'manual':'generated');
  $saved=DB::transaction(function()use($data,$user,$setup){
   if($setup!==null)$user=new User;
   DB::table('platform_roles')->orderBy('id')->lockForUpdate()->get();
   if($user->exists){$user=User::query()->lockForUpdate()->findOrFail($user->id);AdministrativeDirectory::requireAccount($user);}
   $old=$user->exists? $user->only(['name','email','status']):[];$oldRoles=$user->exists?DB::table('platform_role_assignments')->where('user_id',$user->id)->pluck('platform_role_id')->map(fn($v)=>(int)$v)->all():[];
   $ids=array_map('intval',$data['roles']??[]); sort($ids);sort($oldRoles);
   $super=(int)DB::table('platform_roles')->where('code','super_admin')->value('id');
   if($user->exists && (int)$user->id===(int)auth()->id() && ($data['status']!=='active'||$ids!==$oldRoles)) throw ValidationException::withMessages(['roles'=>'You cannot change your own roles or deactivate yourself.']);
   if(in_array($super,$oldRoles,true)&&($data['status']!=='active'||!in_array($super,$ids,true))&&!DB::table('platform_role_assignments as a')->join('users as u','u.id','=','a.user_id')->where('a.platform_role_id',$super)->where('u.status','active')->where('u.id','!=',$user->id)->exists()) throw ValidationException::withMessages(['roles'=>'At least one active super administrator is required.']);
   $new=!$user->exists;$user->forceFill(array_intersect_key($data,array_flip(['name','email','status'])));if($user->isDirty('email'))$user->email_verified_at=null;if($new)$user->forceFill(\App\Services\Authorization\StaffPasswordSetup::attributes($setup));$user->save();
   DB::table('platform_role_assignments')->where('user_id',$user->id)->delete();foreach($ids as $id) DB::table('platform_role_assignments')->insert(['user_id'=>$user->id,'platform_role_id'=>$id,'created_at'=>now(),'updated_at'=>now()]);
   if($data['status']!=='active'||$new){DB::table('sessions')->where('user_id',$user->id)->delete();$user->forceFill(['remember_token'=>null])->save();}
   app(ActivityLogService::class)->record('users',$new?'created':'updated','User account and platform roles saved',$user,$old+['roles'=>$oldRoles],$user->only(['name','email','status'])+['roles'=>$ids,'credential_rotated'=>$new,'onboarding_method'=>$new?$setup['method']:null]);
   return $user;
  },3);
  if($setup!==null)return \App\Services\Authorization\StaffPasswordSetup::response($saved,$setup,route('super-admin.users.index'));
  return redirect()->route('super-admin.users.index')->with('success','User saved.');
 }
 public function roles(){ $rows=DB::table('platform_roles')->orderBy('name')->paginate(20);return view('super-admin.security.roles',compact('rows')); }
 public function createRole(){return $this->roleForm(new PlatformRole);}
 public function editRole(PlatformRole $role){abort_if($role->code==='super_admin',403);return $this->roleForm($role);}
 private function roleForm(PlatformRole $role){$permissions=DB::table('permissions')->where('scope','platform')->orderBy('code')->get()->groupBy(fn($p)=>$p->module_code ?? explode('.',$p->code)[0]);$selected=$role->exists?DB::table('platform_role_permissions')->where('platform_role_id',$role->id)->pluck('permission_id')->all():[];return view('super-admin.security.role-form',compact('role','permissions','selected'));}
 public function storeRole(Request $r){return $this->saveRole($r,new PlatformRole);}
 public function updateRole(Request $r,PlatformRole $role){abort_if($role->code==='super_admin',403);return $this->saveRole($r,$role);}
 private function saveRole(Request $r,PlatformRole $role){$rules=['name'=>'required|string|max:150','description'=>'nullable|string|max:1000','is_active'=>'required|boolean','permissions'=>'nullable|array','permissions.*'=>['integer','distinct',Rule::exists('permissions','id')->where('scope','platform')->where('is_implemented',true)]];/* Role codes are generated server-side within the platform role lock. */$data=$r->validate($rules);
  DB::transaction(function()use($role,$data){DB::table('platform_roles')->orderBy('id')->lockForUpdate()->get();if($role->exists)$role->refresh();$old=$role->exists?$role->only(['name','description','is_active']):[];$old['permissions']=$role->exists?DB::table('platform_role_permissions')->where('platform_role_id',$role->id)->pluck('permission_id')->all():[];$new=!$role->exists;$role->forceFill(array_diff_key($data,['permissions'=>true])+($new?['code'=>\App\Services\Authorization\RoleCode::generate($data['name'],DB::table('platform_roles')->orderBy('id')->lockForUpdate()->pluck('code'))]:[]))->save();$ids=array_values(array_unique(array_merge($data['permissions']??[],DB::table('permissions')->whereIn('id',$old['permissions'])->where('scope','platform')->where('is_implemented',false)->pluck('id')->all())));DB::table('platform_role_permissions')->where('platform_role_id',$role->id)->delete();foreach($ids as $id)DB::table('platform_role_permissions')->insert(['platform_role_id'=>$role->id,'permission_id'=>$id,'created_at'=>now(),'updated_at'=>now()]);app(ActivityLogService::class)->record('roles',$new?'created':'updated','Platform role saved',$role,$old,$role->only(['name','description','is_active'])+['permissions'=>$ids]);},3);return redirect()->route('super-admin.roles.index')->with('success','Role saved.');}
 public function permissions(Request $r){$q=$r->validate(['q'=>'nullable|string|max:150'])['q']??'';$scope=$r->validate(['scope'=>'nullable|in:platform,tenant'])['scope']??'';$rows=DB::table('permissions')->when($scope,fn($b)=>$b->where('scope',$scope))->when($q,fn($b)=>$b->where(fn($b)=>$b->where('code','like','%'.$q.'%')->orWhere('name','like','%'.$q.'%')))->orderBy('scope')->orderBy('module_code')->orderBy('feature_code')->orderBy('code')->paginate(50)->withQueryString();return view('super-admin.security.permissions',compact('rows','q','scope'));}
}
