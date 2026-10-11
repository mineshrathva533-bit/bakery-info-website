<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;


Route::get('/',[MainController::class,'index']);
Route::get('/about',[MainController::class,'about']);
Route::get('/contact',[MainController::class,'contact']);
Route::post('/addcontact',[MainController::class,'addcontact']);
Route::get('/category/{id}',[MainController::class,'Categoryproducts']);
Route::get('/productlist',[MainController::class,'productlist']);
Route::get('/productdetails/{id}',[MainController::class,'productdetails']);

Route::get('/login',[MainController::class,'mainlogin']);
Route::post('/login',[MainController::class,'login'])->name('login');
Route::get('/logout',[MainController::class,'logout'])->name('logout');

Route::middleware(['checkLogin'])->group(function () {
    
    Route::get('/admin',[MainController::class,'deshboard']);
    // Route::get('/category',[MainController::class,'category']);
    Route::get('/Categorylist',[MainController::class,'categorylist']);
    Route::post('/addcategory',[MainController::class,'addcategory']);
    Route::get('/editcategory/{id}',[MainController::class,'editcategory']);
    Route::post('/updatecategory',[MainController::class,'updatecategory']);
    Route::get('/deletecategory/{id}',[MainController::class,'deletecategory']);


    Route::get('/productslist',[MainController::class,'productslist']);
    Route::post('/addproducts',[MainController::class,'addproducts']);
    Route::get('/editproduct/{id}',[MainController::class,'editproduct']);
    Route::post('/updateproduct',[MainController::class,'updateproduct']);
    Route::get('/deleteproduct/{id}',[MainController::class,'deleteproduct']);


    Route::get('/topbannerlist',[MainController::class,'Bannerlist']);
    Route::post('/addbanner',[MainController::class,'addbanner']);
    Route::get('/deletebanner/{id}',[MainController::class,'deletebanner']);
    Route::get('/editbanner/{id}',[MainController::class,'editbanner']);
    Route::post('/updatebanner',[MainController::class,'updatebanner']);
    Route::post('/updatebanner/{id}',[MainController::class,'updatebanner']);
        
    // Company Settings & Profile Routes
    Route::get('/settings',[MainController::class,'settings'])->name('admin.settings');
    Route::post('/updatesettings',[MainController::class,'updatesettings'])->name('admin.updatesettings');
    Route::post('/updateprofile',[MainController::class,'updateprofile'])->name('admin.updateprofile');

});
