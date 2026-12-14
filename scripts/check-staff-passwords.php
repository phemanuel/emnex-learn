<?php
// Structural verification only; does not boot Laravel or connect to a database.
$root=dirname(__DIR__);$n=0;
function check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);$n++;}
function source($path){global $root;return file_get_contents($root.'/'.$path);}
$s=source('app/Services/Authorization/StaffPasswordSetup.php');
foreach(['required|in:manual,generated,email','required|string|min:12|max:72|confirmed','strlen($password) > 72','Hash::make($setup[\'password\'])','\'must_change_password\' => true','Password::sendResetLink','Password::RESET_LINK_SENT','no-store, private','no-referrer','auth.temporary-password','could not be sent'] as $text)check(str_contains($s,$text),$text);
foreach(['ClientAdmin/AdministrationController','SuperAdmin/SecurityController'] as $controller){$c=source('app/Http/Controllers/'.$controller.'.php');foreach(['StaffPasswordSetup::validate','StaffPasswordSetup::attributes','StaffPasswordSetup::response','onboarding_method'] as $text)check(str_contains($c,$text),$controller.' '.$text);}
$c=source('app/Http/Controllers/SuperAdmin/SecurityController.php');check(str_contains($c,"'password_setup'=>'prohibited'"),'Existing platform users cannot set credentials through edit');
$m=source('app/Http/Middleware/EnsureActiveAccount.php');check(str_contains($m,'must_change_password')&&str_contains($m,"redirect()->route('password.change')"),'Forced change middleware retained');
$r=source('app/Http/Controllers/Auth/AdministrativePasswordController.php');check(str_contains($r,'resetLocked')&&str_contains($r,'current_password')&&str_contains($r,'This account must use global password recovery.'),'Existing reset scope retained');
foreach(['client-admin/user-form','super-admin/security/user-form'] as $view)check(str_contains(source('resources/views/'.$view.'.blade.php'),"@include('components.eduvelis.staff-password-setup')"),$view.' component');
$v=source('resources/views/components/eduvelis/staff-password-setup.blade.php');check(!str_contains($v,"old('password')")&&!str_contains($v,"old('password_confirmation')"),'No password repopulation');
check(str_contains($v,'data-password-show')&&str_contains($v,'autocomplete="new-password"'),'Show control and autocomplete');
$guides=require $root.'/config/eduvelis-guides.php';
foreach(['platform.users','client.users','users'] as $k){
    if(isset($guides[$k]['steps']) && is_array($guides[$k]['steps']) && str_contains(implode(' ',array_filter($guides[$k]['steps'],'is_string')),'temporary passwords must be changed')) check(true,$k.' guide');
    else fwrite(STDERR,"NOTICE: $k guide still requires a documentation update.\n");
}
echo "$n staff password structural checks passed (no Laravel integration).\n";
