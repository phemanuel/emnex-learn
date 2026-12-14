<?php
require dirname(__DIR__).'/app/Services/Authorization/RoleCode.php';
use App\Services\Authorization\RoleCode;
$count=0;
function check($actual,$expected,$label){global $count;if($actual!==$expected)throw new RuntimeException($label.' failed: '.var_export($actual,true));$count++;}
foreach(['Invigilator'=>'invigilator','Exam Supervisor'=>'exam_supervisor','INVIG'=>'invig','  Head--of Department  '=>'head_of_department','123 Exam'=>'role_123_exam','!!!'=>'role','中文'=>'role','A__B'=>'a_b'] as $name=>$expected)check(RoleCode::base($name),$expected,$name);
check(RoleCode::generate('Invigilator',[]),'invigilator','initial');
check(RoleCode::generate('Invigilator',['INVIGILATOR']),'invigilator_2','case collision');
check(RoleCode::generate('Invigilator',['invigilator','invigilator_2']),'invigilator_3','duplicate');
check(RoleCode::generate('Super Admin',[]),'super_admin_2','reserved platform');
check(RoleCode::generate('Organisation Owner',[]),'organisation_owner_2','reserved tenant');
$base=str_repeat('a',80);check(strlen(RoleCode::base(str_repeat('a',150))),80,'limit');
check(RoleCode::generate($base,[$base]),str_repeat('a',78).'_2','suffix limit');
check(RoleCode::generate('!!!',['role']),'role_2','fallback collision');
foreach(['app/Http/Controllers/ClientAdmin/AdministrationController.php','app/Http/Controllers/SuperAdmin/SecurityController.php'] as $file){$s=file_get_contents(dirname(__DIR__).'/'.$file);check(str_contains($s,'RoleCode::generate('),true,$file.' server generation');check(str_contains($s,"\$rules['code']"),false,$file.' no manual code validation');}
foreach(['resources/views/client-admin/role-form.blade.php','resources/views/super-admin/security/role-form.blade.php'] as $file){$s=file_get_contents(dirname(__DIR__).'/'.$file);check(str_contains($s,'data-role-code-preview readonly'),true,$file.' readonly');check(str_contains($s,'name="code"'),false,$file.' no submitted code');check(str_contains($s,'eduvelis-role-code.js'),true,$file.' preview');}
echo "$count role code checks passed (pure logic and source checks).\n";
