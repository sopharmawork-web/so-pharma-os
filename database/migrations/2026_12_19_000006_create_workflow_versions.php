<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::create('workflow_versions',function(Blueprint $t){$t->id();$t->string('workflow_type',32);$t->unsignedInteger('version');$t->json('steps');$t->foreignId('created_by')->constrained('users')->restrictOnDelete();$t->timestamps();$t->unique(['workflow_type','version']);});Schema::table('projects',function(Blueprint $t){$t->foreignId('workflow_version_id')->nullable()->constrained()->restrictOnDelete();});}
 public function down():void {Schema::table('projects',fn(Blueprint $t)=>$t->dropConstrainedForeignId('workflow_version_id'));Schema::dropIfExists('workflow_versions');}
};
