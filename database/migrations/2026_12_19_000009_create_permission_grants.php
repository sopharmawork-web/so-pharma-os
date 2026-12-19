<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('permission_grants',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->string('permission',64);$t->foreignId('granted_by')->constrained('users')->restrictOnDelete();$t->dateTime('expires_at')->nullable();$t->dateTime('revoked_at')->nullable();$t->timestamps();$t->index(['user_id','permission']);});}
 public function down():void{Schema::dropIfExists('permission_grants');}
};
