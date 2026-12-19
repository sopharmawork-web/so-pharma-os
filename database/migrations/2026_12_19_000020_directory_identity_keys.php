<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
 foreach(['clients','partners'] as $table){
 $seen=[];
 foreach(DB::table($table)->orderBy('id')->cursor() as $row){
 $key=hash('sha256',json_encode([mb_strtolower(trim($row->name)),mb_strtolower(trim($row->country??'')),$table==='partners'?$row->type:''],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
 if(isset($seen[$key]))throw new RuntimeException('Resolve existing duplicate '.$table.' records before migration: '.$seen[$key].', '.$row->id);
 $seen[$key]=$row->id;
 }
 Schema::table($table,function(Blueprint $t){$t->string('identity_key',64)->nullable()->unique();});
 foreach($seen as $key=>$id)DB::table($table)->where('id',$id)->update(['identity_key'=>$key]);
 }
 }
 public function down():void {
 foreach(['clients','partners'] as $table)Schema::table($table,function(Blueprint $t){$t->dropUnique(['identity_key']);$t->dropColumn('identity_key');});
 }
};
