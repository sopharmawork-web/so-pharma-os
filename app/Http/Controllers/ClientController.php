<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class ClientController {
 private function authorize(Request $r):void{abort_unless($r->user()->active&&$r->user()->role==='ceo',403);}
 public function index(Request $r){$this->authorize($r);$d=$r->validate(['search'=>'nullable|string|max:100','country'=>'nullable|string|max:100']);$clients=DB::table('clients')->when(!empty($d['search']),fn($q)=>$q->where('name','like','%'.$d['search'].'%'))->when(!empty($d['country']),fn($q)=>$q->where('country',$d['country']))->orderBy('name')->paginate(30)->withQueryString();return view('clients',compact('clients','d'));}
 public function show(Request $r,int $id){$this->authorize($r);$client=DB::table('clients')->find($id);abort_unless($client,404);$projects=DB::table('projects')->where('client_id',$id)->orderByDesc('id')->limit(100)->get();$tasks=DB::table('tasks')->leftJoin('users','users.id','=','tasks.assignee_id')->where('client_id',$id)->select('tasks.*','users.name as assignee')->orderByDesc('tasks.id')->paginate(30);$followups=DB::table('client_followups')->join('users','users.id','=','client_followups.actor_id')->where('client_id',$id)->select('client_followups.*','users.name')->orderByDesc('client_followups.id')->limit(100)->get();return view('client-profile',compact('client','projects','tasks','followups'));}
 public function followup(Request $r,int $id){$this->authorize($r);abort_unless(DB::table('clients')->where('id',$id)->where('active',true)->exists(),404);$d=$r->validate(['channel'=>'required|in:phone,email,whatsapp,meeting,other','note'=>'required|string|max:4000','next_date'=>'nullable|date_format:Y-m-d']);DB::table('client_followups')->insert($d+['client_id'=>$id,'actor_id'=>$r->user()->id,'created_at'=>now(),'updated_at'=>now()]);return back();}
}
