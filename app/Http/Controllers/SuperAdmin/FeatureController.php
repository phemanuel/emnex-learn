<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\{Module,Feature};
use App\Services\Feature\CatalogService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeatureController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['q'=>'nullable|string|max:150','module_id'=>'nullable|integer|exists:modules,id','status'=>'nullable|in:active,inactive']);
        $features = Feature::with(['module','featurePrices'=>fn($q)=>$q->where('effective_at','<=',now())->where(fn($b)=>$b->whereNull('retired_at')->orWhere('retired_at','>',now()))])->when($filters['q']??null,fn($q,$s)=>$q->where(fn($b)=>$b->where('name','like','%'.$s.'%')->orWhere('code','like','%'.$s.'%')))->when($filters['module_id']??null,fn($q,$id)=>$q->where('module_id',$id))->when($filters['status']??null,fn($q,$s)=>$q->where('is_active',$s==='active'))->orderBy('module_id')->orderBy('sort_order')->orderBy('name')->paginate(20)->withQueryString();
        $modules = Module::orderBy('name')->get();
        return view('super-admin.catalog.features',compact('features','modules','filters'));
    }
    public function create(Request $request) { $feature = new Feature; $feature->module_id = $request->validate(['module_id'=>'nullable|integer|exists:modules,id'])['module_id'] ?? null; return $this->form($feature); }
    public function edit(Feature $feature) { return $this->form($feature); }
    private function form(Feature $feature)
    {
        $modules = Module::orderBy('name')->get();
        $options = Feature::with('module')->when($feature->exists,fn($q)=>$q->where('id','!=',$feature->id))->orderBy('name')->get();
        $selected = $feature->exists ? $feature->featureDependenciesByFeature()->pluck('required_feature_id')->all() : [];
        return view('super-admin.catalog.feature-form',compact('feature','modules','options','selected'));
    }
    public function store(Request $request,CatalogService $catalog) { return $this->save($request,null,$catalog); }
    public function update(Request $request,Feature $feature,CatalogService $catalog) { return $this->save($request,$feature,$catalog); }
    private function save(Request $request,?Feature $feature,CatalogService $catalog)
    {
        $rules = ['name'=>'required|string|max:150','description'=>'nullable|string|max:3000','sort_order'=>'required|integer|min:0|max:100000','is_active'=>'required|boolean','is_required'=>'required|boolean','icon'=>'nullable|string|max:80','unit'=>'nullable|string|max:80','default_limit'=>'nullable|integer|min:1|max:1000000000','dependencies'=>'nullable|array','dependencies.*'=>['integer','distinct','exists:features,id']];
        if (!$feature) { $rules['module_id']='required|integer|exists:modules,id'; $rules['code']=['required','string','max:150','regex:/^[a-z][a-z0-9_]*(\.[a-z][a-z0-9_]*)+$/','unique:features,code']; }
        $data = $request->validate($rules);
        $data['default_limit'] = $data['default_limit'] ?? null;
        if ($data['default_limit'] !== null && empty($data['unit'])) throw \Illuminate\Validation\ValidationException::withMessages(['unit'=>'Specify a usage unit for the limit.']);
        if (!$feature && !str_starts_with($data['code'],Module::findOrFail($data['module_id'])->code.'.')) throw \Illuminate\Validation\ValidationException::withMessages(['code'=>'Start the feature code with its module code followed by a dot.']);
        $saved = $catalog->saveFeature($feature,$data);
        return redirect()->route('super-admin.features.edit',$saved)->with('success','Feature saved.');
    }
}
