<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use Illuminate\Http\Request;

class DanhMucController extends Controller
{
    // Hiển thị danh sách
    public function index()
    {
        abort_unless(\App\Services\QuyenDonVi::laQuanTri(), 403);

        $danhMucs = DanhMuc::orderBy('MaDM', 'desc')->get();

        return view('danhmuc.index', compact('danhMucs'));
    }

    // Lưu danh mục mới
    public function store(Request $request)
    {
        abort_unless(\App\Services\QuyenDonVi::laQuanTri(), 403);

        $request->validate([
            'TenDM' => 'required|max:150|unique:danhmuc,TenDM',
            'MoTa' => 'nullable|string',
        ]);

        DanhMuc::create([
            'TenDM' => $request->TenDM,
            'MoTa' => $request->MoTa,
            'TrangThai' => 'HOAT_DONG',
        ]);

        return redirect()
            ->route('danhmuc.index')
            ->with('success', 'Thêm danh mục thành công!');
    }

    // Cập nhật danh mục
    public function update(Request $request, $id)
    {
        abort_unless(\App\Services\QuyenDonVi::laQuanTri(), 403);

        $danhMuc = DanhMuc::findOrFail($id);

        $request->validate([
            'TenDM' => 'required|max:150|unique:danhmuc,TenDM,' . $id . ',MaDM',
            'MoTa' => 'nullable|string',
            'TrangThai' => 'required|in:HOAT_DONG,AN,NGUNG_SU_DUNG',
        ]);

        $danhMuc->update($request->only([
            'TenDM',
            'MoTa',
            'TrangThai',
        ]));

        return redirect()
            ->route('danhmuc.index')
            ->with('success', 'Cập nhật danh mục thành công!');
    }
}
