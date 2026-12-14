<?php
namespace App\Http\Controllers\ClientAdmin;

use App\Http\Controllers\Controller;
use App\Models\TenantMembership;
use App\Services\Authorization\{AccessService,ModuleAccess,FeatureEntitlementService};
use App\Services\Cbt\{CentreManagement,CentreReadiness,ExamAttendance,CentreIncidents,AttemptFinalizer};
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class CentreOperationsController extends Controller
{
    public function __construct(private CentreManagement $centres, private ModuleAccess $access, private FeatureEntitlementService $features, private AccessService $roles, private ExamAttendance $attendance, private CentreIncidents $incidents, private TenantContext $ctx) {}

    public function index(Request $request)
    {
        $this->access->require('admin.dashboard','cbt.exam_centres.view');
        $s = $this->centres;
        abort_unless($this->features->allows($s->id(),'cbt.exam_centres') && $this->features->allows($s->id(),'cbt.scheduled_exams'),403);
        $input = $request->validate(['schedule'=>'nullable|integer|min:1','filter'=>'nullable|in:current,all','q'=>'nullable|string|max:100']);
        $now = AttemptFinalizer::utc(); $filter = $input['filter'] ?? 'current';
        $schedule = isset($input['schedule']) ? $s->schedules()->where('s.id',$input['schedule'])->firstOrFail() : null;
        $schedules = $s->schedules()->when($filter==='current',fn($q)=>$q->where('s.status','scheduled')->where('s.closes_at','>',$now))
            ->when($input['q']??null,fn($q,$term)=>$q->where(fn($q)=>$q->where('e.title','like','%'.$term.'%')->orWhere('e.code','like','%'.$term.'%')))
            ->orderBy('s.opens_at',$filter==='current'?'asc':'desc')->orderBy('s.id')->paginate(20)->withQueryString();
        $tenant = $this->ctx->tenant();
        $url = fn(string $name,array $params=[])=>route($this->ctx->routeName('admin.cbt.'.$name),['tenantSlug'=>$tenant->slug]+$params);
        $canAttendance = $this->access->allows('cbt.exam_centres.attendance_manage');
        $canIncidents = $this->access->allows('cbt.exam_centres.incident_manage');
        $canMonitoring = $this->access->allows('cbt.exam_monitoring.monitor') && $this->features->allows($s->id(),'cbt.exam_monitoring');
        $canExam = $this->access->allows('cbt.scheduled_exams.view');
        $metrics = $checks = $hallRows = $attempts = $incidentStats = $attendanceStats = [];
        if ($schedule) {
            $base = $s->roster($schedule->id)->where('x.examination_id',$schedule->examination_id);
            $assigned = (clone $base)->count();
            $batches = $s->batches($schedule->id)->get();
            $halls = $s->halls()->whereIn('h.id',$batches->pluck('exam_hall_id')->unique())->get()->keyBy('id');
            $allocationCounts = (clone $base)->reorder()->select('x.exam_batch_id')->selectRaw('count(*) as aggregate')->groupBy('x.exam_batch_id')->pluck('aggregate','exam_batch_id');
            $duties = $s->duties($schedule->id)->get();
            $staffIds = $s->staff()->whereIn('tm.id',$duties->pluck('membership_id')->unique())->pluck('tm.id');
            $members = TenantMembership::forTenant($s->id())->whereIn('id',$staffIds)->get()->keyBy('id');
            $authorised = $members->map(fn($m)=>$this->roles->allows($m,'admin.dashboard') && $this->roles->allows($m,'cbt.exam_centres.duty_view'));
            $validDuties = $duties->filter(fn($d)=>$authorised->get($d->membership_id,false));
            $coverageByHall = $validDuties->whereNotNull('exam_hall_id')->countBy('exam_hall_id');
            $general = $validDuties->whereNull('exam_hall_id')->count();
            $allocated = 0; $uncovered = 0; $over = 0; $inactive = 0; $reserved = 0; $available = 0;
            foreach ($batches->groupBy('exam_hall_id') as $hallId=>$group) {
                $hall = $halls->get($hallId); $capacity = (int)($hall->capacity??0);
                $seats = (int)$group->sum('capacity'); $used=0; $batchOver=false;
                foreach ($group as $batch) { $count=(int)($allocationCounts[$batch->id]??0); $used+=$count; $batchOver=$batchOver||$count>(int)$batch->capacity; }
                $coverage = (int)$coverageByHall->get($hallId,0)+$general;
                $isOver = $batchOver || $seats>$capacity || $used>$capacity;
                $isInactive = !$hall || $hall->centre_status!=='active';
                $allocated+=$used; $reserved+=$seats; $available+=$isInactive?0:max(0,min($capacity,$seats)-$used);
                $uncovered+=(int)($coverage===0); $over+=(int)$isOver; $inactive+=(int)$isInactive;
                $hallRows[]=['centre'=>$hall->centre_name??'Unknown centre','hall'=>$hall->name??'Unknown hall','capacity'=>$capacity,'reserved'=>$seats,'allocated'=>$used,'coverage'=>$coverage,'over'=>$isOver,'inactive'=>$isInactive];
            }
            $metrics=['assigned'=>$assigned,'allocated'=>$allocated,'unallocated'=>max(0,$assigned-$allocated),'halls'=>count($hallRows),'reserved'=>$reserved,'available'=>$available,'duties'=>$duties->count(),'valid_duties'=>$validDuties->count(),'invalid_duties'=>$duties->count()-$validDuties->count(),'uncovered'=>$uncovered,'over_capacity'=>$over,'inactive_centres'=>$inactive,'centres'=>$halls->pluck('exam_centre_id')->unique()->count()];
            $metrics['conflicts'] = $s->table('exam_batches')->whereIn('exam_hall_id',$halls->keys())->where('exam_schedule_id','!=',$schedule->id)->where('starts_at','<',$schedule->closes_at)->where('ends_at','>',$schedule->opens_at)->distinct()->count('exam_hall_id');
            if ($canExam) {
                $sections = $s->table('exam_sections')->where('examination_id',$schedule->examination_id);
                $metrics['sections'] = (clone $sections)->count();
                $metrics['empty_sections'] = (clone $sections)->whereNotExists(fn($q)=>$q->selectRaw('1')->from('exam_questions as eq')->whereColumn('eq.tenant_id','exam_sections.tenant_id')->whereColumn('eq.exam_section_id','exam_sections.id'))->whereNotExists(fn($q)=>$q->selectRaw('1')->from('exam_question_pools as ep')->whereColumn('ep.tenant_id','exam_sections.tenant_id')->whereColumn('ep.exam_section_id','exam_sections.id')->where('ep.question_count','>',0))->count();
            }
            $checks=CentreReadiness::checks($schedule,$now,$metrics);
            // Centre administrators already see latest attempt status in the allocation roster.
            // Constrain the subquery to this examination and schedule, including retakes.
            $latest=(clone $base)->select('x.id')->selectSub($s->table('exam_attempts')->whereColumn('exam_assignment_id','x.id')->where('exam_schedule_id',$schedule->id)->where('examination_id',$schedule->examination_id)->orderByDesc('attempt_number')->orderByDesc('id')->limit(1)->select('status'),'latest_status');
            $attempts=CentreReadiness::attemptCounts(DB::query()->fromSub($latest,'r')->selectRaw('latest_status, count(*) as aggregate')->groupBy('latest_status')->get());
            if ($canAttendance) $attendanceStats=$this->attendance->summary($base,$schedule->id);
            if ($canIncidents) {
                $register=$this->incidents->register($schedule->id,null);
                $counts=(clone $register)->select('i.status')->selectRaw('count(*) as aggregate')->groupBy('i.status')->pluck('aggregate','status');
                foreach (CentreIncidents::STATUSES as $key=>$label) $incidentStats[$label]=(int)($counts[$key]??0);
                $incidentStats['Critical unresolved']=(clone $register)->where('i.severity','critical')->whereIn('i.status',['open','reviewing'])->count();
            }
        }
        return response()->view('client-admin.cbt.centres.operations',compact('input','filter','now','schedule','schedules','tenant','url','metrics','checks','hallRows','attempts','incidentStats','attendanceStats','canAttendance','canIncidents','canMonitoring','canExam'))->header('Cache-Control','private, no-store');
    }
}
