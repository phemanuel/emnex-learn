<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
final class PasswordController extends Controller {
    public function forgot() { return view('auth.forgot-password'); }
    public function send(Request $request) {
        $request->validate(['email'=>'required|email|max:255']);
        Password::sendResetLink($request->only('email'));
        return back()->with('status','If the account exists, a reset link will be sent.');
    }
    public function reset(Request $request, string $token) { return view('auth.reset-password',['token'=>$token,'email'=>$request->query('email')]); }
    public function update(Request $request) {
        $request->validate(['token'=>'required','email'=>'required|email|max:255','password'=>'required|string|min:12|max:72|confirmed']);
        $status=Password::reset($request->only('email','password','password_confirmation','token'),function ($user,$password) use ($request) {
            \Illuminate\Support\Facades\DB::transaction(function()use($user,$password,$request){
                $user=\App\Models\User::query()->lockForUpdate()->findOrFail($user->id);
                if(!Password::tokenExists($user,$request->input('token'))) throw \Illuminate\Validation\ValidationException::withMessages(['email'=>'This reset link is no longer valid.']);
                app(\App\Services\Authorization\PasswordManagementService::class)->rotate($user,$password,false);
                app(\App\Services\Audit\ActivityLogService::class)->record('authentication','password_reset','Password reset completed',$user,actorId:$user->id);
            });
            event(new PasswordReset($user));
        });
        return $status===Password::PASSWORD_RESET ? redirect()->route('login')->with('status','Password updated.') : back()->withErrors(['email'=>'Unable to reset password. Request a new link.']);
    }
}
