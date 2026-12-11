<?php
// Idempotent installer for routes, permission registry and navigation. Run from project root.
$root=dirname(__DIR__);$changes=[];
$read=function(string $relative)use($root){$path=$root.'/'.$relative;if(!is_file($path))throw new RuntimeException('Missing '.$relative.'; install previous stages first.');$s=file_get_contents($path);if($s===false)throw new RuntimeException('Cannot read '.$relative);return $s;};
$p='routes/web.php';$s=$read($p);if(!str_contains($s,'eduvelis-results.php')){
    if(str_contains($s,'?>'))throw new RuntimeException('routes/web.php contains a closing PHP tag; manually add require __DIR__.\'/eduvelis-results.php\'; outside route groups.');
    $changes[$p]=rtrim($s)."\n\nrequire __DIR__.'/eduvelis-results.php';\n";
}
$p='config/eduvelis-permissions.php';$s=$read($p);$conf=require $root.'/'.$p;$codes=['cbt.core.results_view','cbt.core.results_release','cbt.advanced_results.export'];
$missing=array_values(array_diff($codes,$conf['implemented_feature_permissions']??[]));if($missing){$pattern="/('implemented_feature_permissions'\\s*=>\\s*\\[)/";$insert=implode(',',array_map(fn($v)=>var_export($v,true),$missing)).',';$new=preg_replace_callback($pattern,fn($m)=>$m[1].$insert,$s,1,$n);if($n!==1)throw new RuntimeException('Permission registry format differs. Add '.implode(', ',$missing).' to implemented_feature_permissions manually.');$changes[$p]=$new;}
$p='config/eduvelis-client-navigation.php';$s=$read($p);if(!str_contains($s,"'admin.cbt.results.home'")){
    $pattern='/\];\s*$/';$line=" ['group'=>'CBT','label'=>'Results & reports','icon'=>'exam','route'=>'admin.cbt.results.home','permission'=>'cbt.core.results_view','feature'=>'cbt.core'],\n];\n";
    $new=preg_replace_callback($pattern,fn()=>$line,$s,1,$n);if($n!==1)throw new RuntimeException('Client navigation format differs; add Results & reports manually.');$changes[$p]=$new;
}
$p='resources/views/layouts/eduvelis-admin.blade.php';$s=$read($p);if(!str_contains($s,'super-admin.operational.cbt.results.home')){
    // Preserve the existing navigation, workspace selector and favicon rather than replacing the whole layout.
    $needle='<div class="ev-sidebar-bottom">';if(substr_count($s,$needle)!==1)throw new RuntimeException('Super Admin sidebar format differs; add the results link manually.');
    $block=<<<'BLADE'
<?php if($evCanOperate && $evSelected && \Illuminate\Support\Facades\Route::has('super-admin.operational.cbt.results.home') && app(\App\Services\Authorization\ModuleAccess::class)->allows('cbt.core.results_view')) { ?>
        <div class="ev-nav-group"><span class="ev-nav-label">CBT · REPORTING</span>
          <a class="ev-nav-link {{ request()->routeIs('super-admin.operational.cbt.results.*')?'is-active':'' }}" href="{{ route('super-admin.operational.cbt.results.home',['tenantSlug'=>$evSelected->slug]) }}"><x-eduvelis.icon name="exam"/><span class="ev-nav-text">Results &amp; reports</span></a>
        </div>
        <?php } ?>
BLADE;
    $changes[$p]=str_replace($needle,$block."\n        ".$needle,$s);
}
foreach($changes as $relative=>$s){$path=$root.'/'.$relative;$backup=$path.'.stage523.bak';if(!is_file($backup)&&!copy($path,$backup))throw new RuntimeException('Backup failed: '.$relative);if(file_put_contents($path,$s)===false)throw new RuntimeException('Write failed: '.$relative);echo "Updated $relative\n";}
echo "Results registration complete. Run php artisan optimize:clear and php artisan eduvelis:permissions:sync.\n";
