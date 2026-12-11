<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
final class SessionController extends Controller {
    private function institutionHint(Request $request): string {
        $hint=$request->query('institution');
        return is_string($hint)&&strlen($hint)<=255?trim($hint):'';
    }
    public function create(Request $request) {
        $hint=$this->institutionHint($request);
        if($hint!=='') return redirect()->route('login.student');
        return view('auth.login',['portal'=>'choose','institutionHint'=>'']);
    }
    public function student(Request $request) {
        return view('auth.login',['portal'=>'student','institutionHint'=>'']);
    }
    public function admin(Request $request) {
        return view('auth.login',['portal'=>'admin','institutionHint'=>'']);
    }
    public function store(Request $request) {
        // The two login screens share authentication and existing workspace permissions.
        // Infer identity on the server, not from a client-controlled method selector.
        $legacyEmail=!$request->has('identifier')&&$request->has('email');
        $identifier=$request->input('identifier',$request->input('email'));
        $emailSyntax=is_string($identifier)&&filter_var(trim($identifier),FILTER_VALIDATE_EMAIL)!==false;
        $method=$request->routeIs('login.admin.store')?'email':($emailSyntax?'email':'student');
        if($request->routeIs('login.store')&&$legacyEmail) $method='email';
        $request->merge(['login_method'=>$method,'identifier'=>$identifier]);
        $data=$request->validate([
            'login_method'=>['required',Rule::in(['email','student'])],
            'identifier'=>['required','string','max:255'],
            'password'=>['required','string','max:1024'],
        ]);
        if($request->routeIs('login.admin.store')&&!$emailSyntax) return back()->withErrors(['identifier'=>'Enter your administrator email address. Students can use the Student sign-in page.'])->onlyInput('identifier');
        $identifier=trim($data['identifier']);
        $credentials=null;
        if($data['login_method']==='email') {
            if(filter_var($identifier,FILTER_VALIDATE_EMAIL)) $credentials=['email'=>$identifier];
        } else {
            // Only the globally unique account login ID is accepted.
            $id=app(\App\Services\Authorization\StudentLoginIdentity::class)->resolve($identifier);
            if($id!==null) $credentials=['id'=>$id];
        }
        if (!$credentials || !Auth::attempt($credentials+['password'=>$data['password'],'status'=>'active'])) {
            app(\App\Services\Audit\ActivityLogService::class)->record('authentication','login_failed','Login rejected',outcome:'failed');
            return back()->withErrors([($legacyEmail?'email':'identifier')=>$request->routeIs('login.admin.store')?'Unable to sign in. Check your administrator email address and password.':'Unable to sign in. Check your email or student login ID and password. Ask your institution to confirm your login ID. If you have no email, contact your institution for a password reset.'])->onlyInput('identifier');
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
