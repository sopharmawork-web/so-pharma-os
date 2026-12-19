<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
final class PermissionService {
 public const PERMISSIONS=['technical_release'=>'الإفراج الفني','design'=>'اعتماد التصميم','administrative'=>'الاعتماد الإداري'];
 public function allows(object $u,string $permission):bool {
 if(!$u->active)return false;
 if($permission==='supplier_payment')return $u->role==='ceo';
 if(!array_key_exists($permission,self::PERMISSIONS))return false;
 return DB::table('permission_grants')->where('user_id',$u->id)->where('permission',$permission)->whereNull('revoked_at')->where(fn($q)=>$q->whereNull('expires_at')->orWhere('expires_at','>',now()))->exists();
 }
}
