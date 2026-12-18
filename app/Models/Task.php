<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Domain\Tasks\TaskStatus;
class Task extends Model {
 protected $guarded=['id','status','approved_at','closed_at','created_by','department_id','assignee_id','reviewer_id'];
 protected function casts(): array {return ['status'=>TaskStatus::class,'due_at'=>'datetime','approved_at'=>'datetime','closed_at'=>'datetime'];}
}
