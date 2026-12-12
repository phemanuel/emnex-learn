<?php
namespace App\Services\Cbt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
final class AttemptReview
{
    public static function format(object $q,bool $keys=true,bool $explanations=true,bool $marks=false):array
    {
        $s=AttemptFinalizer::json($q->question_snapshot);$g=AttemptFinalizer::json($q->grading_snapshot);
        $v=AttemptFinalizer::json($q->response)['value']??null;$type=$s['type']??'';
        $choice=in_array($type,['single_choice','multiple_choice','true_false'],true);
        $selected=$choice?array_map('strval',(array)$v):[];$correct=$keys?array_map('strval',(array)($g['correct']??[])):[];
        $options=[];$response=[];$expected=[];
        foreach(array_values($s['options']??[]) as $i=>$o){$id=(string)$o['id'];$label=$i<26?chr(65+$i):(string)($i+1);$text=(string)$o['body'];$picked=in_array($id,$selected,true);$right=in_array($id,$correct,true);$options[]=['label'=>$label,'body'=>$text,'selected'=>$picked,'correct'=>$right];if($picked)$response[]=$label.' — '.$text;if($right)$expected[]=$label.' — '.$text;}
        if(!$choice){$response=is_scalar($v)&&trim((string)$v)!==''?[(string)$v]:[];if($keys&&($type==='fill_blank'||($g['method']??'')==='exact'))$expected=array_map('strval',$g['accepted']??[]);if($keys&&in_array($g['method']??'',['criteria','hybrid'],true))$expected=array_map(fn($c)=>implode(' / ',$c['aliases']),$g['criteria']??[]);}
        $out=['id'=>$q->id,'position'=>$q->position,'section'=>$s['section']??'','body'=>$s['body']??'','type'=>$type,'options'=>$options,'response'=>$response,'expected'=>$expected,'attachments'=>array_map('intval',$s['attachments']??[]),'state'=>$keys?ResultVisibility::classify($q):null,'feedback'=>$keys?($q->feedback??null):null,'explanation'=>$keys&&$explanations?($g['explanation']??null):null];
        if($marks){$out['marks']=$q->marks;$out['score']=$q->score;if($keys){$out['grading_method']=FlexibleGrading::label($type,$g);$out['criteria']=[];if(in_array($g['method']??'',['criteria','hybrid'],true)){ $suggestion=FlexibleGrading::suggestion($g,implode("\n",$response),AttemptFinalizer::units($q->marks));foreach($g['criteria']??[] as $c)$out['criteria'][]=['aliases'=>$c['aliases'],'weight'=>$c['weight'],'matched'=>in_array($c['aliases'][0],$suggestion['matched']??[],true)];}}}
        return $out;
    }
    public function rows(int $tenant,int $attempt,bool $keys=true,bool $explanations=true,bool $marks=false):array
    {
        return DB::table('attempt_questions as q')->leftJoin('attempt_answers as a',fn($j)=>$j->on('a.attempt_question_id','=','q.id')->on('a.tenant_id','=','q.tenant_id'))->where('q.tenant_id',$tenant)->where('q.exam_attempt_id',$attempt)->orderBy('q.position')->get(['q.id','q.position','q.marks','q.question_snapshot','q.grading_snapshot','a.response','a.score','a.feedback'])->map(fn($q)=>self::format($q,$keys,$explanations,$marks))->all();
    }
    public function image(int $tenant,int $attempt,int $question,int $media)
    {
        $q=DB::table('attempt_questions')->where('tenant_id',$tenant)->where('exam_attempt_id',$attempt)->where('id',$question)->firstOrFail();
        abort_unless(in_array($media,array_map('intval',AttemptFinalizer::json($q->question_snapshot)['attachments']??[]),true),404);
        $m=DB::table('media_files')->where('tenant_id',$tenant)->where('id',$media)->where('status','ready')->firstOrFail();
        abort_unless($m->disk==='local'&&in_array($m->mime_type,['image/jpeg','image/png','image/webp'],true)&&Storage::disk('local')->exists($m->path),404);
        return Storage::disk('local')->response($m->path,null,['Content-Type'=>$m->mime_type,'Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff'],'inline');
    }
}
