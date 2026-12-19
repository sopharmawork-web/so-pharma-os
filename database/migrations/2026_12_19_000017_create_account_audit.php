<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('account_audit',function(Blueprint $t){$t->id();$t->foreignId('actor_id')->constrained('users')->restrictOnDelete();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->json('changes');$t->timestamp('created_at');});}
 public function down():void {Schema::dropIfExists('account_audit');}
};
