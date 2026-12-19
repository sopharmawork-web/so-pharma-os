<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DirectoryController;
Route::middleware('auth')->prefix('directory')->group(function(){
 Route::get('/',[DirectoryController::class,'index'])->name('directory.index');
 Route::post('/departments',[DirectoryController::class,'department'])->name('directory.department');
 Route::post('/employees',[DirectoryController::class,'employee'])->name('directory.employee');
 Route::post('/employees/{id}',[DirectoryController::class,'updateEmployee'])->whereNumber('id');
 Route::post('/clients',[DirectoryController::class,'client'])->name('directory.client');
});
