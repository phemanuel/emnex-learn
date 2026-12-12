<?php
namespace App\Http\Controllers\Candidate;
use App\Http\Controllers\Controller;
use App\Services\Cbt\CandidateAttemptService;
use App\Services\Authorization\CandidateAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
final class PortalController extends Controller {
 public function __construct(private CandidateAttemptService $engine,private CandidateAccess $access){}
 private function url(string $name,array $args=[]){return route('candidate.'.$name,['tenantSlug'=>request()->route('tenantSlug')]+$args);}
 public function home(){
  $profile=$this->access->profile();$tenant=$this->engine->id();$cbt=$this->access->cbtEnabled($tenant);$learning=$this->access->learningEnabled($tenant);
  return view('candidate.home',['profile'=>$profile,'cbt'=>$cbt,'learning'=>$learning,'assessments'=>$cbt?$this->engine->listing():[]]);
 }
 public function cbt(){abort_unless($this->access->cbtEnabled($this->engine->id()),403,'CBT is not available in your institution. Contact your administrator.');return view('candidate.cbt',['profile'=>$this->access->profile(),'assessments'=>$this->engine->listing(),'attempts'=>$this->engine->attempts()->orderByDesc('id')->limit(50)->get(),'titles'=>$this->engine->table('examinations')->whereIn('id',$this->engine->assignments()->select('examination_id'))->pluck('title','id')]);}
 public function learning(){return view('candidate.learning',['learning'=>$this->access->learningEnabled($this->engine->id())]);}
 public function profile(){return view('candidate.profile',['profile'=>$this->access->profile(),'academic'=>$this->engine->academicProfile()]);}
 public function details(string $tenantSlug,int $exam){$e=$this->engine->assessment($exam);$a=$this->engine->assignments()->where('examination_id',$exam)->firstOrFail();$schedule=$a->exam_schedule_id?$this->engine->table('exam_schedules')->where('id',$a->exam_schedule_id)->where('examination_id',$exam)->first():null;return view('candidate.details',['exam'=>$e,'schedule'=>$schedule,'availability'=>$this->engine->availability($e,$a,$schedule),'summary'=>$this->engine->summary($exam),'attempts'=>$this->engine->attempts()->where('examination_id',$exam)->orderByDesc('id')->get()]);}
 private function resultUrl(string $tenantSlug,int $attempt,int $exam):string{return route('candidate.results.show',['tenantSlug'=>$tenantSlug,'mode'=>$this->engine->assessment($exam)->mode,'attempt'=>$attempt]);}
 public function start(Request $r,string $tenantSlug,int $exam){$d=$r->validate(['request_id'=>'nullable|string|regex:/^[a-zA-Z0-9-]{16,80}$/']);$url=$this->url('attempt',['attempt'=>$this->engine->start($exam,$d['request_id']??null)]);return $r->expectsJson()?response()->json(['url'=>$url])->header('Cache-Control','private, no-store'):redirect($url);}
 public function attempt(Request $r,string $tenantSlug,int $attempt){
  $d=$r->validate(['position'=>'nullable|integer|min:1|max:1000']);$page=$this->engine->page($attempt,isset($d['position'])?(int)$d['position']:null);$state=$page['state'];
  if($state['status']==='submitted'){$url=$this->resultUrl($tenantSlug,$attempt,$page['attempt']->examination_id);return $r->expectsJson()?response()->json(['status'=>'submitted','url'=>$url])->header('Cache-Control','private, no-store'):redirect($url);}
  if($r->expectsJson())return response()->json(['status'=>$page['question']?'in_progress':'unavailable','html'=>view('candidate.attempt-content',$page)->render(),'url'=>$this->url('attempt',['attempt'=>$attempt,'position'=>$page['question']['position']??null]),'state'=>$state])->header('Cache-Control','private, no-store');
  return response()->view('candidate.attempt',$page)->header('Cache-Control','private, no-store');
 }
 public function save(Request $r,string $tenantSlug,int $attempt){$d=$r->validate(['question'=>'required|integer|min:1','revision'=>'required|integer|min:0','flag'=>'nullable|boolean','action'=>'required|in:save,next,previous,check','request_id'=>'nullable|string|regex:/^[a-zA-Z0-9-]{16,80}$/']);$result=$this->engine->save($attempt,(int)$d['question'],(int)$d['revision'],$r->input('response'),!empty($d['flag']),$d['action'],$d['request_id']??null);if($r->expectsJson())return response()->json($result)->header('Cache-Control','private, no-store');return redirect($this->url('attempt',['attempt'=>$attempt,'position'=>$result['position']??1]));}
 public function heartbeat(Request $r,string $tenantSlug,int $attempt){$d=$r->validate(['events'=>'nullable|array|max:3','events.*'=>'in:tab_hidden,fullscreen_exit,window_blur']);return response()->json($this->engine->touch($attempt,$d['events']??[]))->header('Cache-Control','private, no-store');}
 public function submit(Request $r,string $tenantSlug,int $attempt){$this->engine->submit($attempt);$url=$this->url('attempt',['attempt'=>$attempt]);return $r->expectsJson()?response()->json(['status'=>'submitted','url'=>$url])->header('Cache-Control','private, no-store'):redirect($url);}
 public function image(string $tenantSlug,int $attempt,int $question,int $media){$m=$this->engine->attachment($attempt,$question,$media);abort_unless(Storage::disk('local')->exists($m->path),404);return Storage::disk('local')->response($m->path,null,['Content-Type'=>$m->mime_type,'Cache-Control'=>'private, no-store'],'inline');}
}
