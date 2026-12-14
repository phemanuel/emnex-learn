<?php
namespace App\Http\Controllers\ClientAdmin;
use App\Http\Controllers\Controller;
use App\Services\Cbt\{ExamAttendance,AttemptFinalizer};
use App\Services\Support\InstitutionBranding;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Carbon\CarbonImmutable;

final class ExamAttendanceController extends Controller {
    public function __construct(private ExamAttendance $attendance,private TenantContext $ctx){}
    private function duty(Request $r):bool{return $r->routeIs('admin.cbt.duties.attendance.*');}
    private function url(Request $r,int $scope,string $action='index',array $extra=[]):string {
        $name=$this->duty($r)?'admin.cbt.duties.attendance.':'admin.cbt.centres.attendance.';
        return route($this->ctx->routeName($name.$action),['tenantSlug'=>$this->ctx->tenant()->slug,'scope'=>$scope]+$extra);
    }
    public function index(Request $r,string $tenantSlug,int $scope){
        $d=$r->validate(['q'=>'nullable|string|max:100','status'=>'nullable|in:pending,present,absent']);
        [$schedule,$base,$coverage]=$this->attendance->scope($scope,$this->duty($r));
        $summary=$this->attendance->summary($base,$schedule->id);
        $query=$this->attendance->roster($base,$schedule->id)->when($d['q']??null,fn($q,$v)=>$q->where(fn($q)=>$q->where('u.name','like','%'.$v.'%')->orWhere('c.candidate_number','like','%'.$v.'%')));
        if(($d['status']??null)==='pending')$query->where(fn($q)=>$q->whereNull('att.status')->orWhere('att.status','pending'));elseif(!empty($d['status']))$query->where('att.status',$d['status']);
        $rows=$query->orderBy('u.name')->orderBy('x.id')->paginate(50)->withQueryString();
        $permissions=$this->attendance->permissions();$window=ExamAttendance::window($schedule,AttemptFinalizer::utc());
        $urls=['index'=>$this->url($r,$scope),'save'=>$this->url($r,$scope,'save'),'print'=>$this->url($r,$scope,'print'),'csv'=>$this->url($r,$scope,'csv'),'back'=>$this->duty($r)?route('admin.cbt.duties.index',['tenantSlug'=>$tenantSlug,'duty'=>$scope]).'#duty-roster':route($this->ctx->routeName('admin.cbt.centres.index'),['tenantSlug'=>$tenantSlug,'schedule'=>$scope,'tab'=>'duties','filter'=>'all'])];
        return response()->view('client-admin.cbt.centres.attendance',compact('schedule','coverage','summary','rows','permissions','window','urls','d'))->header('Cache-Control','private, no-store');
    }
    public function save(Request $r,string $tenantSlug,int $scope){
        $d=$r->validate(['assignments'=>'required|array|min:1|max:50','assignments.*'=>'required|integer|min:1|distinct','versions'=>'required|array|max:50','versions.*'=>'required|integer|min:0','status'=>'required|in:pending,present,absent','reason'=>'required|string|max:1000','q'=>'nullable|string|max:100','filter_status'=>'nullable|in:pending,present,absent','page'=>'nullable|integer|min:1']);
        $count=$this->attendance->save($scope,$this->duty($r),$d+['scope_id'=>$scope]);
        return redirect($this->url($r,$scope,'index',array_filter(['q'=>$d['q']??null,'status'=>$d['filter_status']??null,'page'=>$d['page']??null])))->with('success',"$count attendance record(s) updated.");
    }
    private function report(Request $r,int $scope):array {
        [$schedule,$base,$coverage]=$this->attendance->scope($scope,$this->duty($r));abort_unless($this->attendance->permissions()['export'],403);
        $summary=$this->attendance->summary($base,$schedule->id);$rows=$this->attendance->roster($base,$schedule->id)->orderBy('u.name')->orderBy('x.id');
        return [$schedule,$coverage,$summary,$rows];
    }
    public function print(Request $r,string $tenantSlug,int $scope,InstitutionBranding $branding){
        [$schedule,$coverage,$summary,$query]=$this->report($r,$scope);$rows=$query->get();$tenant=$this->ctx->tenant();$logo=$branding->dataUri($tenant->id);$documentTitle='Examination attendance sheet';$back=$this->url($r,$scope);
        return response()->view('client-admin.cbt.centres.attendance-print',compact('schedule','coverage','summary','rows','tenant','logo','documentTitle','back'))->header('Cache-Control','private, no-store');
    }
    public function csv(Request $r,string $tenantSlug,int $scope){
        [$schedule,$coverage,$summary,$query]=$this->report($r,$scope);$zone=$this->ctx->tenant()->timezone??'UTC';
        return response()->streamDownload(function()use($query,$zone,$schedule,$coverage){$f=fopen('php://output','w');fwrite($f,"\xEF\xBB\xBF");fputcsv($f,['Examination','Coverage','Candidate','Candidate number','Centre','Hall','Attendance','Check-in (local)','Recorded at (local)','Recorded by'],',','"','');foreach($query->cursor() as $row){$local=fn($v)=>$v?CarbonImmutable::parse($v,'UTC')->setTimezone($zone)->format('Y-m-d H:i:s T'):'';$fields=[$schedule->code.' — '.$schedule->title,$coverage,$row->name,$row->candidate_number,$row->centre_name,$row->hall_name,ExamAttendance::STATES[$row->attendance_status??'pending'],$local($row->checked_in_at),$local($row->recorded_at),$row->recorded_by];fputcsv($f,array_map([ExamAttendance::class,'csvText'],$fields),',','"','');}fclose($f);},'attendance-schedule-'.$schedule->id.'.csv',['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'private, no-store']);
    }
}
