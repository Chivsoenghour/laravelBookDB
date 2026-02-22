<?php

use App\Http\Controllers\ProductControler;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//rout for show data
Route::get('/',[ProductControler::class,'index'])->name('product.index');
//rout for create data
Route::get('/product',[ProductControler::class,'create'])->name('product.create');
//rout for store data
Route::post('/product',[ProductControler::class,'store'])->name('product.store');
//rout for view data
Route::get('/product/{product}',[ProductControler::class,'show'])->name('product.view');
//rout for edit data
Route::get('/product/{product}/edit',[ProductControler::class,'edit'])->name('product.edit');
//rout for update data
Route::put('/product/{product}',[ProductControler::class,'update'])->name('product.update');
//rout for delete data
Route::delete('/product/{product}',[ProductControler::class,'destroy'])->name('product.destroy');
