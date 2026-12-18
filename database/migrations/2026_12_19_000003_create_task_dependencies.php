<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('task_dependencies',function(Blueprint $t){$t->foreignId('task_id')->constrained('tasks')->restrictOnDelete();$t->foreignId('prerequisite_id')->constrained('tasks')->restrictOnDelete();$t->primary(['task_id','prerequisite_id']);});}
 public function down():void{Schema::dropIfExists('task_dependencies');}
};
