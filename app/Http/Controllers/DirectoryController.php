<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class DirectoryController {
 private function authorize(Request $r): void {abort_unless($r->user()->active && $r->user()->role==='ceo',403);}
 public function index(Request $r){$this->authorize($r);return view('directory',['departments'=>DB::table('departments')->orderBy('name_ar')->get(),'employees'=>DB::table('employees')->join('users','users.id','=','employees.user_id')->select('users.id','users.name','users.email','users.role','users.active','users.department_id','employees.job_title','employees.manager_id')->get(),'clients'=>DB::table('clients')->orderBy('name')->get(),'managers'=>DB::table('users')->where('active',true)->whereIn('role',['ceo','manager'])->orderBy('name')->get(['id','name'])]);}
 public function department(Request $r){$this->authorize($r);$data=$r->validate(['name_ar'=>'required|string|max:255','name_en'=>'required|string|max:255']);DB::table('departments')->insert($data+['created_at'=>now(),'updated_at'=>now()]);return back();}
 public function employee(Request $r){$this->authorize($r);$d=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:12|max:72','role'=>['required',Rule::in(['employee','manager','hr','accountant'])],'department_id'=>'required|exists:departments,id','job_title'=>'required|string|max:255','manager_id'=>['nullable',Rule::exists('users','id')->where('active',true)->whereIn('role',['ceo','manager'])]]);DB::transaction(function()use($d,$r){$id=DB::table('users')->insertGetId(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password']),'role'=>$d['role'],'department_id'=>$d['department_id'],'created_at'=>now(),'updated_at'=>now()]);DB::table('employees')->insert(['user_id'=>$id,'job_title'=>$d['job_title'],'manager_id'=>$d['manager_id']??null,'created_at'=>now(),'updated_at'=>now()]);DB::table('account_audit')->insert(['actor_id'=>$r->user()->id,'user_id'=>$id,'changes'=>json_encode(['event'=>'account_created','role'=>$d['role'],'department_id'=>$d['department_id'],'job_title'=>$d['job_title'],'manager_id'=>$d['manager_id']??null],JSON_THROW_ON_ERROR),'created_at'=>now()]);});return back();}
 public function updateEmployee(Request $r,int $id){
 $this->authorize($r);
 $d=$r->validate(['name'=>'required|string|max:255','email'=>['required','email','max:255',Rule::unique('users','email')->ignore($id)],'role'=>'required|in:employee,manager,hr,accountant','department_id'=>['required',Rule::exists('departments','id')->where('active',true)],'job_title'=>'required|string|max:255','manager_id'=>['nullable',Rule::exists('users','id')->where('active',true)->whereIn('role',['ceo','manager'])],'active'=>'required|boolean','password'=>'nullable|string|min:12|max:72']);
 DB::transaction(function()use($id,$d,$r){
 $u=DB::table('users')->lockForUpdate()->find($id);abort_unless($u&&$u->role!=='ceo'&&DB::table('employees')->where('user_id',$id)->exists(),404);
 if(!$d['active']&&DB::table('tasks')->whereNotIn('status',['closed','cancelled'])->where(fn($q)=>$q->where('assignee_id',$id)->orWhere('reviewer_id',$id))->exists())throw \Illuminate\Validation\ValidationException::withMessages(['active'=>'أعد توزيع المهام المفتوحة قبل تعطيل الحساب']);
 $manager=$d['manager_id']??null;
 if(array_key_exists('manager_id',$d)){
 $seen=[$id];$cursor=$manager;
 while($cursor!==null){if(in_array((int)$cursor,$seen,true))throw \Illuminate\Validation\ValidationException::withMessages(['manager_id'=>'لا يسمح بتسلسل إداري دائري']);$seen[]=(int)$cursor;$cursor=DB::table('employees')->where('user_id',$cursor)->value('manager_id');}
 }else{$manager=DB::table('employees')->where('user_id',$id)->value('manager_id');}
 if((!$d['active']||$d['role']!=='manager')&&DB::table('employees')->where('manager_id',$id)->exists())throw \Illuminate\Validation\ValidationException::withMessages(['role'=>'أعد تعيين الرئيس المباشر للمرؤوسين أولاً']);
 if(!$d['active']&&(DB::table('projects')->where('owner_id',$id)->where('status','active')->exists()||DB::table('approval_gates')->where('approver_id',$id)->whereNull('approved_at')->exists()||DB::table('recurring_tasks')->where('active',true)->where(fn($q)=>$q->where('assignee_id',$id)->orWhere('reviewer_id',$id))->exists()))throw \Illuminate\Validation\ValidationException::withMessages(['active'=>'أعد توزيع المشروعات والاعتمادات والمهام الدورية أولاً']);
 $data=\Illuminate\Support\Arr::only($d,['name','email','role','department_id','active']);
 if(!empty($d['password']))$data['password']=Hash::make($d['password']);
 $audit=\Illuminate\Support\Arr::except($data,['password']);$audit['password_reset']=isset($data['password']);$audit['job_title']=$d['job_title'];$audit['manager_id']=$manager;
 DB::table('account_audit')->insert(['actor_id'=>$r->user()->id,'user_id'=>$id,'changes'=>json_encode($audit,JSON_THROW_ON_ERROR),'created_at'=>now()]);
 DB::table('users')->where('id',$id)->update($data+['remember_token'=>null,'updated_at'=>now()]);
 DB::table('employees')->where('user_id',$id)->update(['job_title'=>$d['job_title'],'manager_id'=>$manager,'updated_at'=>now()]);
 });return back();
 }
 public function client(Request $r){$this->authorize($r);$d=$r->validate(['name'=>'required|string|max:255','country'=>'nullable|string|max:100','email'=>'nullable|email|max:255','phone'=>'nullable|string|max:50','department_id'=>'required|exists:departments,id']);$r->merge(['active'=>1]);return app(ClientController::class)->store($r);}
}
