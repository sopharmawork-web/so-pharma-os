<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('import_batches',function(Blueprint $t){$t->id();$t->foreignId('actor_id')->constrained('users')->restrictOnDelete();$t->string('entity',32);$t->unsignedInteger('inserted');$t->unsignedInteger('skipped');$t->timestamp('created_at');});}
 public function down():void{Schema::dropIfExists('import_batches');}
};
