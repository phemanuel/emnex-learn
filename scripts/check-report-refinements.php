<?php
declare(strict_types=1);
$root=dirname(__DIR__);$n=0;
function check(bool $ok,string $label):void{global $n;if(!$ok)throw new RuntimeException('FAIL: '.$label);$n++;echo 'PASS: '.$label.PHP_EOL;}
function src(string $path):string{global $root;return file_get_contents($root.'/'.$path);}
if(!function_exists('mb_strtolower')){function mb_strtolower($s){if(preg_match('/[^\x00-\x7F]/',$s))throw new RuntimeException('Install mbstring for Unicode tests.');return strtolower($s);}}
foreach(['FlexibleGrading','AttemptFinalizer','ResultVisibility','AttemptReview','ReportPresentation'] as $name)require_once $root.'/app/Services/Cbt/'.$name.'.php';
use App\Services\Cbt\{AttemptReview,ReportPresentation};
check(ReportPresentation::duration(61)==='1 minute, 1 second','Readable duration');
check(ReportPresentation::duration(3661)==='1 hour, 1 minute, 1 second','Long duration');
check(ReportPresentation::duration(0)==='0 seconds','Zero duration');
$q=(object)['id'=>1,'position'=>1,'marks'=>6,'score'=>4,'question_snapshot'=>json_encode(['type'=>'short_answer','body'=>'Angles']),'grading_snapshot'=>json_encode(['method'=>'hybrid','criteria'=>[['weight'=>2,'aliases'=>['Acute angle','Acute']],['weight'=>2,'aliases'=>['Right angle','Right']],['weight'=>2,'aliases'=>['Obtuse angle','Obtuse']]]]),'response'=>json_encode(['value'=>'Acute, Right, Circle'])];
$r=AttemptReview::format($q,true,true,true);check($r['grading_method']==='Hybrid — review required','Marked script method');check(array_column($r['criteria'],'matched')===[true,true,false],'Frozen matched and unmatched criteria');check($r['score']===4,'Original marks retained');
$r=AttemptReview::format($q,false,false,false);check(!array_key_exists('criteria',$r)&&!array_key_exists('grading_method',$r)&&!array_key_exists('score',$r)&&!$r['expected']&&$r['state']===null,'Response sheet does not expose grading criteria');
$r=AttemptReview::format($q,true,true,false);check(!isset($r['criteria'])&&!isset($r['score']),'Student review does not expose individual mark details');
$controllers=['ClientAdmin/GradingController','ClientAdmin/AssessmentResultsController','ClientAdmin/QuestionImportController','ClientAdmin/QuestionBankController','ClientAdmin/LiveMonitoringController','ClientAdmin/CandidateController','ClientAdmin/CandidateImportController','ClientAdmin/EnrolmentManagementController','SuperAdmin/ActivityLogController'];
foreach($controllers as $c){$s=src('app/Http/Controllers/'.$c.'.php');preg_match_all('/fopen\([\'\"]php:\/\/output[\'\"],\s*[\'\"]w[b]?[\'\"]\);/',$s,$m);check(count($m[0])>0&&count($m[0])===substr_count($s,'"\xEF\xBB\xBF"')-($c==='ClientAdmin/EnrolmentManagementController'?1:0),'UTF-8 CSV output: '.$c);}
$h=fopen('php://temp','w+');fwrite($h,"\xEF\xBB\xBF");fputcsv($h,['60–<80%',1],',','"','');rewind($h);check(fread($h,3)==="\xEF\xBB\xBF"&&fgetcsv($h,0,',','"','')===['60–<80%','1'],'UTF-8 CSV round trip');fclose($h);
$view=src('resources/views/client-admin/cbt/results/analytics.blade.php');check(str_contains($view,'id="ev-review-math"')&&str_contains($view,'ev-review-text')&&str_contains($view,'eduvelis-review.js'),'Analytics math renderer attached');check(substr_count($view,'ev-report-panel')===2&&str_contains($view,"'format'=>'xlsx'"),'Analytics panels and Excel option');
$view=src('resources/views/client-admin/cbt/results/grading.blade.php');check(str_contains($view,'type="button" data-ev-accept-mark')&&str_contains($view,'Save marks and recalculate result'),'Suggested marks require explicit save');
$workbook=src('app/Services/Cbt/AnalyticsWorkbook.php');check(str_contains($workbook,"setTitle('Summary')")&&str_contains($workbook,"setTitle('Score distribution')")&&str_contains($workbook,"setTitle('Question performance')"),'Three Excel worksheets');check(str_contains($workbook,'DataType::TYPE_STRING')&&str_contains($workbook,'setCellValueExplicit'),'Spreadsheet formula injection protection for strings');
check(is_file($root.'/public/guides/videos/report-refinements.mp4'),'Illustrated guide exists');
echo "$n report refinement checks passed.\n";
