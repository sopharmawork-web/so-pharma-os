<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
final class NotificationController {
 public function index(Request $r){abort_unless($r->user()->active,403);return view('notifications',['items'=>DB::table('employee_notifications')->where('user_id',$r->user()->id)->latest()->paginate(30)]);}
 public function read(Request $r,int $id){abort_unless($r->user()->active,403);DB::table('employee_notifications')->where('user_id',$r->user()->id)->where('id',$id)->whereNull('read_at')->update(['read_at'=>now()]);return back();}
}
