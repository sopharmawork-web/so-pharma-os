<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('approval_gates',function(Blueprint $t){$t->id();$t->foreignId('task_id')->constrained()->restrictOnDelete();$t->string('kind',32);$t->foreignId('approver_id')->constrained('users')->restrictOnDelete();$t->foreignId('created_by')->constrained('users')->restrictOnDelete();$t->text('evidence')->nullable();$t->timestamp('approved_at')->nullable();$t->timestamps();$t->unique(['task_id','kind']);});}
 public function down():void{Schema::dropIfExists('approval_gates');}
};
