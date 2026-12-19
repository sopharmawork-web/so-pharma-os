<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('task_activity',function(Blueprint $t){$t->id();$t->foreignId('task_id')->constrained()->restrictOnDelete();$t->foreignId('actor_id')->constrained('users')->restrictOnDelete();$t->string('kind',32);$t->text('reason');$t->json('changes')->nullable();$t->timestamp('created_at');});}
 public function down():void{Schema::dropIfExists('task_activity');}
};
