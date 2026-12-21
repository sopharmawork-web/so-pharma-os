<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
Route::get('/',fn()=>redirect()->route(Auth::check()?'dashboard':'login'));
Route::get('/login',fn()=>view('login'))->middleware('guest')->name('login');
Route::post('/login',function(Request $request){
 $credentials=$request->validate(['email'=>'required|email','password'=>'required|string']);
 if(!Auth::attempt($credentials+['active'=>true])) return back()->withErrors(['email'=>'بيانات الدخول غير صحيحة'])->onlyInput('email');
 $request->session()->regenerate();
 $request->session()->put('auth_version',(int)Auth::user()->auth_version);
 return redirect()->route('dashboard');
})->middleware(['guest','throttle:5,1']);
Route::get('/dashboard', App\Http\Controllers\DashboardController::class)->middleware('auth')->name('dashboard');
Route::post('/logout',function(Request $request){
 Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();
 return redirect()->route('login');
})->middleware('auth')->name('logout');

require __DIR__.'/directory.php';

require __DIR__.'/tasks.php';
require __DIR__.'/export-order-documents.php';

Route::get('/performance', App\Http\Controllers\PerformanceController::class)->middleware('auth')->name('performance.index');

\Illuminate\Support\Facades\Route::middleware('auth')->group(function(){
 \Illuminate\Support\Facades\Route::get('/notifications',[\App\Http\Controllers\NotificationController::class,'index']);
 \Illuminate\Support\Facades\Route::post('/notifications/{id}/read',[\App\Http\Controllers\NotificationController::class,'read']);
 \Illuminate\Support\Facades\Route::get('/workflows',[\App\Http\Controllers\WorkflowController::class,'index']);
 \Illuminate\Support\Facades\Route::post('/workflows',[\App\Http\Controllers\WorkflowController::class,'store']);
});

Route::middleware('auth')->group(function(){Route::get('/projects',[App\Http\Controllers\ProjectController::class,'index']);Route::post('/projects',[App\Http\Controllers\ProjectController::class,'store']);});

Route::post('/projects/{project}/generate',[App\Http\Controllers\ProjectController::class,'generate'])->middleware('auth');

Route::middleware('auth')->group(function(){Route::get('/automation',[\App\Http\Controllers\AutomationController::class,'index']);Route::post('/automation',[\App\Http\Controllers\AutomationController::class,'store']);});

Route::middleware('auth')->group(function(){Route::get('/approvals',[\App\Http\Controllers\ApprovalController::class,'index']);Route::post('/approvals',[\App\Http\Controllers\ApprovalController::class,'store']);Route::post('/approvals/{id}',[\App\Http\Controllers\ApprovalController::class,'approve']);});

Route::middleware('auth')->group(function(){Route::get('/permissions',[\App\Http\Controllers\PermissionController::class,'index']);Route::post('/permissions',[\App\Http\Controllers\PermissionController::class,'store']);Route::post('/permissions/{id}/revoke',[\App\Http\Controllers\PermissionController::class,'revoke']);});

Route::middleware('auth')->group(function(){Route::get('/recurring',[\App\Http\Controllers\RecurringTaskController::class,'index']);Route::post('/recurring',[\App\Http\Controllers\RecurringTaskController::class,'store']);Route::post('/recurring/{id}/toggle',[\App\Http\Controllers\RecurringTaskController::class,'toggle']);});

Route::middleware('auth')->group(function(){Route::get('/kpi',[\App\Http\Controllers\KpiController::class,'index']);Route::post('/kpi/definition',[\App\Http\Controllers\KpiController::class,'definition']);Route::post('/kpi/target',[\App\Http\Controllers\KpiController::class,'target']);Route::post('/kpi/{id}/measure',[\App\Http\Controllers\KpiController::class,'measure']);Route::post('/kpi/measurement/{id}/approve',[\App\Http\Controllers\KpiController::class,'approve']);});

Route::middleware('auth')->group(function(){Route::get('/clients',[\App\Http\Controllers\ClientController::class,'index']);Route::get('/clients/{id}',[\App\Http\Controllers\ClientController::class,'show'])->whereNumber('id');Route::post('/clients/{id}/followup',[\App\Http\Controllers\ClientController::class,'followup'])->whereNumber('id');});

Route::middleware('auth')->group(function(){Route::get('/partners',[\App\Http\Controllers\PartnerController::class,'index']);Route::post('/partners',[\App\Http\Controllers\PartnerController::class,'store']);Route::get('/partners/{id}',[\App\Http\Controllers\PartnerController::class,'show'])->whereNumber('id');Route::post('/partners/{id}/link',[\App\Http\Controllers\PartnerController::class,'link'])->whereNumber('id');});

Route::middleware('auth')->group(function(){Route::get('/data-center',[\App\Http\Controllers\DataCenterController::class,'index']);Route::get('/data-center/{entity}/template',[\App\Http\Controllers\DataCenterController::class,'template']);Route::get('/data-center/{entity}/export',[\App\Http\Controllers\DataCenterController::class,'download']);Route::post('/data-center/preview',[\App\Http\Controllers\DataCenterController::class,'preview']);Route::post('/data-center/commit',[\App\Http\Controllers\DataCenterController::class,'commit']);});

Route::get('/data-center/{entity}/xlsx',[\App\Http\Controllers\DataCenterController::class,'xlsx'])->middleware('auth');

Route::get('/data-center/operational/{entity}',[\App\Http\Controllers\DataCenterController::class,'operationalExport'])->middleware('auth');

Route::post('/projects/{project}/close',[App\Http\Controllers\ProjectController::class,'close'])->middleware('auth')->whereNumber('project');

Route::middleware('auth')->group(function(){Route::get('/payroll',[\App\Http\Controllers\PayrollController::class,'index']);Route::post('/payroll',[\App\Http\Controllers\PayrollController::class,'store']);});

Route::post('/approvals/{id}/disburse',[\App\Http\Controllers\ApprovalController::class,'disburse'])->middleware('auth')->whereNumber('id');

Route::middleware('auth')->post('/partners/{id}/update',[\App\Http\Controllers\PartnerController::class,'update'])->whereNumber('id');

Route::middleware('auth')->group(function(){Route::post('/clients',[\App\Http\Controllers\ClientController::class,'store']);Route::post('/clients/{id}/update',[\App\Http\Controllers\ClientController::class,'update'])->whereNumber('id');});

Route::middleware('auth')->group(function(){
 Route::get('/catalog',[\App\Http\Controllers\CatalogController::class,'index']);
 Route::post('/catalog',[\App\Http\Controllers\CatalogController::class,'store']);
 Route::get('/catalog/{id}',[\App\Http\Controllers\CatalogController::class,'show'])->whereNumber('id');
 Route::post('/catalog/{id}/update',[\App\Http\Controllers\CatalogController::class,'update'])->whereNumber('id');
 Route::post('/catalog/{id}/prices',[\App\Http\Controllers\CatalogController::class,'price'])->whereNumber('id');
});

Route::post('/catalog/{id}/link',[\App\Http\Controllers\CatalogController::class,'link'])->middleware('auth')->whereNumber('id');

Route::middleware(['guest','throttle:5,1'])->group(function(){
 Route::get('/forgot-password',fn()=>view('password-recovery'))->name('password.request');
 Route::post('/forgot-password',[\App\Http\Controllers\PasswordRecoveryController::class,'send'])->name('password.email');
 Route::get('/reset-password/{token}',fn(string $token)=>view('password-recovery',['token'=>$token]))->name('password.reset');
 Route::post('/reset-password',[\App\Http\Controllers\PasswordRecoveryController::class,'reset'])->name('password.update');
});

Route::middleware('auth')->group(function(){
 Route::get('/change-password',fn()=>view('change-password'))->name('password.change');
 Route::post('/change-password',[App\Http\Controllers\ChangePasswordController::class,'update'])->middleware('throttle:5,1')->name('password.change.update');
});
