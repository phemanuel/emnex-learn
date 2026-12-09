<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Authorization\PasswordManagementService;
use App\Services\Audit\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class ChangePasswordController extends Controller {
 public function form(Request $r){return response()->view('auth.change-password')->header('Cache-Control','no-store, private');}
 public function update(Request $r,PasswordManagementService $service){
  $d=$r->validate(['current_password'=>'required|string|max:1024','password'=>'required|string|min:12|max:72|confirmed|different:current_password']);
  $version=DB::transaction(function()use($r,$d,$service){$u=User::query()->lockForUpdate()->findOrFail($r->user()->id);abort_unless((int)$u->credential_version===(int)$r->session()->get('eduvelis_credential_version',0),403);$service->confirm($u,$d['current_password']);$service->rotate($u,$d['password'],false);app(ActivityLogService::class)->record('authentication','password_changed','User changed their password',$u);return (int)$u->credential_version;});
  // Re-authenticate the current session after rotation; all other sessions are invalid.
  $r->session()->regenerate();$r->session()->put('eduvelis_credential_version',$version);
  return redirect()->route('workspace.index')->with('status','Password changed successfully.');
 }
}
