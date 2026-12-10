<?php
$p=dirname(__DIR__).'/resources/views/layouts/eduvelis-admin.blade.php';$s=file_get_contents($p);$original=$s;
$changes=[
 "['Examinations','exam','super-admin.exams.index',['oversight.view','oversight.exams_view']],"=>"['Practice tests','exam','super-admin.practice.index',['oversight.view','oversight.practice_view']],\n            ['Examinations','exam','super-admin.exams.index',['oversight.view','oversight.exams_view']],",
 "['Examinations'=>['exams.index','cbt.scheduled_exams.view'],"=>"['Practice tests'=>['practice.index','cbt.practice_tests.view'],'Examinations'=>['exams.index','cbt.scheduled_exams.view'],",
 "request()->routeIs('super-admin.operational.cbt.exams.*','super-admin.exams.index')?'exams':"=>"request()->routeIs('super-admin.operational.cbt.practice.*','super-admin.practice.index')?'practice':(request()->routeIs('super-admin.operational.cbt.exams.*','super-admin.exams.index')?'exams':",
 "?'import':'candidates')))))) }}"=>"?'import':'candidates'))))))) }}",
 "'super-admin.questions.index','super-admin.exams.index') &&"=>"'super-admin.questions.index','super-admin.exams.index','super-admin.practice.index') &&"
];
if(str_contains($s,"'super-admin.practice.index'")){echo "Practice navigation already installed.\n";exit;}
foreach($changes as $a=>$b){if(substr_count($s,$a)!==1){fwrite(STDERR,"Layout differs; no changes written. Add practice navigation manually.\n");exit(1);}$s=str_replace($a,$b,$s);}
copy($p,$p.'.pre-practice.bak');file_put_contents($p,$s);echo "Practice navigation installed.\n";
