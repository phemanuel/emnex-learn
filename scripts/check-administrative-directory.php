<?php
// Standalone structural regression checks; no database writes.
$root=dirname(__DIR__);
$read=fn($path)=>file_get_contents($root.'/'.$path);
$scope=$read('app/Services/Authorization/AdministrativeDirectory.php');
$tenant=$read('app/Http/Controllers/ClientAdmin/AdministrationController.php');
$platform=$read('app/Http/Controllers/SuperAdmin/SecurityController.php');
$password=$read('app/Http/Controllers/Auth/AdministrativePasswordController.php');
$client=$read('app/Http/Controllers/SuperAdmin/ClientController.php');
$checks=[
 'candidate and student profiles excluded'=>str_contains($scope,"['candidate_profiles', 'student_profiles']"),
 'tenant-qualified membership exclusion'=>str_contains($scope,"'learner.tenant_id'")&&str_contains($scope,"'learner.membership_id'"),
 'filter applied before tenant pagination'=>str_contains($tenant,'$rows=AdministrativeDirectory::memberships('),
 'staff count uses same filter'=>str_contains($tenant,'?AdministrativeDirectory::memberships('),
 'tenant edit and update protected'=>substr_count($tenant,'AdministrativeDirectory::requireMembership($target)')===2,
 'global directory filter'=>str_contains($platform,'$rows=AdministrativeDirectory::accounts('),
 'global edit and update protected'=>substr_count($platform,'AdministrativeDirectory::requireAccount($user)')===2,
 'staff password route protected'=>str_contains($password,'AdministrativeDirectory::requireMembership($member)'),
 'global password route protected'=>str_contains($password,'AdministrativeDirectory::requireAccount($user)'),
 'candidate password route retained'=>str_contains($password,"route('admin.cbt.candidates.index'"),
 'client detail member list filtered'=>str_contains($client,'AdministrativeDirectory::memberships('),
];
foreach($checks as $name=>$ok){if(!$ok){fwrite(STDERR,"FAIL: $name\n");exit(1);}echo "PASS: $name\n";}
echo count($checks)." administrative directory structural checks passed.\n";
