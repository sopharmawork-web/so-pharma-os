<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('recurring_tasks',function(Blueprint $t){$t->id();$t->string('title');$t->foreignId('department_id')->constrained()->restrictOnDelete();$t->foreignId('assignee_id')->constrained('users')->restrictOnDelete();$t->foreignId('reviewer_id')->constrained('users')->restrictOnDelete();$t->foreignId('created_by')->constrained('users')->restrictOnDelete();$t->string('frequency',16);$t->unsignedTinyInteger('day')->default(0);$t->time('start_time');$t->time('due_time');$t->boolean('active')->default(true);$t->timestamps();});Schema::create('recurring_occurrences',function(Blueprint $t){$t->foreignId('recurring_task_id')->constrained()->restrictOnDelete();$t->date('local_date');$t->foreignId('task_id')->constrained()->restrictOnDelete();$t->primary(['recurring_task_id','local_date']);});}
 public function down():void{Schema::dropIfExists('recurring_occurrences');Schema::dropIfExists('recurring_tasks');}
};
