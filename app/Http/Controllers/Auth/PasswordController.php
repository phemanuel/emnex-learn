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
        $request->validate(['token'=>'required','email'=>'required|email|max:255','password'=>'required|string|min:12|max:128|confirmed']);
        $status=Password::reset($request->only('email','password','password_confirmation','token'),function ($user,$password) {
            \Illuminate\Support\Facades\DB::transaction(function()use($user,$password){
                $user->forceFill(['password'=>Hash::make($password),'remember_token'=>Str::random(60)])->save();
                \Illuminate\Support\Facades\DB::table('sessions')->where('user_id',$user->id)->delete();
                app(\App\Services\Audit\ActivityLogService::class)->record('authentication','password_reset','Password reset completed',$user,actorId:$user->id);
            });
            event(new PasswordReset($user));
        });
        return $status===Password::PASSWORD_RESET ? redirect()->route('login')->with('status','Password updated.') : back()->withErrors(['email'=>'Unable to reset password. Request a new link.']);
    }
}
