<?php
namespace Tests\Unit;
use App\Domain\Tasks\TaskStatus as S;
use PHPUnit\Framework\TestCase;
final class TaskStatusTest extends TestCase {
 public function testApprovalRequiredBeforeClosing(): void {
  self::assertFalse(S::InProgress->allows(S::Closed));
  self::assertFalse(S::Submitted->allows(S::Closed));
  self::assertTrue(S::Approved->allows(S::Closed));
 }
 public function testReturnAndTerminalStates(): void {
  self::assertTrue(S::Submitted->allows(S::Returned));
  self::assertTrue(S::Returned->allows(S::InProgress));
  foreach(S::cases() as $next) {
   self::assertFalse(S::Closed->allows($next));
   self::assertFalse(S::Cancelled->allows($next));
  }
 }
}
