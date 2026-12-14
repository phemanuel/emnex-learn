<?php
namespace App\Services\Authorization;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash,Password};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** New accounts only. Existing account credentials use the administrative reset service. */
final class StaffPasswordSetup
{
    public static function validate(Request $request, string $legacyDefault = 'email'): array
    {
        // Never repopulate password fields on validation failure; Laravel's standard
        // password and password_confirmation fields are excluded from flashed input.
        $request->merge(['password_setup' => $request->input('password_setup', $legacyDefault)]);
        $data = $request->validate(['password_setup' => 'required|in:manual,generated,email']);
        $method = $data['password_setup'];
        $request->validate(['password' => $method === 'manual' ? 'required|string|min:12|max:72|confirmed' : 'prohibited', 'password_confirmation' => $method === 'manual' ? 'required|string' : 'prohibited']);
        $password = $method === 'manual' ? $request->input('password') : ($method === 'generated' ? app(PasswordManagementService::class)->generate() : Str::random(48));
        if (strlen($password) > 72) throw ValidationException::withMessages(['password' => 'Use a password of at most 72 bytes.']);
        return ['method' => $method, 'password' => $password];
    }

    public static function attributes(array $setup): array
    {
        return ['password' => Hash::make($setup['password']), 'must_change_password' => true];
    }

    /** Called only after the account and its role assignments have committed. */
    public static function response(User $target, array $setup, string $back)
    {
        if ($setup['method'] === 'generated') {
            return response()->view('auth.temporary-password', ['target' => $target, 'back' => $back, 'temporary' => $setup['password']])->header('Cache-Control', 'no-store, private')->header('Referrer-Policy', 'no-referrer');
        }
        if ($setup['method'] === 'email') {
            if ($target->status !== 'active') return redirect()->to($back)->with('warning', 'User saved. Activate the account before requesting a password setup link.');
            try {
                $status = Password::sendResetLink(['email' => $target->email]);
                if ($status === Password::RESET_LINK_SENT) return redirect()->to($back)->with('success', 'User saved. Password setup link requested through the configured mail service.');
            } catch (\Exception $e) {
                // Do not log transport exceptions containing message bodies or reset links.
            }
            return redirect()->to($back)->with('warning', 'User saved, but the password setup link could not be sent. Check mail configuration or use Reset password.');
        }
        return redirect()->to($back)->with('success', 'User saved. Share the temporary password securely. A password change is required at first login.');
    }
}
