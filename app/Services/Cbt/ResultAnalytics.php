<?php
namespace App\Services\Cbt;
use Illuminate\Support\Facades\DB;
final class ResultAnalytics {
 public function __construct(private AssessmentResults $results){}
 public function summary(string $mode,int $exam):array {
  $this->results->exam($mode,$exam);$base=$this->results->rows($mode,['exam'=>$exam]);$final=(clone $base)->where('a.status','submitted')->whereIn('r.status',['graded','published']);
  $stats=(clone $final)->reorder()->select([])->selectRaw('COUNT(*) as graded, COUNT(DISTINCT a.membership_id) as candidates, AVG(r.percentage) as average, MIN(r.percentage) as minimum, MAX(r.percentage) as maximum, SUM(CASE WHEN r.passed = 1 THEN 1 ELSE 0 END) as passed')->first();
  $bands=[];foreach([[0,20],[20,40],[40,60],[60,80],[80,101]] as [$lo,$hi])$bands[]=['label'=>$lo.'–'.($hi===101?'100':'<'.$hi).'%' ,'count'=>(clone $final)->where('r.percentage','>=',$lo)->where('r.percentage','<',$hi)->count()];
  $ids=(clone $final)->reorder()->select('a.id');$items=DB::table('attempt_questions as q')->join('attempt_answers as a',fn($j)=>$j->on('a.attempt_question_id','=','q.id')->on('a.tenant_id','=','q.tenant_id'))->where('q.tenant_id',$this->results->id())->whereIn('q.exam_attempt_id',$ids)->groupBy('q.question_version_id')->selectRaw('q.question_version_id, COUNT(*) as exposures, SUM(CASE WHEN a.score >= q.marks THEN 1 ELSE 0 END) as full_credit, SUM(CASE WHEN a.score > 0 AND a.score < q.marks THEN 1 ELSE 0 END) as partial_credit, SUM(CASE WHEN a.score <= 0 THEN 1 ELSE 0 END) as no_credit, AVG(CASE WHEN q.marks > 0 THEN a.score / q.marks * 100 ELSE NULL END) as average_credit')->orderBy('q.question_version_id');
  return ['stats'=>$stats,'bands'=>$bands,'items'=>$items];
 }
}
