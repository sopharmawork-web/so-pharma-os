<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
final class ApprovalController {
 public const KINDS=['supplier_payment'=>'دفعة مورد','salary_advance_over_limit'=>'سلفة تتجاوز ثلث الراتب','salary_advance_within_limit'=>'سلفة في حدود ثلث الراتب','technical_release'=>'إفراج فني','design'=>'اعتماد تصميم','administrative'=>'اعتماد إداري'];
 public function index(Request $r){$u=$r->user();abort_unless($u->active,403);$q=DB::table('approval_gates')->join('tasks','tasks.id','=','approval_gates.task_id')->leftJoin('financial_approval_audit as initial',fn($j)=>$j->on('initial.approval_gate_id','=','approval_gates.id')->where('initial.event','created'))->select('approval_gates.*','tasks.title','initial.supplier_name','initial.supplier_amount','initial.supplier_reference')->selectSub(DB::table('financial_approval_audit')->select('created_at')->whereColumn('approval_gate_id','approval_gates.id')->where('event','disbursed')->limit(1),'disbursed_at');if($u->role!=='ceo')$q->where(fn($q)=>$q->where('approval_gates.approver_id',$u->id)->orWhere('approval_gates.created_by',$u->id));return view('approvals',['gates'=>$q->orderByDesc('approval_gates.id')->paginate(30),'suppliers'=>in_array($u->role,['ceo','accountant'],true)?DB::table('partners')->where('active',true)->whereIn('type',['supplier','factory'])->orderBy('name')->get():collect(),'kinds'=>self::KINDS,'requestKinds'=>$u->role==='accountant'?array_intersect_key(self::KINDS,array_flip(['supplier_payment','salary_advance_within_limit','salary_advance_over_limit'])):self::KINDS,'admin'=>in_array($u->role,['ceo','accountant'],true),'tasks'=>in_array($u->role,['ceo','accountant'],true)?DB::table('tasks')->whereIn('status',['draft','assigned','in_progress','returned','submitted'])->get():collect(),'users'=>in_array($u->role,['ceo','accountant'],true)?DB::table('users')->where('active',true)->get():collect()]);}
 public function store(Request $r){
  $u=$r->user();abort_unless($u->active&&in_array($u->role,['ceo','accountant'],true),403);
  $d=$r->validate(['task_id'=>'required|integer','kind'=>['required',Rule::in(array_keys(self::KINDS))],'approver_id'=>'required|integer','supplier_id'=>'required_if:kind,supplier_payment|nullable|integer','supplier_amount'=>'required_if:kind,supplier_payment|nullable|numeric|min:0.01|max:100000000|decimal:0,2','supplier_reference'=>'required_if:kind,supplier_payment|nullable|string|max:200','advance_amount'=>'required_if:kind,salary_advance_over_limit,salary_advance_within_limit|nullable|numeric|min:0.01|max:100000000|decimal:0,2']);
  if($u->role==='accountant')abort_unless(in_array($d['kind'],['supplier_payment','salary_advance_over_limit','salary_advance_within_limit'],true),403);
  DB::transaction(function()use($u,$d){
   $t=DB::table('tasks')->lockForUpdate()->find($d['task_id']);
   $a=DB::table('users')->where('active',true)->find($d['approver_id']);
   abort_unless($t&&$a&&in_array($t->status,['draft','assigned','in_progress','returned','submitted'],true)&&$a->id!=$t->assignee_id,422);
   $advance=in_array($d['kind'],['salary_advance_over_limit','salary_advance_within_limit'],true);
   $payroll=null;$amount=null;$supplier=[];
   if($d['kind']==='supplier_payment'){
    $partner=DB::table('partners')->where('active',true)->whereIn('type',['supplier','factory'])->lockForUpdate()->find($d['supplier_id']);
    abort_unless($partner,422);
    $supplier=['supplier_id'=>$partner->id,'supplier_name'=>$partner->name,'supplier_amount'=>$d['supplier_amount'],'supplier_reference'=>$d['supplier_reference']];
   }
   if($advance){
    $employee=DB::table('employees')->where('user_id',$t->assignee_id)->first();
    $payroll=$employee?DB::table('approved_payroll')->where('employee_id',$employee->id)->where('period',now()->startOfMonth()->toDateString())->where('approved_at','<=',now())->lockForUpdate()->first():null;
    if(!$payroll||$payroll->monthly_salary<=0)throw \Illuminate\Validation\ValidationException::withMessages(['advance_amount'=>'لا يوجد راتب معتمد للموظف عن الشهر الحالي']);
    $amount=$d['advance_amount'];
    $reserved=DB::table('financial_approval_audit')->where('payroll_id',$payroll->id)->where('event','created')->sum('advance_amount');
    $d['kind']=(round((float)$amount*100)+round((float)$reserved*100))*3>round((float)$payroll->monthly_salary*100)?'salary_advance_over_limit':'salary_advance_within_limit';
   }
   abort_unless((new \App\Services\PermissionService)->allows($a,$d['kind']),403);
   $existing=DB::table('approval_gates')->where('task_id',$t->id);
   if($advance)$existing->whereIn('kind',['salary_advance_over_limit','salary_advance_within_limit']);else $existing->where('kind',$d['kind']);
   if($existing->exists())throw \Illuminate\Validation\ValidationException::withMessages(['kind'=>'الاعتماد موجود بالفعل']);
   unset($d['advance_amount'],$d['supplier_id'],$d['supplier_amount'],$d['supplier_reference']);
   $id=DB::table('approval_gates')->insertGetId($d+['created_by'=>$u->id,'created_at'=>now(),'updated_at'=>now()]);
   if($advance||$d['kind']==='supplier_payment')DB::table('financial_approval_audit')->insert(['approval_gate_id'=>$id,'actor_id'=>$u->id,'payroll_id'=>$payroll?->id,'event'=>'created','kind'=>$d['kind'],'advance_amount'=>$amount,'monthly_salary'=>$payroll?->monthly_salary,'created_at'=>now()]+$supplier);
  });return back();
 }
 public function approve(Request $r,int $id){
  $u=$r->user();abort_unless($u->active,403);$d=$r->validate(['evidence'=>'required|string|max:2000']);
  DB::transaction(function()use($u,$id,$d){
   $g=DB::table('approval_gates')->find($id);abort_unless($g,404);
   $t=DB::table('tasks')->lockForUpdate()->find($g->task_id);$g=DB::table('approval_gates')->lockForUpdate()->find($id);
   abort_unless($g->approver_id==$u->id&&$t->assignee_id!=$u->id&&(new \App\Services\PermissionService)->allows($u,$g->kind),403);
   abort_unless(!$g->approved_at&&$t->status==='submitted',422);
   $advance=in_array($g->kind,['salary_advance_over_limit','salary_advance_within_limit'],true);
   if($advance||$g->kind==='supplier_payment'){
    $snapshot=DB::table('financial_approval_audit')->where('approval_gate_id',$id)->where('event','created')->first();
    abort_unless($snapshot && $snapshot->kind === $g->kind,422);
    if(!$advance)abort_unless($snapshot->supplier_id && $snapshot->supplier_amount>0 && $snapshot->supplier_reference,422);
    if($advance){
     abort_unless($snapshot&&$snapshot->payroll_id,422);
     $payroll=DB::table('approved_payroll')->join('employees','employees.id','=','approved_payroll.employee_id')->where('approved_payroll.id',$snapshot->payroll_id)->where('employees.user_id',$t->assignee_id)->where('period',now()->startOfMonth()->toDateString())->where('approved_at','<=',now())->select('approved_payroll.*')->first();
     abort_unless($payroll&&(float)$payroll->monthly_salary===(float)$snapshot->monthly_salary,422);
    }
    DB::table('financial_approval_audit')->insert(['approval_gate_id'=>$id,'actor_id'=>$u->id,'payroll_id'=>$snapshot?->payroll_id,'event'=>'approved','kind'=>$g->kind,'advance_amount'=>$snapshot?->advance_amount,'monthly_salary'=>$snapshot?->monthly_salary,'supplier_id'=>$snapshot->supplier_id,'supplier_name'=>$snapshot->supplier_name,'supplier_amount'=>$snapshot->supplier_amount,'supplier_reference'=>$snapshot->supplier_reference,'created_at'=>now()]);
   }
   DB::table('approval_gates')->where('id',$id)->update(['approved_at'=>now(),'evidence'=>$d['evidence'],'updated_at'=>now()]);
  });return back();
 }

 public function disburse(Request $r,int $id){
  $u=$r->user();abort_unless($u->active&&in_array($u->role,['ceo','accountant'],true),403);
  $r->validate(['reference'=>'required|string|max:200']);
  DB::transaction(function()use($u,$id,$r){
   $g=DB::table('approval_gates')->lockForUpdate()->find($id);abort_unless($g,404);
   abort_unless(in_array($g->kind,['supplier_payment','salary_advance_over_limit','salary_advance_within_limit'],true)&&$g->approved_at,422);
   $snapshot=DB::table('financial_approval_audit')->where('approval_gate_id',$id)->where('event','approved')->first();
   abort_unless($snapshot && $snapshot->kind === $g->kind,422);
   if($g->kind==='supplier_payment')abort_unless($snapshot->supplier_id && $snapshot->supplier_amount>0 && $snapshot->supplier_reference,422);
   abort_if(DB::table('financial_approval_audit')->where('approval_gate_id',$id)->where('event','disbursed')->exists(),422);
   DB::table('financial_approval_audit')->insert(['approval_gate_id'=>$id,'actor_id'=>$u->id,'payroll_id'=>$snapshot->payroll_id,'event'=>'disbursed','kind'=>$g->kind,'advance_amount'=>$snapshot->advance_amount,'monthly_salary'=>$snapshot->monthly_salary,'supplier_id'=>$snapshot->supplier_id,'supplier_name'=>$snapshot->supplier_name,'supplier_amount'=>$snapshot->supplier_amount,'supplier_reference'=>$snapshot->supplier_reference,'created_at'=>now()]);
   DB::table('account_audit')->insert(['actor_id'=>$u->id,'user_id'=>$u->id,'changes'=>json_encode(['financial_disbursement'=>$id,'reference'=>$r->input('reference')]),'created_at'=>now()]);
  });return back();
 }
}
