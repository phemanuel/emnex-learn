<?php
namespace App\Services\Cbt;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonImmutable;
final class AttemptFinalizer {
 public static function json(mixed $v):array{return is_string($v)?(json_decode($v,true,512,JSON_THROW_ON_ERROR)??[]):($v??[]);}
 public static function utc():string{return CarbonImmutable::now('UTC')->format('Y-m-d H:i:s');}
 public static function units($v):int{return (int)round((float)$v*10000);}
 public static function decimal(int $v):string{return number_format($v/10000,4,'.','');}
 // Scores use fixed four-decimal units. Blank answers never incur a penalty.
 public static function score(array $question,array $grading,mixed $response,int $marks,bool $negative):?int {
  if($response===null||$response===[]||(is_string($response)&&trim($response)===''))return 0;
  if(in_array($question['type'],['essay','short_answer'],true)){if(!in_array(FlexibleGrading::method($question['type'],$grading),['exact','criteria'],true))return null;return FlexibleGrading::suggestion($grading,(string)$response,$marks)['score']??null;}
  if(in_array($question['type'],['single_choice','multiple_choice','true_false'],true)){
   $got=array_map('intval',(array)$response);$want=array_map('intval',$grading['correct']??[]);sort($got);sort($want);$correct=$want!==[]&&$got===$want;
  }elseif($question['type']==='fill_blank'){$normal=fn($x)=>mb_strtolower(trim((string)$x));$correct=in_array($normal($response),array_map($normal,$grading['accepted']??[]),true);}else{throw new \LogicException('Unsupported question type');}
  return $correct?$marks:($negative?-min($marks,max(0,self::units($grading['negative_marks']??0))):0);
 }
 // Caller holds the tenant lock AND owns the DB transaction. No request or tenant context needed for expiry jobs.
 public function finish(int $tenant,int $id,string $reason):void{
  if(!DB::transactionLevel())throw new \LogicException('Finalization requires a transaction');
  $q=fn($t)=>DB::table($t)->where('tenant_id',$tenant);
  $attempt=$q('exam_attempts')->where('id',$id)->lockForUpdate()->firstOrFail();if($attempt->status!=='in_progress')return;
  $settings=self::json($attempt->settings_snapshot);$total=0;$manual=false;$stamp=self::utc();
  foreach($q('attempt_questions')->where('exam_attempt_id',$id)->orderBy('position')->get() as $question){
   $a=$q('attempt_answers')->where('attempt_question_id',$question->id)->first();$response=$a?self::json($a->response)['value']??null:null;
   $score=self::score(self::json($question->question_snapshot),self::json($question->grading_snapshot),$response,self::units($question->marks),!empty($settings['negative_marking']));
   $manual=$manual||$score===null;$total+=$score??0;
   $data=['score'=>$score===null?null:self::decimal($score),'graded_at'=>$score===null?null:$stamp,'updated_at'=>$stamp];
   if($a)$q('attempt_answers')->where('id',$a->id)->update($data);else DB::table('attempt_answers')->insert(['tenant_id'=>$tenant,'attempt_question_id'=>$question->id,'revision'=>0,'created_at'=>$stamp]+$data);
  }
  $max=self::units($attempt->total_marks);$total=max(0,min($max,$total));$pct=$max>0?round(100*$total/$max,4):0;
  $exam=$q('examinations')->where('id',$attempt->examination_id)->firstOrFail();
  $publish=!$manual&&ResultVisibility::policy($exam->settings)['immediate'];
  DB::table('exam_results')->insert(['tenant_id'=>$tenant,'exam_attempt_id'=>$id,'score'=>self::decimal($total),'max_score'=>self::decimal($max),'percentage'=>$pct,'passed'=>!$manual&&$pct>=(float)$settings['pass_mark'],'status'=>$manual?'pending':'graded','published_at'=>$publish?$stamp:null,'created_at'=>$stamp,'updated_at'=>$stamp]);
  $q('exam_attempts')->where('id',$id)->update(['status'=>'submitted','submitted_at'=>$stamp,'updated_at'=>$stamp]);
  DB::table('attempt_events')->insert(['tenant_id'=>$tenant,'exam_attempt_id'=>$id,'event_type'=>'submitted','occurred_at'=>$stamp,'metadata'=>json_encode(['reason'=>$reason,'manual_grading'=>$manual]),'created_at'=>$stamp,'updated_at'=>$stamp]);
 }
}
