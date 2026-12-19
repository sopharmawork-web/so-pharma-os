<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
 foreach(['clients'=>'client','partners'=>'partner','projects'=>'project'] as $target=>$singular){
 Schema::create('catalog_'.$target,function(Blueprint $t)use($target,$singular){
 $t->foreignId('catalog_item_id')->constrained()->restrictOnDelete();
 $t->foreignId($singular.'_id')->constrained($target)->restrictOnDelete();
 $t->foreignId('linked_by')->constrained('users')->restrictOnDelete();
 $t->timestamp('created_at');
 $t->primary(['catalog_item_id',$singular.'_id']);
 });
 }
 }
 public function down():void {foreach(['projects','partners','clients'] as $target)Schema::dropIfExists('catalog_'.$target);}
};
