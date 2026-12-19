<?php
namespace App\Services;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use Illuminate\Validation\ValidationException;
final class SpreadsheetImport {
 public function csvStream(string $path){
 $zip=new \ZipArchive();if($zip->open($path)!==true)throw ValidationException::withMessages(['file'=>'ملف Excel غير صالح']);
 try{$size=0;for($i=0;$i<$zip->numFiles;$i++){$stat=$zip->statIndex($i);$size+=$stat['size'];if($size>16000000||$i>1000)throw ValidationException::withMessages(['file'=>'ملف Excel أكبر من الحد المسموح']);}}finally{$zip->close();}
 $reader=new Xlsx();$reader->setReadDataOnly(true);$info=$reader->listWorksheetInfo($path);if(count($info)!==1||$info[0]['totalRows']>501||$info[0]['totalColumns']>8)throw ValidationException::withMessages(['file'=>'استخدم ورقة واحدة بحد أقصى 500 سجل وبنفس أعمدة القالب']);
 $book=$reader->load($path);$stream=fopen('php://temp','w+');try{foreach($book->getActiveSheet()->toArray(null,false,false,false) as $row){foreach($row as $v)if(is_string($v)&&str_starts_with($v,'='))throw ValidationException::withMessages(['file'=>'المعادلات غير مسموحة في الاستيراد']);fputcsv($stream,$row,',','"','');}rewind($stream);return $stream;}catch(\Throwable $e){fclose($stream);throw $e;}finally{$book->disconnectWorksheets();}
 }
}
