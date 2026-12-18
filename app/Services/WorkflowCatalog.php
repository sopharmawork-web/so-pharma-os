<?php
namespace App\Services;
use App\Domain\Workflows\WorkflowTemplates;
use Illuminate\Support\Facades\DB;
final class WorkflowCatalog {
 public function latest(string $type):?object{return DB::table('workflow_versions')->where('workflow_type',$type)->orderByDesc('version')->first();}
 public function steps(string $type,?int $versionId=null):array{
 if(!$versionId)return WorkflowTemplates::TEMPLATES[$type]??[];
 $v=DB::table('workflow_versions')->where('workflow_type',$type)->find($versionId);
 if(!$v)throw new \RuntimeException('Workflow version missing');
 return json_decode($v->steps,true,512,JSON_THROW_ON_ERROR);
 }
}
