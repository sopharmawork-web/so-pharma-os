<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
 Schema::create('kpi_definitions',function(Blueprint $t){$t->id();$t->foreignId('department_id')->constrained()->restrictOnDelete();$t->string('job_title');$t->string('name');$t->string('category',32);$t->string('unit',32);$t->boolean('active')->default(true);$t->timestamps();});
 Schema::create('kpi_targets',function(Blueprint $t){$t->id();$t->foreignId('kpi_definition_id')->constrained()->restrictOnDelete();$t->foreignId('employee_id')->constrained()->restrictOnDelete();$t->date('period_start');$t->decimal('target',14,4);$t->foreignId('approved_by')->constrained('users')->restrictOnDelete();$t->timestamp('approved_at');$t->timestamps();$t->unique(['kpi_definition_id','employee_id','period_start']);});
 Schema::create('kpi_measurements',function(Blueprint $t){$t->id();$t->foreignId('kpi_target_id')->constrained()->restrictOnDelete();$t->decimal('actual',14,4);$t->text('evidence');$t->foreignId('recorded_by')->constrained('users')->restrictOnDelete();$t->foreignId('approved_by')->nullable()->constrained('users')->restrictOnDelete();$t->timestamp('approved_at')->nullable();$t->timestamps();});
 }
 public function down():void{foreach(['kpi_measurements','kpi_targets','kpi_definitions'] as $table)Schema::dropIfExists($table);}
};
