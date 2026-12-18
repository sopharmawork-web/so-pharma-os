<?php
namespace App\Domain\Tasks;
enum TaskStatus: string {
 case Draft = 'draft';
 case Assigned = 'assigned';
 case InProgress = 'in_progress';
 case Submitted = 'submitted';
 case Returned = 'returned';
 case Approved = 'approved';
 case Closed = 'closed';
 case Cancelled = 'cancelled';
 public function allows(self $next): bool {
  return in_array($next, match($this) {
   self::Draft => [self::Assigned,self::Cancelled],
   self::Assigned => [self::InProgress,self::Cancelled],
   self::InProgress => [self::Submitted,self::Cancelled],
   self::Submitted => [self::Approved,self::Returned,self::Cancelled],
   self::Returned => [self::InProgress,self::Cancelled],
   self::Approved => [self::Closed],
   self::Closed,self::Cancelled => [],
  }, true);
 }
}
