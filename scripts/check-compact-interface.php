<?php
declare(strict_types=1);
$root=dirname(__DIR__);$n=0;
function check(bool $condition,string $message):void{global $n;if(!$condition)throw new RuntimeException('FAIL: '.$message);$n++;echo 'PASS: '.$message.PHP_EOL;}
function source(string $path):string{global $root;$file=$root.'/'.$path;if(!is_file($file))throw new RuntimeException('Missing '.$path);return file_get_contents($file);}
$exam=source('resources/views/client-admin/cbt/exams/show.blade.php');$grade=source('resources/views/client-admin/cbt/results/grading.blade.php');$review=source('resources/views/components/eduvelis/attempt-review.blade.php');$js=source('public/js/eduvelis-compact.js');$css=source('public/css/eduvelis-compact.css');
check(str_contains($exam,'class="ev-exam-section ex-section-target"')&&str_contains($exam,'id="manual-section-{{ $s->id }}"'),'Native collapsible exam sections retain original anchors');
check(str_contains($exam,"session('manual_section')")&&str_contains($exam,"old('section')"),'Server restores affected section after saving or validation');
check(str_contains($exam,'$sectionMarks($s)/10000')&&str_contains($exam,"$".'s->pools->sum(\'question_count\')'),'Section summaries retain calculated totals');
check(str_contains($exam,'name="action" value="manual_bulk"')&&str_contains($exam,'name="action" value="pool"')&&str_contains($exam,'name="action" value="publish"'),'Original question and publication controls retained');
check(str_contains($grade,'ev-grade-disclosure')&&str_contains($grade,'name="grades[{{ $q->id }}][score]"')&&str_contains($grade,'id="grade-form"'),'Grading disclosures retain the original form and score fields');
check(str_contains($review,'if($student)')&&str_contains($review,'<section class="ev-review-question"'),'Student disclosure and fully expanded print markup are separate');
check(str_contains($js,'#monitor-data')&&str_contains($js,"root.querySelector('#cp-timer,#cp-answer,#cp-monitor-content')"),'Active assessment and dynamic monitor controls excluded');
check(str_contains($js,"addEventListener('invalid'")&&str_contains($js,'hashchange'),'Validation and deep links reveal controls');
check(str_contains($css,'@media screen')&&str_contains($css,'--ev-muted:#000')&&str_contains($css,'--ev-secondary:#000')&&str_contains($css,'color:#000')&&str_contains($css,'font-size:15px'),'Screen-only readable shared styles');
check(is_file($root.'/public/guides/videos/cbt-compact-sections.mp4'),'Compact interface illustrated video present');
foreach(['layouts/eduvelis-admin.blade.php','layouts/eduvelis-client.blade.php','layouts/eduvelis-candidate.blade.php','layouts/emnex-auth.blade.php','layouts/emnex-login.blade.php','auth/workspaces.blade.php'] as $layout){$s=source('resources/views/'.$layout);check(substr_count($s,'<!-- eduvelis-compact-interface:start -->')===1&&substr_count($s,'<!-- eduvelis-compact-interface:end -->')===1,'Shared assets registered once: '.$layout);}
echo $n.' compact interface checks passed.'.PHP_EOL;
