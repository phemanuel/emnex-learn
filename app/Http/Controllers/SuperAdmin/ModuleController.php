<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Services\Feature\CatalogService;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['q'=>'nullable|string|max:150']);
        $q = trim($filters['q'] ?? '');
        $modules = Module::withCount('features')->when($q !== '',fn($b)=>$b->where(fn($b)=>$b->where('name','like','%'.$q.'%')->orWhere('code','like','%'.$q.'%')))->orderBy('sort_order')->orderBy('name')->paginate(12)->withQueryString();
        return view('super-admin.catalog.modules',compact('modules','q'));
    }
    public function create() { return view('super-admin.catalog.module-form',['module'=>new Module]); }
    public function edit(Module $module) { return view('super-admin.catalog.module-form',compact('module')); }
    public function store(Request $request, CatalogService $catalog) { return $this->save($request,new Module,$catalog); }
    public function update(Request $request, Module $module, CatalogService $catalog) { return $this->save($request,$module,$catalog); }
    private function save(Request $request, Module $module, CatalogService $catalog)
    {
        $rules = ['name'=>'required|string|max:150','description'=>'nullable|string|max:3000','sort_order'=>'required|integer|min:0|max:100000','is_active'=>'required|boolean'];
        if (!$module->exists) $rules['code']=['required','string','max:80','regex:/^[a-z][a-z0-9_]*$/','unique:modules,code'];
        $data = $request->validate($rules);
        $catalog->mutate(function()use($module,$data){if($module->exists)$module->refresh();$old=$module->getAttributes();$new=!$module->exists;$module->forceFill($data)->save();app(\App\Services\Audit\ActivityLogService::class)->record('modules',$new?'created':'updated','Module saved',$module,$old,$module->getAttributes());});
        return redirect()->route('super-admin.modules.index')->with('success','Module saved.');
    }
}
