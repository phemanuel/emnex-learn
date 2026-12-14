<?php
// Stage 4.9.1.7: narrowly patch installed sources, preserving prior updates.
$root=dirname(__DIR__); $check=in_array('--check',$argv,true); $changes=[];
function fail(string $message): never {fwrite(STDERR,$message."; no existing files changed.\n");exit(1);}
function patch(string $s,string $old,string $new,string $label): string {
 if(str_contains($s,$new))return $s;
 if(substr_count($s,$old)!==1)fail('Unexpected source: '.$label);
 return str_replace($old,$new,$s);
}
function readSource(string $p): string {global $root; if(!is_file($root.'/'.$p))fail('Missing '.$p);return file_get_contents($root.'/'.$p);}
function stage(string $p,string $old,string $new): void {global $changes;if($old!==$new)$changes[$p]=$new;}
$p='routes/eduvelis-candidate.php';$old=readSource($p);$s=$old;
foreach(['start'=>['10','assessments/{exam}/start'],'save'=>['120','attempts/{attempt}/save'],'heartbeat'=>['30','attempts/{attempt}/heartbeat'],'submit'=>['10','attempts/{attempt}/submit']] as $name=>[$limit,$uri]){
 $pattern="~(Route::post\\('".preg_quote($uri,'~')."'[^;]*?->middleware\\(')throttle:".$limit.",1('\\))~";
 $new='throttle:'.$limit.',1,eduvelis-candidate-'.$name.':';
 if(substr_count($s,$new)===1)continue;
 $s=preg_replace($pattern,'${1}'.$new.'${2}',$s,-1,$count);
 if($count!==1)fail('Unexpected candidate route '.$name);
}
stage($p,$old,$s);
$p='public/js/eduvelis-candidate.js';$old=readSource($p);$s=$old;
$s=patch($s,'            let data;try{data=await r.json();}',<<<'JS'
            if(r.status===429){const raw=r.headers.get('Retry-After');const seconds=raw!==null&&/^\d+$/.test(raw)?Number(raw):raw?Math.ceil((Date.parse(raw)-Date.now())/1000):60;const retryAfter=Number.isFinite(seconds)?Math.max(1,seconds):60;throw Object.assign(Error('The server is limiting requests. Try again in '+retryAfter+' seconds.'),{status:429,retryAfter});}
            let data;try{data=await r.json();}
JS,'HTTP 429 handling');
$s=patch($s,'let remain=null, base=performance.now(), clockExpiry=null, lastServer=-1;','let remain=null, base=performance.now(), clockExpiry=null, lastServer=-1, submitRetryAt=0, submitRetryTimer=null;','retry state');
$s=patch($s,"const note=(message,error=false,state=error?'error':'idle')=>", "const note=(message,error=false,state=error?'error':'idle',notify=true)=>",'status function');
$s=patch($s,"if(error)window.EduvelisToast?.error(message,{key:'assessment-save'});else window.EduvelisToast?.clear('assessment-save');", "if(error&&notify)window.EduvelisToast?.error(message,{key:'assessment-save'});else window.EduvelisToast?.clear('assessment-save');",'single submission toast');
$s=patch($s,"function notice(message='',retry=null,recover=false,error=true){retryTask=retry;", "function notice(message='',retry=null,recover=false,error=true){clearTimeout(submitRetryTimer);submitRetryTimer=null;if($('cp-retry'))$('cp-retry').disabled=false;retryTask=retry;",'retry reset');
$s=patch($s,"note('Connection unavailable — check your internet. Timer continues.',true,'connection');", "note(e.status===429?'Server request limit reached. Monitoring will retry automatically; timer continues.':'Connection unavailable — check your internet. Timer continues.',true,'connection');",'heartbeat message');
$s=patch($s,<<<'JS'
                    catch(e){blocked=true;note('Submission not confirmed — retry',true);notice('Submission not confirmed. Retry safely; if already submitted, the server will return your existing result.',()=>retrySubmit(),true);}
JS,<<<'JS'
                    catch(e){blocked=true;
                        if(e.status===429){submitRetryAt=Date.now()+e.retryAfter*1000;note('Server request limit reached',true,'error',false);notice('Submission temporarily rate-limited by the server. Retry will become available in '+e.retryAfter+' seconds. Your confirmed answers are retained; the exam timer continues.',()=>retrySubmit(),false);const retry=$('cp-retry');if(retry)retry.disabled=true;submitRetryTimer=setTimeout(()=>{if(!stopped&&$('cp-retry'))$('cp-retry').disabled=false;},e.retryAfter*1000);}
                        else if([401,403,419,422].includes(e.status)){note('Submission rejected by the server',true,'error',false);notice(e.status===419||e.status===401?'Session expired. Sign in again and reopen this assessment. Your confirmed answers are retained.':e.status===403?'Submission not authorised. Contact your invigilator.':'Submission validation failed. Reload the saved question or contact your invigilator.',null,true);}
                        else {note('Submission not confirmed — retry',true,'error',false);notice('Submission not confirmed. Retry safely; if already submitted, the server will return your existing result.',()=>retrySubmit(),true);}
                    }
JS,'submission failure classification');
$s=patch($s,"async function retrySubmit(){blocked=false;await run('submit');}","async function retrySubmit(){if(busy||stopped||expired||Date.now()<submitRetryAt||!document.fullscreenElement)return;blocked=false;await run('submit');}",'retry guard');
$s=patch($s,'stop(){stopped=true;clearInterval(retryTimer);','stop(){stopped=true;clearTimeout(submitRetryTimer);clearInterval(retryTimer);','retry cleanup');
stage($p,$old,$s);
$p='resources/views/layouts/eduvelis-candidate.blade.php';$old=readSource($p);$s=preg_replace("~(asset\\('js/eduvelis-candidate\\.js'\\)\\s*}})\\?v=[^\"']+~",'${1}?v=4917',$old,-1,$n);if($n!==1)fail('Unexpected candidate asset reference');stage($p,$old,$s);
if($check){if($changes)fail('Update not installed');echo "PASS: isolated candidate rate limits and submission feedback installed.\n";exit;}
if(!$changes){echo "Already installed.\n";exit;}
$backup=$root.'/storage/app/eduvelis-submission-backups/'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
foreach($changes as $p=>$s){$dest=$backup.'/'.$p;if(!is_dir(dirname($dest))&&!mkdir(dirname($dest),0775,true))fail('Backup directory creation failed');if(!copy($root.'/'.$p,$dest))fail('Backup failed '.$p);}
$written=[];foreach($changes as $p=>$s){if(file_put_contents($root.'/'.$p,$s,LOCK_EX)!==strlen($s)){foreach(array_merge($written,[$p]) as $q)copy($backup.'/'.$q,$root.'/'.$q);fail('Write failed; restoration attempted');}$written[]=$p;}
echo count($changes)." files updated. Backup: $backup\n";
