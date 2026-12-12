<?php
namespace App\Services\Cbt;
final class ReportPresentation {
 public static function duration(int $seconds):string {
  $seconds=max(0,$seconds);$parts=[];foreach([3600=>'hour',60=>'minute',1=>'second'] as $div=>$label){$n=intdiv($seconds,$div);$seconds%=$div;if($n)$parts[]=$n.' '.$label.($n===1?'':'s');}return $parts?implode(', ',$parts):'0 seconds';
 }
}
