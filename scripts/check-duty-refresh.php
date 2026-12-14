<?php
$root=dirname(__DIR__);
$s=file_get_contents($root.'/resources/views/client-admin/cbt/centres/duties.blade.php');
$checks=[
'GET refresh form'=>str_contains($s,'<form method="GET" action="{{ $url() }}#duty-roster"'),
'duty preserved'=>str_contains($s,'name="duty" value="{{ $selected->id }}"'),
'roster page preserved'=>str_contains($s,'name="roster_page" value="{{ $roster->currentPage() }}"'),
'duty page preserved'=>str_contains($s,'name="page" value="{{ $duties->currentPage() }}"'),
'submit control'=>str_contains($s,'<button type="submit" class="centre-button">Refresh roster</button>'),
'fresh timestamp'=>str_contains($s,'Last refreshed: {{ $refreshed }}')&&str_contains($s,"format('d M Y H:i:s T')"),
'old refresh link removed'=>!preg_match('~<a[^>]*>Refresh roster</a>~',$s),
'view roster retained'=>str_contains($s,'>View roster</a>'),
];foreach($checks as $name=>$ok){echo ($ok?'PASS: ':'FAIL: ').$name.PHP_EOL;if(!$ok)exit(1);}echo count($checks).' duty refresh structural checks passed.'.PHP_EOL;
