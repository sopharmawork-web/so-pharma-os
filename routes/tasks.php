<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
Route::middleware('auth')->group(function(){
 Route::get('/tasks',[TaskController::class,'index'])->name('tasks.index');
 Route::post('/tasks',[TaskController::class,'store'])->name('tasks.store');
 Route::post('/tasks/{task}/transition',[TaskController::class,'transition'])->whereNumber('task')->name('tasks.transition');
});
