<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

 Route::get('/',[AuthController::class,'ShowLoginForm'])->name('login');
 Route::post('/',[AuthController::class,'authenticate'])->name('storeLogin');
 Route::get('/Sign',[AuthController::class,'ShowRegisterForm'])->name('RegisterForm');
  Route::post('/Sign',[AuthController::class,'StoreUser'])->name('Storeuser');
  Route::post('/logout',[AuthController::class,'lougout'])->name('logout'); 
  Route::middleware(['auth'])->group(function(){
Route::get('/Dashboard',[AuthController::class,'index'])->name('dashboard');
 });