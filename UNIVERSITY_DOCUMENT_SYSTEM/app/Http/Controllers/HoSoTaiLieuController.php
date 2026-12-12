<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\HoSoTaiLieu;
use App\Models\PhienBanTaiLieu;
use App\Models\TepTaiLieu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HoSoTaiLieuController extends Controller
{
    // Hiển thị danh sách hồ sơ
    public function index()
    {
        $hoSos = HoSoTaiLieu::with([
            'danhMuc',
            'phienBans'
        ])
        ->orderByDesc('MaHS')
        ->get();

        return view('hoso.index', compact('hoSos'));
    }

    // Hiển thị form tạo hồ sơ
    public function create()
    {
        $danhMucs = DanhMuc::where('TrangThai', 'HOAT_DONG')
            ->orderBy('TenDM')
            ->get();

        // Chỉ lấy những đơn vị mà tài khoản đang được gán vai trò
        $donVis = DB::table('gan_vai_tro')
            ->join('donvi', 'gan_vai_tro.MaDV', '=', 'donvi.MaDV')
            ->where('gan_vai_tro.MaTK', Auth::id())
            ->where('donvi.TrangThai', 'HOAT_DONG')
            ->where('gan_vai_tro.NgayGan', '<=', now())
            ->where(function ($query) {
                $query->whereNull('gan_vai_tro.NgayHetHan')
                    ->orWhere('gan_vai_tro.NgayHetHan', '>', now());
            })
            ->select('donvi.MaDV', 'donvi.TenDV')
            ->distinct()
            ->get();

        return view('hoso.create', compact('danhMucs', 'donVis'));
    }

    // Lưu hồ sơ, phiên bản đầu tiên và tệp
    public function store(Request $request)
    {
        $maND = Auth::user()->MaND;

        $maNV = DB::table('nhanvien')
            ->where('MaND', $maND)
            ->where('TrangThai', 'HOAT_DONG')
            ->value('MaNV');

        if (!$maNV) {
            abort(403, 'Tài khoản chưa có hồ sơ nhân viên hoạt động.');
        }

        $request->validate([
            'MaDM' => [
                'required',
                Rule::exists('danhmuc', 'MaDM')
                    ->where('TrangThai', 'HOAT_DONG'),
            ],
            'MaDV' => [
                'required',
                Rule::exists('donvi', 'MaDV')
                    ->where('TrangThai', 'HOAT_DONG'),
            ],
            'TenTaiLieu' => 'required|string|max:255',
            'LoaiTaiLieu' => 'required|string|max:100',
            'MoTa' => 'nullable|string',
            'NgayBatDauHieuLuc' => 'required|date',
            'NgayHetHieuLuc' => 'nullable|date|after_or_equal:NgayBatDauHieuLuc',
            'MucTruyCap' => 'required|in:CONG_KHAI,NOI_BO,HAN_CHE,BAO_MAT',
            'TepTaiLieu' => 'required|file|mimes:pdf,docx|max:20480',
        ]);

        // Kiểm tra người dùng thực sự được gán vào đơn vị đã chọn
        $duocQuanLyDonVi = DB::table('gan_vai_tro')
            ->where('MaTK', Auth::id())
            ->where('MaDV', $request->MaDV)
            ->where('NgayGan', '<=', now())
            ->where(function ($query) {
                $query->whereNull('NgayHetHan')
                    ->orWhere('NgayHetHan', '>', now());
            })
            ->exists();

        if (!$duocQuanLyDonVi) {
            abort(403, 'Bạn không được phép tạo hồ sơ tại đơn vị này.');
        }

        $file = $request->file('TepTaiLieu');
        $duongDan = null;

        try {
            // Lưu tệp trong vùng riêng tư
            $duongDan = $file->store('documents', 'local');

            DB::transaction(function () use (
                $request,
                $maNV,
                $file,
                $duongDan
            ) {
                // 1. Tạo hồ sơ
                $hoSo = HoSoTaiLieu::create([
                    'MaDM' => $request->MaDM,
                    'MaDV' => $request->MaDV,
                    'MaNVTao' => $maNV,
                    'TenTaiLieu' => $request->TenTaiLieu,
                    'LoaiTaiLieu' => $request->LoaiTaiLieu,
                    'MoTa' => $request->MoTa,
                    'NgayBatDauHieuLuc' => $request->NgayBatDauHieuLuc,
                    'NgayHetHieuLuc' => $request->NgayHetHieuLuc,
                    'TrangThai' => 'NHAP',
                    'MucTruyCap' => $request->MucTruyCap,
                ]);

                // 2. Tạo phiên bản đầu tiên
                $phienBan = PhienBanTaiLieu::create([
                    'MaHS' => $hoSo->MaHS,
                    'MaNVTaiLen' => $maNV,
                    'SoPhienBan' => 1,
                    'MoTaThayDoi' => 'Tạo phiên bản đầu tiên',
                    'TrangThai' => 'NHAP',
                    'TrangThaiLapChiMuc' => 'CHUA_XU_LY',
                ]);

                // 3. Lưu thông tin tệp
                TepTaiLieu::create([
                    'MaPB' => $phienBan->MaPB,
                    'TenTep' => $file->getClientOriginalName(),
                    'DinhDang' => strtoupper(
                        $file->getClientOriginalExtension()
                    ),
                    'DungLuongByte' => $file->getSize(),
                    'DuongDanLuuTru' => $duongDan,
                ]);
            });

            return redirect()
                ->route('hoso.index')
                ->with('success', 'Tạo hồ sơ và tải tệp thành công!');
        } catch (\Throwable $e) {
            // Nếu lưu database thất bại thì xóa tệp đã tải lên
            if ($duongDan) {
                Storage::disk('local')->delete($duongDan);
            }

            throw $e;
        }
    }
}
