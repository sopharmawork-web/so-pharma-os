<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
 Schema::create('projects',function(Blueprint $t){$t->id();$t->string('title');$t->foreignId('client_id')->constrained()->restrictOnDelete();$t->foreignId('department_id')->constrained()->restrictOnDelete();$t->foreignId('owner_id')->constrained('users')->restrictOnDelete();$t->string('workflow_type',32);$t->string('status',32)->default('active');$t->date('due_date')->nullable();$t->timestamps();});
 Schema::table('tasks',function(Blueprint $t){$t->foreignId('project_id')->nullable()->constrained()->restrictOnDelete();});
 }
 public function down():void {Schema::table('tasks',fn(Blueprint $t)=>$t->dropConstrainedForeignId('project_id'));Schema::dropIfExists('projects');}
};
