<?php
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IdtypeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;
use App\Models\Rate;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

Route::get('permission', [PermissionController::class,'index'])->name('permission.index');
Route::post('permission/store', [PermissionController::class,'store'])->name('permission.store');
Route::post('permission/edit/{id}', [PermissionController::class,'store'])->name('permission.edit');
Route::get('permission/delete/{id}', [PermissionController::class,'delete'])->name('permission.destroy');

Route::get('roles', [RoleController::class,'index'])->name('roles.index');
Route::post('roles/create', [RoleController::class,'create'])->name('roles.create');
Route::post('roles/store', [RoleController::class,'store'])->name('roles.store');
Route::get('roles/edit/{id}', [RoleController::class,'edit'])->name('roles.edit');
Route::post('roles/update/{id}', [RoleController::class,'update'])->name('roles.update');
Route::post('roles/delete/{id}', [RoleController::class,'destroy'])->name('roles.destroy');

/*user*/
Route::get('user/add', [AdminController::class, 'useradd'])->name('useradd');
Route::post('user/add', [AdminController::class, 'userstore'])->name('userstore');
Route::post('user/update', [AdminController::class, 'userupdate'])->name('userupdate');
//rate 



// routes/web.php

Route::get('/', function () {
    return redirect()->route('index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


// sessions
Route::view('sessions/signIn', 'sessions.signIn')->name('signIn');
Route::view('sessions/signUp', 'sessions.signUp')->name('signUp');
Route::view('sessions/forgot', 'sessions.forgot')->name('forgot');





Route::get('index', [HomeController::class, 'index'])->name('index');
Route::get('Vendor_register', [HomeController::class, 'Vendor_register'])->name('Vendor_register');
Route::get('loginform', [HomeController::class, 'loginform'])->name('loginform');
Route::post('Vendor_login', [HomeController::class, 'Vendor_login'])->name('Vendor_login');


     require __DIR__.'/admin.php';
