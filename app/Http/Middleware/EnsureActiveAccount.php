<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
final class EnsureActiveAccount {
 public function handle(Request $request,Closure $next){
 if($request->user()&&(!$request->user()->active || (int)$request->session()->get('auth_version',0)!==(int)$request->user()->auth_version)){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('login');}
 if($request->user() && $request->user()->must_change_password && !$request->routeIs('password.change','password.change.update','logout')) return redirect()->route('password.change');
 return $next($request);
 }
}
