<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('departments', function(Blueprint $t){$t->id();$t->string('name_ar');$t->string('name_en');$t->boolean('active')->default(true);$t->timestamps();});
  Schema::create('users', function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->unique();$t->string('password');$t->string('role',32)->default('employee');$t->foreignId('department_id')->nullable()->constrained()->restrictOnDelete();$t->boolean('active')->default(true);$t->rememberToken();$t->timestamps();});
  Schema::create('employees', function(Blueprint $t){$t->id();$t->foreignId('user_id')->unique()->constrained()->restrictOnDelete();$t->string('job_title');$t->foreignId('manager_id')->nullable()->constrained('users')->restrictOnDelete();$t->date('hired_at')->nullable();$t->timestamps();});
  Schema::create('clients', function(Blueprint $t){$t->id();$t->string('name');$t->string('country',100)->nullable();$t->string('email')->nullable();$t->string('phone',50)->nullable();$t->foreignId('department_id')->constrained()->restrictOnDelete();$t->boolean('active')->default(true);$t->timestamps();});
  Schema::create('tasks', function(Blueprint $t){$t->id();$t->string('title');$t->text('description')->nullable();$t->foreignId('department_id')->constrained()->restrictOnDelete();$t->foreignId('client_id')->nullable()->constrained()->restrictOnDelete();foreach(['assignee_id','reviewer_id','created_by'] as $c){$t->foreignId($c)->constrained('users')->restrictOnDelete();}$t->string('status',32)->default('draft');$t->string('priority',16)->default('normal');$t->dateTime('due_at')->nullable();$t->dateTime('approved_at')->nullable();$t->dateTime('closed_at')->nullable();$t->timestamps();$t->index(['department_id','status','due_at']);$t->index(['assignee_id','status']);});
  Schema::create('task_events', function(Blueprint $t){$t->id();$t->foreignId('task_id')->constrained()->restrictOnDelete();$t->foreignId('actor_id')->constrained('users')->restrictOnDelete();$t->string('from_status',32);$t->string('to_status',32);$t->text('reason')->nullable();$t->timestamp('created_at');});
 }
 public function down(): void {foreach(['task_events','tasks','clients','employees','users','departments'] as $table) Schema::dropIfExists($table);}
};
