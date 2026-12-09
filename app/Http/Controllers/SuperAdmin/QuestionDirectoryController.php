<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Services\Authorization\{AccessService,FeatureEntitlementService};
use App\Services\Audit\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class QuestionDirectoryController extends Controller {
 public function __invoke(Request $r,AccessService $access,FeatureEntitlementService $features,ActivityLogService $audit){
  $f=$r->validate(['tenant'=>'nullable|integer|exists:tenants,id','q'=>'nullable|string|max:150','kind'=>'nullable|in:subjects,topics,banks']);$kind=$f['kind']??'subjects';$canOperate=$access->isSuperAdmin($r->user())&&$access->platform($r->user(),'oversight.operate');
  $table=\App\Services\Cbt\QuestionRepositoryControls::TABLES[$kind];$counts=DB::table('questions as q')->join('question_banks as b',fn($j)=>$j->on('b.id','=','q.question_bank_id')->on('b.tenant_id','=','q.tenant_id'));$col=match($kind){'subjects'=>'b.subject_id','topics'=>'q.topic_id','banks'=>'q.question_bank_id'};$counts->selectRaw("q.tenant_id, $col as group_id, count(*) as question_count")->groupBy('q.tenant_id',$col);
  $rows=DB::table($table.' as g')->join('tenants as t','t.id','=','g.tenant_id')->leftJoinSub($counts,'c',fn($j)=>$j->on('c.group_id','=','g.id')->on('c.tenant_id','=','g.tenant_id'))->when(!$canOperate&&empty($f['tenant']),fn($q)=>$q->whereRaw('1=0'))->when($f['tenant']??null,fn($q,$v)=>$q->where('g.tenant_id',$v))->when($f['q']??null,fn($q,$v)=>$q->where('g.name','like','%'.$v.'%'))->select('g.id','g.name','g.is_locked','g.is_enabled','g.access_mode','t.name as organisation','t.slug','t.id as tenant_id')->selectRaw('COALESCE(c.question_count,0) as question_count')->orderBy('g.name')->paginate(25)->withQueryString();
  $organisations=DB::table('tenants')->orderBy('name')->get(['id','name','slug']);$selected=$organisations->firstWhere('id',$f['tenant']??null);$operable=$canOperate&&$selected&&$features->allows((int)$selected->id,'cbt.question_bank');$audit->record('oversight','questions_viewed','Platform question classifications viewed',newValues:['tenant_id'=>$f['tenant']??null,'count'=>$rows->count()]);return response()->view('super-admin.platform.questions',compact('rows','organisations','selected','operable','f','canOperate','kind'))->header('Cache-Control','private, no-store');
 }
}
