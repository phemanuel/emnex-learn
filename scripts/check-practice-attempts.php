<?php
require_once __DIR__.'/../app/Services/Cbt/FlexibleGrading.php';require __DIR__.'/../app/Services/Cbt/AttemptFinalizer.php';
require __DIR__.'/../app/Services/Cbt/ResultVisibility.php';
require __DIR__.'/../app/Services/Cbt/CandidateAttemptService.php';
use App\Services\Cbt\{AttemptFinalizer as F,ResultVisibility as R,CandidateAttemptService as C};
$n=0;function check($ok,$name){global $n;if(!$ok)throw new RuntimeException('FAIL: '.$name);$n++;echo "PASS: $name\n";}
check(F::score(['type'=>'multiple_choice'],['correct'=>[2,3]],[3,2],20000,false)===20000,'All selected correct in any order');
check(F::score(['type'=>'multiple_choice'],['correct'=>[2,3]],[2],20000,false)===0,'Incomplete multi-select incorrect');
check(F::score(['type'=>'fill_blank'],['accepted'=>['Lagos']],' lagos ',20000,false)===20000,'Accepted text normalisation');
check(F::score(['type'=>'single_choice'],['correct'=>[2]],[],20000,false)===0,'Blank choice scores zero');
check(F::score(['type'=>'single_choice'],['correct'=>[2],'negative_marks'=>1],[1],20000,false)===0,'Practice does not deduct marks');
check(F::score(['type'=>'single_choice'],['correct'=>[2],'negative_marks'=>1],[1],20000,true)===-10000,'Scheduled negative marking preserved');
check(!R::visible((object)['status'=>'graded','published_at'=>null]),'Unreleased results withheld');
check(R::visible((object)['status'=>'graded','published_at'=>'2026-12-11 12:00:00']),'Released results visible');
$c=(new ReflectionClass(C::class))->newInstanceWithoutConstructor();$m=new ReflectionMethod(C::class,'feedback');
$q=(object)['marks'=>2,'question_snapshot'=>json_encode(['type'=>'single_choice','options'=>[['id'=>1,'body'=>'2'],['id'=>2,'body'=>'3']]]),'grading_snapshot'=>json_encode(['correct'=>[2],'explanation'=>'Subtract then divide'])];
$a=(object)['response'=>'{"value":[1]}'];
$f=$m->invoke($c,$q,$a,['show_explanations'=>false]);check(!$f['correct']&&$f['expected']==='3'&&$f['explanation']===null,'Wrong answer feedback without explanation');
$a->response='{"value":[2]}';$f=$m->invoke($c,$q,$a,['show_explanations'=>true]);check($f['correct']&&$f['explanation']==='Subtract then divide','Correct answer with optional explanation');
echo "$n practice scoring and feedback checks passed.\n";
