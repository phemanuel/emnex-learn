<?php
// Standalone verification: no Laravel installation or database required.
namespace Illuminate\Validation { if(!class_exists(ValidationException::class)){class ValidationException extends \RuntimeException {public static function withMessages(array $m):self{return new self(implode('; ',$m));}}} }
namespace { require __DIR__.'/../app/Services/Cbt/ExaminationMarks.php';require __DIR__.'/../app/Services/Cbt/AttemptFinalizer.php';
use App\Services\Cbt\{ExaminationMarks as M,AttemptFinalizer as A};
$n=0;function check($got,$want){global $n;if($got!==$want)throw new \RuntimeException('Failed: '.var_export($got,true).' != '.var_export($want,true));$n++;}
check(M::allocation(2,null),['marks'=>'2.0000','negative_marks'=>null]);check(M::allocation(2,0),['marks'=>'2.0000','negative_marks'=>'0.0000']);check(M::allocation(2,.25),['marks'=>'2.0000','negative_marks'=>'0.2500']);
foreach([[0,null],[2,3],[2,-1],[10001,null]] as [$m,$p]){try{M::allocation($m,$p);throw new \RuntimeException('Invalid allocation accepted');}catch(\Illuminate\Validation\ValidationException $e){$n++;}}
check(M::effectivePenalty(2,null,.5),'0.5000');check(M::effectivePenalty(1,null,2),'1.0000');check(M::effectivePenalty(2,0,.5),'0.0000');check(M::effectivePenalty(2,.75,.5),'0.7500');
check(M::total([(object)['marks'=>2],(object)['marks'=>1.5]],[(object)['marks'=>2.25,'question_count'=>3]]),102500);
check(A::score(['type'=>'single_choice'],['correct'=>[1],'negative_marks'=>M::effectivePenalty(3,.75,.5)],[2],30000,true),-7500);
check(A::score(['type'=>'single_choice'],['correct'=>[1],'negative_marks'=>.75],[1],30000,true),30000);
check(A::score(['type'=>'single_choice'],['correct'=>[1],'negative_marks'=>.75],[2],30000,false),0);
check(A::score(['type'=>'single_choice'],['correct'=>[1],'negative_marks'=>.75],[],30000,true),0);
echo "$n marks and scoring checks passed.\n";
}
