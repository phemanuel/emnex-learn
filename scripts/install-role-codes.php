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
    if(substr_count($s,$new)===1) return;
    if(substr_count($s,$old)!==1) throw new RuntimeException('Unexpected source in '.$path.'; no existing files changed.');
    $files[$path]=str_replace($old,$new,$s);
}
try {
    $p='app/Http/Controllers/ClientAdmin/AdministrationController.php';
    change($p, <<<'OLD'
if($id===null)$rules['code']=['required','max:80','regex:/^[a-z][a-z0-9_]*$/','not_in:organisation_owner',Rule::unique('roles','code')->where('tenant_id',$this->id())];
OLD, '/* Role codes are generated server-side within the tenant lock. */');
    change($p, <<<'OLD'
($id===null?['code'=>$d['code']]:[])
OLD, <<<'NEW'
($id===null?['code'=>\App\Services\Authorization\RoleCode::generate($d['name'],$this->table('roles')->orderBy('id')->lockForUpdate()->pluck('code'))]:[])
NEW);
    $p='app/Http/Controllers/SuperAdmin/SecurityController.php';
    change($p, <<<'OLD'
if(!$role->exists)$rules['code']=['required','regex:/^[a-z][a-z0-9_]*$/','max:80','unique:platform_roles,code','not_in:super_admin'];
OLD, '/* Role codes are generated server-side within the platform role lock. */');
    change($p, <<<'OLD'
$new=!$role->exists;$role->forceFill(array_diff_key($data,['permissions'=>true]))->save();
OLD, <<<'NEW'
$new=!$role->exists;$role->forceFill(array_diff_key($data,['permissions'=>true])+($new?['code'=>\App\Services\Authorization\RoleCode::generate($data['name'],DB::table('platform_roles')->orderBy('id')->lockForUpdate()->pluck('code'))]:[]))->save();
NEW);
    $p='resources/views/client-admin/role-form.blade.php';
    change($p, <<<'OLD'
<?php }else{ ?><label>Role code<input name="code" required maxlength="80" pattern="[a-z][a-z0-9_]*" value="{{ old('code') }}"></label><?php } ?>
<label>Role name<input name="name" required maxlength="150" value="{{ old('name',$model?->name) }}"></label>
OLD, <<<'NEW'
<?php } ?>
<label>Role name<input name="name" required maxlength="150" value="{{ old('name',$model?->name) }}"></label><?php if(!$model){ ?><label>Role code (automatic)<input data-role-code-preview readonly placeholder="Generated when you enter a name" value="{{ old('name') ? \App\Services\Authorization\RoleCode::base(old('name')) : '' }}"><small style="color:#000">A unique code is assigned when you save. No manual entry required.</small></label><?php }else{ ?><label>Role code<input readonly value="{{ $model->code }}"><small style="color:#000">The existing code stays unchanged if you rename this role.</small></label><?php } ?>
NEW);
    $p2='resources/views/super-admin/security/role-form.blade.php';
    change($p2, <<<'OLD'
<label>Name<input name="name" required value="{{ old('name',$role->name) }}"></label><label>Code<input name="code" value="{{ old('code',$role->code) }}" {{ $role->exists ? 'readonly' : 'required' }}></label>
OLD, <<<'NEW'
<label>Name<input name="name" required maxlength="150" value="{{ old('name',$role->name) }}"></label><?php if(!$role->exists){ ?><label>Role code (automatic)<input data-role-code-preview readonly placeholder="Generated when you enter a name" value="{{ old('name') ? \App\Services\Authorization\RoleCode::base(old('name')) : '' }}"><small style="color:#000">A unique code is assigned when you save. No manual entry required.</small></label><?php }else{ ?><label>Role code<input readonly value="{{ $role->code }}"><small style="color:#000">The existing code stays unchanged if you rename this role.</small></label><?php } ?>
NEW);
    foreach([$p,$p2] as $view) change($view,"@endsection", "<script defer src=\"{{ asset('js/eduvelis-role-code.js') }}\"></script>\n@endsection");
    // Update the role-form help directly; existing guide configuration is retained.
    $changed=[];foreach($files as $path=>$content) if(file_get_contents($root.'/'.$path)!==$content)$changed[$path]=$content;
    if(in_array('--check',$argv,true)){if($changed) throw new RuntimeException('Role code update not fully installed.');echo "PASS: both controllers and forms updated.\n";exit;}
    if($changed){$backup=$root.'/storage/app/eduvelis-role-code-backups/'.date('Ymd-His').'-'.bin2hex(random_bytes(3));foreach($changed as $path=>$content){$target=$backup.'/'.$path;if(!is_dir(dirname($target)))mkdir(dirname($target),0775,true);if(!copy($root.'/'.$path,$target))throw new RuntimeException('Backup failed: '.$path);}foreach($changed as $path=>$content){if(file_put_contents($root.'/'.$path,$content)===false)throw new RuntimeException('Write failed; restore from '.$backup);}}
    echo count($changed)." existing files updated.\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage()."\n");exit(1);}
