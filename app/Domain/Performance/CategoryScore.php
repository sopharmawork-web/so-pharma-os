<?php
namespace App\Domain\Performance;
final class CategoryScore {
 public static function calculate(array $measurements):?float {
 if(!$measurements)return null;$scores=[];
 foreach($measurements as $m){if($m['actual']===null||$m['target']<=0)return null;$scores[]=TargetAchievement::score((float)$m['actual'],(float)$m['target']);}
 return round(array_sum($scores)/count($scores),2);
 }
}
