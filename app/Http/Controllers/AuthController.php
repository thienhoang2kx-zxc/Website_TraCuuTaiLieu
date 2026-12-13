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


    // Hiển thị trang đăng ký
    public function showRegister()
    {
        return view('auth.register');
    }

    // Tạo tài khoản mới. Tài khoản nhân viên cần quản trị viên duyệt.
    public function register(Request $request)
    {
        $duLieu = $request->validate([
            'HoTen' => 'required|string|max:150',
            'Email' => 'required|email|max:254|unique:taikhoan,Email',
            'TenDangNhap' => 'required|string|min:4|max:100|alpha_dash|unique:taikhoan,TenDangNhap',
            'LoaiDangKy' => 'required|in:SINH_VIEN,GIANG_VIEN,NHAN_VIEN',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $laNhanVien = $duLieu['LoaiDangKy'] === 'NHAN_VIEN';

        $maTK = \Illuminate\Support\Facades\DB::transaction(function () use ($duLieu, $laNhanVien) {
            $maLoai = \Illuminate\Support\Facades\DB::table('loainguoidung')
                ->where('TenLoaiND', $duLieu['LoaiDangKy'])->value('MaLoaiND');
            $maDV = \Illuminate\Support\Facades\DB::table('donvi')->where('LaDonViGoc', 1)->value('MaDV');

            if (!$maLoai || !$maDV) {
                throw new \RuntimeException('Database chưa có dữ liệu loại người dùng hoặc đơn vị.');
            }

            $maND = \Illuminate\Support\Facades\DB::table('nguoidung')->insertGetId([
                'MaLoaiND' => $maLoai,
                'HoTen' => $duLieu['HoTen'],
                'TrangThai' => $laNhanVien ? 'NGUNG_HOAT_DONG' : 'HOAT_DONG',
            ]);

            $maTK = \Illuminate\Support\Facades\DB::table('taikhoan')->insertGetId([
                'MaND' => $maND,
                'TenDangNhap' => $duLieu['TenDangNhap'],
                'MatKhauHash' => Hash::make($duLieu['password']),
                'Email' => $duLieu['Email'],
                'TrangThai' => $laNhanVien ? 'BI_KHOA' : 'HOAT_DONG',
            ]);

            if (!$laNhanVien) {
                \Illuminate\Support\Facades\DB::table('thanhviendonvi')->insert([
                    'MaND' => $maND, 'MaDV' => $maDV,
                    'NgayThamGia' => now()->toDateString(), 'TrangThai' => 'HOAT_DONG',
                ]);
                $maVaiTro = \Illuminate\Support\Facades\DB::table('vaitro')->where('TenVaiTro', 'NGUOI_DUNG')->value('MaVT');
                \Illuminate\Support\Facades\DB::table('gan_vai_tro')->insert([
                    'MaTK' => $maTK, 'MaVT' => $maVaiTro, 'MaDV' => $maDV, 'NgayGan' => now(),
                ]);
            }
            return $maTK;
        });

        if ($laNhanVien) {
            return redirect()->route('login')->with('success', 'Đã gửi yêu cầu đăng ký nhân viên. Tài khoản sẽ được mở sau khi quản trị viên xác nhận.');
        }

        return redirect()->route('login')->with('success', 'Đăng ký thành công. Bạn có thể đăng nhập ngay.');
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
