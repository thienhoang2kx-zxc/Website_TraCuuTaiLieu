<?php

namespace App\Http\Controllers;

use App\Models\TaiKhoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Hiển thị trang đăng nhập
    public function showLogin()
    {
        return view('auth.login');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        // Kiểm tra dữ liệu đầu vào
        $request->validate([
            'TenDangNhap' => 'required',
            'password' => 'required',
        ]);

        // Tìm tài khoản và lấy thông tin người dùng
        $taiKhoan = TaiKhoan::with('nguoiDung')
            ->where('TenDangNhap', $request->TenDangNhap)
            ->first();

        // Kiểm tra tài khoản, trạng thái và mật khẩu
        if (
            !$taiKhoan ||
            $taiKhoan->TrangThai !== 'HOAT_DONG' ||
            !$taiKhoan->nguoiDung ||
            $taiKhoan->nguoiDung->TrangThai !== 'HOAT_DONG' ||
            !Hash::check($request->password, $taiKhoan->MatKhauHash)
        ) {
            return back()
                ->withErrors([
                    'TenDangNhap' => 'Thông tin đăng nhập không hợp lệ hoặc tài khoản không hoạt động.',
                ])
                ->onlyInput('TenDangNhap');
        }

        // Đăng nhập và tạo lại session
        Auth::login($taiKhoan);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    // Đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
