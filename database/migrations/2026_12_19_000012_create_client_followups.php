<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('client_followups',function(Blueprint $t){$t->id();$t->foreignId('client_id')->constrained()->restrictOnDelete();$t->foreignId('actor_id')->constrained('users')->restrictOnDelete();$t->string('channel',20);$t->text('note');$t->date('next_date')->nullable();$t->timestamps();});}
 public function down():void{Schema::dropIfExists('client_followups');}
};
