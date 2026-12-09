<?php
namespace App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Services\Feature\CatalogService;
use Illuminate\Http\Request;

class FeaturePriceController extends Controller
{
    public function index(Feature $feature)
    {
        $prices = $feature->featurePrices()->orderByDesc('effective_at')->orderByDesc('id')->paginate(20);
        return view('super-admin.catalog.prices',compact('feature','prices'));
    }
    public function store(Request $request,Feature $feature,CatalogService $catalog)
    {
        $data = $request->validate(['currency'=>'required|in:NGN','billing_cycle'=>'required|in:monthly,annual','recurring'=>['required','regex:/^\d{1,10}(\.\d{1,2})?$/'],'setup'=>['required','regex:/^\d{1,10}(\.\d{1,2})?$/']]);
        $catalog->publishPrice($feature,$data);
        return redirect()->route('super-admin.features.prices.index',$feature)->with('success','New price published. Existing subscription amounts are unchanged.');
    }
}
