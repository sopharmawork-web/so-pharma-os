<?php
namespace App\Domain\Performance;
use InvalidArgumentException;
final class KpiScore {
 public const WEIGHTS=['timeliness'=>30,'quality'=>25,'targets'=>25,'process'=>10,'collaboration'=>10];
 public static function percentage(int $numerator,int $denominator): ?float {
 if($numerator<0 || $denominator<0 || $numerator>$denominator)throw new InvalidArgumentException('Invalid counts');
 return $denominator===0?null:round(100*$numerator/$denominator,2);
 }
 public static function overall(array $scores): ?float {
 $sum=0;foreach(self::WEIGHTS as $key=>$weight){$v=$scores[$key]??null;if($v===null)return null;if(!is_numeric($v)||!is_finite((float)$v)||$v<0||$v>100)throw new InvalidArgumentException('Invalid score');$sum+=$v*$weight/100;}return round($sum,2);
 }
}
