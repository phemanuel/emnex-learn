<?php
// Non-destructive standalone checks; does not bootstrap Laravel or touch the database.
declare(strict_types=1);
$root=dirname(__DIR__); chdir($root);
$checks=['check-centres','check-centre-workspace','check-duty-monitoring','check-attendance','check-centre-incidents','check-centre-operations','check-compact-interface','check-module-guides','check-assessment-results','check-attempt-review','check-report-refinements','check-submission-reliability'];
$failed=[];
foreach($checks as $check){echo "\n=== $check ===\n";passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg('scripts/'.$check.'.php'),$status);if($status!==0)$failed[]=$check;}
if($failed){fwrite(STDERR,'Failed: '.implode(', ',$failed).PHP_EOL);exit(1);}
echo count($checks)." standalone suites passed. Database, browser, concurrency and load tests remain separate.\n";
