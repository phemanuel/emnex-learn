<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
final class SessionController extends Controller {
    public function create() { return view('auth.login'); }
    public function store(Request $request) {
        $credentials=$request->validate(['email'=>['required','email','max:255'],'password'=>['required','string','max:1024']]);
        if (!Auth::attempt($credentials+['status'=>'active'])) {
            app(\App\Services\Audit\ActivityLogService::class)->record('authentication','login_failed','Login rejected',outcome:'failed');
            return back()->withErrors(['email'=>'Invalid email or password.'])->onlyInput('email');
        }
        app(\App\Services\Audit\ActivityLogService::class)->record('authentication','login','User signed in');
        $request->session()->regenerate();
        $request->session()->put('eduvelis_credential_version',(int)Auth::user()->credential_version);
        return redirect()->route(Auth::user()->must_change_password?'password.change':'workspace.index');
    }
    public function destroy(Request $request) {
        app(\App\Services\Audit\ActivityLogService::class)->record('authentication','logout','User signed out'); Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
