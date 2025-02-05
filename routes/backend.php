<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\BlogController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\BlogCategoryController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::controller(BlogCategoryController::class)->group(function () {
    Route::get('/blog-category', 'index')->name('admin.blog.categories.index');
    Route::post('/blog-category/store', 'store')->name('admin.blog.categories.store');
    Route::get('/blog-category/edit/{id}', 'edit')->name('admin.blog.categories.edit');
    Route::post('/blog-category/update', 'update')->name('admin.blog.categories.update');
    Route::delete('/blog-category/destroy/{id}', 'destroy')->name('admin.blog.categories.destroy');
    Route::post('/blog-category/status/{id}', 'status')->name('admin.blog.categories.status');
});

Route::controller(BlogController::class)->group(function () {
    Route::get('/blog', 'index')->name('admin.blogs.index');
    Route::get('/blog/create','create')->name('admin.blogs.create');
    Route::post('/blog/store','store')->name('admin.blogs.store');
    Route::get('/blog/edit/{id}','edit')->name('admin.blogs.edit');
    Route::post('/blog/update/{id}','update')->name('admin.blogs.update');
    Route::delete('/blog/delete/{id}','delete')->name('admin.blogs.delete');
    Route::post('/blog/status','status')->name('admin.blogs.status');
});