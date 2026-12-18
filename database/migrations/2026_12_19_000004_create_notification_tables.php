<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('employee_notifications',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->foreignId('task_id')->nullable()->constrained()->restrictOnDelete();$t->string('message');$t->timestamp('read_at')->nullable();$t->string('email_status')->default('pending');$t->timestamps();});}
 public function down():void{Schema::dropIfExists('employee_notifications');}
};
