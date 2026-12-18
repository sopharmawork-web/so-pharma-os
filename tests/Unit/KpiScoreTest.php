<?php
namespace Tests\Unit;
use App\Domain\Performance\KpiScore;
use PHPUnit\Framework\TestCase;
final class KpiScoreTest extends TestCase {
 public function testMissingData():void{self::assertNull(KpiScore::percentage(0,0));self::assertNull(KpiScore::overall(['timeliness'=>100]));}
 public function testWeightedScore():void{self::assertSame(85.0,KpiScore::overall(['timeliness'=>100,'quality'=>80,'targets'=>80,'process'=>80,'collaboration'=>70]));}
 public function testPercentage():void{self::assertSame(75.0,KpiScore::percentage(3,4));}
}
