<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::table('projects',function(Blueprint $t){$t->timestamp('closed_at')->nullable();$t->foreignId('closed_by')->nullable()->constrained('users')->restrictOnDelete();$t->text('closure_evidence')->nullable();});}
 public function down():void {Schema::table('projects',function(Blueprint $t){$t->dropConstrainedForeignId('closed_by');$t->dropColumn(['closed_at','closure_evidence']);});}
};
