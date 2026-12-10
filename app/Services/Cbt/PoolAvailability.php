<?php
namespace App\Services\Cbt;

/** Read-only inventory and version selection, scoped by ExaminationService. */
final class PoolAvailability
{
    public const AUTO_TYPES = ['single_choice','multiple_choice','true_false','fill_blank'];
    public function __construct(private ExaminationService $db, private QuestionRepositoryControls $controls) {}
    public function inspect(int $bankId, ?int $topicId, ?string $difficulty, string $mode): array
    {
        abort_unless(in_array($mode,['exam','practice'],true),422);
        $bank=$this->db->row('question_banks',$bankId);
        if($topicId){$topic=$this->db->row('topics',$topicId);if($topic->subject_id!=$bank->subject_id)$this->db->fail('Topic must belong to the selected bank subject.');}
        $query=$this->db->table('questions')->where('question_bank_id',$bankId);
        $total=(clone $query)->count();
        $counts=['inactive'=>0,'disabled'=>0,'access'=>0,'missing_version'=>0,'unsupported_type'=>0];
        $matched=0;$eligible=0;$versions=[];
        $query->when($topicId,fn($q)=>$q->where('topic_id',$topicId))->when($difficulty,fn($q)=>$q->where('difficulty',$difficulty));
        // Keep one bank chain and one topic chain per report, and fetch latest
        // version metadata in chunks instead of querying each question separately.
        $bankChain=$this->controls->chain('banks',$bankId);$topicChains=[];
        $query->chunkById(250,function($rows)use($mode,$bankChain,&$topicChains,&$counts,&$matched,&$eligible,&$versions){
            $candidateIds=[];
            foreach($rows as $q){
                $matched++;
                if($q->topic_id&&!isset($topicChains[$q->topic_id]))$topicChains[$q->topic_id]=$this->controls->chain('topics',(int)$q->topic_id);
                $chain=array_merge([$q],$bankChain,$topicChains[$q->topic_id]??[]);
                $reason=$this->controls->exclusionForRows($chain,$mode);
                if($reason!==null){$counts[$reason]++;continue;}
                $candidateIds[]=$q->id;
            }
            if(!$candidateIds)return;
            $latest=$this->db->table('question_versions')->whereIn('question_id',$candidateIds)->selectRaw('question_id, MAX(version) as latest_version')->groupBy('question_id');
            $found=\Illuminate\Support\Facades\DB::table('question_versions as v')->joinSub($latest,'latest',fn($j)=>$j->on('v.question_id','=','latest.question_id')->on('v.version','=','latest.latest_version'))->where('v.tenant_id',$this->db->id())->select('v.id','v.question_id','v.type')->get()->keyBy('question_id');
            foreach($candidateIds as $qid){
                $v=$found->get($qid);
                if(!$v){$counts['missing_version']++;continue;}
                if($mode==='practice'&&!in_array($v->type,self::AUTO_TYPES,true)){$counts['unsupported_type']++;continue;}
                $eligible++;if($eligible<=10000)$versions[$qid]=$v->id;
            }
        });
        return ['total'=>$total,'matched'=>$matched,'filtered_out'=>$total-$matched,'eligible'=>$eligible,'excluded'=>$counts,'versions'=>$versions,'pool_limit'=>10000];
    }
}
