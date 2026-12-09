<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\Platform\PlatformSettings;
use Illuminate\Http\Request;

final class PlatformSettingsController extends Controller
{
    public function index(PlatformSettings $settings)
    {
        return view('super-admin.platform.settings',['settings'=>$settings->get()]);
    }
    public function update(Request $request, PlatformSettings $settings)
    {
        $values=$request->validate([
            'support_email'=>'nullable|email|max:255', 'support_phone'=>'nullable|string|max:40',
            'announcement'=>'nullable|string|max:1000', 'default_timezone'=>'required|timezone',
            'default_organisation_type'=>'required|in:school,academy,university,training_centre,company,other',
            'default_billing_cycle'=>'required|in:monthly,annual',
        ]);
        $settings->save($values+['support_email'=>'','support_phone'=>'','announcement'=>'']);
        return redirect()->route('super-admin.settings.index')->with('success','Platform settings saved. Existing client agreements are unchanged.');
    }
}
