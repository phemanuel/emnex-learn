<?php
$root=dirname(__DIR__);$v=file_get_contents($root.'/resources/views/client-admin/cbt/centres/index.blade.php');$c=file_get_contents($root.'/app/Http/Controllers/ClientAdmin/CentreController.php');$n=0;
$check=function($ok,$name)use(&$n){if(!$ok)throw new RuntimeException($name);echo 'PASS '.$name.PHP_EOL;$n++;};
foreach(['centres','planning','allocations','duties'] as $tab)$check(str_contains($v,"\$tab==='$tab'"),$tab.' workspace');
$check(str_contains($v,'aria-current="page"'),'active navigation');
$check(str_contains($c,"\$filter=\$d['filter']??'upcoming'"),'upcoming default');
$check(str_contains($c,"whereColumn('a.tenant_id','s.tenant_id')"),'tenant-scoped attempts filter');
$check(str_contains($c,"\$schedule=\$tab!=='centres'"),'independent centre directory');
$check(str_contains($c,'$s->locked($p,'),'existing permission guard');
$check(str_contains($c,"'batch_id'=>'required|integer|min:0'"),'explicit allocation destination');
$check(str_contains($v,'value="0"')&&str_contains($v,'Choose allocation action'),'explicit unallocate control');
$check(str_contains($v,'centre-select-all'),'page selection');
$check(str_contains($v,'EduvelisDialog.confirmSubmit'),'custom confirmation');
$check(!preg_match('/(?<![\w.])(?:alert|confirm|prompt)\s*\(/',$v),'no native dialogs');
$check(str_contains($c,'#centre-workspace'),'return to workspace');
$check(str_contains($v,'$lockReason'),'specific planning reason');
echo "$n workspace structural checks passed.\n";
