<?php
namespace App\Services\Cbt;
final class FlexibleGrading {
 public static function method(string $type,array $g):string{return in_array($type,['short_answer','essay'],true)?($g['method']??'manual'):'automatic';}
 public static function label(string $type,array $g):string{return match(self::method($type,$g)){'manual'=>'Manual grading','exact'=>'Automatic — accepted answers','criteria'=>'Automatic — criteria','hybrid'=>'Hybrid — review required','automatic'=>'Automatic grading',default=>'Manual grading'};}
 public static function normalize(string $s):string {return mb_strtolower(trim(preg_replace('/\s+/u',' ',$s)));}
 public static function parse(string $text):array {
  $rows=[];$seen=[];foreach(preg_split('/\R/u',$text) as $line){if(trim($line)==='')continue;$parts=array_map('trim',explode('|',$line));$weight=array_shift($parts);if(!preg_match('/\A[1-9][0-9]{0,3}\z/',$weight)||!$parts||count($parts)>12)throw new \InvalidArgumentException('Each criterion requires an integer weight (1–9999) and 1–12 alternatives separated by |.');$aliases=[];foreach($parts as $p){if($p===''||strlen($p)>500||preg_match('/[,;\r\n]/u',$p))throw new \InvalidArgumentException('Use nonempty alternatives without commas or semicolons.');$key=self::normalize($p);if(isset($seen[$key]))throw new \InvalidArgumentException('An answer alternative must occur only once across the scheme.');$seen[$key]=true;$aliases[]=$p;}$rows[]=['weight'=>(int)$weight,'aliases'=>$aliases];if(count($rows)>30)throw new \InvalidArgumentException('Maximum 30 criteria.');}if(!$rows)throw new \InvalidArgumentException('Enter at least one marking criterion.');return $rows;
 }
 public static function suggestion(array $g,string $response,int $max):?array {
  $method=$g['method']??'manual';if($method==='exact'){ $a=array_map(fn($v)=>self::normalize((string)$v),$g['accepted']??[]);return ['score'=>in_array(self::normalize($response),$a,true)?$max:0,'matched'=>[],'total'=>0];}
  if(!in_array($method,['criteria','hybrid'],true)||empty($g['criteria']))return null;
  $items=array_map(fn($v)=>self::normalize($v),preg_split('/[,;\r\n]+/u',$response));$matched=[];$sum=0;$weight=0;foreach($g['criteria'] as $c){$weight+=(int)$c['weight'];if(array_intersect($items,array_map(fn($v)=>self::normalize($v),$c['aliases']))){$sum+=(int)$c['weight'];$matched[]=$c['aliases'][0];}}return $weight>0?['score'=>(int)round($max*$sum/$weight),'matched'=>$matched,'total'=>count($g['criteria'])]:null;
 }
 public static function text(array $criteria):string{return implode("\n",array_map(fn($c)=>$c['weight'].' | '.implode(' | ',$c['aliases']),$criteria));}
}
