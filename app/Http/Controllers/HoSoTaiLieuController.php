<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\HoSoTaiLieu;
use App\Models\PhienBanTaiLieu;
use App\Models\TepTaiLieu;
use App\Services\NghiepVu;
use App\Services\QuyenDonVi;
use App\Services\TimKiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HoSoTaiLieuController extends Controller
{
    // Danh sách hồ sơ, có tìm kiếm và lọc
    public function index(Request $request)
    {
        $loc = $request->validate([
            'tu_khoa' => 'nullable|string|max:200',
            'MaDM' => 'nullable|integer',
            'MaDV' => 'nullable|integer',
            'TrangThai' => 'nullable|string',
            'MucTruyCap' => 'nullable|string',
            'LoaiTaiLieu' => 'nullable|string|max:100',
            'tu_ngay' => 'nullable|date',
            'den_ngay' => 'nullable|date',
        ]);
        $loc = array_filter($loc, fn ($giaTri) => $giaTri !== null && $giaTri !== '');

        $donViDuocXem = QuyenDonVi::donViCo('CHINH_SUA', 'KIEM_DUYET');
        abort_if(!$donViDuocXem, 403);
        $query = HoSoTaiLieu::with('danhMuc')->whereIn('MaDV', $donViDuocXem);

        if (isset($loc['tu_khoa'])) {
            $tuKhoa = '%' . addcslashes($loc['tu_khoa'], '%_\\') . '%';

            // Tìm cả trong nội dung của bản đang hiệu lực
            $maTheoTen = TimKiem::theoTen((clone $query)->get(['MaHS', 'TenTaiLieu']), $loc['tu_khoa']);

            $query->where(function ($q) use ($tuKhoa, $maTheoTen) {
                $q->whereIn('MaHS', $maTheoTen)
                    ->orWhere('MoTa', 'like', $tuKhoa)
                    ->orWhereExists(function ($con) use ($tuKhoa) {
                        $con->from('phienbantailieu as pb')
                            ->join('doannoidung as d', 'd.MaPB', '=', 'pb.MaPB')
                            ->whereColumn('pb.MaHS', 'hosotailieu.MaHS')
                            ->where('pb.TrangThai', 'CO_HIEU_LUC')
                            ->where('d.NoiDung', 'like', $tuKhoa);
                    });
            });
        }

        foreach (['MaDM', 'MaDV', 'TrangThai', 'MucTruyCap', 'LoaiTaiLieu'] as $cot) {
            if (isset($loc[$cot])) {
                $query->where($cot, $loc[$cot]);
            }
        }

        if (isset($loc['tu_ngay'])) {
            $query->whereDate('NgayTao', '>=', $loc['tu_ngay']);
        }
        if (isset($loc['den_ngay'])) {
            $query->whereDate('NgayTao', '<=', $loc['den_ngay']);
        }

        $hoSos = $query->orderByDesc('MaHS')->paginate(10)->withQueryString();

        // Lưu lịch sử tìm kiếm (chuyển trang thì không lưu lại)
        if ($loc && !$request->has('page')) {
            DB::table('lichsutimkiem')->insert([
                'MaTK' => Auth::id(),
                'TuKhoa' => $loc['tu_khoa'] ?? null,
                'BoLoc' => json_encode($loc, JSON_UNESCAPED_UNICODE),
                'SoKetQua' => $hoSos->total(),
                'ThoiDiem' => now(),
            ]);
        }

        $danhMucs = DanhMuc::orderBy('TenDM')->get();
        $donVis = DB::table('donvi')->whereIn('MaDV', $donViDuocXem)->orderBy('TenDV')->get();
        $loaiTaiLieus = HoSoTaiLieu::whereIn('MaDV', $donViDuocXem)->distinct()->pluck('LoaiTaiLieu');

        return view('hoso.index', compact('hoSos', 'danhMucs', 'donVis', 'loaiTaiLieus', 'loc'));
    }

    // Chi tiết hồ sơ: phiên bản, kết quả kiểm duyệt và lịch sử thao tác
    public function show($maHS)
    {
        $hoSo = HoSoTaiLieu::with(['danhMuc', 'phienBans.tepTaiLieus', 'phienBans.phieuKiemDuyets'])
            ->findOrFail($maHS);

        abort_unless(in_array($hoSo->MaDV, QuyenDonVi::donViCo('CHINH_SUA', 'KIEM_DUYET')), 403);

        $maNV = DB::table('nhanvien')
            ->where('MaND', Auth::user()->MaND)
            ->where('TrangThai', 'HOAT_DONG')
            ->value('MaNV');

        $laNguoiTao = $hoSo->MaNVTao == $maNV && QuyenDonVi::co('CHINH_SUA', $hoSo->MaDV);
        $duocDuyet = QuyenDonVi::co('KIEM_DUYET', $hoSo->MaDV);

        $nhatKys = DB::table('nhatkytailieu as nk')
            ->join('taikhoan as tk', 'nk.MaTK', '=', 'tk.MaTK')
            ->join('nguoidung as nd', 'tk.MaND', '=', 'nd.MaND')
            ->where('nk.MaHS', $maHS)
            ->orderByDesc('nk.MaNhatKy')
            ->get(['nk.ThoiDiem', 'nk.HanhDong', 'nk.NoiDung', 'nd.HoTen']);

        return view('hoso.show', compact('hoSo', 'maNV', 'laNguoiTao', 'duocDuyet', 'nhatKys'));
    }

    // Hiển thị form tạo hồ sơ
    public function create()
    {
        $danhMucs = DanhMuc::where('TrangThai', 'HOAT_DONG')
            ->orderBy('TenDM')
            ->get();

        // Chỉ lấy những đơn vị mà tài khoản có quyền chỉnh sửa
        $donVis = DB::table('donvi')
            ->whereIn('MaDV', QuyenDonVi::donViCo('CHINH_SUA'))
            ->where('TrangThai', 'HOAT_DONG')
            ->get(['MaDV', 'TenDV']);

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
            'MoTa' => 'required|string',
            'NgayBatDauHieuLuc' => 'required|date',
            'NgayHetHieuLuc' => 'nullable|date|after_or_equal:NgayBatDauHieuLuc',
            'MucTruyCap' => 'required|in:CONG_KHAI,NOI_BO,HAN_CHE,BAO_MAT',
            'TepTaiLieu' => 'required|file|mimes:pdf,docx|max:20480',
        ]);

        // Kiểm tra người dùng có quyền chỉnh sửa ở đơn vị đã chọn
        if (!QuyenDonVi::co('CHINH_SUA', $request->MaDV)) {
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

                NghiepVu::ghiNhatKy($hoSo->MaHS, $phienBan->MaPB, 'TAO_HO_SO', 'Tạo hồ sơ tài liệu.');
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
