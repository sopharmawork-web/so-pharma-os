<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{Schema::table('employee_notifications',function(Blueprint $t){$t->unsignedTinyInteger('email_attempts')->default(0);$t->timestamp('email_attempted_at')->nullable();$t->timestamp('email_sent_at')->nullable();$t->index(['email_status','email_attempted_at']);});}
 public function down():void{Schema::table('employee_notifications',function(Blueprint $t){$t->dropIndex(['email_status','email_attempted_at']);$t->dropColumn(['email_attempts','email_attempted_at','email_sent_at']);});}
};
