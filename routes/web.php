<?php

use Illuminate\Support\Facades\Route;
use App\Models\Admin\images;
use App\Models\titles;
use App\Models\product;
use App\Models\logo;
use App\Models\contant;
use App\Models\navbar;
use App\Models\category;
use App\Models\collectionType;
use  App\Http\Controllers\LoginController;
use  App\Http\Controllers\AdminController;
use  App\Http\Controllers\CategoryController;
use  App\Http\Controllers\collection_type;

Route::post('/login/check',[LoginController::class,'loginCheck'])->name('login.check');
Route::get('/auth/logout',[LoginController::class,'AuthLogout'])->name('Auth.Logout');
Route::get('/collections/{type}',[CategoryController::class,'collections'])->name('collections.category');
Route::get('/collection/{type}',[CategoryController::class,'collection'])->name('collection.category');
Route::get('/products/{type}',[CategoryController::class,'product'])->name('product');
Route::get('/products/add',[collection_type::class,'productAdd'])->name('product.add');
Route::DELETE('/product/delete/{id}',[collection_type::class,'productDelete'])->name('product.delete');
Route::get('/get-stock', [CategoryController::class, 'getStock']);

Route::post('/apply/coupon', [CategoryController::class, 'applyCoupon'])->name('apply.coupon');

Route::get('/checkout/{slug}/{quantity}/{variant?}', [CategoryController::class, 'checkoutcode']);
Route::post('/checkout', [CategoryController::class, 'checkout']);
Route::put('/checkout', [CategoryController::class, 'checkoutFormStore']);

// Admin Routes


Route::get('/', function () {

    $image=images::all();
    $delivery=contant::find(1);
    $contant1=contant::find(2);
    $contant2=contant::find(3);
    $contant3=contant::find(4);
    $contant4=contant::find(5);
    $title=titles::all();
    $navbar=navbar::all();
    $category=category::all();
    $logo=logo::find(1);
   

    $product=product::all();
    return view('home',compact('image','title','delivery','logo','category','contant1','navbar','contant2','contant3','contant4','product'));
});
        Route::middleware(['auth.admin'])->group(function () {
            Route::get('/dashboard',[AdminController::class,'index'])->name('admin.dashboard');
            Route::resource('/category',CategoryController::class);
            Route::post('/add/category',[CategoryController::class,'AddCategoryStore']);
            Route::resource('/product',collection_type::class);
            Route::PUT('/image/{id}',[AdminController::class,'destroy'])->name('image.delete');
            Route::get('/headings',[CategoryController::class,'headings'])->name('headings');
            Route::post('/contant/{id}',[CategoryController::class,'contantUpdate'])->name('contant.Update');
        });
Route::resource('/account/login',LoginController::class);


