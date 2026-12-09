<?php
namespace App\Services\Authorization;
use Illuminate\Support\Facades\DB;
use App\Services\Audit\ActivityLogService;
final class PermissionRegistry {
 public function entries(): array {
  $config=config('eduvelis-permissions');$rows=[];
  $add=function($code,$scope,$module,$feature,$action,$implemented)use(&$rows){
   if(isset($rows[$code]))throw new \LogicException("Duplicate permission: $code");
   $rows[$code]=['code'=>$code,'name'=>ucfirst(str_replace(['_','.'],' ',$action)).' — '.str_replace(['_','.'],' ',$feature??$module),'scope'=>$scope,'module_code'=>$module,'feature_code'=>$feature,'action_code'=>$action,'is_implemented'=>$implemented];
  };
  foreach(['platform'=>true,'platform_planned'=>false] as $key=>$ready)foreach($config[$key] as $module=>$actions)foreach(explode(' ',$actions) as $action)$add("$module.$action",'platform',$module,null,$action,$ready);
  foreach($config['tenant_core'] as $code=>$ready)$add($code,'tenant','tenant_admin',null,substr($code,strrpos($code,'.')+1),$ready);
  foreach($config['features'] as $feature=>$actions)foreach(explode(' ',$actions) as $action){$code="$feature.$action";$add($code,'tenant',explode('.',$feature)[0],$feature,$action,in_array($code,$config['implemented_feature_permissions'],true));}
  return $rows;
 }
 public function sync(): array {
  return DB::transaction(function(){
   $counts=['created'=>0,'updated'=>0,'unchanged'=>0];
   foreach($this->entries() as $code=>$row){
    $old=DB::table('permissions')->where('code',$code)->lockForUpdate()->first();
    if($old && $old->scope!==$row['scope'])throw new \LogicException("Scope conflict for $code; resolve manually before syncing.");
    if(!$old){DB::table('permissions')->insert($row+['created_at'=>now(),'updated_at'=>now()]);$counts['created']++;continue;}
    $changed=false;foreach($row as $k=>$v){if((string)$old->$k!==(string)$v && !($k==='is_implemented' && (bool)$old->$k===$v)){$changed=true;break;}}
    if($changed){DB::table('permissions')->where('id',$old->id)->update($row+['updated_at'=>now()]);$counts['updated']++;}else $counts['unchanged']++;
   }
   if($counts['created']||$counts['updated'])app(ActivityLogService::class)->record('permissions','synced','Permission registry synchronised',null,[],$counts);
   return $counts;
  },3);
 }
 public function templateCodes(string $template): array {
  $patterns=config('eduvelis-permissions.role_templates.'.$template,[]);
  return array_values(array_filter(array_keys($this->entries()),fn($code)=>\Illuminate\Support\Str::is($patterns,$code)));
 }
}
