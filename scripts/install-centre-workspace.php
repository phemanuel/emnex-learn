<?php
$root=dirname(__DIR__);$path=$root.'/config/eduvelis-guides.php';$g=require $path;
if(!isset($g['cbt.centres']))throw new RuntimeException('Install Stage 4.9.1 first.');
$old=$g;
$g['cbt.centres']['title']='Examination centre management';
$g['cbt.centres']['steps']=[
 'Centres & halls: use Add centre, Add hall, Edit centre or Deactivate centre. No schedule selection is needed.',
 'Schedule planning: select an upcoming schedule and choose Open schedule. Reserve a hall / create batch, specifying the seat limit.',
 'Candidate allocations: choose individual candidates or Select page for bulk allocation. Explicitly choose a destination batch or Unallocate selected candidates.',
 'Invigilator duties: assign active staff to a reserved hall or the entire schedule. Grant duty_view separately.',
 'Use All schedules for historical review. Started schedules cannot be replanned. Duties can still be revoked.'
];
$g['cbt.centres']['notes']='Centres are optional. Reservations are logistical and cover the entire schedule window. They do not change examination access or duration.';
$g['cbt.centres']['troubleshooting']='If no editable schedule is listed, create an upcoming schedule without attempts. If capacity is exceeded, select fewer candidates or another hall. Remove unused reservations and duties before rescheduling.';
$g['cbt.centres']['video_label']='Stage 4.9.1 illustrated walkthrough (previous layout; use the updated written steps)';
if($g===$old){echo "Guide already updated.\n";exit;}
$backup=$root.'/storage/app/eduvelis-centres-backups/'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(3));
if(!mkdir($backup,0755,true)||!copy($path,$backup.'/eduvelis-guides.php'))throw new RuntimeException('Guide backup failed');
$data="<?php\nreturn ".var_export($g,true).";\n";if(file_put_contents($path,$data,LOCK_EX)!==strlen($data)){copy($backup.'/eduvelis-guides.php',$path);throw new RuntimeException('Guide update failed');}echo "Centre workspace guide updated. Backup: $backup\n";
