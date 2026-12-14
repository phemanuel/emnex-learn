<?php
namespace App\Http\Controllers\ClientAdmin;
use App\Http\Controllers\Controller;
use App\Services\Cbt\{DutyMonitoring,LiveMonitoring};
use Illuminate\Http\Request;
final class DutyMonitoringController extends Controller
{
    public function snapshot(Request $r,string $tenantSlug,int $duty,DutyMonitoring $scope,LiveMonitoring $monitor){
        $d=$r->validate(['page'=>'nullable|integer|min:1|max:100000']);
        return response()->json($scope->snapshot($duty,(int)($d['page']??1),$monitor))->header('Cache-Control','private, no-store');
    }
    public function intervene(Request $r,string $tenantSlug,int $duty,int $attempt,DutyMonitoring $scope,LiveMonitoring $monitor){
        $d=$r->validate(['operation'=>'required|in:flag,warn,extra,submit','reason'=>'required|string|max:1000','confirmed'=>'required|accepted','minutes'=>'required_if:operation,extra|nullable|integer|min:1|max:30']);
        $assigned=$scope->duty($duty);
        $schedule=app(\App\Services\Cbt\CentreManagement::class)->schedules()->where('s.id',$assigned->exam_schedule_id)->firstOrFail();
        $monitor->intervene((int)$schedule->examination_id,$attempt,$d['operation'],$d['reason'],(int)($d['minutes']??0),$duty);
        return response()->json(['message'=>'Intervention recorded.'])->header('Cache-Control','private, no-store');
    }
}
