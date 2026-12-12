<?php
/** Stage 4.8.11: patch the actual installed views/assets, preserving other stages. */
declare(strict_types=1);
$root=dirname(__DIR__);
$check=in_array('--check',$argv,true);
$files=[];$changes=[];$errors=[];$heads=0;$nativeReplaced=0;
$scan=function(string $dir,callable $filter)use($root,&$files){if(!is_dir($root.'/'.$dir))return;foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$dir,FilesystemIterator::SKIP_DOTS)) as $f){if(!$f->isFile()||$f->isLink())continue;$path=str_replace('\\','/',substr($f->getPathname(),strlen($root)+1));if($filter($path))$files[$path]=file_get_contents($f->getPathname());}};
$scan('resources/views',fn($p)=>str_ends_with($p,'.blade.php'));
$scan('public/css',fn($p)=>preg_match('~/(eduvelis-|emnex-)[^/]+\.css$~',$p));
$scan('public/js',fn($p)=>str_ends_with($p,'.js')&&!str_ends_with($p,'.min.js'));
$scan('resources/js',fn($p)=>str_ends_with($p,'.js'));
$scan('resources/css',fn($p)=>str_ends_with($p,'.css'));
$required=['layouts/eduvelis-admin','layouts/eduvelis-client','layouts/eduvelis-candidate','layouts/emnex-auth','layouts/emnex-login','auth/workspaces'];
foreach($required as $v)if(!isset($files['resources/views/'.$v.'.blade.php']))$errors[]='Missing layout: '.$v;
foreach(['public/js/eduvelis-dialog.js','public/css/eduvelis-dialog.css','public/css/eduvelis-contrast.css'] as $p)if(!isset($files[$p]))$errors[]='Missing update asset: '.$p;
// Only known call sites are automatically converted. Unexpected variants require review.
$patches=[
 'public/js/eduvelis-candidate.js'=>[
  ["if(busy||stopped||expired||!confirm('Reload the server-saved question? Unconfirmed local changes will be discarded.'))return;busy=true;", "if(busy||stopped||expired)return;if(!await EduvelisDialog.confirm('Reload the server-saved question? Unconfirmed local changes will be discarded.',{title:'Reload saved question',confirmLabel:'Reload question',danger:true}))return;if(busy||stopped||expired||!document.fullscreenElement)return;busy=true;"],
  ["const onSubmit=e=>{if(e.target.id==='cp-answer')", "const onSubmit=async e=>{if(e.target.id==='cp-answer')"],
  ["if(!blocked&&!busy&&!expired&&confirm('Submit this assessment? You cannot change your answers afterwards.'))void run('submit');", "if(!blocked&&!busy&&!expired&&!stopped&&await EduvelisDialog.confirm('Submit this assessment? You cannot change your answers afterwards.',{title:'Submit assessment',confirmLabel:'Submit assessment',danger:true})&&!blocked&&!busy&&!expired&&!stopped&&document.fullscreenElement)void run('submit');"],
 ],
 'public/js/eduvelis-ai-grading.js'=>[
  ["if(!confirm('Send the question, marking guidance and student response to the external AI provider? Confirm that your institution authorises this disclosure. Do not proceed if the response contains sensitive or identifying information.'))return;", "if(!await EduvelisDialog.confirm('Send the question, marking guidance and student response to the external AI provider? Confirm that your institution authorises this disclosure. Do not proceed if the response contains sensitive or identifying information.',{title:'External AI disclosure',confirmLabel:'Authorise and request'}))return;if(button.disabled||!button.isConnected)return;"],
 ],
 'resources/views/client-admin/academic/enrolments.blade.php'=>[
  ["alert('Select at least one enrolment.');", "void EduvelisDialog.alert('Select at least one enrolment.',{title:'No enrolments selected'});"],
 ],
 'resources/views/client-admin/cbt/results/grading.blade.php'=>[
  ["if(!confirm('Save these marks and recalculate the result? Corrections to existing marks may withdraw the result.')){e.preventDefault();return;}", "if(!EduvelisDialog.confirmSubmit(e,'Save these marks and recalculate the result? Corrections to existing marks may withdraw the result.',{title:'Save and recalculate marks',confirmLabel:'Save marks'}))return;"],
 ],
 'resources/views/client-admin/cbt/results/index.blade.php'=>[
  ["alert('Select at least one fully graded result.');", "void EduvelisDialog.alert('Select at least one fully graded result.',{title:'No results selected'});"],
  ["if(!confirm('Change student visibility for the selected results?'))e.preventDefault();", "if(!EduvelisDialog.confirmSubmit(e,'Change student visibility for the selected results?',{title:'Change result visibility',confirmLabel:'Apply change'}))return;"],
 ],
];
foreach($patches as $path=>$pairs){if(!isset($files[$path])){$errors[]='Missing required affected file: '.$path;continue;}$s=$files[$path];foreach($pairs as [$old,$new]){if(str_contains($s,$new))continue;if(substr_count($s,$old)!==1){$errors[]='Unrecognised implementation in '.$path.' near '.substr($old,0,85);continue;}$s=str_replace($old,$new,$s);if(preg_match('~\b(?:confirm|alert)\s*\(~',$old))$nativeReplaced++;}$files[$path]=$s;}
$assets=<<<'BLADE'
<!-- eduvelis-interface-accessibility:start -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-contrast.css') }}?v=4811">
<link rel="stylesheet" href="{{ asset('css/eduvelis-dialog.css') }}?v=4811">
<script src="{{ asset('js/eduvelis-dialog.js') }}?v=4811"></script>
<!-- eduvelis-interface-accessibility:end -->
BLADE;
// Change neutral foreground values only (not backgrounds, borders or status colours).
$foreground='~(?<![\w-])(color\s*:\s*)#(?:475569|64748b|334155|0f172a|555|555555|4b5563|6b7280|374151|111827|52525b|71717a|444|444444|666|666666|777|777777|333|333333|999|999999)(?![0-9a-f])~i';
$vars='~(--(?:ev-(?:text|secondary|muted)|em-text-(?:primary|secondary))\s*:\s*)#[0-9a-f]{3,8}\b~i';
$sidebar='~(--ev-sidebar-(?:text|muted)\s*:\s*)#[0-9a-f]{3,8}\b~i';
foreach($files as $path=>$s){
 if(str_ends_with($path,'.css')||str_ends_with($path,'.blade.php')){
  $s=preg_replace($foreground,'${1}#000',$s);$s=preg_replace($vars,'${1}#000',$s);$s=preg_replace($sidebar,'${1}#fff',$s);
  // Only these known dark surfaces use light-gray text. White improves contrast.
  if(str_ends_with($path,'eduvelis-compact.css')||str_ends_with($path,'eduvelis-recovery.css'))$s=preg_replace('~(?<![\w-])(color\s*:\s*)#cbd5e1\b~i','${1}#fff',$s);
  if(str_ends_with($path,'emnex-login.css')){
   $s=preg_replace('~(?<![\w-])(color\s*:\s*)var\(--em-input-border\)~i','${1}#fff',$s);
   $s=preg_replace('~(input::placeholder\s*\{[^}]*?opacity\s*:\s*)\.85~','${1}1',$s);
  }
  // Do not let the older compact override erase the semantic save indicator colour.
  if(str_ends_with($path,'eduvelis-compact.css'))$s=str_replace('#cp-save-status:not([data-error=true])','#cp-save-status:not(.cp-save-indicator):not([data-error=true])',$s);
 }
 if(str_ends_with($path,'.blade.php')&&preg_match('~</head>~i',$s)){
  $heads++;
  if(!str_contains($s,'<!-- eduvelis-interface-accessibility:start -->')){
   if(substr_count(strtolower($s),'</head>')!==1)$errors[]='Unexpected head structure: '.$path;
   else $s=preg_replace('~</head>~i',"\n".$assets."\n</head>",$s,1);
  }elseif(substr_count($s,'<!-- eduvelis-interface-accessibility:start -->')!==1||!str_contains($s,'<!-- eduvelis-interface-accessibility:end -->'))$errors[]='Broken interface asset marker: '.$path;
 }
 $files[$path]=$s;
}
// Cache-bust all affected CSS/JS links, including links in per-page @push blocks.
$knownAssets=[];foreach($files as $path=>$s)if(str_starts_with($path,'public/')&&(str_ends_with($path,'.css')||str_ends_with($path,'.js'))&&($s!==file_get_contents($root.'/'.$path)||in_array($path,['public/js/eduvelis-candidate.js','public/js/eduvelis-ai-grading.js'],true)))$knownAssets[substr($path,7)]=true;
foreach($files as $path=>$s)if(str_ends_with($path,'.blade.php')){
 $s=preg_replace_callback('~\{\{\s*asset\(\s*([\'\"])((?:css|js)/[^\'\"]+)\1\s*\)(?:\s*\.\s*[\'\"]\?v=[^\'\"]*[\'\"])?\s*\}\}(?:\?v=[^\s\'\"<>]+)?~',function($m)use($knownAssets){if(!isset($knownAssets[$m[2]]))return $m[0];return "{{ asset('".$m[2]."') }}?v=4811";},$s);
 $files[$path]=$s;
}
// Audit actual installed first-party scripts and inline handlers, fail closed on unexpected native calls.
foreach($files as $path=>$s){if(!str_ends_with($path,'.js')&&!str_ends_with($path,'.blade.php'))continue;
 if(str_ends_with($path,'eduvelis-dialog.js'))continue;
 if(preg_match_all('~(?<![\w$.>])(?:(?:window|globalThis|self|top|parent)\s*\.\s*)?(?:confirm|alert|prompt)\s*\(~',$s,$m,PREG_OFFSET_CAPTURE))foreach($m[0] as [$match,$offset])$errors[]='Unconverted native dialog: '.$path.':'.(substr_count(substr($s,0,$offset),"\n")+1).' '.$match;
}
foreach($files as $path=>$s)if($s!==file_get_contents($root.'/'.$path))$changes[$path]=$s;
if($errors){fwrite(STDERR,implode(PHP_EOL,array_unique($errors)).PHP_EOL.'No existing project files changed. Review the reported source before retrying.'.PHP_EOL);exit(1);}
if($check){if($changes){fwrite(STDERR,'Stage 4.8.11 is not fully applied: '.count($changes).' file(s) require changes.'.PHP_EOL);exit(1);}echo "PASS: {$heads} HTML entry points, ".count($files)." source files scanned; no remaining direct native alert/confirm/prompt calls in scanned first-party code.".PHP_EOL;exit;}
if(!$changes){echo 'Already installed; no changes necessary.'.PHP_EOL;exit;}
$backup=$root.'/storage/app/eduvelis-interface-backups/'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(3));
foreach($changes as $path=>$s){$dest=$backup.'/'.$path;if(!is_dir(dirname($dest))&&!mkdir(dirname($dest),0755,true))throw new RuntimeException('Cannot create backup directory. No changes written.');if(!copy($root.'/'.$path,$dest))throw new RuntimeException('Cannot back up '.$path.'. No changes written.');}
$written=[];
try{foreach($changes as $path=>$s){$written[]=$path;if(file_put_contents($root.'/'.$path,$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Write failed: '.$path);echo 'Updated '.$path.PHP_EOL;}}catch(Throwable $e){foreach($written as $path)copy($backup.'/'.$path,$root.'/'.$path);throw $e;}
echo count($changes)." files updated; {$nativeReplaced} native dialog calls replaced; {$heads} full-page views checked; ".count($files)." source files scanned.".PHP_EOL;
echo 'Original files: '.$backup.PHP_EOL.'Run php artisan optimize:clear and hard-refresh the browser.'.PHP_EOL;
