<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Authorization\{AccessService,FeatureEntitlementService};
use Illuminate\Http\Request;
final class OperationalSelectionController extends Controller {
 public function __invoke(Request $r,AccessService $access,FeatureEntitlementService $features){
  abort_unless($access->isSuperAdmin($r->user())&&$access->platform($r->user(),'oversight.operate'),403);
  $d=$r->validate(['tenant'=>'nullable|string|max:150','module'=>'nullable|in:candidates,groups,import,questions,taxonomy,question_import,academic,exams,practice']);
  $module=$d['module']??'candidates';
  if($module==='practice'){if(empty($d['tenant']))return redirect()->route('super-admin.practice.index');$tenant=Tenant::where('slug',$d['tenant'])->firstOrFail();if(!$features->allows((int)$tenant->id,'cbt.practice_tests'))return redirect()->route('super-admin.practice.index',['tenant'=>$tenant->id]);return redirect()->route('super-admin.operational.cbt.practice.index',[$tenant->slug]);}
  if($module==='exams'){if(empty($d['tenant']))return redirect()->route('super-admin.exams.index');$tenant=Tenant::where('slug',$d['tenant'])->firstOrFail();if(!$features->allows((int)$tenant->id,'cbt.scheduled_exams'))return redirect()->route('super-admin.exams.index',['tenant'=>$tenant->id]);return redirect()->route('super-admin.operational.cbt.exams.index',[$tenant->slug]);}
  if($module==='academic'){if(empty($d['tenant']))return redirect()->route('super-admin.academic.index');$tenant=Tenant::where('slug',$d['tenant'])->firstOrFail();return redirect()->route('super-admin.operational.academic.index',[$tenant->slug]);}
  if(in_array($module,['questions','taxonomy','question_import'],true)){
   if(empty($d['tenant']))return redirect()->route('super-admin.questions.index');
   $tenant=Tenant::where('slug',$d['tenant'])->firstOrFail();
   if(!$features->allows((int)$tenant->id,'cbt.question_bank'))return redirect()->route('super-admin.questions.index',['tenant'=>$tenant->id]);
   $target=match($module){'taxonomy'=>'questions.taxonomy','question_import'=>$features->allows((int)$tenant->id,'cbt.question_import')?'questions.import':'questions.index',default=>'questions.index'};
   return redirect()->route('super-admin.operational.cbt.'.$target,[$tenant->slug]);
  }
  if(empty($d['tenant']))return redirect()->route('super-admin.candidates.index');
  $tenant=Tenant::where('slug',$d['tenant'])->firstOrFail();
  if(!$features->allows((int)$tenant->id,'cbt.candidates'))return redirect()->route('super-admin.candidates.index',['tenant'=>$tenant->id]);
  $route=match($d['module']??'candidates'){'groups'=>'groups.index','import'=>'candidates.import',default=>'candidates.index'};
  return redirect()->route('super-admin.operational.cbt.'.$route,[$tenant->slug]);
 }
}
