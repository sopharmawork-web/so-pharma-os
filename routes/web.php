<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
Route::get('/',fn()=>redirect()->route('login'));
Route::get('/login',fn()=>view('login'))->middleware('guest')->name('login');
Route::post('/login',function(Request $request){
 $credentials=$request->validate(['email'=>'required|email','password'=>'required|string']);
 if(!Auth::attempt($credentials+['active'=>true])) return back()->withErrors(['email'=>'بيانات الدخول غير صحيحة'])->onlyInput('email');
 $request->session()->regenerate();
 return redirect()->route('dashboard');
})->middleware(['guest','throttle:5,1']);
Route::get('/dashboard',function(Request $request){
 abort_unless($request->user()->active,403);
 return view('dashboard');
})->middleware('auth')->name('dashboard');
Route::post('/logout',function(Request $request){
 Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();
 return redirect()->route('login');
})->middleware('auth')->name('logout');

require __DIR__.'/directory.php';

require __DIR__.'/tasks.php';
