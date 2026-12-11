<?php
namespace App\Services\Cbt;
use Illuminate\Validation\ValidationException;
final class ExaminationMarks {
 public const MARK_RULE='required|numeric|min:0.0001|max:10000|decimal:0,4';
 public const OPTIONAL_MARK_RULE='nullable|numeric|min:0.0001|max:10000|decimal:0,4';
 public const PENALTY_RULE='nullable|numeric|min:0|max:10000|decimal:0,4';
 public static function units($v):int{return (int)round((float)$v*10000);}
 public static function decimal(int $v):string{return number_format($v/10000,4,'.','');}
 public static function label($v):string{return rtrim(rtrim(number_format((float)$v,4,'.',''),'0'),'.');}
 public static function allocation($marks,$penalty):array {
  $m=self::units($marks);$n=$penalty===null?null:self::units($penalty);
  if($m<1||$m>100000000||($n!==null&&($n<0||$n>$m)))throw ValidationException::withMessages(['marks'=>'Enter marks between 0.0001 and 10,000. An explicit negative mark must be between zero and the awarded marks. Open Sections and question selection, then edit the allocation.']);
  return ['marks'=>self::decimal($m),'negative_marks'=>$n===null?null:self::decimal($n)];
 }
 public static function effectivePenalty($marks,$override,$inherited):string{return self::decimal(min(self::units($marks),max(0,self::units($override??$inherited??0))));}
 public static function total($manual,$pools):int{$total=0;foreach($manual as $m)$total+=self::units($m->marks);foreach($pools as $p)$total+=self::units($p->marks)*(int)$p->question_count;return $total;}
}
