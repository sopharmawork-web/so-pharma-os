<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class DirectoryController {
 private function authorize(Request $r): void {abort_unless($r->user()->active && $r->user()->role==='ceo',403);}
 public function index(Request $r){$this->authorize($r);return view('directory',['departments'=>DB::table('departments')->orderBy('name_ar')->get(),'employees'=>DB::table('employees')->join('users','users.id','=','employees.user_id')->select('users.name','users.email','users.role','employees.job_title')->get(),'clients'=>DB::table('clients')->orderBy('name')->get()]);}
 public function department(Request $r){$this->authorize($r);$data=$r->validate(['name_ar'=>'required|string|max:255','name_en'=>'required|string|max:255']);DB::table('departments')->insert($data+['created_at'=>now(),'updated_at'=>now()]);return back();}
 public function employee(Request $r){$this->authorize($r);$d=$r->validate(['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:12|max:72','role'=>['required',Rule::in(['employee','manager','hr','accountant'])],'department_id'=>'required|exists:departments,id','job_title'=>'required|string|max:255']);DB::transaction(function()use($d){$id=DB::table('users')->insertGetId(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password']),'role'=>$d['role'],'department_id'=>$d['department_id'],'created_at'=>now(),'updated_at'=>now()]);DB::table('employees')->insert(['user_id'=>$id,'job_title'=>$d['job_title'],'created_at'=>now(),'updated_at'=>now()]);});return back();}
 public function client(Request $r){$this->authorize($r);$d=$r->validate(['name'=>'required|string|max:255','country'=>'nullable|string|max:100','email'=>'nullable|email|max:255','phone'=>'nullable|string|max:50','department_id'=>'required|exists:departments,id']);DB::table('clients')->insert($d+['created_at'=>now(),'updated_at'=>now()]);return back();}
}
