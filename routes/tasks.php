<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
Route::middleware('auth')->group(function(){
 Route::get('/tasks',[TaskController::class,'index'])->name('tasks.index');
 Route::post('/tasks',[TaskController::class,'store'])->name('tasks.store');
 Route::post('/tasks/{task}/transition',[TaskController::class,'transition'])->whereNumber('task')->name('tasks.transition');
});

Route::middleware('auth')->group(function(){Route::get('/tasks/{task}',[\App\Http\Controllers\TaskActivityController::class,'show'])->whereNumber('task');Route::post('/tasks/{task}/comment',[\App\Http\Controllers\TaskActivityController::class,'comment'])->whereNumber('task');Route::post('/tasks/{task}/revise',[\App\Http\Controllers\TaskActivityController::class,'revise'])->whereNumber('task');});
