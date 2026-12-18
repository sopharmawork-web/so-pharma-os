<?php
namespace Tests\Unit;
use App\Domain\Performance\TargetAchievement;
use PHPUnit\Framework\TestCase;
final class TargetAchievementTest extends TestCase {
 public function testAchievement():void{self::assertSame(80.0,TargetAchievement::score(8,10));self::assertSame(100.0,TargetAchievement::score(12,10));}
 public function testInvalidTarget():void{$this->expectException(\InvalidArgumentException::class);TargetAchievement::score(1,0);}
}
