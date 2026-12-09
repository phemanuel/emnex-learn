<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class ExaminationDirectoryController extends Controller {
 public function __invoke(Request $r){$d=$r->validate(['tenant'=>'nullable|integer|min:1','q'=>'nullable|string|max:100']);$rows=DB::table('examinations as e')->join('tenants as t','t.id','=','e.tenant_id')->where('e.mode','scheduled')->when($d['tenant']??null,fn($q,$v)=>$q->where('t.id',$v))->when($d['q']??null,fn($q,$v)=>$q->where('e.title','like','%'.$v.'%'))->select('e.id','e.code','e.title','e.status','t.name as organisation','t.slug','t.id as tenant_id')->orderByDesc('e.id')->paginate(25)->withQueryString();$organisations=DB::table('tenants')->orderBy('name')->get(['id','name']);app(\App\Services\Audit\ActivityLogService::class)->record('oversight','examinations_viewed','Examination directory viewed',newValues:['tenant_id'=>$d['tenant']??null,'count'=>$rows->count()]);return response()->view('client-admin.cbt.exams.global',compact('rows','organisations'))->header('Cache-Control','private, no-store');}
}
