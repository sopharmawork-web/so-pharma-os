<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AutomationEngine;
final class AutomationController {
 public function index(Request $r){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);return view('automation',['settings'=>DB::table('automation_settings')->pluck('value','key'),'defaults'=>AutomationEngine::DEFAULTS,'events'=>DB::table('automation_events')->orderByDesc('id')->paginate(30)]);}
 public function store(Request $r){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);$rules=[];foreach(AutomationEngine::DEFAULTS as $k=>$v){$rules[$k.'_enabled']='required|in:0,1';$rules[$k.'_hours']='required|integer|min:'.($k==='overdue'?0:1).'|max:168';}$d=$r->validate($rules);DB::transaction(function()use($d){foreach($d as $k=>$v)DB::table('automation_settings')->upsert([['key'=>$k,'value'=>(int)$v,'created_at'=>now(),'updated_at'=>now()]],['key'],['value','updated_at']);});return back()->with('saved','تم حفظ القواعد');}
}
