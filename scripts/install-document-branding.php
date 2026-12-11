<?php
$root=dirname(__DIR__);$changes=[];
$p='routes/web.php';$s=file_get_contents($root.'/'.$p);if(!str_contains($s,'eduvelis-branding.php')){if(str_contains($s,'?>'))throw new RuntimeException('Add require __DIR__.\'/eduvelis-branding.php\'; outside route groups.');$changes[$p]=rtrim($s)."\nrequire __DIR__.'/eduvelis-branding.php';\n";}
$p='config/eduvelis-client-navigation.php';$s=file_get_contents($root.'/'.$p);if(!str_contains($s,"'admin.branding.edit'")){$line=" ['group'=>'Organisation','label'=>'Document branding','icon'=>'settings','route'=>'admin.branding.edit','permission'=>'tenant.settings.edit','feature'=>null],\n];\n";$changes[$p]=preg_replace_callback('/\];\s*$/',fn()=>$line,$s,1,$n);if($n!==1)throw new RuntimeException('Add admin.branding.edit to client navigation manually.');}
foreach($changes as $p=>$s){$f=$root.'/'.$p;if(!is_file($f.'.stage531.bak')&&!copy($f,$f.'.stage531.bak'))throw new RuntimeException('Backup failed '.$p);if(file_put_contents($f,$s)===false)throw new RuntimeException('Write failed '.$p);echo "Updated $p\n";}
echo "Document branding registered. Clear Laravel caches.\n";
