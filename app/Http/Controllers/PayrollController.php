<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class PayrollController {
 public function index(Request $r){
  abort_unless($r->user()->active&&in_array($r->user()->role,['ceo','accountant'],true),403);
  return view('payroll',['employees'=>DB::table('employees')->join('users','users.id','=','employees.user_id')->where('users.active',true)->select('employees.id','users.name')->orderBy('users.name')->get(),'records'=>DB::table('approved_payroll')->join('employees','employees.id','=','approved_payroll.employee_id')->join('users','users.id','=','employees.user_id')->select('approved_payroll.*','users.name')->orderByDesc('period')->paginate(30)]);
 }
 public function store(Request $r){
  abort_unless($r->user()->active&&in_array($r->user()->role,['ceo','accountant'],true),403);
  $d=$r->validate(['employee_id'=>'required|integer|exists:employees,id','period'=>'required|date_format:Y-m','monthly_salary'=>'required|numeric|decimal:0,2|min:0.01|max:100000000']);
  $d['period'].='-01';
  DB::transaction(function()use($r,$d){
   $e=DB::table('employees')->lockForUpdate()->find($d['employee_id']);
   abort_unless($e&&DB::table('users')->where('id',$e->user_id)->where('active',true)->exists(),422);
   if(DB::table('approved_payroll')->where('employee_id',$e->id)->where('period',$d['period'])->exists())throw ValidationException::withMessages(['period'=>'الراتب معتمد بالفعل لهذه الفترة']);
   DB::table('approved_payroll')->insert($d+['approved_by'=>$r->user()->id,'approved_at'=>now(),'created_at'=>now(),'updated_at'=>now()]);
  });
  return redirect('/payroll')->with('success','تم اعتماد الراتب');
 }
}
