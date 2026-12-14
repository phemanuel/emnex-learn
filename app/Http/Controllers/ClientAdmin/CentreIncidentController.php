<?php
namespace App\Http\Controllers\ClientAdmin;
use App\Http\Controllers\Controller;
use App\Services\Cbt\{CentreIncidents,ExamAttendance,AttemptFinalizer};
use App\Services\Support\InstitutionBranding;
use App\Services\Audit\ActivityLogService;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\CarbonImmutable;
final class CentreIncidentController extends Controller {
 public function __construct(private CentreIncidents $incidents,private ExamAttendance $attendance,private TenantContext $ctx,private ActivityLogService $audit){}
 private function duty(Request $r):bool{return $r->routeIs('admin.cbt.duties.incidents.*');}
 private function url(Request $r,int $scope,string $action='index'):string{return route($this->ctx->routeName(($this->duty($r)?'admin.cbt.duties.incidents.':'admin.cbt.centres.incidents.').$action),['tenantSlug'=>$this->ctx->tenant()->slug,'scope'=>$scope]);}
 private function data(Request $r,int $scope):array {
  $duty=$this->duty($r);[$schedule,$base,$hall,$coverage]=$this->incidents->scope($scope,$duty);$permissions=$this->incidents->permissions($duty);
  $register=$this->incidents->register($schedule->id,$hall);$events=$this->incidents->events($base,$schedule);$legacy=$this->incidents->legacy($base,$schedule);
  $roster=$this->incidents->attempts($base,$schedule);if($permissions['attendance'])$roster=$this->attendance->roster($roster,$schedule->id);
  $summary=['assigned'=>(clone $base)->count(),'incidents'=>(clone $register)->count(),'open'=>(clone $register)->whereIn('i.status',['open','reviewing'])->count(),'interventions'=>(clone $events)->count(),'legacy'=>(clone $legacy)->count()];
  $attemptCounts=\Illuminate\Support\Facades\DB::query()->fromSub($this->incidents->attempts($base,$schedule),'r')->selectRaw('report_attempt_status, count(*) as aggregate')->groupBy('report_attempt_status')->pluck('aggregate','report_attempt_status')->all();
  $attendanceSummary=$permissions['attendance']?$this->attendance->summary($base,$schedule->id):null;
  $urls=[];foreach(['index','record','review','print','csv'] as $a)$urls[$a]=$this->url($r,$scope,$a);
  $urls['back']=$duty?route('admin.cbt.duties.index',['tenantSlug'=>$this->ctx->tenant()->slug,'duty'=>$scope]).'#duty-roster':route($this->ctx->routeName('admin.cbt.centres.index'),['tenantSlug'=>$this->ctx->tenant()->slug,'schedule'=>$scope,'tab'=>'duties','filter'=>'all']);
  $canRecord=$permissions['record']&&CentreIncidents::canRecord($schedule,AttemptFinalizer::utc(),$duty);
  $halls=$this->incidents->halls($schedule->id,$hall);$tenant=$this->ctx->tenant();
  return compact('schedule','hall','coverage','permissions','summary','attemptCounts','attendanceSummary','urls','canRecord','halls','tenant','register','events','legacy','roster');
 }
 public function index(Request $r,string $tenantSlug,int $scope){
  $d=$this->data($r,$scope);$filter=$r->validate(['status'=>['nullable',Rule::in(array_keys(CentreIncidents::STATUSES))]]);
  $d['rows']=$d['register']->when($filter['status']??null,fn($q,$v)=>$q->where('i.status',$v))->orderByDesc('i.id')->paginate(25,['*'],'incident_page')->withQueryString();
  $d['eventRows']=$d['events']->orderByDesc('e.id')->paginate(25,['*'],'event_page')->withQueryString();$d['legacyRows']=$d['legacy']->orderByDesc('i.id')->paginate(25,['*'],'legacy_page')->withQueryString();$d['filter']=$filter;
  return response()->view('client-admin.cbt.centres.incidents',$d)->header('Cache-Control','private, no-store');
 }
 public function record(Request $r,string $tenantSlug,int $scope){$d=$r->validate(['target'=>'required|in:candidate,hall,schedule','candidate_number'=>'required_if:target,candidate|nullable|string|max:255','hall_id'=>'required_if:target,hall|nullable|integer|min:1','category'=>['required',Rule::in(array_keys(CentreIncidents::CATEGORIES))],'severity'=>['required',Rule::in(array_keys(CentreIncidents::SEVERITIES))],'description'=>'required|string|max:4000']);$this->incidents->record($scope,$this->duty($r),$d);return redirect($this->url($r,$scope))->with('success','Incident recorded.');}
 public function review(Request $r,string $tenantSlug,int $scope){$d=$r->validate(['incident_id'=>'required|integer|min:1','revision'=>'required|integer|min:1','status'=>['required',Rule::in(array_keys(CentreIncidents::STATUSES))],'review_note'=>'required|string|max:4000']);$this->incidents->review($scope,$this->duty($r),$d);return redirect($this->url($r,$scope))->with('success','Incident review saved.');}
 private function auditExport(array $d,string $format,int $scope,bool $duty):void{$this->audit->record('exam_centres','invigilation_report_exported','Invigilation report exported',newValues:['exam_schedule_id'=>$d['schedule']->id,'scope_id'=>$scope,'scope_type'=>$duty?'duty':'schedule','hall_id'=>$d['hall'],'format'=>$format,'attendance_included'=>$d['permissions']['attendance']]);}
 public function print(Request $r,string $tenantSlug,int $scope,InstitutionBranding $branding){$d=$this->data($r,$scope);abort_unless($d['permissions']['export'],403);$this->auditExport($d,'print',$scope,$this->duty($r));$d['logo']=$branding->dataUri($d['tenant']->id);$d['documentTitle']='Examination invigilation report';$d['rows']=$d['register']->orderBy('i.id')->cursor();$d['eventRows']=$d['events']->orderBy('e.id')->cursor();$d['legacyRows']=$d['legacy']->orderBy('i.id')->cursor();$d['rosterRows']=$d['roster']->orderBy('x.id')->cursor();return response()->view('client-admin.cbt.centres.incidents-print',$d)->header('Cache-Control','private, no-store');}
 public function csv(Request $r,string $tenantSlug,int $scope){$d=$this->data($r,$scope);abort_unless($d['permissions']['export'],403);$this->auditExport($d,'csv',$scope,$this->duty($r));return response()->streamDownload(function()use($d){
  $f=fopen('php://output','w');fwrite($f,"\xEF\xBB\xBF");$write=fn($row)=>fputcsv($f,array_map([ExamAttendance::class,'csvText'],$row),',','"','');
  $local=fn($v)=>$v?CarbonImmutable::parse($v,'UTC')->setTimezone($d['tenant']->timezone??'UTC')->format('Y-m-d H:i:s T'):'';
  $prefix=[$d['schedule']->code.' — '.$d['schedule']->title,$d['coverage']];
  $write(['Examination','Coverage','Record type','Reference','Candidate / target','Category / action','Severity','Status','Attendance','Recorded time','Reported by','Details','Review note','Reviewed by','Reviewed time']);
  foreach($d['roster']->orderBy('x.id')->cursor() as $r)$write([...$prefix,'Candidate',(string)$r->id,$r->name.' ('.$r->candidate_number.')','','',$r->report_attempt_status??'Not started',$d['permissions']['attendance']?ExamAttendance::STATES[$r->attendance_status??'pending']:'Not included',$d['permissions']['attendance']?$local($r->checked_in_at):'','','','','','']);
  foreach($d['register']->orderBy('i.id')->cursor() as $r)$write([...$prefix,'Incident',(string)$r->id,CentreIncidents::target($r),CentreIncidents::CATEGORIES[$r->category],CentreIncidents::SEVERITIES[$r->severity],CentreIncidents::STATUSES[$r->status],'',$local($r->reported_at),$r->reporter,$r->description,$r->review_note,$r->reviewer,$local($r->reviewed_at)]);
  foreach($d['events']->orderBy('e.id')->cursor() as $r)$write([...$prefix,'Intervention',(string)$r->id,$r->name.' ('.$r->candidate_number.')',CentreIncidents::EVENTS[$r->event_type],'','','',$local($r->occurred_at),CentreIncidents::eventActor($r),CentreIncidents::eventReason($r),'','','']);
  foreach($d['legacy']->orderBy('i.id')->cursor() as $r)$write([...$prefix,'Legacy attempt incident',(string)$r->id,$r->name.' ('.$r->candidate_number.')',$r->type,'',$r->status,'',$local($r->created_at),'',$r->description,'','','']);fclose($f);
 },'invigilation-schedule-'.$d['schedule']->id.'.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'private, no-store']);}
}
