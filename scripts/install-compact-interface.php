<?php
// Run from the Eduvelis project root. Preserve existing layout/navigation changes.
declare(strict_types=1);
$root=dirname(__DIR__);
$layouts=['layouts/eduvelis-admin.blade.php','layouts/eduvelis-client.blade.php','layouts/eduvelis-candidate.blade.php','layouts/emnex-auth.blade.php','layouts/emnex-login.blade.php','auth/workspaces.blade.php'];
$assets=<<<'BLADE'
<!-- eduvelis-compact-interface:start -->
<link rel="stylesheet" href="{{ asset('css/eduvelis-compact.css') }}?v=481">
<meta name="ev-compact-errors" content="{{ isset($errors)&&$errors->any()?'1':'0' }}">
<script defer src="{{ asset('js/eduvelis-compact.js') }}?v=481"></script>
<!-- eduvelis-compact-interface:end -->
BLADE;
$changes=[];
foreach($layouts as $name){
 $path=$root.'/resources/views/'.$name;
 if(!is_file($path))throw new RuntimeException('Missing required view: '.$name.'. Install the preceding Eduvelis stages first.');
 $original=file_get_contents($path);
 if(str_contains($original,'<!-- eduvelis-compact-interface:start -->')){
  if(substr_count($original,'<!-- eduvelis-compact-interface:start -->')!==1||!str_contains($original,'<!-- eduvelis-compact-interface:end -->'))throw new RuntimeException('Incomplete compact interface marker: '.$name);
  continue;
 }
 if(substr_count($original,'</head>')!==1)throw new RuntimeException('Unexpected head structure: '.$name.'. No changes written.');
 $changes[$path]=str_replace('</head>',"\n".$assets."\n</head>",$original);
}
$guide=$root.'/config/eduvelis-guides.php';
if(!is_file($guide))throw new RuntimeException('Missing guide configuration. Install previous modules first.');
$source=file_get_contents($guide);
if(!preg_match("~(return json_decode\(<<<'JSON'\R)(.*?)(\RJSON, true, 512, JSON_THROW_ON_ERROR\);)~s",$source,$m))throw new RuntimeException('Unexpected guide configuration format. No changes written.');
$config=json_decode($m[2],true,512,JSON_THROW_ON_ERROR);
if(!isset($config['cbt.exams.show']))throw new RuntimeException('Missing examination management guide.');
$step='Open a section card to view its questions, or use Expand all sections / Collapse all sections. Question counts and maximum marks remain visible. After saving questions or marks, the affected section opens automatically. Add section and Add random pool open only when required.';
if(!in_array($step,$config['cbt.exams.show']['steps'],true)){
 array_splice($config['cbt.exams.show']['steps'],2,0,[$step]);
 $config['cbt.exams.show']['extra_videos'][]=['file'=>'cbt-compact-sections.mp4','label'=>'Compact examination sections and answer review'];
 $changes[$guide]=str_replace($m[0],$m[1].json_encode($config,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR).$m[3],$source);
}
$standard=$root.'/docs/module-usability-standard.md';
if(is_file($standard)){
 $original=file_get_contents($standard);
 if(!str_contains($original,'## Compact interfaces and readable typography (Stage 4.8.1)'))$changes[$standard]=rtrim($original)."\n\n".file_get_contents($root.'/docs/compact-interface-standard.md');
}
foreach($changes as $path=>$content){if(file_put_contents($path,$content,LOCK_EX)===false)throw new RuntimeException('Unable to write '.$path);echo 'Updated '.substr($path,strlen($root)+1).PHP_EOL;}
echo count($changes).' file(s) updated. Compact interface registered. Run php artisan optimize:clear.'.PHP_EOL;
