<?php
// Run from any directory; preflight every replacement before writing existing files.
$root=dirname(__DIR__);
$files=[];
function change(string $path,string $old,string $new):void {
    global $root,$files;
    if(!isset($files[$path])) {
        if(!is_file($root.'/'.$path)) throw new RuntimeException('Missing '.$path);
        $files[$path]=file_get_contents($root.'/'.$path);
    }
    $s=$files[$path];
    if(substr_count($s,$new)>=1 && substr_count($s,$old)===0) return;
    if(substr_count($s,$old)!==1 && !($path==='config/eduvelis-guides.php' && substr_count($s,$old)===2)) throw new RuntimeException('Unexpected source in '.$path.'; no existing files changed.');
    $files[$path]=str_replace($old,$new,$s);
}
try {
    change('app/Http/Controllers/ClientAdmin/AdministrationController.php', <<<'OLD'
 public function storeUser(Request $r){$this->owner();$d=$r->validate(['name'=>'required|string|max:150','email'=>'required|email|max:255|unique:users,email','roles'=>'required|array|min:1|max:100','roles.*'=>'required|integer|distinct']);$this->locked(function()use($d){$ids=$this->roleIds($d['roles']);if(User::where('email',$d['email'])->exists())throw ValidationException::withMessages(['email'=>'This address cannot be provisioned. Use a new account.']);$u=new User;$u->forceFill(['name'=>$d['name'],'email'=>$d['email'],'status'=>'active','password'=>Hash::make(Str::random(48))])->save();$id=$this->add('tenant_memberships',['user_id'=>$u->id,'status'=>'active','joined_at'=>now()]);$target=$this->target($id);$this->assign($target,$ids);$this->audit->record('tenant.users','created','Organisation member provisioned',$target,[],['user_id'=>$u->id,'roles'=>$ids]);});return $this->redirectTo('users.index');}
OLD, <<<'NEW'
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
NEW);
    change('app/Http/Controllers/SuperAdmin/SecurityController.php', <<<'OLD'
 private function saveUser(Request $r,User $user){
  $data=$r->validate(['name'=>'required|string|max:150','email'=>['required','email','max:255',Rule::unique('users')->ignore($user->id)],'password'=>[$user->exists?'prohibited':'required','string','min:12','max:72','confirmed'],'status'=>'required|in:active,suspended,inactive','roles'=>'nullable|array','roles.*'=>['integer','distinct',Rule::exists('platform_roles','id')->where('is_active',true)]]);
  DB::transaction(function()use($data,$user){
   DB::table('platform_roles')->orderBy('id')->lockForUpdate()->get();
   if($user->exists){$user=User::query()->lockForUpdate()->findOrFail($user->id);AdministrativeDirectory::requireAccount($user);}
   $old=$user->exists? $user->only(['name','email','status']):[];$oldRoles=$user->exists?DB::table('platform_role_assignments')->where('user_id',$user->id)->pluck('platform_role_id')->map(fn($v)=>(int)$v)->all():[];
   $ids=array_map('intval',$data['roles']??[]); sort($ids);sort($oldRoles);
   $super=(int)DB::table('platform_roles')->where('code','super_admin')->value('id');
   if($user->exists && (int)$user->id===(int)auth()->id() && ($data['status']!=='active'||$ids!==$oldRoles)) throw ValidationException::withMessages(['roles'=>'You cannot change your own roles or deactivate yourself.']);
   if(in_array($super,$oldRoles,true)&&($data['status']!=='active'||!in_array($super,$ids,true))&&!DB::table('platform_role_assignments as a')->join('users as u','u.id','=','a.user_id')->where('a.platform_role_id',$super)->where('u.status','active')->where('u.id','!=',$user->id)->exists()) throw ValidationException::withMessages(['roles'=>'At least one active super administrator is required.']);
   $new=!$user->exists;$user->forceFill(array_intersect_key($data,array_flip(['name','email','status'])));if($user->isDirty('email'))$user->email_verified_at=null;if(!empty($data['password'])&&$new)$user->password=Hash::make($data['password']);$user->save();
   DB::table('platform_role_assignments')->where('user_id',$user->id)->delete();foreach($ids as $id) DB::table('platform_role_assignments')->insert(['user_id'=>$user->id,'platform_role_id'=>$id,'created_at'=>now(),'updated_at'=>now()]);
   if($data['status']!=='active'||!empty($data['password'])){DB::table('sessions')->where('user_id',$user->id)->delete();$user->forceFill(['remember_token'=>null])->save();}
   app(ActivityLogService::class)->record('users',$new?'created':'updated','User account and platform roles saved',$user,$old+['roles'=>$oldRoles],$user->only(['name','email','status'])+['roles'=>$ids,'credential_rotated'=>!empty($data['password'])]);
  },3);return redirect()->route('super-admin.users.index')->with('success','User saved.');
 }
OLD, <<<'NEW'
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
NEW);
    change('resources/views/client-admin/user-form.blade.php', <<<'OLD'
<p class="cat-note">Use a new email address. The user sets their own password through Forgot password.</p>
OLD, <<<'NEW'
<p class="cat-note">Use a new email address for this staff account.</p>
@include('components.eduvelis.staff-password-setup')

NEW);
    change('resources/views/super-admin/security/user-form.blade.php', <<<'OLD'
<?php if(!$user->exists){ ?><label>Password ({{ $user->exists ? 'leave blank to retain' : 'minimum 12 characters' }})<input name="password" type="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}></label><label>Confirm password<input name="password_confirmation" type="password" autocomplete="new-password"></label><?php } ?>
OLD, <<<'NEW'
<?php if(!$user->exists){ ?>
@include('components.eduvelis.staff-password-setup')
<?php } ?>
NEW);
    // Guides are documentation, not an authentication dependency. Merge by stable
    // guide keys, not by exact wording, and preserve unknown formats unchanged.
    $guidePath='config/eduvelis-guides.php';
    $guideFile=$root.'/'.$guidePath;
    $guideSource=is_file($guideFile)?file_get_contents($guideFile):false;
    $guideUpdated=false;
    if(is_string($guideSource) && preg_match("~(<<<'JSON'\\r?\\n)(.*?)(\\r?\\nJSON\\s*,)~s",$guideSource,$match,PREG_OFFSET_CAPTURE)) {
        try {
            $guides=json_decode($match[2][0],true,512,JSON_THROW_ON_ERROR);
            if(!is_array($guides)) throw new RuntimeException('Guide data is not an array.');
            $original=$guides;
            $step='Choose generated, manual or email password setup. Copy generated passwords once and share securely; temporary passwords must be changed at first login.';
            foreach(['platform.users','client.users','users'] as $key){
                if(!isset($guides[$key]['steps']) || !is_array($guides[$key]['steps'])) continue;
                if(!str_contains(implode(' ',array_filter($guides[$key]['steps'],'is_string')),'temporary passwords must be changed')) $guides[$key]['steps'][]=$step;
                if(isset($guides[$key]['video_label']) && is_string($guides[$key]['video_label']) && !str_contains($guides[$key]['video_label'],'previous password setup layout')) $guides[$key]['video_label'].=' (previous password setup layout)';
            }
            if($guides!==$original){
                $json=json_encode($guides,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
                $files[$guidePath]=substr_replace($guideSource,$json,$match[2][1],strlen($match[2][0]));
            }
            $guideUpdated=true;
        }catch(Throwable $e){fwrite(STDERR,"NOTICE: guide merge skipped; existing guide configuration preserved.\n");}
    }
    if(!$guideUpdated) fwrite(STDERR,"NOTICE: guide format not recognised; staff password installation continues without changing guides.\n");
    $changed=[];foreach($files as $path=>$content) if(file_get_contents($root.'/'.$path)!==$content)$changed[$path]=$content;
    if(in_array('--check',$argv,true)){if($changed) throw new RuntimeException('Staff password update not fully installed.');echo "PASS: staff password setup installed.\n";exit;}
    if($changed){$backup=$root.'/storage/app/eduvelis-staff-password-backups/'.date('Ymd-His').'-'.bin2hex(random_bytes(3));foreach($changed as $path=>$content){$target=$backup.'/'.$path;if(!is_dir(dirname($target)))mkdir(dirname($target),0775,true);if(!copy($root.'/'.$path,$target))throw new RuntimeException('Backup failed: '.$path);}foreach($changed as $path=>$content){if(file_put_contents($root.'/'.$path,$content)===false)throw new RuntimeException('Write failed; restore from '.$backup);}}
    echo count($changed)." existing files updated.\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
