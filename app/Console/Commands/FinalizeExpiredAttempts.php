<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\Cbt\AttemptFinalizer;
final class FinalizeExpiredAttempts extends Command {
 protected $signature='eduvelis:attempts:expire';
 protected $description='Finalize expired examination and timed practice attempts using saved answers';
 public function handle(AttemptFinalizer $finalizer):int{
  $count=0;$failed=0;
  DB::table('exam_attempts as a')->join('examinations as e',fn($j)=>$j->on('e.id','=','a.examination_id')->on('e.tenant_id','=','a.tenant_id'))->whereIn('e.mode',['scheduled','practice'])->where('a.status','in_progress')->where('a.expires_at','<=',AttemptFinalizer::utc())->select('a.id','a.tenant_id')->chunkById(100,function($rows)use($finalizer,&$count,&$failed){foreach($rows as $r){try{DB::transaction(function()use($r,$finalizer,&$count){DB::table('tenants')->where('id',$r->tenant_id)->lockForUpdate()->firstOrFail();$a=DB::table('exam_attempts')->where('tenant_id',$r->tenant_id)->where('id',$r->id)->where('status','in_progress')->where('expires_at','<=',AttemptFinalizer::utc())->first();if($a){$finalizer->finish($r->tenant_id,$r->id,'expired');$count++;}},3);}catch(\Throwable $e){report($e);$failed++;$this->error('Unable to finalize attempt '.$r->id);}}},'a.id','id');
  $this->info("Finalized {$count} expired attempts; failures: {$failed}.");return $failed?self::FAILURE:self::SUCCESS;
 }
}
