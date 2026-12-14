<?php
/** Non-destructive registration in the shared candidate layout. */
declare(strict_types=1);
$root=dirname(__DIR__); $check=in_array('--check',$argv,true);
$rel='resources/views/layouts/eduvelis-candidate.blade.php'; $path=$root.'/'.$rel;
foreach([$rel,'public/css/eduvelis-assessment-brand.css','resources/views/components/eduvelis/assessment-brand-header.blade.php','resources/views/components/eduvelis/assessment-brand-footer.blade.php','app/Services/Support/InstitutionBranding.php','public/js/eduvelis-candidate.js'] as $file){if(!is_file($root.'/'.$file)){fwrite(STDERR,"Missing $file. Install preceding stages first.\n");exit(1);}}
$old=file_get_contents($path);$s=$old;
$patches=[
 ['</head>', '<!-- eduvelis-assessment-brand:css -->' . "\n" . '<link rel="stylesheet" href="{{ asset(\'css/eduvelis-assessment-brand.css\') }}?v=4915">' . "\n", false],
 ['<main class="cp-main">', '<!-- eduvelis-assessment-brand:header -->' . "\n" . "<?php if(request()->routeIs('candidate.cbt','candidate.details','candidate.attempt')) { ?>\n@include('components.eduvelis.assessment-brand-header')\n<?php } ?>\n", false],
 ['</main>', "\n<!-- eduvelis-assessment-brand:footer -->\n<?php if(request()->routeIs('candidate.cbt','candidate.details','candidate.attempt')) { ?>\n@include('components.eduvelis.assessment-brand-footer')\n<?php } ?>\n", true],
];
foreach($patches as [$anchor,$snippet,$after]){
 if(substr_count($s,$snippet)===1)continue;
 if(substr_count($s,$anchor)!==1 || preg_match('/eduvelis-assessment-brand:'.($anchor==='</head>'?'css':($after?'footer':'header')).'\b/',$s)){fwrite(STDERR,"Unexpected layout near $anchor; no existing files changed.\n");exit(1);}
 $s=str_replace($anchor,$after?$anchor.$snippet:$snippet.$anchor,$s);
}
if(!str_contains(file_get_contents($root.'/public/js/eduvelis-candidate.js'),"classList.add('cp-active-assessment')")){fwrite(STDERR,"Unexpected active assessment implementation; no existing files changed.\n");exit(1);}
if($check){if($s!==$old){fwrite(STDERR,"Branding not installed.\n");exit(1);}echo "PASS: assessment branding registered in candidate layout.\n";exit;}
if($s!==$old){$backup=$root.'/storage/app/eduvelis-assessment-brand-backups/'.date('Ymd-His').'-'.bin2hex(random_bytes(3));if(!mkdir($backup,0775,true)||!copy($path,$backup.'/eduvelis-candidate.blade.php'))throw new RuntimeException('Backup failed.');if(file_put_contents($path,$s,LOCK_EX)===false)throw new RuntimeException('Write failed; restore layout from '.$backup);echo "Candidate layout updated; backup: $backup\n";}else echo "Already installed.\n";
