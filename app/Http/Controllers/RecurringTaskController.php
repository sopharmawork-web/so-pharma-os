<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
final class RecurringTaskController {
 public function index(Request $r){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);return view('recurring',['rules'=>DB::table('recurring_tasks')->orderByDesc('id')->paginate(30),'users'=>DB::table('users')->where('active',true)->get(),'departments'=>DB::table('departments')->where('active',true)->get()]);}
 public function store(Request $r){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);$d=$r->validate(['title'=>'required|string|max:255','department_id'=>['required',Rule::exists('departments','id')->where('active',true)],'assignee_id'=>['required',Rule::exists('users','id')->where('active',true)],'reviewer_id'=>['required','different:assignee_id',Rule::exists('users','id')->where('active',true)],'frequency'=>'required|in:daily,weekly,monthly','day'=>'required|integer|min:0|max:28','start_time'=>'required|date_format:H:i','due_time'=>'required|date_format:H:i|after:start_time']);abort_if(($d['frequency']==='weekly'&&!in_array((int)$d['day'],[0,1,2,3,4],true))||($d['frequency']==='monthly'&&(int)$d['day']<1)||$d['start_time']<'08:00'||$d['due_time']>'16:00',422);DB::table('recurring_tasks')->insert($d+['created_by'=>$r->user()->id,'created_at'=>now(),'updated_at'=>now()]);return back();}
 public function toggle(Request $r,int $id){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);$d=$r->validate(['active'=>'required|in:0,1']);DB::table('recurring_tasks')->where('id',$id)->update(['active'=>(int)$d['active'],'updated_at'=>now()]);return back();}
}
