<?php

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

 

Route::get('admin', [AdminController::class, 'index']);
Route::post('admin/auths', [AdminController::class, 'auths'])->name('admin.auths');


// });
/*profile*/
Route::get('profile', [AdminController::class, 'profile'])->name('profile');
/*Dashboard*/
Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');


Route::post('getBlock', [AdminController::class, 'getBlock'])->name('getBlock');
Route::post('getallotmentBlock', [AdminController::class, 'getallotmentBlock'])->name('getallotmentBlock');
Route::post('getPanchayat', [AdminController::class, 'getPanchayat'])->name('getPanchayat');
Route::post('getallotmentPanchayat', [AdminController::class, 'getallotmentPanchayat'])->name('getallotmentPanchayat');
Route::post('getVillage', [AdminController::class, 'getVillage'])->name('getVillage');
Route::post('getCategories', [AdminController::class, 'getCategories'])->name('getCategories');
Route::post('getSub_Category', [AdminController::class, 'getSub_Category'])->name('getSub_Category');
Route::post('getproduct', [AdminController::class, 'getproduct'])->name('getproduct');
Route::post('getCategories_sale', [AdminController::class, 'getCategories_sale'])->name('getCategories_sale');
Route::post('getAll_State', [AdminController::class, 'getAll_State'])->name('getAll_State');
Route::post('getAll_District', [AdminController::class, 'getAll_District'])->name('getAll_District');



/*users*/
Route::get('users', [AdminController::class, 'users'])->name('users');
Route::get('add/users', [AdminController::class, 'add_users'])->name('add_users');
Route::post('add/users', [AdminController::class, 'add_users_post'])->name('add_users_post');
Route::get('edit/users/{id}', [AdminController::class, 'edit_users'])->name('edit_users');
Route::post('edit/users', [AdminController::class, 'edit_users_post'])->name('edit_users_post');
Route::get('delete/users/{id}', [AdminController::class, 'delete_users'])->name('delete_users');
Route::get('view/users/{id}', [AdminController::class, 'view_users'])->name('view_users');



Route::get('Crud', [AdminController::class, 'Crud'])->name('Crud');

Route::post('/generate-crud', [AdminController::class, 'generateCrud'])->name('generate.crud');






Route::middleware(['auth'])->group(function () {
    Route::resource('tendercheckouts', App\Http\Controllers\TendercheckoutController::class);

    Route::resource('vendors', App\Http\Controllers\VendorController::class);

    Route::resource('sliders', App\Http\Controllers\SliderController::class);

    Route::resource('departmentes', App\Http\Controllers\DepartmentController::class);

    Route::resource('tenderes', App\Http\Controllers\TenderController::class);

 
    Route::resource('basicsitesettinges', App\Http\Controllers\BasicsitesettingController::class);

    Route::resource('applicationes', App\Http\Controllers\ApplicationController::class);

  

});
