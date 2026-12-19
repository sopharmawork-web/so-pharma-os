<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class ClientController {
 private function audit(Request $r,int $id,string $event,?object $before):void {DB::table('directory_audit')->insert(['client_id'=>$id,'actor_id'=>$r->user()->id,'event'=>$event,'before'=>$before?json_encode($before,JSON_THROW_ON_ERROR):null,'after'=>json_encode(DB::table('clients')->find($id),JSON_THROW_ON_ERROR),'created_at'=>now()]);}
 private function authorize(Request $r):void{abort_unless($r->user()->active&&$r->user()->role==='ceo',403);}
 public function index(Request $r){$this->authorize($r);$d=$r->validate(['search'=>'nullable|string|max:100','country'=>'nullable|string|max:100']);$clients=DB::table('clients')->when(!empty($d['search']),fn($q)=>$q->where('name','like','%'.$d['search'].'%'))->when(!empty($d['country']),fn($q)=>$q->where('country',$d['country']))->orderBy('name')->paginate(30)->withQueryString();return view('clients',['clients'=>$clients,'d'=>$d,'departments'=>DB::table('departments')->orderBy('name_ar')->get()]);}
 private function fields(Request $r,?int $id=null):array {
 $d=$r->validate(['name'=>'required|string|max:255','country'=>'nullable|string|max:100','email'=>'nullable|email|max:255','phone'=>'nullable|string|max:50','department_id'=>'required|exists:departments,id','active'=>'required|boolean']);
 $d['name']=trim($d['name']);
 if($d['name']==='' || DB::table('clients')->when($id!==null,fn($q)=>$q->where('id','<>',$id))->whereRaw('LOWER(name) = LOWER(?)',[$d['name']])->where('country',$d['country']??null)->exists()) throw \Illuminate\Validation\ValidationException::withMessages(['name'=>'اسم العميل مكرر أو غير صالح']);
 return $d;
 }
 public function store(Request $r){$this->authorize($r);DB::transaction(function()use($r){$id=DB::table('clients')->insertGetId($this->fields($r)+['created_at'=>now(),'updated_at'=>now()]);$this->audit($r,$id,'created',null);});return back();}
 public function update(Request $r,int $id){$this->authorize($r);abort_unless(DB::table('clients')->where('id',$id)->exists(),404);DB::transaction(function()use($r,$id){$before=DB::table('clients')->lockForUpdate()->find($id);DB::table('clients')->where('id',$id)->update($this->fields($r,$id)+['updated_at'=>now()]);$this->audit($r,$id,'updated',$before);});return back();}
 public function show(Request $r,int $id){$this->authorize($r);$client=DB::table('clients')->find($id);abort_unless($client,404);$projects=DB::table('projects')->where('client_id',$id)->orderByDesc('id')->limit(100)->get();$tasks=DB::table('tasks')->leftJoin('users','users.id','=','tasks.assignee_id')->where('client_id',$id)->select('tasks.*','users.name as assignee')->orderByDesc('tasks.id')->paginate(30);$followups=DB::table('client_followups')->join('users','users.id','=','client_followups.actor_id')->where('client_id',$id)->select('client_followups.*','users.name')->orderByDesc('client_followups.id')->limit(100)->get();return view('client-profile',['client'=>$client,'projects'=>$projects,'tasks'=>$tasks,'followups'=>$followups,'departments'=>DB::table('departments')->orderBy('name_ar')->get()]);}
 public function followup(Request $r,int $id){$this->authorize($r);abort_unless(DB::table('clients')->where('id',$id)->where('active',true)->exists(),404);$d=$r->validate(['channel'=>'required|in:phone,email,whatsapp,meeting,other','note'=>'required|string|max:4000','next_date'=>'nullable|date_format:Y-m-d']);DB::table('client_followups')->insert($d+['client_id'=>$id,'actor_id'=>$r->user()->id,'created_at'=>now(),'updated_at'=>now()]);return back();}
}
