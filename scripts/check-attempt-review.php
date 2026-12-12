<?php
require_once __DIR__.'/../app/Services/Cbt/FlexibleGrading.php';require __DIR__.'/../app/Services/Cbt/AttemptFinalizer.php';require __DIR__.'/../app/Services/Cbt/ResultVisibility.php';require __DIR__.'/../app/Services/Cbt/AttemptReview.php';
use App\Services\Cbt\AttemptReview;
$q=(object)['id'=>1,'position'=>2,'marks'=>2,'score'=>0,'question_snapshot'=>json_encode(['type'=>'single_choice','body'=>'Test','options'=>[['id'=>4,'body'=>'Wrong'],['id'=>3,'body'=>'Right']],'attachments'=>[9]]),'grading_snapshot'=>json_encode(['correct'=>[3],'explanation'=>'Reason']),'response'=>json_encode(['value'=>[4]])];
$checks=0;$check=function($ok,$name)use(&$checks){if(!$ok)throw new RuntimeException($name);$checks++;};
$r=AttemptReview::format($q);$check($r['options'][0]['selected'],'selected');$check($r['options'][1]['correct'],'correct');$check($r['expected']===['B — Right'],'shuffled order');$check($r['state']==='incorrect','incorrect');$check(!isset($r['marks']),'student marks hidden');$check($r['attachments']===[9],'attachment');
$r=AttemptReview::format($q,false,false,false);$check(!$r['expected']&&!$r['options'][1]['correct']&&$r['state']===null&&$r['explanation']===null,'no key in response sheet');
$q->question_snapshot=json_encode(['type'=>'fill_blank','body'=>'Test']);$q->grading_snapshot=json_encode(['accepted'=>['0','zero']]);$q->response=json_encode(['value'=>'0']);$q->score=2;$r=AttemptReview::format($q,true,true,true);$check($r['response']===['0']&&$r['expected']===['0','zero'],'typed zero');$check($r['score']===2&&$r['state']==='correct','marked');
$q->response=null;$q->score=null;$r=AttemptReview::format($q);$check($r['state']==='unanswered'&&!$r['response'],'unanswered');
echo "$checks attempt review checks passed.\n";
