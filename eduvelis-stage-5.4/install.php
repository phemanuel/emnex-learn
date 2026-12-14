<?php
/** Install only against the uploaded Stage 4.9.6 baseline; never blindly overwrite changed files. */
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
$root=realpath($argv[1]??getcwd());$check=in_array('--check',$argv,true);
if(!$root||!is_file($root.'/routes/web.php')||!is_file($root.'/app/Services/Cbt/CentreIncidents.php')){fwrite(STDERR,"Supply your Stage 4.9.6 Laravel project root.\n");exit(1);}
$manifest=json_decode(file_get_contents(__DIR__.'/manifest.json'),true,512,JSON_THROW_ON_ERROR);$pending=[];$errors=[];
foreach($manifest as $path=>$hash){
    if(!preg_match('#^[a-zA-Z0-9_./-]+$#D',$path)||str_contains($path,'..')||str_starts_with($path,'/'))throw new RuntimeException('Unsafe path');
    $source=__DIR__.'/payload/'.$path;$target=$root.'/'.$path;
    if(!is_file($source)||hash_file('sha256',$source)!==$hash['after']){$errors[]="Damaged payload: $path";continue;}
    if(is_link($target)){$errors[]="Symbolic link target: $path";continue;}
    $actual=is_file($target)?hash_file('sha256',$target):null;
    if($actual===$hash['after'])continue;
    if($actual!==$hash['before']||($actual===null&&file_exists($target))){$errors[]="Local file differs from uploaded baseline: $path";continue;}
    $pending[$path]=$hash;
}
if($errors){fwrite(STDERR,implode("\n",$errors)."\nNo files changed. Reconcile the conflicting files before installation.\n");exit(1);}
if($check){echo 'PASS: patch integrity and local baseline verified. '.count($pending)." file(s) pending.\n";exit;}
if(!$pending){echo "Already installed. No files changed.\n";exit;}
$backup=$root.'/storage/app/eduvelis-student-performance-backups/'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(3));
$mkdir=function(string $dir){if(!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir))throw new RuntimeException("Cannot create $dir");};
$mkdir($backup);$written=[];
foreach($pending as $path=>$hash){if($hash['before']!==null){$dest=$backup.'/'.$path;$mkdir(dirname($dest));if(!copy($root.'/'.$path,$dest)||hash_file('sha256',$dest)!==$hash['before'])throw new RuntimeException("Backup failed: $path");}}
file_put_contents($backup.'/manifest.json',json_encode($pending,JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR));
try{
    foreach($pending as $path=>$hash){$dest=$root.'/'.$path;$mkdir(dirname($dest));$written[]=$path;if(!copy(__DIR__.'/payload/'.$path,$dest)||hash_file('sha256',$dest)!==$hash['after'])throw new RuntimeException("Write verification failed: $path");echo "Installed $path\n";}
}catch(Throwable $e){$fail=[];foreach(array_reverse($written) as $path){$dest=$root.'/'.$path;if($pending[$path]['before']===null){if(is_file($dest)&&!unlink($dest))$fail[]=$path;}elseif(!copy($backup.'/'.$path,$dest))$fail[]=$path;}fwrite(STDERR,"Installation failed: ".$e->getMessage()."\nBackups: $backup\n".($fail?'Rollback needs manual recovery: '.implode(', ',$fail):'File changes rolled back.')."\n");exit(1);}
echo "Stage 5.4 files installed. Backup: $backup\nRun php artisan optimize:clear. No migrations or permission changes required.\n";
