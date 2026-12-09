<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Services\Billing\SubscriptionLifecycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class SubscriptionLifecycleController extends Controller {
 public function __construct(private SubscriptionLifecycle $lifecycle){}
 private function rules():array{return ['cycle'=>'required|in:monthly,annual','features'=>'required|array|min:1|max:500','features.*'=>'required|integer|distinct|exists:features,id'];}
 public function form(Subscription $subscription,string $mode){
  $groups=DB::table('features as f')->join('modules as m','m.id','=','f.module_id')->where('f.is_active',true)->where('m.is_active',true)->select('f.*','m.name as module')->orderBy('m.sort_order')->orderBy('f.sort_order')->get()->groupBy('module');
  $selected=$subscription->subscriptionItems()->where('tenant_id',$subscription->tenant_id)->pluck('feature_id')->all();
  return view('super-admin.clients.replace',compact('subscription','mode','groups','selected'));
 }
 public function quote(Request $request,Subscription $subscription,string $mode){$d=$request->validate($this->rules());$q=$this->lifecycle->quote($subscription,$d['features'],$d['cycle'],$mode);foreach(['recurring_minor','setup_minor','total_minor'] as $k)$q[$k]=(string)$q[$k];foreach($q['items'] as &$i)foreach(['recurring_minor','setup_minor'] as $k)$i[$k]=(string)$i[$k];unset($i);return response()->json($q)->header('Cache-Control','no-store');}
 public function store(Request $request,Subscription $subscription,string $mode){$d=$request->validate($this->rules()+['quote_token'=>'required|string|size:64','confirm_activation'=>'accepted']);$next=$this->lifecycle->replace($subscription,$d,$mode);return redirect()->route('super-admin.subscriptions.show',$next)->with('success','New agreement activated. No payment recorded.');}
}
