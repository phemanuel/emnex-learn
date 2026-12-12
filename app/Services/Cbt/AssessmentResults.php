<?php
namespace App\Services\Cbt;
use App\Services\Tenancy\TenantContext;
use App\Services\Authorization\{ModuleAccess,FeatureEntitlementService};
use App\Services\Audit\ActivityLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class AssessmentResults
{
    public function __construct(private TenantContext $ctx,private ModuleAccess $access,private FeatureEntitlementService $features,private ActivityLogService $audit){}
    public function id(): int {return (int)$this->ctx->tenant()->id;}
    public function table(string $table){return DB::table($table)->where('tenant_id',$this->id());}
    public function mode(string $mode): string {abort_unless(in_array($mode,['scheduled','practice'],true),404);return $mode;}
    public function requireMode(string $mode): void { $this->mode($mode);abort_unless($this->features->allows($this->id(),$mode==='scheduled'?'cbt.scheduled_exams':'cbt.practice_tests'),403,'This assessment module is not enabled for your institution. Contact your subscription administrator.');}
    public function exam(string $mode,int $id){$this->requireMode($mode);return $this->table('examinations')->where('mode',$mode)->where('id',$id)->firstOrFail();}
    public function rows(string $mode,array $filters=[]){
        $this->requireMode($mode);
        return DB::table('exam_attempts as a')
            ->join('examinations as e',fn($j)=>$j->on('e.id','=','a.examination_id')->on('e.tenant_id','=','a.tenant_id'))
            ->join('tenant_memberships as m',fn($j)=>$j->on('m.id','=','a.membership_id')->on('m.tenant_id','=','a.tenant_id'))
            ->join('users as u','u.id','=','m.user_id')
            ->leftJoin('candidate_profiles as c',fn($j)=>$j->on('c.membership_id','=','a.membership_id')->on('c.tenant_id','=','a.tenant_id'))
            ->leftJoin('exam_results as r',fn($j)=>$j->on('r.exam_attempt_id','=','a.id')->on('r.tenant_id','=','a.tenant_id'))
            ->where('a.tenant_id',$this->id())->where('e.mode',$mode)
            ->when($filters['exam']??null,fn($q,$v)=>$q->where('e.id',$v))
            ->when($filters['q']??null,fn($q,$v)=>$q->where(fn($s)=>$s->where('u.name','like','%'.$v.'%')->orWhere('c.candidate_number','like','%'.$v.'%')->orWhere('e.title','like','%'.$v.'%')))
            ->when($filters['state']??null,function($q,$v){if($v==='released')$q->whereIn('r.status',['graded','published'])->whereNotNull('r.published_at');elseif($v==='withheld')$q->whereIn('r.status',['graded','published'])->whereNull('r.published_at');elseif($v==='pending')$q->where('r.status','pending');elseif($v==='active')$q->where('a.status','in_progress');})
            ->select('a.id','a.examination_id','a.membership_id','a.attempt_number','a.started_at','a.submitted_at','a.status as attempt_status','e.title','e.code','e.settings','u.name','c.candidate_number','r.score','r.max_score','r.percentage','r.passed','r.status','r.published_at');
    }
    public function questions(array $ids,?int $tenant=null){return DB::table('attempt_questions as q')->leftJoin('attempt_answers as a',fn($j)=>$j->on('a.attempt_question_id','=','q.id')->on('a.tenant_id','=','q.tenant_id'))->where('q.tenant_id',$tenant??$this->id())->whereIn('q.exam_attempt_id',$ids)->orderBy('q.position')->get(['q.exam_attempt_id','q.position','q.marks','q.question_snapshot','q.grading_snapshot','a.response','a.score']);}
    public function counts(array $ids,?int $tenant=null): array {
        if(!$ids)return [];
        $rows=DB::table('attempt_questions as q')->leftJoin('attempt_answers as a',fn($j)=>$j->on('a.attempt_question_id','=','q.id')->on('a.tenant_id','=','q.tenant_id'))->where('q.tenant_id',$tenant??$this->id())->whereIn('q.exam_attempt_id',$ids)->get(['q.exam_attempt_id','q.marks','a.response','a.score']);
        $out=[];foreach($rows->groupBy('exam_attempt_id') as $id=>$group)$out[$id]=ResultVisibility::breakdown($group);return $out;
    }
    public function stats(string $mode,array $filters): array {
        $q=$this->rows($mode,$filters);$final=(clone $q)->whereIn('r.status',['graded','published']);
        return ['attempts'=>(clone $q)->count(),'submitted'=>(clone $q)->whereNotNull('a.submitted_at')->count(),'graded'=>(clone $final)->count(),'average'=>(clone $final)->avg('r.percentage'),'passed'=>(clone $final)->where('r.passed',true)->count(),'pending'=>(clone $q)->where('r.status','pending')->count()];
    }
    private function lock(callable $fn){return DB::transaction(function()use($fn){DB::table('tenants')->where('id',$this->id())->lockForUpdate()->firstOrFail();$this->access->require('admin.dashboard','cbt.core.results_view','cbt.core.results_release');return $fn();},3);}
    public function changePolicy(string $mode,int $id,array $policy,string $reason): void {
        $this->lock(function()use($mode,$id,$policy,$reason){$e=$this->exam($mode,$id);$s=AttemptFinalizer::json($e->settings);$old=ResultVisibility::policy($s);$s['result_visibility']=$policy;
            $this->table('examinations')->where('id',$id)->update(['settings'=>json_encode($s,JSON_THROW_ON_ERROR),'updated_at'=>now()]);
            $changed=0;
            // Turning immediate release on releases existing graded attempts; turning it off withdraws them.
            // An unchanged switch never overrides individual release/withdraw decisions.
            if($old['immediate']!==$policy['immediate']){$q=$this->table('exam_results')->whereIn('exam_attempt_id',$this->table('exam_attempts')->where('examination_id',$id)->where('status','submitted')->select('id'))->whereIn('status',['graded','published']);$q=$policy['immediate']?$q->whereNull('published_at'):$q->whereNotNull('published_at');$changed=$q->update(['published_at'=>$policy['immediate']?AttemptFinalizer::utc():null,'updated_at'=>now()]);}
            $this->audit->record('assessment_results','visibility_changed','Assessment result visibility changed',oldValues:['examination_id'=>$id,'policy'=>$old],newValues:['examination_id'=>$id,'policy'=>$policy,'affected_results'=>$changed,'reason'=>$reason]);
        });
    }
    public function release(string $mode,array $ids,bool $release,string $reason): int {
        return $this->lock(function()use($mode,$ids,$release,$reason){$this->requireMode($mode);$ids=array_values(array_unique(array_map('intval',$ids)));$rows=$this->rows($mode)->whereIn('a.id',$ids)->get();
            if($rows->count()!==count($ids))throw ValidationException::withMessages(['results'=>'Some selected attempts are not available in this institution or assessment category. Refresh and select again.']);
            foreach($rows as $r)if($r->attempt_status!=='submitted'||!ResultVisibility::final($r))throw ValidationException::withMessages(['results'=>'Only submitted, fully graded attempts can be released or withdrawn. Remove pending attempts from the selection.']);
            $q=$this->table('exam_results')->whereIn('exam_attempt_id',$ids);$q=$release?$q->whereNull('published_at'):$q->whereNotNull('published_at');$count=$q->update(['published_at'=>$release?AttemptFinalizer::utc():null,'updated_at'=>now()]);
            $this->audit->record('assessment_results',$release?'released':'withdrawn','Assessment results '.($release?'released':'withdrawn'),oldValues:['release_states'=>$rows->mapWithKeys(fn($r)=>[$r->id=>$r->published_at])->all()],newValues:['attempt_ids'=>$ids,'affected_results'=>$count,'reason'=>$reason]);return $count;
        });
    }
    public function responseReviewAllowed(object $exam): bool {
        return ResultVisibility::policy($exam->settings)['responses'] || $this->reviewAllowed($exam);
    }
    public function reviewAllowed(object $exam): bool {
        // Never expose scheduled answer keys while a scheduled window is still open or future, or an attempt is active.
        if($exam->mode==='practice')return ResultVisibility::policy($exam->settings)['review'];
        return $exam->mode==='scheduled'&&ResultVisibility::policy($exam->settings)['review']
            && !$this->table('exam_schedules')->where('examination_id',$exam->id)->where('status','scheduled')->where('closes_at','>',AttemptFinalizer::utc())->exists()
            && !$this->table('exam_attempts')->where('examination_id',$exam->id)->where('status','in_progress')->exists();
    }
}
