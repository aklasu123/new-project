<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;


Route::get('/',[HomeController::class,'homepage'])->name('homepage');


route::get('/home',[AdminController::class,'index'])->name('home');

Route::get('/post_page',[HomeController::class,'post_page']);

Route::post('/add_post',[AdminController::class,'add_post']);

Route::get('/show_post',[AdminController::class,'show_post']);

Route::get('/del_post/{id}',[AdminController::class,'del_post']);

Route::get('/edit_page/{id}',[AdminController::class,'edit_page']);

Route::post('/update_post/{id}',[AdminController::class,'update_post']);

Route::get('/post_details/{id}',[HomeController::class,'post_details']);

Route::get('/create_post',[HomeController::class,'create_post'])->middleware('auth');

Route::post('/user_post',[AdminController::class,'user_post'])->middleware('auth');

Route::get('/my_post',[HomeController::class,'my_post'])->middleware('auth');

Route::get('/delete/{id}',[AdminController::class,'delete'])->middleware('auth');

Route::get('/update_page/{id}',[AdminController::class,'update_page'])->middleware('auth');

Route::post('/update_post_data/{id}',[AdminController::class,'update_post_data'])->middleware('auth');

Route::get('/results',[HomeController::class,'results']);