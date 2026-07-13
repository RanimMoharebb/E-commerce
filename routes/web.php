<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('welcome');
});




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';






//themefront
Route::get('/theme/front',[HomeController::class,'ShowMainPage'])->name('theme.front');


Route::midddleware(['auth',AdminMiddleware::class])->group(function () {
    Route::get('/dashboard/main',[DashboardController::class,'index'])->name('index');
    Route::get('/create/category',[CategoryController::class,'create'])->name('create.category');
    #creat-> method name
    Route::post('/create/category',[CategoryController::class,'store'])->name('add.category');
    Route::get('/categories',[CategoryController::class,'index'])->name('index.category');
    Route::delete('/categories/{id}',[CategoryController::class,'destroy'])->name('destroy.category');

    Route::get('/categories/{id}/edit',[CategoryController::class,'edit'])->name('edit.category');

    Route::put('/categories/{id}',[CategoryController::class,'update'])->name('update.category');
    ////PRODUCT ROUTES
    //showw create form
    Route::get('/create/product',[ProductController::class,'create'])->name('create.product');
    Route::post('/create/product',[ProductController::class,'store'])->name('store.product');
    //index all products
    Route::get('/products',[ProductController::class,'index'])->name('index.product');
    //delete product
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('destroy.product');
    //edit product
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('edit.product');
    //update product
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('update.product');
});
