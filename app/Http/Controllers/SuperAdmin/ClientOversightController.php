<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Audit\ActivityLogService;
use App\Services\Authorization\FeatureEntitlementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ClientOversightController extends Controller
{
    public function __construct(private ActivityLogService $audit) {}

    public function index(Request $request)
    {
        $filters=$request->validate(['q'=>'nullable|string|max:150','status'=>'nullable|in:active,suspended,inactive']);
        $rows=DB::table('tenants as t')->select('t.id','t.name','t.slug','t.status')
            ->selectSub(DB::table('candidate_profiles as c')->selectRaw('count(*)')->whereColumn('c.tenant_id','t.id'),'candidate_count')
            ->selectSub(DB::table('tenant_memberships as m')->selectRaw('count(*)')->whereColumn('m.tenant_id','t.id')->where('m.status','active'),'member_count')
            ->when($filters['q']??null,fn($q,$v)=>$q->where(fn($q)=>$q->where('t.name','like',"%$v%")->orWhere('t.slug','like',"%$v%")))
            ->when($filters['status']??null,fn($q,$v)=>$q->where('t.status',$v))->orderBy('t.name')->orderBy('t.id')->paginate(20)->withQueryString();
        $this->audit->record('oversight','viewed','Client oversight directory viewed',newValues:['page'=>$rows->currentPage()]);
        return response()->view('super-admin.platform.oversight',compact('rows','filters'))->header('Cache-Control','private, no-store');
    }
    public function show(Tenant $tenant, FeatureEntitlementService $entitlements)
    {
        $counts=[];
        foreach (['Memberships'=>'tenant_memberships','Candidates'=>'candidate_profiles','Candidate groups'=>'candidate_groups','Questions'=>'questions','Examinations'=>'examinations','Courses'=>'courses','Students'=>'student_profiles','Activity records'=>'activity_logs'] as $label=>$table) {
            $counts[$label]=DB::table($table)->where('tenant_id',$tenant->id)->count();
        }
        $activeCandidates=DB::table('candidate_profiles')->where('tenant_id',$tenant->id)->where('status','active')->count();
        $hasCandidates=$entitlements->allows((int)$tenant->id,'cbt.candidates');
        $this->audit->record('oversight','client_viewed','Client oversight details viewed',$tenant);
        return response()->view('super-admin.platform.client',compact('tenant','counts','activeCandidates','hasCandidates'))->header('Cache-Control','private, no-store');
    }
    public function candidates(Request $request)
    {
        $filters=$request->validate(['tenant'=>'nullable|integer|exists:tenants,id','q'=>'nullable|string|max:150','status'=>'nullable|in:active,inactive']);
        $tenants=DB::table('tenants')->select('id','name','slug')->orderBy('name')->get();
        $tenant=!empty($filters['tenant'])?Tenant::query()->findOrFail($filters['tenant']):null;
        $rows=null;
        if($tenant || app(\App\Services\Authorization\AccessService::class)->isSuperAdmin($request->user())) {
            $rows=DB::table('candidate_profiles as c')->join('tenant_memberships as m',function($join){$join->on('m.id','=','c.membership_id')->on('m.tenant_id','=','c.tenant_id');})
                ->join('users as u','u.id','=','m.user_id')->join('tenants as t','t.id','=','c.tenant_id')->when($tenant,fn($q)=>$q->where('c.tenant_id',$tenant->id))
                ->when($filters['q']??null,fn($q,$v)=>$q->where(fn($q)=>$q->where('u.name','like',"%$v%")->orWhere('c.candidate_number','like',"%$v%")))
                ->when($filters['status']??null,fn($q,$v)=>$q->where('c.status',$v))
                ->select('c.id','c.candidate_number','c.status','u.name','t.name as organisation','t.slug as tenant_slug')->orderByDesc('c.id')->paginate(25)->withQueryString();
            $this->audit->record('oversight','candidates_viewed','Client candidate directory viewed',$tenant,newValues:['scope'=>$tenant?'selected_organisation':'all_organisations','tenant_id'=>$tenant?->id,'page'=>$rows->currentPage(),'records_on_page'=>$rows->count()]);
        }
        return response()->view('super-admin.platform.candidates',compact('rows','tenants','filters'))->header('Cache-Control','private, no-store');
    }
}
