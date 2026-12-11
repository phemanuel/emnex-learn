<?php
// Standalone regression check: no Laravel boot or database writes.
require __DIR__.'/../app/Services/Cbt/QuestionRepositoryControls.php';
require __DIR__.'/../app/Services/Cbt/PoolAvailability.php';
use App\Services\Cbt\QuestionRepositoryControls;
use App\Services\Cbt\PoolAvailability;
$c=(new ReflectionClass(QuestionRepositoryControls::class))->newInstanceWithoutConstructor();
$row=fn($kind,$mode,$name,$enabled=true,$status='active')=>(object)['_repository_kind'=>$kind,'id'=>1,'name'=>$name,'access_mode'=>$mode,'is_enabled'=>$enabled,'status'=>$status];
$q=$row('questions','both','');$bank=$row('banks','both','General Mathematics');$subject=$row('subjects','practice','Mathematics');$topic=$row('topics','both','Algebra');
$chain=[$q,$bank,$subject,$topic];
$check=function($ok,$name){if(!$ok)throw new RuntimeException($name);echo "PASS $name\n";};
$d=$c->diagnostic($chain,'exam');
$check($d['kind']==='subjects'&&$d['name']==='Mathematics'&&$d['setting']==='Practice only','Exact parent subject identified');
$check($c->diagnostic($chain,'practice')===null,'Practice remains eligible');
$check($c->exclusionForRows($chain,'exam')===$d['reason'],'Existing eligibility unchanged');
$subject->access_mode='both';$check($c->diagnostic($chain,'exam')===null,'Corrected subject clears restriction');
$bank->is_enabled=false;$check($c->diagnostic($chain,'exam')['kind']==='banks','Disabled bank identified');
$bank->is_enabled=true;$topic->access_mode='exam';$check($c->diagnostic($chain,'practice')['kind']==='topics','Topic access restriction identified');
$q->status='draft';$check($c->diagnostic($chain,'practice')['reason']==='inactive','Inactive precedence preserved');
$check(str_contains(PoolAvailability::guidance(['blockers'=>[$d]]),'Mathematics'),'Publication guidance names blocker');
