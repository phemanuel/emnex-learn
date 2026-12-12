<?php
namespace App\Http\Controllers\ClientAdmin;
use App\Http\Controllers\Controller;
use App\Services\Cbt\{AssessmentResults,ResultVisibility,AttemptFinalizer,AttemptReview};
use App\Services\Tenancy\TenantContext;
use App\Services\Authorization\{ModuleAccess,FeatureEntitlementService};
use Illuminate\Http\Request;

final class AssessmentResultsController extends Controller
{
    public function __construct(private AssessmentResults $results,private TenantContext $ctx){}
    private function url(string $name,array $args=[]):string{return route($this->ctx->routeName('admin.cbt.results.'.$name),['tenantSlug'=>$this->ctx->tenant()->slug]+$args);}
    private function filters(Request $r):array{return $r->validate(['exam'=>'nullable|integer|min:1','q'=>'nullable|string|max:100','state'=>'nullable|in:released,withheld,pending,active']);}
    public function home(){
        $features=app(FeatureEntitlementService::class);$modes=[];foreach(['scheduled'=>'cbt.scheduled_exams','practice'=>'cbt.practice_tests'] as $mode=>$feature)if($features->allows($this->results->id(),$feature))$modes[]=$mode;
        return response()->view('client-admin.cbt.results.home',compact('modes'))->header('Cache-Control','private, no-store');
    }
    public function index(Request $r,string $tenantSlug,string $mode){
        $filters=$this->filters($r);$this->results->requireMode($mode);$exam=empty($filters['exam'])?null:$this->results->exam($mode,(int)$filters['exam']);
        $rows=$this->results->rows($mode,$filters)->orderByDesc('a.id')->paginate(25)->withQueryString();
        $counts=$this->results->counts($rows->pluck('id')->all());$stats=$this->results->stats($mode,$filters);$exams=$this->results->table('examinations')->where('mode',$mode)->orderBy('title')->get(['id','title','code']);
        return response()->view('client-admin.cbt.results.index',compact('mode','filters','exam','rows','counts','stats','exams'))->header('Cache-Control','private, no-store');
    }
    public function detail(string $tenantSlug,string $mode,int $attempt){
        $row=$this->results->rows($mode)->where('a.id',$attempt)->firstOrFail();$counts=$this->results->counts([$attempt])[$attempt]??ResultVisibility::breakdown([]);
        return response()->view('client-admin.cbt.results.detail',compact('row','mode','counts'))->header('Cache-Control','private, no-store');
    }
    public function script(Request $request,string $tenantSlug,string $mode,int $attempt){
        $d=$request->validate(['format'=>'nullable|in:marked,candidate,summary']);$format=$d['format']??'marked';
        $row=$this->results->rows($mode)->where('a.id',$attempt)->firstOrFail();abort_unless($row->attempt_status==='submitted',403,'Only submitted attempts can be printed.');
        $counts=$this->results->counts([$attempt])[$attempt]??ResultVisibility::breakdown([]);
        $review=$format==='summary'?[]:app(AttemptReview::class)->rows($this->results->id(),$attempt,$format==='marked',$format==='marked',$format==='marked');
        $tenant=$this->ctx->tenant();$logo=app(\App\Services\Support\InstitutionBranding::class)->dataUri((int)$tenant->id);
        return response()->view('client-admin.cbt.results.script',compact('row','mode','counts','review','format','tenant','logo'))->header('Cache-Control','private, no-store');
    }
    public function scriptImage(string $tenantSlug,string $mode,int $attempt,int $question,int $media){
        $row=$this->results->rows($mode)->where('a.id',$attempt)->firstOrFail();abort_unless($row->attempt_status==='submitted',403);return app(AttemptReview::class)->image($this->results->id(),$attempt,$question,$media);
    }
    public function policy(Request $r,string $tenantSlug,string $mode,int $exam){
        $d=$r->validate(['immediate'=>'required|boolean','breakdown'=>'required|boolean','review'=>'required|boolean','responses'=>'nullable|boolean','reason'=>'required|string|max:1000']);
        $this->results->changePolicy($mode,$exam,['immediate'=>(bool)$d['immediate'],'breakdown'=>(bool)$d['breakdown'],'review'=>(bool)$d['review'],'responses'=>(bool)($d['responses']??false)],$d['reason']);
        return redirect($this->url('index',['mode'=>$mode,'exam'=>$exam]).'#result-policy')->with('success','Result visibility saved. Existing graded attempts follow the selected release action; submitted answers and scores are unchanged.');
    }
    public function release(Request $r,string $tenantSlug,string $mode){
        $d=$r->validate(['ids'=>'required|array|min:1|max:200','ids.*'=>'required|integer|min:1|distinct','operation'=>'required|in:release,withdraw','reason'=>'required|string|max:1000','exam'=>'nullable|integer|min:1']);
        $count=$this->results->release($mode,$d['ids'],$d['operation']==='release',$d['reason']);
        return redirect($this->url('index',['mode'=>$mode]+(!empty($d['exam'])?['exam'=>$d['exam']]:[])))->with('success',$count.' result(s) '.($d['operation']==='release'?'released':'withdrawn').'. Scores and answers are unchanged.');
    }
    public function export(Request $r,string $tenantSlug,string $mode){
        app(ModuleAccess::class)->require('cbt.advanced_results.export');$filters=$this->filters($r);$this->results->requireMode($mode);if(!empty($filters['exam']))$this->results->exam($mode,(int)$filters['exam']);
        $q=$this->results->rows($mode,$filters);$service=$this->results;$tenant=$service->id();$safe=fn($s)=>is_string($s)&&preg_match('/^[\s]*[=+\-@\t\r]/u',$s)?"'".$s:$s;
        return response()->streamDownload(function()use($q,$service,$tenant,$safe){$f=fopen('php://output','w');fwrite($f,"\xEF\xBB\xBF");fputcsv($f,['Assessment','Student name','Student number','Attempt','Submitted at (UTC)','Time spent (seconds)','Score','Maximum score','Percentage','Fully correct','Total questions','Incorrect','Unanswered','Partial','Status','Visibility'],',','"','');
            $q->orderBy('a.id')->chunkById(100,function($rows)use($f,$service,$tenant,$safe){$counts=$service->counts($rows->pluck('id')->all(),$tenant);foreach($rows as $r){$final=ResultVisibility::final($r);$c=$counts[$r->id]??[];$elapsed=$r->submitted_at?max(0,strtotime($r->submitted_at.' UTC')-strtotime($r->started_at.' UTC')):null;fputcsv($f,array_map($safe,[$r->title,$r->name,$r->candidate_number,$r->attempt_number,$r->submitted_at,$elapsed,$final?$r->score:null,$final?$r->max_score:null,$final?$r->percentage:null,$final?($c['correct']??0):null,$c['total']??0,$final?($c['incorrect']??0):null,$final?($c['unanswered']??0):null,$final?($c['partial']??0):null,$final?($r->passed?'Passed':'Failed'):($r->status??$r->attempt_status),ResultVisibility::visible($r)?'Released':'Not released']),',','"','');}},'a.id','id');fclose($f);
        },'eduvelis-'.$mode.'-results.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'private, no-store']);
    }
}
