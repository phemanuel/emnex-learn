<?php
namespace App\Http\Controllers\ClientAdmin;
use App\Http\Controllers\Controller;
use App\Services\Cbt\PracticeService;
use App\Services\Tenancy\TenantContext;
use App\Services\Academic\AcademicStructure;
use Illuminate\Http\Request;
final class PracticeController extends Controller {
 public function __construct(private PracticeService $service,private TenantContext $ctx,private AcademicStructure $academic){}
 private function url(string $n,array $p=[]){return route($this->ctx->routeName('admin.cbt.practice.'.$n),['tenantSlug'=>$this->ctx->tenant()->slug]+$p);}
 public function availability(Request $r){
  $d=$r->validate(['bank_id'=>'required|integer|min:1','topic_id'=>'nullable|integer|min:1','difficulty'=>'nullable|in:easy,medium,hard']);
  $report=app(\App\Services\Cbt\PoolAvailability::class)->inspect((int)$d['bank_id'],empty($d['topic_id'])?null:(int)$d['topic_id'],$d['difficulty']??null,'practice');unset($report['versions']);
  $access=app(\App\Services\Authorization\ModuleAccess::class);
  $canView=$access->allows('cbt.question_bank.view');
  $canChange=$access->allows('cbt.question_bank.availability');
  foreach($report['blockers'] as &$b){
   if($canView){$b['url']=$b['kind']==='questions'?route($this->ctx->routeName('admin.cbt.questions.directory'),['tenantSlug'=>$this->ctx->tenant()->slug,'kind'=>'banks','item'=>(int)$d['bank_id']]):route($this->ctx->routeName('admin.cbt.questions.directory'),['tenantSlug'=>$this->ctx->tenant()->slug,'kind'=>$b['kind'],'item'=>$b['id']]);}
   if(!$canChange)$b['instruction']='Ask an authorised Question Bank administrator to review this setting.';
  }unset($b);return response()->json($report)->header('Cache-Control','no-store');
 }
 public function index(Request $r){$d=$r->validate(['q'=>'nullable|string|max:100','status'=>'nullable|in:draft,published,suspended,archived']);$rows=$this->service->table('examinations')->where('mode','practice')->when($d['q']??null,fn($q,$v)=>$q->where(fn($x)=>$x->where('title','like','%'.$v.'%')->orWhere('code','like','%'.$v.'%')))->when($d['status']??null,fn($q,$v)=>$q->where('status',$v))->orderByDesc('id')->paginate(25)->withQueryString();return view('client-admin.cbt.practice.index',compact('rows'));}
 private function form($test=null,bool $duplicate=false){$pool=$test?$this->service->pool($test->id):null;$lists=[];foreach(['question_banks','topics','candidate_groups','programmes','academic_levels','academic_sessions'] as $t)$lists[$t]=$this->service->table($t)->orderBy('name')->get();$mappings=$this->academic->enabled('curriculum')?$this->academic->table('programme_subjects')->where('status','active')->get()->map(function($m){$parts=[];foreach(['programmes'=>$m->programme_id,'academic_levels'=>$m->level_id,'subjects'=>$m->subject_id,'academic_periods'=>$m->academic_period_id,'academic_sessions'=>$this->academic->mappingSession($m)] as $t=>$id)if($id!==null)$parts[]=$this->service->row($t,$id)->name;$m->label=implode(' / ',$parts);return $m;}):collect();$numbers=$test?$this->service->table('candidate_profiles')->whereIn('id',$this->service->table('exam_assignments')->where('examination_id',$test->id)->select('candidate_profile_id'))->pluck('candidate_number')->implode(', '):'';return view('client-admin.cbt.practice.form',compact('test','pool','lists','mappings','numbers','duplicate')+['components'=>$this->academic->components(),'timezone'=>$this->ctx->tenant()->timezone??'UTC']);}
 public function create(){return $this->form();}
 public function edit(string $tenantSlug,int $test){$e=$this->service->test($test);abort_unless($e->status==='draft',403);return $this->form($e);}
 public function duplicate(string $tenantSlug,int $test){return $this->form($this->service->test($test),true);}
 public function show(string $tenantSlug,int $test){$e=$this->service->test($test);$pool=$this->service->pool($test);$assigned=$this->service->table('exam_assignments')->where('examination_id',$test)->count();$frozen=$pool?$this->service->table('exam_pool_versions')->where('pool_id',$pool->id)->count():0;$bank=$pool?$this->service->row('question_banks',$pool->question_bank_id):null;return view('client-admin.cbt.practice.show',compact('e','pool','assigned','frozen','bank'));}
 private function save(Request $r,?int $id){$d=$r->validate(['code'=>'required|string|max:80|regex:/^[A-Za-z0-9_-]+$/','title'=>'required|string|max:255','description'=>'nullable|string|max:4000','instructions'=>'nullable|string|max:20000','practice_mode'=>'required|in:learning,mock','duration'=>'nullable|integer|min:0|max:1440','max_attempts'=>'required|integer|min:0|max:1000','pass_mark'=>'required|numeric|min:0|max:100','bank_id'=>'required|integer|min:1','topic_id'=>'nullable|integer|min:1','mapping_id'=>'nullable|integer|min:1','difficulty'=>'nullable|in:easy,medium,hard','question_count'=>'required|integer|min:1|max:1000','marks'=>'required|numeric|min:0.0001|max:10000','shuffle_options'=>'nullable|boolean','show_explanations'=>'nullable|boolean','opens_at'=>'nullable|date_format:Y-m-d\TH:i','closes_at'=>'nullable|date_format:Y-m-d\TH:i','audience'=>'required|in:all,group,individual,academic,course','group_id'=>'nullable|integer|min:1','numbers'=>'nullable|string|max:50000','programme_id'=>'nullable|integer|min:1','level_id'=>'nullable|integer|min:1','session_id'=>'nullable|integer|min:1']);$id=$this->service->locked($id?'edit':'create',fn()=>$this->service->save($d,$id));return redirect($this->url('show',['test'=>$id]))->with('success','Practice test saved.');}
 public function store(Request $r){return $this->save($r,null);}
 public function update(Request $r,string $tenantSlug,int $test){return $this->save($r,$test);}
 public function action(Request $r,string $tenantSlug,int $test){$a=$r->validate(['action'=>'required|in:publish,disable,enable,archive,delete'])['action'];if($a==='delete')$r->validate(['confirm'=>'required|in:DELETE']);$this->service->locked(match($a){'publish'=>'publish','delete'=>'delete',default=>'publish'},fn()=>$this->service->action($test,$a));return redirect($this->url($a==='delete'?'index':'show',$a==='delete'?[]:['test'=>$test]))->with('success','Practice test updated.');}
}
