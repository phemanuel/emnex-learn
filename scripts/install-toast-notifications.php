<?php
/** Inject shared notification assets into actual installed full-page views, without replacing layouts. */
declare(strict_types=1);
$root=dirname(__DIR__);$check=in_array('--check',$argv,true);$changes=[];$errors=[];$count=0;
$assets=<<<'BLADE'
<!-- eduvelis-toast:assets -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-toast.css') }}?v=4912">
<script src="{{ asset('js/eduvelis-toast.js') }}?v=4912" defer></script>
BLADE;
$feed="<!-- eduvelis-toast:feed -->\n@include('components.eduvelis.toast-feed')";
$required=['public/css/eduvelis-toast.css','public/js/eduvelis-toast.js','resources/views/components/eduvelis/toast-feed.blade.php'];
foreach($required as $p)if(!is_file($root.'/'.$p))$errors[]='Missing asset: '.$p;
foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/resources/views',FilesystemIterator::SKIP_DOTS)) as $f){
 if(!$f->isFile()||$f->isLink()||!str_ends_with($f->getFilename(),'.blade.php'))continue;
 $path=str_replace('\\','/',substr($f->getPathname(),strlen($root)+1));$old=file_get_contents($f->getPathname());$s=$old;
 if(!preg_match('~</head>~i',$s)||!preg_match('~</body>~i',$s))continue;
 // Printable documents do not carry transient application notifications.
 if($path==='resources/views/client-admin/cbt/results/script.blade.php')continue;
 $count++;
 if(substr_count(strtolower($s),'</head>')!==1||substr_count(strtolower($s),'</body>')!==1){$errors[]='Unexpected full-page structure: '.$path;continue;}
 foreach(['eduvelis-toast:assets'=>[$assets,'</head>'],'eduvelis-toast:feed'=>[$feed,'</body>']] as $marker=>[$snippet,$end]){
  if(str_contains($s,$marker)){if(substr_count($s,$snippet)!==1)$errors[]='Modified notification marker: '.$path;continue;}
  $s=str_ireplace($end,"\n".$snippet."\n".$end,$s);
 }
 if($s!==$old)$changes[$path]=$s;
}
if($count<6)$errors[]='Expected shared layouts were not found; check project root.';
// Known asynchronous failures. Keep every existing inline message, retry control and status.
$patches=[
 'public/js/eduvelis-ai-grading.js'=>[
  ["output.textContent=error.message||'Suggestion unavailable. Grade manually.';","output.textContent=error.message||'Suggestion unavailable. Grade manually.';window.EduvelisToast?.error(output.textContent);"],
  ["Review this suggestion and enter the final mark yourself.`;","Review this suggestion and enter the final mark yourself.`;window.EduvelisToast?.success('AI suggestion received. Review it before awarding marks.');"],
 ],
 'public/js/eduvelis-clients.js'=>[
  ["reset(); message.textContent=error.message || 'Quote unavailable.';","reset(); message.textContent=error.message || 'Quote unavailable.';window.EduvelisToast?.error(message.textContent,{key:'quote-error'});"],
  ["token.value=data.token; submit.disabled=false;","token.value=data.token; submit.disabled=false;window.EduvelisToast?.clear('quote-error');"],
 ],
 'public/js/eduvelis-pool-availability.js'=>[
  ["latest=result;draw();","latest=result;draw();window.EduvelisToast?.clear(root);"],
  ["Server validation still applies.';if(button)","Server validation still applies.';window.EduvelisToast?.error(report.textContent,{key:root});if(button)"],
 ],
 'public/js/eduvelis-monitoring.js'=>[
  ["status.textContent='Updated '+new Date().toLocaleTimeString();","status.textContent='Updated '+new Date().toLocaleTimeString();window.EduvelisToast?.clear('monitor-refresh');"],
  ["status.textContent='Refresh failed; displayed data may be stale.';","status.textContent='Refresh failed; displayed data may be stale.';window.EduvelisToast?.warning(status.textContent,{key:'monitor-refresh'});"],
 ],
 'public/js/eduvelis-candidate.js'=>[
  ["el.textContent=message;el.hidden=false;}}","el.textContent=message;el.hidden=false;window.EduvelisToast?.error(message,{key:'assessment-entry'});}}"],
  ["entering=true;const button=e.target;","entering=true;window.EduvelisToast?.clear('assessment-entry');const button=e.target;"],
  ["el.dataset.state=state;}};","el.dataset.state=state;if(error)window.EduvelisToast?.error(message,{key:'assessment-save'});else window.EduvelisToast?.clear('assessment-save');}};"],
  ["$('cp-recover').hidden=!recover;}","$('cp-recover').hidden=!recover;if(message)window.EduvelisToast?.show(error?'error':'info',message,{key:'assessment-request'});else window.EduvelisToast?.clear('assessment-request');}"],
  ["$('cp-monitor-notice').hidden=!w.textContent;}","$('cp-monitor-notice').hidden=!w.textContent;if(w.textContent)window.EduvelisToast?.warning(w.textContent,{key:'assessment-monitor-warning'});else window.EduvelisToast?.clear('assessment-monitor-warning');}"],
 ],
 'public/js/eduvelis-passwords.js'=>[
  ["textContent='Copied.';","textContent='Copied.';window.EduvelisToast?.success('Password copied.');"],
  ["textContent='Select and copy the password manually.';","textContent='Select and copy the password manually.';window.EduvelisToast?.warning('Select and copy the password manually.');"],
 ],
];
foreach($patches as $p=>$pairs){
 if(!is_file($root.'/'.$p)){$errors[]='Missing installed script: '.$p;continue;}
 $old=file_get_contents($root.'/'.$p);$s=$old;
 foreach($pairs as [$from,$to]){if(str_contains($s,$to))continue;if(substr_count($s,$from)!==1){$errors[]='Unrecognised script variant: '.$p.' near '.substr($from,0,80);continue;}$s=str_replace($from,$to,$s);}
 if($s!==$old)$changes[$p]=$s;
}
// Refresh browser cache for changed scripts, including on reinstallation.
foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/resources/views',FilesystemIterator::SKIP_DOTS)) as $f){
 if(!$f->isFile()||$f->isLink()||!str_ends_with($f->getFilename(),'.blade.php'))continue;
 $p=str_replace('\\','/',substr($f->getPathname(),strlen($root)+1));$old=file_get_contents($f->getPathname());$s=$changes[$p]??$old;
 $s=preg_replace_callback('~\{\{\s*asset\(\s*([\'"])(js/[^\'"]+)\1\s*\)(?:\s*\.\s*[\'"]\?v=[^\'"]*[\'"])?\s*\}\}(?:\?v=[^\s\'"<>]+)?~',function($m)use($patches){return isset($patches['public/'.$m[2]])?"{{ asset('".$m[2]."') }}?v=4912":$m[0];},$s);
 if($s!==$old)$changes[$p]=$s;
}
if($errors){fwrite(STDERR,implode(PHP_EOL,$errors).PHP_EOL.'No existing project files modified.'.PHP_EOL);exit(1);}
if($check){if($changes){fwrite(STDERR,count($changes).' files still require notification changes.'.PHP_EOL);exit(1);}echo "PASS: $count full-page views and ".count($patches)." asynchronous scripts checked.".PHP_EOL;exit;}
if(!$changes){echo 'Already installed.'.PHP_EOL;exit;}
$backup=$root.'/storage/app/eduvelis-toast-backups/'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(3));
foreach($changes as $p=>$s){$dest=$backup.'/'.$p;if(!is_dir(dirname($dest))&&!mkdir(dirname($dest),0755,true))throw new RuntimeException('Backup directory could not be created.');if(!copy($root.'/'.$p,$dest))throw new RuntimeException('Backup failed: '.$p);}
$written=[];try{foreach($changes as $p=>$s){$written[]=$p;if(file_put_contents($root.'/'.$p,$s,LOCK_EX)!==strlen($s))throw new RuntimeException('Write failed: '.$p);}}catch(Throwable $e){foreach($written as $p)copy($backup.'/'.$p,$root.'/'.$p);throw $e;}
echo count($changes)." files updated; $count full-page views; ".count($patches)." asynchronous scripts.\nBackups: $backup\n";
