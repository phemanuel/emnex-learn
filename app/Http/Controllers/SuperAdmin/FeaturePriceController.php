<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Services\Feature\{CatalogService,PriceTimeline};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeaturePriceController extends Controller
{
    public function index(Request $request, Feature $feature)
    {
        $now=now()->format('Y-m-d H:i:s');
        $prices=$feature->featurePrices()->orderByDesc('effective_at')->orderByDesc('id')->paginate(20)->withQueryString();
        $live=$feature->featurePrices()->where('currency','NGN')->where(fn($q)=>$q->whereNull('retired_at')->orWhere('retired_at','>',$now))->get();
        $cycles=[];
        foreach(['monthly','annual'] as $cycle) {
            $rows=$live->where('billing_cycle',$cycle);
            $status=fn($p)=>PriceTimeline::status($p->effective_at->format('Y-m-d H:i:s'),$p->retired_at?->format('Y-m-d H:i:s'),$now);
            $cycles[$cycle]=['current'=>$rows->first(fn($p)=>$status($p)==='Current'),'scheduled'=>$rows->first(fn($p)=>$status($p)==='Scheduled')];
        }
        $canChange=app(\App\Services\Authorization\AccessService::class)->platform(auth()->user(),'pricing.create');
        return view('super-admin.catalog.prices',compact('feature','prices','cycles','now','canChange'));
    }
    public function store(Request $request, Feature $feature, CatalogService $catalog)
    {
        $data=$request->validate([
            'action'=>'required|in:publish,revise,edit_scheduled,cancel,retire',
            'currency'=>'required|in:NGN','billing_cycle'=>'required|in:monthly,annual',
            'price_id'=>'required_unless:action,publish|nullable|integer|min:1',
            'version'=>'required_unless:action,publish|nullable|string|size:64',
            'reason'=>'required|string|max:500',
            'timing'=>'required_if:action,publish,revise|nullable|in:now,future',
            'effective_at'=>[Rule::requiredIf($request->input('timing')==='future'||$request->input('action')==='edit_scheduled'),'nullable','date_format:Y-m-d\TH:i'],
            'recurring'=>[Rule::requiredIf(in_array($request->input('action'),['publish','revise','edit_scheduled'],true)),'nullable','regex:/^\d{1,10}(\.\d{1,2})?$/'],
            'setup'=>[Rule::requiredIf(in_array($request->input('action'),['publish','revise','edit_scheduled'],true)),'nullable','regex:/^\d{1,10}(\.\d{1,2})?$/'],
        ]);
        $catalog->changePrice($feature,$data);
        return redirect()->route('super-admin.features.prices.index',$feature)->with('success','Price change recorded. Existing subscription amounts are unchanged.');
    }
}
