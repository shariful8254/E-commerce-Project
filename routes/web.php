<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/dashboard', [HomeController::class, 'login_home'])->middleware(['auth', 'verified'])->name('dashboard');





Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('admin/dashboard', [HomeController::class, 'index'])->name('admin.dashboard')->middleware('auth', 'admin');


Route::get('view_category', [AdminController::class, 'viewCategory'])->name('view_category')->middleware('auth', 'admin');


Route::post('add_category', [AdminController::class, 'addCategory'])->name('add_category')->middleware('auth', 'admin');


Route::get('delete_category/{id}', [AdminController::class, 'deleteCategory'])->name('delete_category')->middleware('auth', 'admin');

Route::get('edit_category/{id}', [AdminController::class, 'editCategory'])->name('edit_category')->middleware('auth', 'admin');
Route::post('update_category/{id}', [AdminController::class, 'updateCategory'])->name('update_category')->middleware('auth', 'admin');

Route::get('add_product', [AdminController::class, 'addProduct'])->name('add_product')->middleware('auth', 'admin');
Route::post('upload_product', [AdminController::class, 'uploadProduct'])->name('upload_product')->middleware('auth', 'admin');


Route::get('view_product', [AdminController::class, 'viewProduct'])->name('view_product')->middleware('auth', 'admin');
Route::get('delete_product/{id}', [AdminController::class, 'deleteProduct'])->name('delete_product')->middleware('auth', 'admin');


Route::get('edit_product/{id}', [AdminController::class, 'editProduct'])->name('edit_product')->middleware('auth', 'admin');
Route::post('update_product/{id}', [AdminController::class, 'updateProduct'])->name('update_product')->middleware('auth', 'admin');

Route::get('search_product', [AdminController::class, 'searchProduct'])->name('search_product')->middleware('auth', 'admin');


Route::get('details_product/{id}', [HomeController::class, 'detailsProduct'])->name('details_product');
Route::get('shop', [HomeController::class, 'shop'])->name('shop');
Route::get('why', [HomeController::class, 'why'])->name('why');

Route::get('add_cart/{id}', [HomeController::class, 'addCart'])->name('add_cart')->middleware(['auth', 'verified']);
Route::get('my_cart', [HomeController::class, 'myCart'])->name('my_cart')->middleware(['auth', 'verified']);
Route::get('delete_cart/{id}', [HomeController::class, 'deleteCart'])->name('delete_cart');
Route::post('comfirm_order', [HomeController::class, 'comfirmOrder'])->name('comfirm_order')->middleware(['auth', 'verified']);
Route::get('my_order', [HomeController::class, 'myOrder'])->name('my_order')->middleware(['auth', 'verified']);

Route::get('view_order', [AdminController::class, 'viewOrder'])->name('view_order')->middleware('auth', 'admin');


Route::get('on_the_way/{id}', [AdminController::class, 'onTheWay'])->name('on_the_way')->middleware('auth', 'admin');
Route::get('delivered/{id}', [AdminController::class, 'Delivered'])->name('delivered')->middleware('auth', 'admin');
Route::get('print_pdf/{id}', [AdminController::class, 'printPdf'])->name('print_pdf')->middleware('auth', 'admin');


