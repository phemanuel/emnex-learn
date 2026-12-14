<?php
$root=dirname(__DIR__);$service=file_get_contents($root.'/app/Services/Cbt/StudentPerformance.php');$controller=file_get_contents($root.'/app/Http/Controllers/Candidate/ResultController.php');$view=file_get_contents($root.'/resources/views/candidate/performance.blade.php');$index=file_get_contents($root.'/resources/views/candidate/results.blade.php');
$checks=[
'Candidate membership scope'=>str_contains($controller,"where('a.membership_id',"),
'Existing mode entitlement'=>str_contains($controller,'modeEnabled('),
'Existing tenant release lock'=>str_contains($controller,'lockForUpdate()'),
'Candidate query reused'=>str_contains($controller,'StudentPerformance::forCandidate($this->query($mode))'),
'Submitted only'=>str_contains($service,"where('a.status','submitted')"),
'Final status only'=>str_contains($service,"whereIn('r.status',['graded','published'])"),
'Release required'=>str_contains($service,"whereNotNull('r.published_at')"),
'Score required'=>str_contains($service,"whereNotNull('r.percentage')"),
'Bounded recent history'=>str_contains($service,'limit(10)'),
'No result caching'=>str_contains($controller,'private, no-store'),
'Shared metric grid'=>str_contains($view,'ev-metric-grid'),
'Empty state'=>str_contains($view,'Not available'),
'Collapsible history'=>str_contains($view,'<details>'),
'Existing result history retained'=>str_contains($index,'er-history')&&str_contains($index,'$rows->links'),
'No question data in analytics'=>!str_contains($service,'attempt_answers')&&!str_contains($service,'attempt_questions'),
];foreach($checks as $label=>$ok){echo ($ok?'PASS ':'FAIL ').$label.PHP_EOL;if(!$ok)exit(1);}echo count($checks)." structural checks passed; database and browser tests remain pending.\n";
