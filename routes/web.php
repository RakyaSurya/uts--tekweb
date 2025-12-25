<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProductController;
use GuzzleHttp\Middleware;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

use function Pest\Laravel\get;

Route::get('/', function () {
    return view('auth.login');
})->middleware('guest');

Route::post('/login',[LoginController::class,'handlelogin'])->name('login')->middleware('guest');


Route::middleware('auth')->group(function(){
    Route::post('logout',[LoginController::class,'logout'])->name('logout');
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

    Route::prefix('master-data')->as('master-data.')->group(function() {
        Route::prefix('kategori')->as('kategori.')->controller(KategoriController::class)->group(function(){
            Route::get('/','index')->name('index');
            Route::post('/','store')->name('store');
            Route::delete('/{id}/destroy', 'destroy')->name('destroy');
        });
        Route::prefix('product')->as('product.')->controller(ProductController::class)->group(function(){
            Route::get('/','index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::delete('/{id}/destroy','destroy')->name('destroy');
        });
    });
});