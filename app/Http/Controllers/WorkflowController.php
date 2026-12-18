<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Domain\Workflows\WorkflowTemplates;
use App\Services\WorkflowCatalog;
final class WorkflowController {
 public function index(Request $r,WorkflowCatalog $catalog){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);$templates=[];foreach(array_keys(WorkflowTemplates::TEMPLATES) as $type){$v=$catalog->latest($type);$templates[$type]=['version'=>$v->version??0,'steps'=>$catalog->steps($type,$v->id??null)];}return view('workflows',compact('templates'));}
 public function store(Request $r){abort_unless($r->user()->active&&$r->user()->role==='ceo',403);$d=$r->validate(['type'=>['required',Rule::in(array_keys(WorkflowTemplates::TEMPLATES))],'steps'=>'required|string|max:8000','version'=>'required|integer|min:0']);$steps=array_values(array_filter(array_map('trim',preg_split('/\\R/u',$d['steps'])),fn($s)=>$s!==''));if(count($steps)<1||count($steps)>30||collect($steps)->contains(fn($s)=>mb_strlen($s)>255))throw \Illuminate\Validation\ValidationException::withMessages(['steps'=>'يجب إدخال 1 إلى 30 مرحلة، بحد أقصى 255 حرفًا لكل مرحلة']);DB::transaction(function()use($r,$d,$steps){DB::table('users')->where('role','ceo')->orderBy('id')->lockForUpdate()->get();$v=(int)DB::table('workflow_versions')->where('workflow_type',$d['type'])->max('version');if($v!==(int)$d['version'])throw \Illuminate\Validation\ValidationException::withMessages(['version'=>'تم تعديل القالب، أعد تحميل الصفحة']);DB::table('workflow_versions')->insert(['workflow_type'=>$d['type'],'version'=>$v+1,'steps'=>json_encode($steps,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),'created_by'=>$r->user()->id,'created_at'=>now(),'updated_at'=>now()]);});return back();}
}
