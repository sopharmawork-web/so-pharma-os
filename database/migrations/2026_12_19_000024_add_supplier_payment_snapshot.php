<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::table('financial_approval_audit',function(Blueprint $t){
 $t->foreignId('supplier_id')->nullable()->constrained('partners')->restrictOnDelete();
 $t->string('supplier_name')->nullable();
 $t->decimal('supplier_amount',14,2)->nullable();
 $t->string('supplier_reference',200)->nullable();
 });}
 public function down():void {Schema::table('financial_approval_audit',function(Blueprint $t){$t->dropConstrainedForeignId('supplier_id');$t->dropColumn(['supplier_name','supplier_amount','supplier_reference']);});}
};
