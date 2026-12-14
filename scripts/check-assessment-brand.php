<?php
declare(strict_types=1);
$root=dirname(__DIR__);$layout=file_get_contents($root.'/resources/views/layouts/eduvelis-candidate.blade.php');$header=file_get_contents($root.'/resources/views/components/eduvelis/assessment-brand-header.blade.php');$footer=file_get_contents($root.'/resources/views/components/eduvelis/assessment-brand-footer.blade.php');$css=file_get_contents($root.'/public/css/eduvelis-assessment-brand.css');
$checks=[
 'single header'=>substr_count($layout,"@include('components.eduvelis.assessment-brand-header')")===1,
 'single footer'=>substr_count($layout,"@include('components.eduvelis.assessment-brand-footer')")===1,
 'header outside fragment'=>strpos($layout,'assessment-brand-header')<strpos($layout,'<main class="cp-main">'),
 'footer outside fragment'=>strpos($layout,'assessment-brand-footer')>strpos($layout,'</main>'),
 'entry and resume routes'=>substr_count($layout,"if(request()->routeIs('candidate.cbt','candidate.details','candidate.attempt'))")===2,
 'tenant context'=>str_contains($header,'TenantContext::class)->tenant()'),
 'tenant-specific logo'=>str_contains($header,'dataUri((int) $assessmentInstitution->id)'),
 'escaped identity'=>str_contains($header,'{{ $assessmentInstitution->name }}'),
 'logo fallback'=>str_contains($header,'ev-assessment-institution-fallback'),
 'platform icon'=>str_contains($footer,'<x-eduvelis.icon name="brand"/>'),
 'hidden outside assessment'=>str_contains($css,'.ev-assessment-brand-header,.ev-assessment-brand-footer{display:none}'),
 'right footer'=>str_contains($css,'justify-content:flex-end'),
];
foreach($checks as $name=>$pass){if(!$pass){fwrite(STDERR,"FAIL: $name\n");exit(1);}}
echo count($checks)." assessment branding structural checks passed.\n";
