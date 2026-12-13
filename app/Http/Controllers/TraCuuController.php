<?php

namespace App\Http\Controllers;

use App\Models\HoSoTaiLieu;
use App\Models\TepTaiLieu;
use App\Services\NghiepVu;
use App\Services\QuyenDonVi;
use App\Services\TimKiem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TraCuuController extends Controller
{
    // Những tài liệu người dùng được xem: đang hiệu lực và đúng mức truy cập
    private function taiLieuDuocXem()
    {
        $donViCuaToi = DB::table('thanhviendonvi')
            ->where('MaND', Auth::user()->MaND)
            ->where('TrangThai', 'HOAT_DONG')
            ->pluck('MaDV');
        $homNay = now()->toDateString();

        return HoSoTaiLieu::with('danhMuc')
            ->whereHas('phienBans', fn ($q) => $q->where('TrangThai', 'CO_HIEU_LUC'))
            ->where('NgayBatDauHieuLuc', '<=', $homNay)
            ->where(fn ($q) => $q->whereNull('NgayHetHieuLuc')->orWhere('NgayHetHieuLuc', '>=', $homNay))
            ->where(function ($q) use ($donViCuaToi) {
                $q->whereIn('MucTruyCap', ['CONG_KHAI', 'NOI_BO'])
                    ->orWhere(fn ($q2) => $q2->where('MucTruyCap', 'HAN_CHE')->whereIn('MaDV', $donViCuaToi));
            });
    }

    public function index(Request $request)
    {
        $request->validate(['tu_khoa' => 'nullable|string|max:200', 'MaDM' => 'nullable|integer']);
        $query = $this->taiLieuDuocXem();

        if ($request->filled('tu_khoa')) {
            $tuKhoa = '%' . addcslashes($request->tu_khoa, '%_\\') . '%';

            $maTheoTen = TimKiem::theoTen((clone $query)->get(['MaHS', 'TenTaiLieu']), $request->tu_khoa);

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

        if ($request->filled('MaDM')) {
            $query->where('MaDM', $request->MaDM);
        }

        // Hồ sơ khớp theo tên được xếp lên đầu
        if (!empty($maTheoTen)) {
            $ds = implode(',', array_map('intval', $maTheoTen));
            $query->orderByRaw("FIELD(MaHS, $ds) = 0, FIELD(MaHS, $ds)");
        }

        $hoSos = $query->orderByDesc('MaHS')->paginate(10)->withQueryString();

        if ($request->filled('tu_khoa') && !$request->has('page')) {
            DB::table('lichsutimkiem')->insert([
                'MaTK' => Auth::id(),
                'TuKhoa' => $request->tu_khoa,
                'SoKetQua' => $hoSos->total(),
                'ThoiDiem' => now(),
            ]);
        }

        $danhMucs = DB::table('danhmuc')->where('TrangThai', 'HOAT_DONG')->orderBy('TenDM')->get();

        return view('tracuu.index', compact('hoSos', 'danhMucs'));
    }

    public function show($maHS)
    {
        $hoSo = $this->taiLieuDuocXem()->findOrFail($maHS);
        $phienBan = $hoSo->phienBans()->with('tepTaiLieus')->where('TrangThai', 'CO_HIEU_LUC')->first();
        $duocTai = QuyenDonVi::co('TAI_XUONG', $hoSo->MaDV);

        return view('tracuu.show', compact('hoSo', 'phienBan', 'duocTai'));
    }

    public function taiTep($maTep)
    {
        $tep = TepTaiLieu::with('phienBan')->findOrFail($maTep);
        abort_unless($tep->phienBan->TrangThai === 'CO_HIEU_LUC', 404);
        $hoSo = $this->taiLieuDuocXem()->findOrFail($tep->phienBan->MaHS);
        abort_unless(QuyenDonVi::co('TAI_XUONG', $hoSo->MaDV), 403);
        abort_unless(Storage::disk('local')->exists($tep->DuongDanLuuTru), 404);

        NghiepVu::ghiNhatKy($hoSo->MaHS, $tep->MaPB, 'TAI_XUONG', 'Tải tệp ' . $tep->TenTep);

        return Storage::disk('local')->download($tep->DuongDanLuuTru, $tep->TenTep);
    }
}
