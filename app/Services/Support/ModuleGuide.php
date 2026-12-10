<?php
namespace App\Services\Support;
final class ModuleGuide {
 public function current(?string $route, ?string $kind=null): array {
  $route=$route??''; $guides=config('eduvelis-guides',[])+config('eduvelis-candidate-guide',[]);
  if($route==='super-admin.operational.select') return $guides['operational.select'];
  if(in_array($route,['admin.academic.index','super-admin.operational.academic.index'],true)&&in_array($kind,['candidate_academic_enrolments','candidate_subject_registrations'],true)) return $guides['academic.enrolment'];
  $key=preg_replace('/^(super-admin\.operational\.|super-admin\.|admin\.)/','',$route);
  if(str_contains($key,'reset-password')||str_starts_with($key,'password.')) return $guides['password'];
  $platform=str_starts_with($route,'super-admin.')&&!str_starts_with($route,'super-admin.operational.');
  if($platform&&preg_match('/^(academic|candidates|questions|exams)\./',$key,$m)) $key='global.'.$key;
  elseif(preg_match('/^(dashboard|users|roles|settings|activity-logs|activity)(\.|$)/',$key)) $key=($platform?'platform.':'client.').$key;
  uksort($guides,fn($a,$b)=>strlen($b)<=>strlen($a));
  foreach($guides as $prefix=>$guide) if($key===$prefix||str_starts_with($key,$prefix.'.')) return $guide;
  return ['title'=>'Workspace help','steps'=>['Use navigation to open an available module.','Review required fields and validation messages before saving.'],'notes'=>'A detailed guide has not been published for this page. Contact your administrator.','video'=>null];
 }
}
