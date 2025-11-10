<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarManagerController;
use App\Http\Middleware\isAuth;
use Illuminate\Support\Facades\Route;



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('isAuth')->group(function () {
    Route::get('/ilan/ekle', [CarManagerController::class, 'create'])->name('cars.create');
    Route::post('/ilan', [CarManagerController::class, 'store'])->name('cars.store');
    Route::get('/ilan/{id}/duzenle', [CarManagerController::class, 'edit'])->name('cars.edit');
    Route::put('/ilan/{id}', [CarManagerController::class, 'update'])->name('cars.update');
    Route::delete('/ilan/{id}', [CarManagerController::class, 'destroy'])->name('cars.destroy');
    Route::get('/ilanlarım', [CarManagerController::class, 'userİndex'])->name('cars.index');
});

Route::middleware('isAdmin')->group(function () {

    Route::get('ilan/onayla' , [AdminController::class , 'approvePage'])->name('admin.approvePage.Route');
    Route::patch('ilan/{id}/approve' , [AdminController::class , 'approve'])->name('admin.approve.Route');
    Route::patch('ilan/{id}/reject' , [AdminController::class , 'reject'])->name('admin.reject.Route');
});


Route::get('/ilan/listesi', [CarController::class, 'index'])->name('home');

Route::get('/ilan/{id}' , [CarController::class ,  'show'])->name('cars.show');

Route::get('/marka{brand}/modeller', [BrandController::class , 'getModels'])->name('brands.models');









Route::get('/denme' , function (){
   return view('Panel.layouts.app') ;
});
