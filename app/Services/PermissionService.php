<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
final class PermissionService {
 public const PERMISSIONS=['technical_release'=>'الإفراج الفني','design'=>'اعتماد التصميم','administrative'=>'الاعتماد الإداري','salary_advance_within_limit'=>'اعتماد سلفة في حدود ثلث الراتب'];
 public function allows(object $u,string $permission):bool {
 if(!$u->active)return false;
 if(in_array($permission,['supplier_payment','salary_advance_over_limit'],true))return $u->role==='ceo';
 if($permission==='salary_advance_within_limit'&&!in_array($u->role,['ceo','accountant'],true))return false;
 if(!array_key_exists($permission,self::PERMISSIONS))return false;
 return DB::table('permission_grants')->where('user_id',$u->id)->where('permission',$permission)->whereNull('revoked_at')->where(fn($q)=>$q->whereNull('expires_at')->orWhere('expires_at','>',now()))->exists();
 }
}
