<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Access\AuthorizationException;
use DomainException;
final class KpiApprovalService {
 public function approve(User $actor,int $measurementId):void {
 DB::transaction(function()use($actor,$measurementId){
 $actor=User::query()->findOrFail($actor->id);
 $m=DB::table('kpi_measurements')->where('id',$measurementId)->lockForUpdate()->first();
 if(!$m)throw new DomainException('Measurement not found');
 if(!$actor->active||$actor->role!=='ceo'||$actor->id===$m->recorded_by)throw new AuthorizationException();
 if($m->approved_at!==null)throw new DomainException('Already approved');
 DB::table('kpi_measurements')->where('id',$measurementId)->update(['approved_by'=>$actor->id,'approved_at'=>now(),'updated_at'=>now()]);
 });
 }
}
