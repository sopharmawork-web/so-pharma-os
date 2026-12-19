<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
class ImportCatalogGuide extends Command {
 protected $signature='catalog:import-guide {file} {--ceo=} {--apply}';
 protected $description='Validate or import a private service guide CSV; no external connections';
 public function handle():int {
 $actor=DB::table('users')->where('id',$this->option('ceo'))->where('role','ceo')->where('active',1)->first();
 if(!$actor){$this->error('Active CEO ID required');return 1;}
 $path=$this->argument('file');if(!is_file($path)||!is_readable($path)){$this->error('Local readable CSV required');return 1;}
 $h=fopen($path,'r');$header=fgetcsv($h,0,',','"','');if($header)$header[0]=preg_replace('/^\xEF\xBB\xBF/','',$header[0]);
 $expected=['code','name_ar','category','price','fee_policy','commission_percent','effective_from','terms','source_reference'];
 if($header!==$expected){fclose($h);$this->error('Invalid CSV header');return 1;}
 $rows=[];$seen=[];
 while(($line=fgetcsv($h,0,',','"',''))!==false){
 if($line===[null])continue;
 if(count($line)!==count($header)){fclose($h);$this->error('Invalid row width');return 1;}
 $d=array_combine($header,$line);$d['code']=strtoupper(trim($d['code']));$d['price']=$d['price']===''?null:$d['price'];
 $v=Validator::make($d,['code'=>'required|regex:/^[A-Z0-9_-]+$/|max:64','name_ar'=>'required|string|max:255','category'=>'required|string|max:100','price'=>'nullable|numeric|min:0.01|max:999999999999|decimal:0,2','fee_policy'=>'required|in:included,excluded,not_applicable','commission_percent'=>'required|numeric|min:0|max:100|decimal:0,4','effective_from'=>'required|date_format:Y-m-d','terms'=>'nullable|string|max:5000','source_reference'=>'required|string|max:255']);
 if($v->fails()||isset($seen[$d['code']])){fclose($h);$this->error('Invalid or duplicate code: '.$d['code']);return 1;}
 $seen[$d['code']]=true;$rows[]=$d;
 }
 fclose($h);if(!$rows){$this->error('Empty guide');return 1;}
 $this->info(count($rows).' validated services; '.count(array_filter($rows,fn($d)=>$d['price']!==null)).' priced services');
 if(!$this->option('apply'))return 0;
 DB::transaction(function()use($rows,$actor){
 foreach($rows as $d){
 $item=DB::table('catalog_items')->where('code',$d['code'])->lockForUpdate()->first();
 if($item){if($item->kind!=='service'||$item->name_ar!==$d['name_ar']||$item->category!==$d['category']||!$item->active)throw new \RuntimeException('Existing item conflict: '.$d['code']);$id=$item->id;}
 else{$id=DB::table('catalog_items')->insertGetId(['code'=>$d['code'],'kind'=>'service','name_ar'=>$d['name_ar'],'category'=>$d['category'],'description'=>$d['terms'],'active'=>1,'created_by'=>$actor->id,'created_at'=>now(),'updated_at'=>now()]);$this->audit($id,$actor->id,'created',DB::table('catalog_items')->find($id));}
 if($d['price']===null)continue;
 $old=DB::table('catalog_prices')->where('catalog_item_id',$id)->where('currency','EGP')->where('effective_from',$d['effective_from'])->first();
 if($old){if((float)$old->price!==(float)$d['price']||$old->fee_policy!==$d['fee_policy']||(float)$old->commission_percent!==(float)$d['commission_percent']||$old->terms!==$d['terms']||$old->source_reference!==$d['source_reference'])throw new \RuntimeException('Existing price conflict: '.$d['code']);continue;}
 $pid=DB::table('catalog_prices')->insertGetId(['catalog_item_id'=>$id,'currency'=>'EGP','price'=>$d['price'],'fee_policy'=>$d['fee_policy'],'commission_percent'=>$d['commission_percent'],'effective_from'=>$d['effective_from'],'terms'=>$d['terms'],'source_reference'=>$d['source_reference'],'approved_by'=>$actor->id,'approved_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
 $this->audit($id,$actor->id,'price_approved',DB::table('catalog_prices')->find($pid));
 }
 });
 $this->info('Import completed');return 0;
 }
 private function audit($id,$actor,$event,$after):void{DB::table('catalog_audit')->insert(['catalog_item_id'=>$id,'actor_id'=>$actor,'event'=>$event,'after'=>json_encode($after,JSON_THROW_ON_ERROR),'created_at'=>now()]);}
}
