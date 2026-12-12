<?php
// Preserve previous layout installer changes and only refresh asset versions.
declare(strict_types=1);
$path=dirname(__DIR__).'/resources/views/layouts/eduvelis-candidate.blade.php';
if(!is_file($path))throw new RuntimeException('Candidate layout missing. Install preceding Eduvelis stages first.');
$source=file_get_contents($path);
$updated=$source;
foreach(['css/eduvelis-candidate.css','js/eduvelis-candidate.js'] as $asset){
 $pattern='~('.preg_quote("{{ asset('$asset') }}",'~').')(?:\?v=[0-9]+)?~';
 $updated=preg_replace($pattern,'${1}?v=488',$updated,-1,$count);
 if($count!==1)throw new RuntimeException('Unexpected candidate asset reference: '.$asset.'. No layout changes written.');
}
if($updated!==$source&&file_put_contents($path,$updated,LOCK_EX)===false)throw new RuntimeException('Unable to update candidate layout.');
echo "Candidate assets registered. Run php artisan optimize:clear.\n";
