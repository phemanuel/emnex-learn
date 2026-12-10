<?php
namespace App\Services\Cbt;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
final class CandidateImportReader {
 public const HEADERS=['Full Name','Email','Candidate Number','Group Code'];
 public const MAX_ROWS=500;
 private function fail(string $message): never {throw ValidationException::withMessages(['file'=>$message]);}
 public function read(string $path,string $extension):array {
  $rows=[];
  if($extension==='csv'){
   $handle=fopen($path,'rb');if(!$handle)$this->fail('Cannot open CSV.');
   try{while(($row=fgetcsv($handle,0,',','"',''))!==false){$rows[]=$row;if(count($rows)>self::MAX_ROWS+1)$this->fail('Maximum 500 data rows per file.');}}finally{fclose($handle);}
  }elseif($extension==='xlsx'){
   if(!class_exists(Xlsx::class))$this->fail('Install PhpSpreadsheet to import Excel files.');
   $zip=new \ZipArchive;if($zip->open($path)!==true)$this->fail('Invalid Excel workbook.');
   try{$size=0;for($i=0;$i<$zip->numFiles;$i++){$stat=$zip->statIndex($i);$size+=$stat['size'];if($size>20000000||$zip->numFiles>1000)$this->fail('Workbook is too large when unpacked.');}}finally{$zip->close();}
   $reader=new Xlsx;$reader->setReadDataOnly(true);$info=$reader->listWorksheetInfo($path);if(count($info)!==1||$info[0]['totalRows']>self::MAX_ROWS+1||$info[0]['totalColumns']>4)$this->fail('Use one worksheet with four columns and at most 500 data rows.');
   $reader->setLoadSheetsOnly($info[0]['worksheetName']);$book=$reader->load($path);
   try{$sheet=$book->getActiveSheet();foreach($sheet->getRowIterator(1,max(1,$info[0]['totalRows'])) as $line){$row=[];foreach(['A','B','C','D'] as $col){$cell=$sheet->getCell($col.$line->getRowIndex());if($cell->getDataType()==='f')$this->fail('Formulas are not supported. Paste values only.');$row[]=$cell->getValue();}$rows[]=$row;}}finally{$book->disconnectWorksheets();}
  }else $this->fail('Upload CSV or XLSX.');
  $header=array_shift($rows)??[];if(isset($header[0]))$header[0]=preg_replace('/^\xEF\xBB\xBF/','',(string)$header[0]); $normalized=array_map(fn($v)=>strtolower(trim((string)$v)),$header);if(($normalized[3]??null)==='group')$normalized[3]='group code';if($normalized!==array_map('strtolower',self::HEADERS))$this->fail('Expected headers: Full Name, Email, Candidate Number, Group Code (in that order).');
  $out=[];foreach($rows as $i=>$row){if(count($row)>4)$this->fail('Unexpected extra column on row '.($i+2));$row=array_pad($row,4,'');$row=array_map(fn($v)=>trim((string)$v),$row);if(implode('',$row)==='')continue;foreach($row as $value)if(strlen($value)>1500||!preg_match('//u',$value))$this->fail('Invalid or oversized text on row '.($i+2));$out[]=['line'=>$i+2,'name'=>$row[0],'email'=>strtolower($row[1]),'candidate_number'=>$row[2],'group'=>$row[3]];}
  if(!$out)$this->fail('No candidate records found.');return $out;
 }
}
