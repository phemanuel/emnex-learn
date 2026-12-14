<?php
namespace App\Http\Controllers\Candidate;
use App\Http\Controllers\Controller;
use App\Services\Cbt\{AssessmentResults,ResultVisibility,AttemptFinalizer,AttemptReview,StudentPerformance};
use App\Services\Authorization\CandidateAccess;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ResultController extends Controller
{
    public function __construct(private AssessmentResults $results,private CandidateAccess $access,private TenantContext $ctx){}
    private function query(string $mode){
        $this->access->profile();abort_unless($this->access->modeEnabled($this->results->id(),$mode),403,'This assessment module is not available. Contact your institution.');
        return $this->results->rows($mode)->where('a.membership_id',$this->ctx->membership()->id);
    }
    private function present(object $r,?array $counts):array{
        $p=ResultVisibility::policy($r->settings);
        $out=['id'=>$r->id,'title'=>$r->title,'code'=>$r->code,'attempt'=>$r->attempt_number,'submitted'=>$r->submitted_at,'status'=>$r->attempt_status,'visible'=>false,'message'=>ResultVisibility::studentMessage($r,$r->attempt_status)];
        if($r->attempt_status==='submitted'&&ResultVisibility::visible($r))$out=array_replace($out,['visible'=>true,'message'=>'Your result is available.','score'=>$r->score,'max'=>$r->max_score,'percentage'=>$r->percentage,'passed'=>(bool)$r->passed,'counts'=>$p['breakdown']?$counts:null]);
        return $out;
    }
    public function index(Request $request,string $tenantSlug){
        $d=$request->validate(['mode'=>'nullable|in:scheduled,practice']);$modes=array_values(array_filter(['scheduled','practice'],fn($m)=>$this->access->modeEnabled($this->results->id(),$m)));abort_if(!$modes,403);$mode=$d['mode']??$modes[0];
        // Serialise visibility reads with finalisation and release actions; never give raw result rows to student templates.
        return DB::transaction(function()use($mode,$modes){DB::table('tenants')->where('id',$this->results->id())->lockForUpdate()->firstOrFail();$performance=StudentPerformance::forCandidate($this->query($mode));$rows=$this->query($mode)->orderByDesc('a.id')->paginate(15)->withQueryString();$visible=$rows->getCollection()->filter(fn($r)=>$r->attempt_status==='submitted'&&ResultVisibility::visible($r)&&ResultVisibility::policy($r->settings)['breakdown']);$counts=$this->results->counts($visible->pluck('id')->all());$rows->setCollection($rows->getCollection()->map(fn($r)=>$this->present($r,$counts[$r->id]??null)));return response()->view('candidate.results',compact('rows','mode','modes','performance'))->header('Cache-Control','private, no-store');},3);
    }
    public function show(string $tenantSlug,string $mode,int $attempt){
        return DB::transaction(function()use($mode,$attempt){DB::table('tenants')->where('id',$this->results->id())->lockForUpdate()->firstOrFail();$r=$this->query($mode)->where('a.id',$attempt)->firstOrFail();$exam=$this->results->exam($mode,$r->examination_id);$visible=$r->attempt_status==='submitted'&&ResultVisibility::visible($r);$counts=$visible&&ResultVisibility::policy($r->settings)['breakdown']?($this->results->counts([$attempt])[$attempt]??null):null;$item=$this->present($r,$counts);$review=[];
            $keysAllowed=$visible&&$this->results->reviewAllowed($exam);
            $reviewAllowed=$visible&&($keysAllowed||ResultVisibility::policy($exam->settings)['responses']);
            $keysDeferred=$reviewAllowed&&!$keysAllowed&&ResultVisibility::policy($exam->settings)['review'];
            if($reviewAllowed)$review=app(AttemptReview::class)->rows($this->results->id(),$attempt,$keysAllowed,$mode==='scheduled'||!empty(AttemptFinalizer::json($exam->settings)['show_explanations']));
            return response()->view('candidate.result-detail',compact('item','mode','review','reviewAllowed','keysAllowed','keysDeferred'))->header('Cache-Control','private, no-store');},3);
    }
    public function reviewImage(string $tenantSlug,string $mode,int $attempt,int $question,int $media){
        return DB::transaction(function()use($mode,$attempt,$question,$media){DB::table('tenants')->where('id',$this->results->id())->lockForUpdate()->firstOrFail();$r=$this->query($mode)->where('a.id',$attempt)->firstOrFail();$exam=$this->results->exam($mode,$r->examination_id);abort_unless($r->attempt_status==='submitted'&&ResultVisibility::visible($r)&&$this->results->responseReviewAllowed($exam),403);return app(AttemptReview::class)->image($this->results->id(),$attempt,$question,$media);},3);
    }
}
