<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\PermissionService;
final class PermissionController {
 public function index(Request $r){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);return view('permissions',['users'=>DB::table('users')->where('active',true)->get(),'permissions'=>PermissionService::PERMISSIONS,'grants'=>DB::table('permission_grants')->join('users','users.id','=','permission_grants.user_id')->select('permission_grants.*','users.name')->orderByDesc('permission_grants.id')->paginate(30)]);}
 public function store(Request $r){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);$d=$r->validate(['user_id'=>['required',Rule::exists('users','id')->where('active',true)],'permission'=>['required',Rule::in(array_keys(PermissionService::PERMISSIONS))],'days'=>'nullable|integer|min:1|max:365']);DB::transaction(function()use($r,$d){$target=DB::table('users')->lockForUpdate()->find($d['user_id']);abort_unless($target&&$target->active,422);abort_if($d['permission']==='salary_advance_within_limit'&&!in_array($target->role,['ceo','accountant'],true),422);DB::table('permission_grants')->where('user_id',$d['user_id'])->where('permission',$d['permission'])->whereNull('revoked_at')->update(['revoked_at'=>now(),'updated_at'=>now()]);DB::table('permission_grants')->insert(['user_id'=>$d['user_id'],'permission'=>$d['permission'],'granted_by'=>$r->user()->id,'expires_at'=>isset($d['days'])?now()->addDays((int)$d['days']):null,'created_at'=>now(),'updated_at'=>now()]);});return back();}
 public function revoke(Request $r,int $id){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);DB::table('permission_grants')->where('id',$id)->whereNull('revoked_at')->update(['revoked_at'=>now(),'updated_at'=>now()]);return back();}
}
