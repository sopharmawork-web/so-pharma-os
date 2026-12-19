<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
 Schema::create('catalog_items',function(Blueprint $t){
 $t->id();$t->string('code',64)->unique();$t->string('kind',20);$t->string('name_ar');$t->string('name_en')->nullable();$t->string('category',100);$t->text('description')->nullable();$t->boolean('active')->default(true);$t->foreignId('created_by')->constrained('users')->restrictOnDelete();$t->timestamps();
 });
 Schema::create('catalog_prices',function(Blueprint $t){
 $t->id();$t->foreignId('catalog_item_id')->constrained()->restrictOnDelete();$t->string('currency',3);$t->decimal('price',14,2);$t->decimal('cost',14,2)->nullable();$t->string('fee_policy',32);$t->decimal('commission_percent',7,4)->default(0);$t->date('effective_from');$t->text('terms')->nullable();$t->string('source_reference');$t->foreignId('approved_by')->constrained('users')->restrictOnDelete();$t->timestamp('approved_at');$t->timestamps();$t->unique(['catalog_item_id','currency','effective_from'],'catalog_price_version_unique');
 });
 Schema::create('catalog_audit',function(Blueprint $t){
 $t->id();$t->foreignId('catalog_item_id')->constrained()->restrictOnDelete();$t->foreignId('actor_id')->constrained('users')->restrictOnDelete();$t->string('event',32);$t->json('before')->nullable();$t->json('after');$t->timestamp('created_at');
 });
 }
 public function down():void {
 Schema::dropIfExists('catalog_audit');Schema::dropIfExists('catalog_prices');Schema::dropIfExists('catalog_items');
 }
};
