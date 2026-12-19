<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('automation_settings',function(Blueprint $t){$t->string('key')->primary();$t->unsignedInteger('value');$t->timestamps();});Schema::create('automation_events',function(Blueprint $t){$t->id();$t->foreignId('task_id')->constrained()->restrictOnDelete();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->string('event',32);$t->dateTime('due_at');$t->timestamp('created_at');$t->unique(['task_id','user_id','event','due_at'],'automation_event_unique');});}
 public function down():void {Schema::dropIfExists('automation_events');Schema::dropIfExists('automation_settings');}
};
