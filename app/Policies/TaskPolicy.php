<?php
namespace App\Policies;
use App\Models\{User,Task};
use App\Domain\Tasks\TaskStatus as S;
class TaskPolicy {
 public function view(User $u, Task $t): bool {
 return $u->active && ($u->role==='ceo' || $u->id===$t->assignee_id || $u->id===$t->reviewer_id || ($u->role==='manager' && $u->department_id===$t->department_id));
 }
 public function transition(User $u, Task $t,S $next): bool {
 if(!$this->view($u,$t) || !$t->status->allows($next)) return false;
 return match($next){
 S::Assigned,S::Cancelled => $u->role==='ceo' || ($u->role==='manager' && $u->department_id===$t->department_id),
 S::InProgress,S::Submitted => $u->id===$t->assignee_id,
 S::Approved,S::Returned => $u->id!==$t->assignee_id && ($u->id===$t->reviewer_id || $u->role==='ceo'),
 S::Closed => $u->role==='ceo' || ($u->id===$t->reviewer_id && $u->id!==$t->assignee_id),
 default=>false};
 }
}
