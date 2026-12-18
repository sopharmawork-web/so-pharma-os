<?php
namespace App\Domain\Performance;
use InvalidArgumentException;
final class TargetAchievement {
 public static function score(float $actual,float $target):float {
 if(!is_finite($actual)||!is_finite($target)||$actual<0||$target<=0)throw new InvalidArgumentException('Positive target and nonnegative actual required');
 return round(min(100,100*$actual/$target),2);
 }
}
