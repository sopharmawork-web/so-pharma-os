<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up():void {
 $pending=[];
 foreach(['clients','partners'] as $table){
 $seen=[];
 foreach(DB::table($table)->orderBy('id')->cursor() as $row){
 $key=hash('sha256',json_encode([mb_strtolower(trim($row->name)),mb_strtolower(trim($row->country??'')),$table==='partners'?$row->type:''],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
 if(isset($seen[$key]))throw new RuntimeException('Resolve duplicate '.$table.' IDs '.$seen[$key].' and '.$row->id);
 $seen[$key]=$row->id;
 if($row->identity_key===null)$pending[$table][$row->id]=$key;
 elseif($row->identity_key!==$key)throw new RuntimeException('Invalid identity for '.$table.' ID '.$row->id);
 }
 }
 foreach(['clients','partners'] as $table){
 foreach($pending[$table]??[] as $id=>$key)DB::table($table)->where('id',$id)->update(['identity_key'=>$key]);
 Schema::table($table,fn(Blueprint $t)=>$t->string('identity_key',64)->nullable(false)->change());
 }
 }
 public function down():void {
 foreach(['clients','partners'] as $table)Schema::table($table,fn(Blueprint $t)=>$t->string('identity_key',64)->nullable()->change());
 }
};
