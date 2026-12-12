<?php
namespace App\Services\Cbt;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use App\Services\Support\InstitutionBranding;
final class AnalyticsWorkbook {
 private function row($sheet,int $row,array $values):void {
  foreach(array_values($values) as $i=>$v){if($v===null)continue;$sheet->setCellValueExplicit([$i+1,$row],is_string($v)?$v:$v,is_string($v)?DataType::TYPE_STRING:DataType::TYPE_NUMERIC);}
 }
 private function header($sheet,int $row,string $last):void {
  $sheet->getStyle("A$row:$last$row")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
  $sheet->getStyle("A$row:$last$row")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('3730A3');
  $sheet->getRowDimension($row)->setRowHeight(24);$sheet->freezePane('A'.($row+1));
 }
 public function download(array $data,object $exam,object $tenant,AssessmentResults $results){
  abort_unless(class_exists(Spreadsheet::class),503,'Excel export requires the existing PhpSpreadsheet dependency. Use CSV or install it.');
  $items=(clone $data['items'])->limit(10001)->get();abort_if($items->count()>10000,422,'Excel export supports up to 10,000 distinct question versions. Use CSV for larger reports.');
  $meta=$results->table('question_versions')->whereIn('id',$items->pluck('question_version_id')->all())->get(['id','body','type','grading_config'])->keyBy('id');
  $book=new Spreadsheet();$logoFile=null;$file=null;
  try {
   $s=$book->getActiveSheet();$s->setTitle('Summary');$s->getColumnDimension('A')->setWidth(35);$s->getColumnDimension('B')->setWidth(55);
   $this->row($s,1,[(string)$tenant->name]);$s->mergeCells('A1:B1');$s->getStyle('A1')->getFont()->setBold(true)->setSize(18);
   $this->row($s,2,[(string)$exam->title.' ('.$exam->code.')']);$s->mergeCells('A2:B2');$this->row($s,3,['Generated (UTC)',gmdate('Y-m-d H:i:s')]);
   $uri=app(InstitutionBranding::class)->dataUri((int)$tenant->id);
   if($uri&&preg_match('#^data:image/(png|jpeg);base64,(.+)$#sD',$uri,$m)){
    $tmp=tempnam(sys_get_temp_dir(),'ev-logo-');if($tmp===false)throw new \RuntimeException('Unable to prepare document logo.');$logoFile=$tmp.($m[1]==='png'?'.png':'.jpg');if(!rename($tmp,$logoFile)){unlink($tmp);throw new \RuntimeException('Unable to prepare logo file.');}file_put_contents($logoFile,base64_decode($m[2],true));$drawing=new Drawing();$drawing->setPath($logoFile);$drawing->setHeight(55);$drawing->setCoordinates('D1');$drawing->setWorksheet($s);
   }
   $this->row($s,5,['Metric','Value']);$this->header($s,5,'B');$st=$data['stats'];$metrics=['Graded attempts'=>(int)$st->graded,'Unique candidates'=>(int)$st->candidates,'Average percentage'=>$st->average===null?null:(float)$st->average/100,'Minimum percentage'=>$st->minimum===null?null:(float)$st->minimum/100,'Maximum percentage'=>$st->maximum===null?null:(float)$st->maximum/100,'Passed attempts'=>(int)$st->passed,'Pass rate percentage'=>$st->graded?(float)$st->passed/(int)$st->graded:null];$r=6;foreach($metrics as $k=>$v){$this->row($s,$r,[$k,$v]);if(str_contains($k,'percentage'))$s->getStyle('B'.$r)->getNumberFormat()->setFormatCode('0.00%');$r++;}
   $s=$book->createSheet();$s->setTitle('Score distribution');$this->row($s,1,['Score band','Attempts']);$this->header($s,1,'B');$s->getColumnDimension('A')->setWidth(28);$s->getColumnDimension('B')->setWidth(18);$r=2;foreach($data['bands'] as $b)$this->row($s,$r++,[$b['label'],(int)$b['count']]);
   $s=$book->createSheet();$s->setTitle('Question performance');$this->row($s,1,['Question version','Question','Question type','Grading method','Exposures','Full credit','Partial credit','No credit','Average credit']);$this->header($s,1,'I');foreach(['A'=>19,'B'=>65,'C'=>22,'D'=>32,'E'=>14,'F'=>14,'G'=>14,'H'=>14,'I'=>19] as $c=>$w)$s->getColumnDimension($c)->setWidth($w);$r=2;
   foreach($items as $i){$q=$meta[$i->question_version_id]??null;$this->row($s,$r,[(int)$i->question_version_id,$q?->body??'Question text unavailable',$q?ucfirst(str_replace('_',' ',$q->type)):'Unknown',$q?FlexibleGrading::label($q->type,AttemptFinalizer::json($q->grading_config)):'Unknown',(int)$i->exposures,(int)$i->full_credit,(int)$i->partial_credit,(int)$i->no_credit,$i->average_credit===null?null:(float)$i->average_credit/100]);$r++;}
   if($r>2){$s->getStyle('B2:D'.($r-1))->getAlignment()->setWrapText(true);$s->getStyle('I2:I'.($r-1))->getNumberFormat()->setFormatCode('0.00%');$s->setAutoFilter('A1:I'.($r-1));}
   $book->setActiveSheetIndex(0);$file=tempnam(sys_get_temp_dir(),'ev-xlsx-');if($file===false)throw new \RuntimeException('Unable to prepare Excel report.');(new Xlsx($book))->save($file);
   $response=response()->download($file,'eduvelis-analytics-'.$exam->id.'.xlsx',['Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','Cache-Control'=>'private, no-store'])->deleteFileAfterSend(true);$file=null;return $response;
  }finally{$book->disconnectWorksheets();if(is_string($logoFile)&&is_file($logoFile))unlink($logoFile);if(is_string($file)&&is_file($file))unlink($file);}
 }
}
