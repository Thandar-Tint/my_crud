<?php

use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::get('/hi', function () {
    return view('hello');
});


use App\Http\Controllers\HelloController; //namespace import
Route::get('/control', [HelloController::class, 'index']); //HelloController class ကို reference လုပ်, index() method ကို ခေါ်
//================================





use App\Http\Controllers\ProductController;
//Product List + Search
//Route::get('/list', [ProductController::class, 'list'])->name('product.list');
Route::get('/list', [ProductController::class, 'list'])->name('product.list');


//Create Form
Route::get('/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/product', [ProductController::class, 'store'])->name('product.store');

//Delete
Route::get('/deleteProduct', [ProductController::class, 'index'])->name('product.index');
Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('product.destroy');

// Edit Form
Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
Route::put('/product/{product}', [ProductController::class, 'update'])->name('product.update');


