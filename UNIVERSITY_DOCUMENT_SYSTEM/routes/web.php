<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DanhMucController;
use App\Http\Controllers\HoSoTaiLieuController;
use App\Http\Controllers\KiemDuyetController;

Route::get('/', function () {
    return view('welcome');
});



// Trang đăng nhập
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
    
    Route::get('/kiem-tra-quyen-xem', function () 
    {return 'Bạn có quyền XEM!';})->middleware('permission:XEM');

    Route::post('/kiem-duyet/gui', [KiemDuyetController::class,'guiDuyet'])
        ->name('kiemduyet.gui');
});

// Trang cần đăng nhập
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

Route::middleware('auth')->group(function () {

    Route::get('/danh-muc', [DanhMucController::class, 'index'])
        ->middleware('permission:CHINH_SUA')
        ->name('danhmuc.index');

    Route::post('/danh-muc', [DanhMucController::class, 'store'])
        ->middleware('permission:CHINH_SUA')
        ->name('danhmuc.store');

    Route::put('/danh-muc/{id}', [DanhMucController::class, 'update'])
        ->middleware('permission:CHINH_SUA')
        ->name('danhmuc.update');
});

Route::middleware('permission:CHINH_SUA')->group(function () {
    Route::get('/ho-so', [HoSoTaiLieuController::class, 'index'])
        ->name('hoso.index');

    Route::get('/ho-so/tao', [HoSoTaiLieuController::class, 'create'])
        ->name('hoso.create');

    Route::post('/ho-so', [HoSoTaiLieuController::class, 'store'])
        ->name('hoso.store');
});