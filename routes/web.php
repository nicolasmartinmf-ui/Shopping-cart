<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('Contact', 'contact')->name('contact');
Route::view('Blog', view: 'blog' )->name('blog');
Route::view('About', 'about')->name('about');
