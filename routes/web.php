<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\MilanController;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;

Route::get('/data',[MilanController::class, 'index'])->name('data');
Route::get('/add',[MilanController::class, 'form'])->name('add');
Route::post('/insert',[MilanController::class, 'insert'])->name('insert');
Route::get('/edit{id}',[MilanController::class, 'edit'])->name('edit');
Route::get('/delete{id}',[MilanController::class, 'delete'])->name('delete');
Route::post('/update',[MilanController::class, 'update'])->name('submit');
Route::get('/',[LoginController::class,'login'])->name('login');
Route::post('/Checklogin',[LoginController::class,'check'])->name('check');
Route::get('/logout',[LoginController::class,'logout'])->name('logout');

