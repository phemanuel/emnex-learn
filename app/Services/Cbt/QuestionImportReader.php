<?php
namespace App\Services\Cbt;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
final class QuestionImportReader {
 public const HEADERS=['Subject Code','Bank','Topic','Type','Question','Difficulty','Marks','Negative Marks','Options','Correct Options','Accepted Answers','Explanation','Status','Grading Method','Marking Criteria'];
 public const MAX_ROWS=200;
 private function fail(string $s):never{throw ValidationException::withMessages(['file'=>$s]);}
 public function read(string $path,string $format):array{
  $rows=[];$n=count(self::HEADERS);
  if($format==='csv'){$h=fopen($path,'rb');if(!$h)$this->fail('Cannot open CSV.');try{while(($r=fgetcsv($h,0,',','"',''))!==false){$rows[]=$r;if(count($rows)>self::MAX_ROWS+1)$this->fail('Maximum 200 data rows.');}}finally{fclose($h);}}
  elseif($format==='xlsx'){if(!class_exists(Xlsx::class))$this->fail('Install PhpSpreadsheet.');$zip=new \ZipArchive;if($zip->open($path)!==true)$this->fail('Invalid XLSX workbook.');try{$bytes=0;for($i=0;$i<$zip->numFiles;$i++){$stat=$zip->statIndex($i);$bytes+=$stat['size'];if($bytes>20000000||$zip->numFiles>1000)$this->fail('Workbook too large.');}}finally{$zip->close();}$reader=new Xlsx;$reader->setReadDataOnly(true);$info=$reader->listWorksheetInfo($path);if(count($info)!==1||$info[0]['totalRows']>self::MAX_ROWS+1||$info[0]['totalColumns']>$n)$this->fail('Use one template sheet with up to 200 rows.');$reader->setLoadSheetsOnly($info[0]['worksheetName']);$book=$reader->load($path);try{$sheet=$book->getActiveSheet();for($i=1;$i<=$info[0]['totalRows'];$i++){$r=[];for($c=1;$c<=$n;$c++){$cell=$sheet->getCell(Coordinate::stringFromColumnIndex($c).$i);if($cell->getDataType()==='f')$this->fail('Formulas are not allowed. Paste values only.');$r[]=$cell->getValue();}$rows[]=$r;}}finally{$book->disconnectWorksheets();}}
  else $this->fail('Use CSV or XLSX.');
  $header=array_shift($rows)??[];if(isset($header[0]))$header[0]=preg_replace('/^\xEF\xBB\xBF/','',(string)$header[0]);$normalized=array_map(fn($v)=>strtolower(trim((string)$v)),$header);$full=array_map('strtolower',self::HEADERS);$legacy=array_slice($full,0,13);if($normalized!==$full&&array_slice($normalized,0,13)!==$legacy)$this->fail('Use the exact template headers.');if($normalized!==$full&&array_filter(array_slice($normalized,13),fn($v)=>$v!=='')!==[])$this->fail('Use the exact template headers.');$old=$normalized!==$full;$out=[];foreach($rows as $i=>$r){if(count($r)>$n||($old&&array_filter(array_slice($r,13),fn($v)=>trim((string)$v)!=='')!==[]))$this->fail('Extra columns on row '.($i+2));$r=array_map(fn($v)=>trim((string)$v),array_pad($r,$n,''));if(implode('',$r)==='')continue;foreach($r as $v)if(strlen($v)>48000||!preg_match('//u',$v))$this->fail('Invalid or oversized text on row '.($i+2));$out[]=['line'=>$i+2,'cells'=>$r];}if(!$out)$this->fail('No questions found.');return $out;
 }
}
