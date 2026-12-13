<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class KiemTraQuyen
{
    public function handle(
        Request $request,
        Closure $next,
        string $loaiQuyen
    ): Response {

        // Chưa đăng nhập thì chuyển đến trang đăng nhập
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Quản trị viên hệ thống có đầy đủ quyền trên toàn hệ thống
        if (\App\Services\QuyenDonVi::laQuanTri()) {
            return $next($request);
        }

        // Lấy mã tài khoản đang đăng nhập
        $maTK = Auth::id();

        // Kiểm tra tài khoản có quyền được yêu cầu không
        $coQuyen = DB::table('gan_vai_tro')
            ->join(
                'vaitro_quyen',
                'gan_vai_tro.MaVT',
                '=',
                'vaitro_quyen.MaVT'
            )
            ->join(
                'quyentruycap',
                'vaitro_quyen.MaQuyen',
                '=',
                'quyentruycap.MaQuyen'
            )
            ->where('gan_vai_tro.MaTK', $maTK)
            ->where('quyentruycap.LoaiQuyen', $loaiQuyen)
            ->where('gan_vai_tro.NgayGan', '<=', now())
            ->where(function ($query) {
                $query->whereNull('gan_vai_tro.NgayHetHan')
                    ->orWhere('gan_vai_tro.NgayHetHan', '>', now());
            })
            ->exists();

        // Không có quyền thì từ chối truy cập
        if (!$coQuyen) {
            abort(403, 'Bạn không có quyền thực hiện chức năng này.');
        }

        // Có quyền thì cho phép tiếp tục
        return $next($request);
    }
}
