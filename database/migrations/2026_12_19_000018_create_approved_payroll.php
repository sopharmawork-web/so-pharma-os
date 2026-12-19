<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::create('approved_payroll',function(Blueprint $t){
   $t->id();
   $t->foreignId('employee_id')->constrained('employees')->restrictOnDelete();
   $t->date('period');
   $t->decimal('monthly_salary',12,2);
   $t->foreignId('approved_by')->constrained('users')->restrictOnDelete();
   $t->timestamp('approved_at');
   $t->timestamps();
   $t->unique(['employee_id','period']);
  });
  Schema::create('financial_approval_audit',function(Blueprint $t){
   $t->id();
   $t->foreignId('approval_gate_id')->constrained('approval_gates')->restrictOnDelete();
   $t->foreignId('actor_id')->constrained('users')->restrictOnDelete();
   $t->foreignId('payroll_id')->nullable()->constrained('approved_payroll')->restrictOnDelete();
   $t->string('event',32);
   $t->string('kind',32);
   $t->decimal('advance_amount',12,2)->nullable();
   $t->decimal('monthly_salary',12,2)->nullable();
   $t->timestamp('created_at');
   $t->unique(['approval_gate_id','event']);
  });
 }
 public function down():void {
  Schema::dropIfExists('financial_approval_audit');
  Schema::dropIfExists('approved_payroll');
 }
};
