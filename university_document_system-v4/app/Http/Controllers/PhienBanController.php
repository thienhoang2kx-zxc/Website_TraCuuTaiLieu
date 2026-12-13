<?php

namespace App\Http\Controllers;

use App\Models\TepTaiLieu;
use App\Services\NghiepVu;
use App\Services\QuyenDonVi;
use App\Services\TachDoanTaiLieu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PhienBanController extends Controller
{
    // Tải lên phiên bản mới (sau khi bị trả lại hoặc cần cập nhật tài liệu)
    public function store(Request $request, $maHS)
    {
        $request->validate([
            'MoTaThayDoi' => 'required|string|max:1000',
            'TepTaiLieu' => 'required|file|mimes:pdf,docx|max:20480',
        ]);

        $maNV = QuyenDonVi::maNhanVien();
        $file = $request->file('TepTaiLieu');
        $duongDan = $file->store('documents', 'local');

        try {
            DB::transaction(function () use ($request, $maHS, $maNV, $file, $duongDan) {
                $hoSo = DB::table('hosotailieu')->where('MaHS', $maHS)->lockForUpdate()->first();
                abort_if(!$hoSo, 404);
                abort_if($hoSo->MaNVTao != $maNV || !QuyenDonVi::co('CHINH_SUA', $hoSo->MaDV), 403);

                $moiNhat = DB::table('phienbantailieu')
                    ->where('MaHS', $maHS)
                    ->orderByDesc('SoPhienBan')
                    ->first();

                $tungPhatHanh = DB::table('phienbantailieu')
                    ->where('MaHS', $maHS)
                    ->whereNotNull('NgayPhatHanh')
                    ->exists();

                $duocThem = in_array($moiNhat->TrangThai, ['CAN_CHINH_SUA', 'CO_HIEU_LUC', 'HET_HIEU_LUC'])
                    || ($moiNhat->TrangThai === 'DA_TU_CHOI' && $tungPhatHanh);

                if (!$duocThem) {
                    throw ValidationException::withMessages([
                        'TepTaiLieu' => 'Hiện chưa thể thêm phiên bản mới cho hồ sơ này.',
                    ]);
                }

                $maPB = DB::table('phienbantailieu')->insertGetId([
                    'MaHS' => $maHS,
                    'MaNVTaiLen' => $maNV,
                    'SoPhienBan' => $moiNhat->SoPhienBan + 1,
                    'MoTaThayDoi' => $request->MoTaThayDoi,
                    'TrangThai' => 'NHAP',
                ]);

                TepTaiLieu::create([
                    'MaPB' => $maPB,
                    'TenTep' => $file->getClientOriginalName(),
                    'DinhDang' => strtoupper($file->getClientOriginalExtension()),
                    'DungLuongByte' => $file->getSize(),
                    'DuongDanLuuTru' => $duongDan,
                ]);

                NghiepVu::capNhatTrangThaiHoSo($maHS);
                NghiepVu::ghiNhatKy($maHS, $maPB, 'TAI_PHIEN_BAN', $request->MoTaThayDoi);
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($duongDan);
            throw $e;
        }

        return back()->with('success', 'Đã tải lên phiên bản mới.');
    }

    // Phát hành: tách đoạn trước, vì phát hành rồi thì trigger không cho thêm đoạn nữa
    public function phatHanh($maPB, TachDoanTaiLieu $tachDoan)
    {
        try {
            DB::transaction(function () use ($maPB, $tachDoan) {
                $pb = NghiepVu::khoaPhienBan($maPB);
                abort_unless(QuyenDonVi::co('KIEM_DUYET', $pb->MaDV), 403);

                if ($pb->TrangThai !== 'DA_PHE_DUYET') {
                    throw ValidationException::withMessages(['MaPB' => 'Chỉ phát hành được phiên bản đã phê duyệt.']);
                }

                if ($pb->NgayHetHieuLuc && $pb->NgayHetHieuLuc < now()->toDateString()) {
                    throw ValidationException::withMessages(['MaPB' => 'Hồ sơ đã quá ngày hết hiệu lực.']);
                }

                $cacDoan = $tachDoan->tach(TepTaiLieu::where('MaPB', $maPB)->get());

                DB::table('doannoidung')->where('MaPB', $maPB)->delete();

                foreach ($cacDoan as $i => $doan) {
                    DB::table('doannoidung')->insert($doan + ['MaPB' => $maPB, 'ThuTuDoan' => $i + 1]);
                }

                // Mỗi hồ sơ chỉ có 1 bản hiệu lực nên phải cho bản cũ hết hiệu lực trước
                DB::table('phienbantailieu')
                    ->where('MaHS', $pb->MaHS)
                    ->where('TrangThai', 'CO_HIEU_LUC')
                    ->update(['TrangThai' => 'HET_HIEU_LUC', 'TrangThaiLapChiMuc' => 'DA_VO_HIEU']);

                DB::table('phienbantailieu')->where('MaPB', $maPB)->update([
                    'TrangThai' => 'CO_HIEU_LUC',
                    'TrangThaiLapChiMuc' => 'HOAN_TAT',
                    'LoiLapChiMuc' => null,
                    'NgayPhatHanh' => now(),
                ]);

                NghiepVu::capNhatTrangThaiHoSo($pb->MaHS);
                NghiepVu::ghiNhatKy($pb->MaHS, $maPB, 'PHAT_HANH', 'Phát hành phiên bản ' . $pb->SoPhienBan);
            });
        } catch (ValidationException | \Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {
            // Transaction đã rollback, chỉ lưu lại lỗi để biết vì sao
            report($e);

            DB::table('phienbantailieu')->where('MaPB', $maPB)->update([
                'TrangThaiLapChiMuc' => 'LOI',
                'LoiLapChiMuc' => $e->getMessage(),
            ]);

            return back()->withErrors(['MaPB' => 'Không phát hành được: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Đã phát hành phiên bản.');
    }

    // Thu hồi: ngừng hiệu lực nhưng vẫn giữ phiên bản và tệp để tra cứu
    public function thuHoi(Request $request, $maPB)
    {
        $request->validate(['LyDo' => 'required|string|max:1000']);

        DB::transaction(function () use ($request, $maPB) {
            $pb = NghiepVu::khoaPhienBan($maPB);
            abort_unless(QuyenDonVi::co('KIEM_DUYET', $pb->MaDV), 403);

            if ($pb->TrangThai !== 'CO_HIEU_LUC') {
                throw ValidationException::withMessages(['LyDo' => 'Chỉ thu hồi được phiên bản đang hiệu lực.']);
            }

            DB::table('phienbantailieu')->where('MaPB', $maPB)->update([
                'TrangThai' => 'HET_HIEU_LUC',
                'TrangThaiLapChiMuc' => 'DA_VO_HIEU',
            ]);

            NghiepVu::capNhatTrangThaiHoSo($pb->MaHS);
            NghiepVu::ghiNhatKy($pb->MaHS, $maPB, 'THU_HOI', $request->LyDo);
        });

        return back()->with('success', 'Đã thu hồi phiên bản.');
    }

    public function taiTep($maTep)
    {
        $tep = TepTaiLieu::with('phienBan.hoSo')->findOrFail($maTep);
        $hoSo = $tep->phienBan->hoSo;

        abort_unless(in_array($hoSo->MaDV, QuyenDonVi::donViCo('CHINH_SUA', 'KIEM_DUYET')), 403);
        abort_unless(Storage::disk('local')->exists($tep->DuongDanLuuTru), 404);

        NghiepVu::ghiNhatKy($hoSo->MaHS, $tep->MaPB, 'TAI_XUONG', 'Tải tệp ' . $tep->TenTep);

        return Storage::disk('local')->download($tep->DuongDanLuuTru, $tep->TenTep);
    }
}
