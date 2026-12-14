<?php
require dirname(__DIR__).'/app/Services/Cbt/ExamAttendance.php';
use App\Services\Cbt\ExamAttendance as A;
$n=0;$check=function($v,$label)use(&$n){if(!$v)throw new RuntimeException('FAIL '.$label);echo 'PASS '.$label.PHP_EOL;$n++;};
$s=(object)['status'=>'scheduled','exam_status'=>'published','opens_at'=>'2026-12-15 09:00:00','closes_at'=>'2026-12-15 11:00:00'];
$record=['record'=>true,'correct'=>false,'export'=>false];$correct=['record'=>true,'correct'=>true,'export'=>true];
$w=fn($at)=>A::window($s,'2026-12-15 '.$at);
$check(!$w('07:59:59')['present'],'too early rejected');$check($w('08:00:00')['present'],'check-in opens one hour before');$check(!$w('08:59:59')['absent'],'absent unavailable before opening');$check($w('09:00:00')['absent'],'absent allowed at opening');$check(!$w('11:00:00')['present']&&$w('11:00:00')['historical'],'close boundary');
$check(A::changeAllowed('pending','present',$w('08:00:00'),$record),'normal check-in');$check(!A::changeAllowed('present','absent',$w('09:00:00'),$record),'correction permission required');$check(A::changeAllowed('present','absent',$w('09:00:00'),$correct),'authorised correction');$check(A::changeAllowed('absent','pending',$w('09:00:00'),$correct),'reset to not recorded');$check(!A::changeAllowed('pending','present',$w('11:00:00'),$record),'post-close recording denied');$check(A::changeAllowed('pending','present',$w('11:00:00'),$correct),'historical correction allowed');$check(!A::changeAllowed('present','present',$w('09:00:00'),$correct),'no-op');
$s->exam_status='suspended';$check(!$w('09:00:00')['present'],'suspended exam cannot accept live attendance');
foreach(['=1+1',' +1','@SUM(A1)','-2',"\tfoo"] as $v)$check(A::csvText($v)==="'".$v,'spreadsheet protection '.json_encode($v));$check(A::csvText('EDTEST002')==='EDTEST002','candidate number retained');
$root=dirname(__DIR__);$p=require $root.'/config/eduvelis-permissions.php';foreach(['view','record','correct','export','manage'] as $a)$check(in_array('cbt.exam_centres.attendance_'.$a,$p['implemented_feature_permissions'],true),'registered permission '.$a);
$service=file_get_contents($root.'/app/Services/Cbt/ExamAttendance.php');foreach(['ownDuties()','ownRoster(','lockForUpdate()','whereIn(\'x.id\'','attendance_changed','versions','DB::transaction','cbt.scheduled_exams'] as $a)$check(str_contains($service,$a),'structural '.$a);
$check(!str_contains($service,'cbt.exam_monitoring'),'independent of live monitoring entitlement');
echo "$n checks passed (pure logic and structural tests only).\n";
