<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DanhMucController;
use App\Http\Controllers\HoSoTaiLieuController;
use App\Http\Controllers\KiemDuyetController;
use App\Http\Controllers\PhienBanController;

Route::get('/', function () {
    return redirect('/dashboard');
});



// Trang đăng nhập
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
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

Route::middleware('auth')->group(function () {

    // Ai sửa hoặc duyệt được thì xem được (controller lọc theo đơn vị)
    Route::get('/ho-so', [HoSoTaiLieuController::class, 'index'])
        ->name('hoso.index');

    Route::middleware('permission:CHINH_SUA')->group(function () {
        Route::get('/ho-so/tao', [HoSoTaiLieuController::class, 'create'])
            ->name('hoso.create');
        Route::post('/ho-so', [HoSoTaiLieuController::class, 'store'])
            ->name('hoso.store');
        Route::post('/ho-so/{id}/phien-ban', [PhienBanController::class, 'store'])
            ->name('phienban.store');
        Route::post('/kiem-duyet/gui', [KiemDuyetController::class, 'guiDuyet'])
            ->name('kiemduyet.gui');
    });

    Route::get('/ho-so/{id}', [HoSoTaiLieuController::class, 'show'])
        ->whereNumber('id')
        ->name('hoso.show');
    Route::get('/tep/{id}', [PhienBanController::class, 'taiTep'])
        ->name('tep.tai');

    Route::middleware('permission:KIEM_DUYET')->group(function () {
        Route::get('/kiem-duyet', [KiemDuyetController::class, 'index'])
            ->name('kiemduyet.index');
        Route::post('/kiem-duyet/{id}/xu-ly', [KiemDuyetController::class, 'xuLy'])
            ->name('kiemduyet.xuly');
        Route::post('/phien-ban/{id}/phat-hanh', [PhienBanController::class, 'phatHanh'])
            ->name('phienban.phathanh');
        Route::post('/phien-ban/{id}/thu-hoi', [PhienBanController::class, 'thuHoi'])
            ->name('phienban.thuhoi');
    });
});
