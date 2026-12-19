<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
use App\Domain\Performance\CategoryScore;
final class CategoryScoreTest extends TestCase {
 public function testMissingIsNotZero():void{$this->assertNull(CategoryScore::calculate([]));$this->assertNull(CategoryScore::calculate([['actual'=>null,'target'=>10]]));}
 public function testAverageAndCap():void{$this->assertSame(75.0,CategoryScore::calculate([['actual'=>5,'target'=>10],['actual'=>20,'target'=>10]]));}
}
