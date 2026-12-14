<?php
// Stage 4.9.1.8: visual-only deadline warnings. No assessment state changes.
$root=dirname(__DIR__); $check=in_array('--check',$argv,true); $changes=[];
function fail(string $s):never {fwrite(STDERR,$s."; no existing files changed.\n");exit(1);}
function readSource(string $p):string {global $root;if(!is_file($root.'/'.$p))fail('Missing '.$p);return file_get_contents($root.'/'.$p);}
function patch(string $s,string $old,string $new,string $label):string {if(str_contains($s,$new))return $s;if(substr_count($s,$old)!==1)fail('Unexpected source: '.$label);return str_replace($old,$new,$s);}
function stage(string $p,string $old,string $s):void {global $changes;if($old!==$s)$changes[$p]=$s;}
$p='resources/views/candidate/attempt-content.blade.php';$old=readSource($p);$s=$old;
$s=patch($s,'<div class="cp-timer" id="cp-timer"', '<div class="cp-timer-wrap"><div class="cp-timer" id="cp-timer" data-started="{{ \\Carbon\\CarbonImmutable::parse($attempt->started_at,\'UTC\')->timestamp }}"','timer start data');
$s=patch($s,"{{ \$state['expires_at']===null?'Untimed':'--:--' }}</div><p id=\"cp-save-status\"", "{{ \$state['expires_at']===null?'Untimed':'--:--' }}</div><div id=\"cp-time-warning\" class=\"cp-time-warning\" role=\"status\" aria-live=\"polite\" aria-atomic=\"true\"></div></div><p id=\"cp-save-status\"",'timer warning label');
stage($p,$old,$s);
$p='public/js/eduvelis-candidate.js';$old=readSource($p);$s=$old;
$s=patch($s,'    function initAttempt(){',<<<'JS'
    // eduvelis-timer-warning: presentation only; use the authoritative attempt window.
    function timerWarningLevel(seconds, expiry, started){
        if(seconds===null)return 'normal';
        if(seconds<=0)return 'expired';
        const duration=Number(expiry)-Number(started);
        if(!Number.isFinite(duration)||duration<=0||!Number.isFinite(started)||started<=0)return 'normal';
        const warning=Math.min(duration,300,Math.max(15,Math.ceil(duration*.10)));
        const critical=Math.min(60,Math.max(1,Math.ceil(warning/3)));
        return seconds<=critical?'critical':seconds<=warning?'warning':'normal';
    }
    function initAttempt(){
JS,'warning policy');
$s=patch($s,'        function tick(){if(stopped)return;if(remain===null){timer.textContent=\'Untimed\';return;}',<<<'JS'
        function renderTimerWarning(seconds){
            const level=timerWarningLevel(seconds,clockExpiry,Number(timer.dataset.started));
            if(timer.dataset.timeLevel===level)return;
            timer.dataset.timeLevel=level;
            const label=$('cp-time-warning');
            if(label)label.textContent=level==='critical'?'Time almost up':level==='warning'?'Time running low':level==='expired'?'Time expired':'';
        }
        function tick(){if(stopped)return;if(remain===null){timer.textContent='Untimed';renderTimerWarning(null);return;}
JS,'untimed warning');
$s=patch($s,'if(!seconds&&!expired){expired=true;', 'renderTimerWarning(seconds);if(!seconds&&!expired){expired=true;','timed warning');
stage($p,$old,$s);
$p='public/css/eduvelis-candidate.css';$old=readSource($p);$s=$old;
if(!str_contains($s,'/* eduvelis-timer-warning */'))$s.="\n".<<<'CSS'
/* eduvelis-timer-warning */
.cp-timer-wrap{display:flex;flex-direction:column;align-items:flex-end;gap:4px;min-width:0}
#cp-timer[data-time-level="warning"]{color:#78350f;background:#fef3c7;box-shadow:0 0 0 2px #d97706;animation:cp-time-pulse 2s ease-in-out infinite}
#cp-timer[data-time-level="critical"]{color:#991b1b;background:#fee2e2;box-shadow:0 0 0 2px #b91c1c;animation:cp-time-pulse 2s ease-in-out infinite}
#cp-timer[data-time-level="expired"]{color:#991b1b;background:#fee2e2;box-shadow:0 0 0 2px #b91c1c;animation:none}
.cp-time-warning{font-size:13px;font-weight:700;color:#000;text-align:right;line-height:1.3}
.cp-time-warning:empty{margin:0;min-height:0;line-height:0}
@keyframes cp-time-pulse{0%,100%{outline:2px solid transparent;outline-offset:2px}50%{outline:2px solid currentColor;outline-offset:4px}}
@media(prefers-reduced-motion:reduce){#cp-timer[data-time-level]{animation:none!important}}
CSS;
stage($p,$old,$s);
$p='resources/views/layouts/eduvelis-candidate.blade.php';$old=readSource($p);$s=$old;
foreach(['js/eduvelis-candidate.js','css/eduvelis-candidate.css'] as $asset){$s=preg_replace("~(asset\\('".preg_quote($asset,'~')."'\\)\\s*}})\\?v=[^\"']+~",'${1}?v=4918',$s,-1,$n);if($n!==1)fail('Unexpected candidate asset reference '.$asset);}
stage($p,$old,$s);
if($check){if($changes)fail('Update not installed');echo "PASS: timer warning installed.\n";exit;}
if(!$changes){echo "Already installed.\n";exit;}
$backup=$root.'/storage/app/eduvelis-timer-backups/'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
foreach($changes as $p=>$s){$dest=$backup.'/'.$p;if(!is_dir(dirname($dest))&&!mkdir(dirname($dest),0775,true))fail('Backup directory creation failed');if(!copy($root.'/'.$p,$dest))fail('Backup failed '.$p);}
$written=[];foreach($changes as $p=>$s){if(file_put_contents($root.'/'.$p,$s,LOCK_EX)!==strlen($s)){foreach(array_merge($written,[$p]) as $q)copy($backup.'/'.$q,$root.'/'.$q);fail('Write failed; restoration attempted');}$written[]=$p;}
echo count($changes)." files updated. Backup: $backup\n";
