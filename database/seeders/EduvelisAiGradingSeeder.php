<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
final class EduvelisAiGradingSeeder extends Seeder {
 public function run():void {DB::transaction(function(){ $module=DB::table('modules')->where('code','cbt')->firstOrFail();$core=DB::table('features')->where('code','cbt.core')->firstOrFail();$f=DB::table('features')->where('code','cbt.ai_grading')->first();$id=$f?->id??DB::table('features')->insertGetId(['module_id'=>$module->id,'code'=>'cbt.ai_grading','name'=>'AI-assisted grading','description'=>'Optional examiner-requested grading suggestions. Human approval required.','is_required'=>false,'is_active'=>true,'unit'=>'requests/day','default_limit'=>20,'created_at'=>now(),'updated_at'=>now()]);if(!DB::table('feature_dependencies')->where('feature_id',$id)->where('required_feature_id',$core->id)->exists())DB::table('feature_dependencies')->insert(['feature_id'=>$id,'required_feature_id'=>$core->id,'created_at'=>now(),'updated_at'=>now()]);});}
}
