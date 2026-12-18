<?php
namespace App\Domain\Communication;
final class WhatsAppLink {
 public static function make(?string $phone,string $message):string {
 $number=preg_replace('/[\s().-]+/','',trim($phone??''));
 if(str_starts_with($number,'00'))$number='+'.substr($number,2);
 if(!preg_match('/^\+[1-9][0-9]{7,14}$/D',$number))$number='';
 return 'https://wa.me/'.ltrim($number,'+').'?text='.rawurlencode($message);
 }
}
