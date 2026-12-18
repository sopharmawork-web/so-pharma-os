<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use RuntimeException;
final class WorkDriveConnection {
 public function accessToken():string {
 if(!config('workdrive.enabled'))throw new RuntimeException('WorkDrive integration disabled');
 foreach(['client_id','client_secret','refresh_token'] as $key)if(!config('workdrive.'.$key))throw new RuntimeException('WorkDrive credentials missing');
 $response=Http::asForm()->timeout(15)->post(rtrim(config('workdrive.accounts_url'),'/').'/oauth/v2/token',[
 'grant_type'=>'refresh_token','client_id'=>config('workdrive.client_id'),'client_secret'=>config('workdrive.client_secret'),'refresh_token'=>config('workdrive.refresh_token')]);
 $token=$response->json('access_token');
 if(!$response->successful()||!is_string($token)||$token==='')throw new RuntimeException('WorkDrive authorization failed');
 return $token;
 }
}
