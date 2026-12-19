<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class PartnerController {
 private function audit(Request $r,int $id,string $event,?object $before):void {DB::table('directory_audit')->insert(['partner_id'=>$id,'actor_id'=>$r->user()->id,'event'=>$event,'before'=>$before?json_encode($before,JSON_THROW_ON_ERROR):null,'after'=>json_encode(DB::table('partners')->find($id),JSON_THROW_ON_ERROR),'created_at'=>now()]);}
 private function authorize(Request $r):void{abort_unless($r->user()->active&&$r->user()->role==='ceo',403);}
 public function index(Request $r){$this->authorize($r);$d=$r->validate(['search'=>'nullable|string|max:100','type'=>'nullable|in:factory,supplier,printer,logistics,distributor,other']);$partners=DB::table('partners')->when(!empty($d['search']),fn($q)=>$q->where('name','like','%'.$d['search'].'%'))->when(!empty($d['type']),fn($q)=>$q->where('type',$d['type']))->orderBy('name')->paginate(30)->withQueryString();return view('partners',compact('partners','d'));}
 public function store(Request $r){$this->authorize($r);$d=$r->validate(['name'=>'required|string|max:255','type'=>'required|in:factory,supplier,printer,logistics,distributor,other','country'=>'nullable|string|max:100','address'=>'nullable|string|max:255','contact_name'=>'nullable|string|max:255','email'=>'nullable|email|max:255','phone'=>'nullable|string|max:50','capabilities'=>'nullable|string|max:4000']);$d['name']=trim($d['name']); if($d['name']==='' || DB::table('partners')->whereRaw('LOWER(name) = LOWER(?)',[$d['name']])->where('type',$d['type'])->where('country',$d['country']??null)->exists()) throw \Illuminate\Validation\ValidationException::withMessages(['name'=>'اسم الشريك مكرر أو غير صالح']); DB::transaction(function()use($r,$d){$id=DB::table('partners')->insertGetId($d+['created_at'=>now(),'updated_at'=>now()]);$this->audit($r,$id,'created',null);});return back();}
 public function update(Request $r,int $id){
 $this->authorize($r);
 $d=$r->validate(['name'=>'required|string|max:255','type'=>'required|in:factory,supplier,printer,logistics,distributor,other','country'=>'nullable|string|max:100','address'=>'nullable|string|max:255','contact_name'=>'nullable|string|max:255','email'=>'nullable|email|max:255','phone'=>'nullable|string|max:50','capabilities'=>'nullable|string|max:4000','active'=>'required|boolean']);
 abort_unless(DB::table('partners')->where('id',$id)->exists(),404);
 $d['name']=trim($d['name']);
 if($d['name']==='' || DB::table('partners')->where('id','<>',$id)->whereRaw('LOWER(name) = LOWER(?)',[$d['name']])->where('type',$d['type'])->where('country',$d['country']??null)->exists()) throw \Illuminate\Validation\ValidationException::withMessages(['name'=>'اسم الشريك مكرر أو غير صالح']);
 DB::transaction(function()use($r,$id,$d){$before=DB::table('partners')->lockForUpdate()->find($id);DB::table('partners')->where('id',$id)->update($d+['updated_at'=>now()]);$this->audit($r,$id,'updated',$before);});
 return back();
 }
 public function show(Request $r,int $id){$this->authorize($r);$partner=DB::table('partners')->find($id);abort_unless($partner,404);$projects=DB::table('project_partners')->join('projects','projects.id','=','project_partners.project_id')->where('partner_id',$id)->select('projects.*')->paginate(30);$available=DB::table('projects')->where('status','active')->whereNotExists(fn($q)=>$q->selectRaw('1')->from('project_partners')->whereColumn('project_partners.project_id','projects.id')->where('partner_id',$id))->orderBy('title')->get();return view('partner-profile',compact('partner','projects','available'));}
 public function link(Request $r,int $id){$this->authorize($r);$d=$r->validate(['project_id'=>'required|integer']);DB::transaction(function()use($r,$id,$d){$p=DB::table('partners')->lockForUpdate()->find($id);abort_unless($p&&$p->active&&DB::table('projects')->where('id',$d['project_id'])->where('status','active')->exists(),422);DB::table('project_partners')->insertOrIgnore(['partner_id'=>$id,'project_id'=>$d['project_id'],'assigned_by'=>$r->user()->id,'created_at'=>now()]);});return back();}
}
