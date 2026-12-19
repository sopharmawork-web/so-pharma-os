<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
 Schema::create('directory_audit',function(Blueprint $t){
 $t->id();
 $t->foreignId('client_id')->nullable()->constrained('clients')->restrictOnDelete();
 $t->foreignId('partner_id')->nullable()->constrained('partners')->restrictOnDelete();
 $t->foreignId('actor_id')->constrained('users')->restrictOnDelete();
 $t->string('event',32);$t->json('before')->nullable();$t->json('after');$t->timestamp('created_at');
 });
 }
 public function down():void {Schema::dropIfExists('directory_audit');}
};
