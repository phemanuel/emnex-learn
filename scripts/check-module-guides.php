<?php
// Standalone, no database or Laravel boot required.
$root=dirname(__DIR__);
function config($key,$default=[]){return require __DIR__.'/../config/eduvelis-guides.php';}
require $root.'/app/Services/Support/ModuleGuide.php';
$service=new \App\Services\Support\ModuleGuide;
$map=['super-admin.dashboard'=>'platform.dashboard','admin.dashboard'=>'client.dashboard','super-admin.clients.index'=>'clients','super-admin.modules.edit'=>'modules','super-admin.features.index'=>'features','super-admin.features.prices.index'=>'features.prices','super-admin.subscriptions.renew.form'=>'subscriptions','super-admin.users.edit'=>'platform.users','admin.users.edit'=>'client.users','super-admin.roles.create'=>'platform.roles','admin.roles.create'=>'client.roles','super-admin.permissions.index'=>'permissions','super-admin.activity-logs.show'=>'platform.activity-logs','admin.activity.show'=>'client.activity','super-admin.settings.index'=>'platform.settings','admin.settings.edit'=>'client.settings','super-admin.oversight.show'=>'oversight','super-admin.academic.index'=>'global.academic','super-admin.candidates.index'=>'global.candidates','super-admin.questions.index'=>'global.questions','super-admin.exams.index'=>'global.exams','super-admin.operational.select'=>'operational.select','admin.academic.index'=>'academic','super-admin.operational.academic.index'=>'academic','admin.cbt.candidates.index'=>'cbt.candidates','admin.cbt.groups.show'=>'cbt.groups','admin.cbt.candidates.import'=>'cbt.candidates.import','admin.cbt.questions.taxonomy'=>'cbt.questions.taxonomy','admin.cbt.questions.directory'=>'cbt.questions','admin.cbt.questions.import'=>'cbt.questions.import','admin.cbt.exams.create'=>'cbt.exams','admin.cbt.exams.show'=>'cbt.exams.show','super-admin.operational.cbt.exams.show'=>'cbt.exams.show','super-admin.operational.cbt.questions.import'=>'cbt.questions.import','admin.cbt.candidates.reset-password'=>'password','password.change'=>'password','workspace.index'=>'workspace'];
$guides=config('eduvelis-guides');
foreach($map as $route=>$key)if($service->current($route)!==$guides[$key])throw new RuntimeException('Route mismatch: '.$route);
if($service->current('admin.academic.index','candidate_academic_enrolments')!==$guides['academic.enrolment'])throw new RuntimeException('Enrolment mismatch');
if($service->current('unknown.route')['title']!=='Workspace help')throw new RuntimeException('Fallback mismatch');
$writtenOnly=['cbt.centres.operations','cbt.duties.attendance','cbt.centres.attendance','cbt.duties.incidents','cbt.centres.incidents'];
foreach($guides as $key=>$g){
 if(!is_array($g['steps'])||count($g['steps'])<3)throw new RuntimeException('Missing steps: '.$key);
 if(!array_key_exists('video',$g))throw new RuntimeException('Missing video declaration: '.$key);
 $videos=$g['extra_videos']??[];
 if($g['video']===null){if(!in_array($key,$writtenOnly,true))throw new RuntimeException('Unexpected missing primary video: '.$key);echo 'Written-only guide: '.$key.PHP_EOL;}
 else array_unshift($videos,['file'=>$g['video']]);
 foreach($videos as $v){$file=$v['file']??null;if(!is_string($file)||!preg_match('/^[a-zA-Z0-9_-]+\.mp4$/D',$file)||!is_file($root.'/public/guides/videos/'.$file))throw new RuntimeException('Missing or invalid video: '.$key.' / '.($file??''));}
}
echo count($map)." route checks plus enrolment and fallback passed; all declared video files exist; written-only guides explicitly listed.\n";
