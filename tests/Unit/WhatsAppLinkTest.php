<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
use App\Domain\Communication\WhatsAppLink;
final class WhatsAppLinkTest extends TestCase {
 public function testInternational():void{self::assertSame('https://wa.me/201000000000?text=hello%20world',WhatsAppLink::make('+20 1000000000','hello world'));}
 public function testLocalNumberFallback():void{self::assertSame('https://wa.me/?text=hello',WhatsAppLink::make('01000000000','hello'));}
}
