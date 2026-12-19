<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::create('partners',function(Blueprint $t){$t->id();$t->string('name');$t->string('type',32);$t->string('country',100)->nullable();$t->string('address')->nullable();$t->string('contact_name')->nullable();$t->string('email')->nullable();$t->string('phone',50)->nullable();$t->text('capabilities')->nullable();$t->boolean('active')->default(true);$t->timestamps();});Schema::create('project_partners',function(Blueprint $t){$t->foreignId('project_id')->constrained()->restrictOnDelete();$t->foreignId('partner_id')->constrained()->restrictOnDelete();$t->foreignId('assigned_by')->constrained('users')->restrictOnDelete();$t->timestamp('created_at');$t->primary(['project_id','partner_id']);});}
 public function down():void{Schema::dropIfExists('project_partners');Schema::dropIfExists('partners');}
};
