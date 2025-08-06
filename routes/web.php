<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/testTemplate', function () {

return view('panel.layout.app');

});

//task routları start
Route::get('/panel/tasks/create', [TaskController::class,'createPage'])->name('panel.CreateTaskPage');
Route::post('/panel/tasks/add', [TaskController::class,'addtask'])->name('panel.addtask');
Route::get('/panel/tasks/index', [TaskController::class,'indexPage'])->name('panel.indexTask');
//task routları end


//kategori route start
Route::get('/panel/categories/index', [\App\Http\Controllers\CategoryController::class,'index'])->name('panel.categoryindex');
Route::get('/panel/categories/createPage', [\App\Http\Controllers\CategoryController::class,'createPage'])->name('panel.categorycreatePage');
Route::post('/panel/categories/addCategory', [\App\Http\Controllers\CategoryController::class,'postCategory'])->name('panel.categoryAdd');
Route::get('/panel/categories/update/{id}', [\App\Http\Controllers\CategoryController::class,'update'])->name('panel.categoryUpdatePage');
Route::post('/panel/category/updatePost', [\App\Http\Controllers\CategoryController::class,'updateCategory'])->name('panel.updateCategory');
Route::get('/panel/category/deleteCategory/{id}', [\App\Http\Controllers\CategoryController::class, 'categoryDelete'])->name('panel.categoryDelete');




//end

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
