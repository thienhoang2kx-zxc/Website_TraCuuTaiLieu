

SET NAMES utf8mb4;
SET @OLD_FOREIGN_KEY_CHECKS = @@FOREIGN_KEY_CHECKS;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE danhmuc (
    MaDM BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    TenDM VARCHAR(150) NOT NULL,
    MoTa TEXT NULL,
    TrangThai ENUM('HOAT_DONG', 'AN', 'NGUNG_SU_DUNG') NOT NULL DEFAULT 'HOAT_DONG',
    CONSTRAINT UQ_DanhMuc_Ten UNIQUE (TenDM)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE vaitro (
    MaVT BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    TenVaiTro VARCHAR(100) NOT NULL,
    MoTa TEXT NULL,
    CONSTRAINT UQ_VaiTro_Ten UNIQUE (TenVaiTro)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE donvi (
    MaDV BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    TenDV VARCHAR(150) NOT NULL,
    MaDVCha BIGINT UNSIGNED NULL,
    MoTa TEXT NULL,
    LaDonViGoc TINYINT(1) NOT NULL DEFAULT 0,
    TrangThai ENUM('HOAT_DONG', 'NGUNG_HOAT_DONG') NOT NULL DEFAULT 'HOAT_DONG',
    MaDonViGocDuyNhat TINYINT(1) GENERATED ALWAYS AS (
        CASE WHEN LaDonViGoc = 1 THEN 1 ELSE NULL END
    ) STORED,
    CONSTRAINT UQ_DonVi_DonVi_Goc UNIQUE (MaDonViGocDuyNhat),
    CONSTRAINT CK_DONVI_LADONVIGOC CHECK (LaDonViGoc IN (0, 1)),
    CONSTRAINT FK_DONVI_DONVI_CHA FOREIGN KEY (MaDVCha) REFERENCES donvi (MaDV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE loainguoidung (
    MaLoaiND BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    TenLoaiND VARCHAR(100) NOT NULL,
    MoTa TEXT NULL,
    CONSTRAINT UQ_LoaiNguoiDung_Ten UNIQUE (TenLoaiND)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE nguoidung (
    MaND BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaLoaiND BIGINT UNSIGNED NOT NULL,
    HoTen VARCHAR(150) NOT NULL,
    TrangThai ENUM('HOAT_DONG', 'NGUNG_HOAT_DONG') NOT NULL DEFAULT 'HOAT_DONG',
    CONSTRAINT FK_NGUOIDUNG_LOAINGUOIDUNG FOREIGN KEY (MaLoaiND) REFERENCES loainguoidung (MaLoaiND)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE taikhoan (
    MaTK BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaND BIGINT UNSIGNED NOT NULL,
    TenDangNhap VARCHAR(100) NOT NULL,
    MatKhauHash VARCHAR(255) NOT NULL,
    Email VARCHAR(254) NOT NULL,
    TrangThai ENUM('HOAT_DONG', 'BI_KHOA', 'NGUNG_HOAT_DONG') NOT NULL DEFAULT 'HOAT_DONG',
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT UQ_TaiKhoan_TenDangNhap UNIQUE (TenDangNhap),
    CONSTRAINT UQ_TaiKhoan_Email UNIQUE (Email),
    CONSTRAINT UQ_TaiKhoan_NguoiDung UNIQUE (MaND),
    CONSTRAINT FK_TAIKHOAN_NGUOIDUNG FOREIGN KEY (MaND) REFERENCES nguoidung (MaND)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE gan_vai_tro (
    MaGanVaiTro BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaVT BIGINT UNSIGNED NOT NULL,
    MaTK BIGINT UNSIGNED NOT NULL,
    MaDV BIGINT UNSIGNED NOT NULL,
    NgayGan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    NgayHetHan DATETIME NULL,
    INDEX IX_GanVaiTro_LichSu (MaTK, MaDV, MaVT, NgayGan),
    CONSTRAINT CK_GAN_VAI_TRO_THOIHAN CHECK (NgayHetHan IS NULL OR NgayHetHan > NgayGan),
    CONSTRAINT FK_GAN_VAI_TRO_VAITRO FOREIGN KEY (MaVT) REFERENCES vaitro (MaVT),
    CONSTRAINT FK_GAN_VAI_TRO_TAIKHOAN FOREIGN KEY (MaTK) REFERENCES taikhoan (MaTK),
    CONSTRAINT FK_GAN_VAI_TRO_DONVI FOREIGN KEY (MaDV) REFERENCES donvi (MaDV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE nhanvien (
    MaNV BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaND BIGINT UNSIGNED NOT NULL,
    ChucVu VARCHAR(100) NULL,
    TrangThai ENUM('HOAT_DONG', 'NGUNG_HOAT_DONG') NOT NULL DEFAULT 'HOAT_DONG',
    CONSTRAINT UQ_NhanVien_NguoiDung UNIQUE (MaND),
    CONSTRAINT FK_NHANVIEN_NGUOIDUNG FOREIGN KEY (MaND) REFERENCES nguoidung (MaND)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE thanhviendonvi (
    MaTVDV BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaND BIGINT UNSIGNED NOT NULL,
    MaDV BIGINT UNSIGNED NOT NULL,
    NgayThamGia DATE NOT NULL DEFAULT (CURRENT_DATE),
    NgayKetThuc DATE NULL,
    TrangThai ENUM('HOAT_DONG', 'DA_KET_THUC') NOT NULL DEFAULT 'HOAT_DONG',
    INDEX IX_ThanhVienDonVi_NguoiDung (MaND, TrangThai),
    INDEX IX_ThanhVienDonVi_DonVi (MaDV, TrangThai),
    CONSTRAINT CK_THANHVIENDONVI_NGAY CHECK (NgayKetThuc IS NULL OR NgayKetThuc >= NgayThamGia),
    CONSTRAINT FK_THANHVIENDONVI_NGUOIDUNG FOREIGN KEY (MaND) REFERENCES nguoidung (MaND),
    CONSTRAINT FK_THANHVIENDONVI_DONVI FOREIGN KEY (MaDV) REFERENCES donvi (MaDV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE hosotailieu (
    MaHS BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaDM BIGINT UNSIGNED NOT NULL,
    MaDV BIGINT UNSIGNED NOT NULL,
    MaNVTao BIGINT UNSIGNED NOT NULL,
    TenTaiLieu VARCHAR(255) NOT NULL,
    LoaiTaiLieu VARCHAR(100) NOT NULL,
    MoTa LONGTEXT NOT NULL,
    NgayBatDauHieuLuc DATE NOT NULL,
    NgayHetHieuLuc DATE NULL,
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    TrangThai ENUM('NHAP', 'CHO_DUYET', 'CAN_CHINH_SUA', 'DA_TU_CHOI', 'DA_HUY',
                   'DA_PHE_DUYET', 'CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU') NOT NULL DEFAULT 'NHAP',
    MucTruyCap ENUM('CONG_KHAI', 'NOI_BO', 'HAN_CHE', 'BAO_MAT') NOT NULL DEFAULT 'NOI_BO',
    INDEX IX_HoSo_Loc (MaDM, MaDV, TrangThai, LoaiTaiLieu),
    FULLTEXT INDEX FT_HoSo_TenTaiLieu (TenTaiLieu),
    CONSTRAINT CK_HOSOTAILIEU_THOIHAN CHECK (NgayHetHieuLuc IS NULL OR NgayHetHieuLuc >= NgayBatDauHieuLuc),
    CONSTRAINT FK_HOSOTAILIEU_DANHMUC FOREIGN KEY (MaDM) REFERENCES danhmuc (MaDM),
    CONSTRAINT FK_HOSOTAILIEU_DONVI FOREIGN KEY (MaDV) REFERENCES donvi (MaDV),
    CONSTRAINT FK_HOSOTAILIEU_NHANVIEN FOREIGN KEY (MaNVTao) REFERENCES nhanvien (MaNV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE quyentruycap (
    MaQuyen BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    LoaiQuyen ENUM('XEM', 'TAI_XUONG', 'HOI_AI', 'CHINH_SUA', 'KIEM_DUYET') NOT NULL,
    MoTa TEXT NULL,
    CONSTRAINT UQ_QuyenTruyCap_Loai UNIQUE (LoaiQuyen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE vaitro_quyen (
    MaVT BIGINT UNSIGNED NOT NULL,
    MaQuyen BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (MaVT, MaQuyen),
    CONSTRAINT FK_VAITRO_QUYEN_VAITRO FOREIGN KEY (MaVT) REFERENCES vaitro (MaVT),
    CONSTRAINT FK_VAITRO_QUYEN_QUYENTRUYCAP FOREIGN KEY (MaQuyen) REFERENCES quyentruycap (MaQuyen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE phieuyeucaucapquyen (
    MaPhieuYeuCau BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaNDGui BIGINT UNSIGNED NOT NULL,
    MaHS BIGINT UNSIGNED NOT NULL,
    MaNDNhan BIGINT UNSIGNED NULL,
    MaDVNhan BIGINT UNSIGNED NULL,
    QuyenYeuCau ENUM('XEM', 'TAI_XUONG', 'HOI_AI') NOT NULL,
    LyDoYeuCau TEXT NOT NULL,
    ThoiHanDeXuat DATE NULL,
    TrangThai ENUM('CHO_DUYET', 'YEU_CAU_CHINH_SUA', 'DA_DUYET', 'TU_CHOI') NOT NULL DEFAULT 'CHO_DUYET',
    MaNVDuyet BIGINT UNSIGNED NULL,
    NgayGui DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    NgayDuyet DATETIME NULL,
    GhiChuDuyet TEXT NULL,
    CONSTRAINT CK_PHIEUYEUCAUCAPQUYEN_DOITUONG CHECK (
        (MaNDNhan IS NOT NULL AND MaDVNhan IS NULL)
        OR (MaNDNhan IS NULL AND MaDVNhan IS NOT NULL)
    ),
    CONSTRAINT FK_PYCQ_NGUOIDUNG FOREIGN KEY (MaNDGui) REFERENCES nguoidung (MaND),
    CONSTRAINT FK_PYCQ_HOSO FOREIGN KEY (MaHS) REFERENCES hosotailieu (MaHS),
    CONSTRAINT FK_PYCQ_ND_NHAN FOREIGN KEY (MaNDNhan) REFERENCES nguoidung (MaND),
    CONSTRAINT FK_PYCQ_DV_NHAN FOREIGN KEY (MaDVNhan) REFERENCES donvi (MaDV),
    CONSTRAINT FK_PYCQ_NHANVIEN_DUYET FOREIGN KEY (MaNVDuyet) REFERENCES nhanvien (MaNV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quyền được cấp kế thừa hồ sơ, đối tượng nhận và loại quyền từ phiếu đã duyệt.
-- Không lưu lặp MaHS, MaND, MaDV, QuyenDuocCap để tránh lệch dữ liệu.
CREATE TABLE quyenduoccap (
    MaQuyenDuocCap BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaPhieuYeuCau BIGINT UNSIGNED NOT NULL,
    NgayBatDau DATETIME NOT NULL,
    NgayHetHan DATETIME NOT NULL,
    TrangThai ENUM('HIEU_LUC', 'HET_HAN', 'THU_HOI') NOT NULL DEFAULT 'HIEU_LUC',
    CONSTRAINT UQ_QuyenDuocCap_Phieu UNIQUE (MaPhieuYeuCau),
    CONSTRAINT CK_QUYENDUOCCAP_THOIHAN CHECK (NgayHetHan > NgayBatDau),
    CONSTRAINT FK_QUYENDUOCCAP_PHIEU FOREIGN KEY (MaPhieuYeuCau) REFERENCES phieuyeucaucapquyen (MaPhieuYeuCau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lichsucapquyen (
    MaLSCQ BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaPhieuYeuCau BIGINT UNSIGNED NOT NULL,
    MaQuyenDuocCap BIGINT UNSIGNED NULL,
    MaNV BIGINT UNSIGNED NOT NULL,
    HanhDong ENUM('CAP_MOI', 'TU_CHOI', 'YEU_CAU_CHINH_SUA', 'GIA_HAN', 'THAY_DOI', 'THU_HOI') NOT NULL,
    GiaTriTruoc VARCHAR(500) NULL,
    GiaTriSau VARCHAR(500) NULL,
    LyDo TEXT NULL,
    ThoiDiem DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX IX_LichSuCapQuyen_Phieu (MaPhieuYeuCau, ThoiDiem),
    CONSTRAINT CK_LICHSUCAPQUYEN_QUYEN CHECK (
        HanhDong IN ('TU_CHOI', 'YEU_CAU_CHINH_SUA') OR MaQuyenDuocCap IS NOT NULL
    ),
    CONSTRAINT FK_LICHSUCAPQUYEN_PHIEU FOREIGN KEY (MaPhieuYeuCau) REFERENCES phieuyeucaucapquyen (MaPhieuYeuCau),
    CONSTRAINT FK_LICHSUCAPQUYEN_QUYEN FOREIGN KEY (MaQuyenDuocCap) REFERENCES quyenduoccap (MaQuyenDuocCap),
    CONSTRAINT FK_LICHSUCAPQUYEN_NHANVIEN FOREIGN KEY (MaNV) REFERENCES nhanvien (MaNV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE phienbantailieu (
    MaPB BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaHS BIGINT UNSIGNED NOT NULL,
    MaNVTaiLen BIGINT UNSIGNED NOT NULL,
    SoPhienBan INT UNSIGNED NOT NULL,
    MoTaThayDoi TEXT NULL,
    NgayTaiLen DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    NgayPhatHanh DATETIME NULL,
    TrangThai ENUM('NHAP', 'CHO_DUYET', 'CAN_CHINH_SUA', 'DA_TU_CHOI', 'DA_HUY',
                   'DA_PHE_DUYET', 'CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU') NOT NULL DEFAULT 'NHAP',
    TrangThaiLapChiMuc ENUM('CHUA_XU_LY', 'DANG_XU_LY', 'HOAN_TAT', 'LOI', 'DA_VO_HIEU') NOT NULL DEFAULT 'CHUA_XU_LY',
    LoiLapChiMuc TEXT NULL,
    MaHSHieuLuc BIGINT UNSIGNED GENERATED ALWAYS AS (
        CASE WHEN TrangThai = 'CO_HIEU_LUC' THEN MaHS ELSE NULL END
    ) STORED,
    CONSTRAINT UQ_PhienBan_HoSo_SoPhienBan UNIQUE (MaHS, SoPhienBan),
    CONSTRAINT UQ_PhienBan_Mot_Ban_Hieu_Luc UNIQUE (MaHSHieuLuc),
    INDEX IX_PhienBan_ChiMuc_TrangThai (TrangThaiLapChiMuc, TrangThai),
    CONSTRAINT CK_PHIENBANTAILIEU_SOPHIEBAN CHECK (SoPhienBan > 0),
    CONSTRAINT CK_PHIENBANTAILIEU_GHICHU CHECK (
        SoPhienBan = 1 OR (MoTaThayDoi IS NOT NULL AND CHAR_LENGTH(TRIM(MoTaThayDoi)) > 0)
    ),
    CONSTRAINT CK_PHIENBANTAILIEU_HIEULUC CHECK (
        TrangThai <> 'CO_HIEU_LUC' OR (TrangThaiLapChiMuc = 'HOAN_TAT' AND NgayPhatHanh IS NOT NULL)
    ),
    CONSTRAINT FK_PHIENBANTAILIEU_HOSOTAILIEU FOREIGN KEY (MaHS) REFERENCES hosotailieu (MaHS),
    CONSTRAINT FK_PHIENBANTAILIEU_NHANVIEN FOREIGN KEY (MaNVTaiLen) REFERENCES nhanvien (MaNV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- teptailieu cho phép nhiều tệp thuộc cùng một phiên bản (MaPB không UNIQUE).
CREATE TABLE teptailieu (
    MaTep BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaPB BIGINT UNSIGNED NOT NULL,
    TenTep VARCHAR(255) NOT NULL,
    DinhDang ENUM('PDF', 'DOCX') NOT NULL,
    DungLuongByte BIGINT UNSIGNED NOT NULL,
    DuongDanLuuTru VARCHAR(1024) NOT NULL,
    NgayTaiLen DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX IX_TepTaiLieu_PhienBan (MaPB),
    CONSTRAINT CK_TEPTAILIEU_DUNGLUONG CHECK (DungLuongByte BETWEEN 1 AND 20971520),
    CONSTRAINT FK_TEPTAILIEU_PHIENBANTAILIEU FOREIGN KEY (MaPB) REFERENCES phienbantailieu (MaPB)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE phieukiemduyet (
    MaPhieuKD BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaPB BIGINT UNSIGNED NOT NULL,
    MaNVLap BIGINT UNSIGNED NOT NULL,
    MaNVDuyet BIGINT UNSIGNED NULL,
    TrangThai ENUM('CHO_DUYET', 'PHE_DUYET', 'TU_CHOI', 'YEU_CAU_CHINH_SUA') NOT NULL DEFAULT 'CHO_DUYET',
    NoiDungXuLy TEXT NULL,
    NgayLap DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    NgayXuLy DATETIME NULL,
    INDEX IX_KiemDuyet_TrangThai_NgayLap (TrangThai, NgayLap),
    CONSTRAINT CK_PHIEUKIEMDUYET_LYDO CHECK (
        TrangThai NOT IN ('TU_CHOI', 'YEU_CAU_CHINH_SUA')
        OR (NoiDungXuLy IS NOT NULL AND CHAR_LENGTH(TRIM(NoiDungXuLy)) > 0)
    ),
    CONSTRAINT CK_PHIEUKIEMDUYET_QUYETDINH CHECK (
        (TrangThai = 'CHO_DUYET' AND MaNVDuyet IS NULL AND NgayXuLy IS NULL)
        OR (TrangThai <> 'CHO_DUYET' AND MaNVDuyet IS NOT NULL AND NgayXuLy IS NOT NULL)
    ),
    CONSTRAINT FK_PHIEUKIEMDUYET_PHIENBANTAILIEU FOREIGN KEY (MaPB) REFERENCES phienbantailieu (MaPB),
    CONSTRAINT FK_PHIEUKIEMDUYET_NHANVIEN_LAP FOREIGN KEY (MaNVLap) REFERENCES nhanvien (MaNV),
    CONSTRAINT FK_PHIEUKIEMDUYET_NHANVIEN_DUYET FOREIGN KEY (MaNVDuyet) REFERENCES nhanvien (MaNV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE nhatkytailieu (
    MaNhatKy BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaTK BIGINT UNSIGNED NOT NULL,
    MaHS BIGINT UNSIGNED NULL,
    MaPB BIGINT UNSIGNED NULL,
    HanhDong VARCHAR(50) NOT NULL,
    ThoiDiem DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    NoiDung TEXT NULL,
    INDEX IX_NhatKyTaiLieu_TaiKhoan_ThoiDiem (MaTK, ThoiDiem),
    INDEX IX_NhatKyTaiLieu_HoSo (MaHS, ThoiDiem),
    INDEX IX_NhatKyTaiLieu_PhienBan (MaPB, ThoiDiem),
    CONSTRAINT CK_NHATKYTAILIEU_DOITUONG CHECK (MaHS IS NOT NULL OR MaPB IS NOT NULL),
    CONSTRAINT FK_NHATKYTAILIEU_TAIKHOAN FOREIGN KEY (MaTK) REFERENCES taikhoan (MaTK),
    CONSTRAINT FK_NHATKYTAILIEU_HOSO FOREIGN KEY (MaHS) REFERENCES hosotailieu (MaHS),
    CONSTRAINT FK_NHATKYTAILIEU_PHIENBAN FOREIGN KEY (MaPB) REFERENCES phienbantailieu (MaPB)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE doannoidung (
    MaDoan BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaPB BIGINT UNSIGNED NOT NULL,
    ThuTuDoan INT UNSIGNED NOT NULL,
    SoTrang INT UNSIGNED NULL,
    DieuKhoan VARCHAR(255) NULL,
    NoiDung LONGTEXT NOT NULL,
    MaChiMucVector VARCHAR(255) NULL,
    CONSTRAINT UQ_Doan_PhienBan_ThuTu UNIQUE (MaPB, ThuTuDoan),
    FULLTEXT INDEX FT_Doan_NoiDung (NoiDung),
    CONSTRAINT CK_DOANNOIDUNG_VITRI CHECK (ThuTuDoan > 0 AND (SoTrang IS NULL OR SoTrang > 0)),
    CONSTRAINT FK_DOANNOIDUNG_PHIENBANTAILIEU FOREIGN KEY (MaPB) REFERENCES phienbantailieu (MaPB)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lichsutimkiem (
    MaLSTK BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaTK BIGINT UNSIGNED NOT NULL,
    TuKhoa VARCHAR(500) NULL,
    BoLoc JSON NULL,
    SoKetQua INT UNSIGNED NULL,
    ThoiDiem DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX IX_TimKiem_TaiKhoan_ThoiDiem (MaTK, ThoiDiem),
    CONSTRAINT FK_LICHSUTIMKIEM_TAIKHOAN FOREIGN KEY (MaTK) REFERENCES taikhoan (MaTK)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE phienhoidap (
    MaPhien BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaND BIGINT UNSIGNED NOT NULL,
    TieuDe VARCHAR(255) NULL,
    NgayMo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX IX_PhienHoiDap_NguoiDung_Ngay (MaND, NgayMo),
    CONSTRAINT FK_PHIENHOIDAP_NGUOIDUNG FOREIGN KEY (MaND) REFERENCES nguoidung (MaND)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cauhoi (
    MaCH BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaPhien BIGINT UNSIGNED NOT NULL,
    NoiDung TEXT NOT NULL,
    NgayGui DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX IX_CauHoi_Phien_Ngay (MaPhien, NgayGui),
    CONSTRAINT FK_CAUHOI_PHIENHOIDAP FOREIGN KEY (MaPhien) REFERENCES phienhoidap (MaPhien)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cautraloi (
    MaCTL BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaCH BIGINT UNSIGNED NOT NULL,
    NoiDung LONGTEXT NOT NULL,
    KetQua ENUM('CO_CAN_CU', 'KHONG_DU_CAN_CU', 'LOI') NOT NULL DEFAULT 'CO_CAN_CU',
    ThoiGianXuLyMs INT UNSIGNED NULL,
    NgayTao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT FK_CAUTRALOI_CAUHOI FOREIGN KEY (MaCH) REFERENCES cauhoi (MaCH)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE trich_dan_nguon (
    MaTD BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaCTL BIGINT UNSIGNED NOT NULL,
    MaDoan BIGINT UNSIGNED NOT NULL,
    SoTrang INT UNSIGNED NULL,
    NoiDungTrich TEXT NOT NULL,
    CONSTRAINT CK_TRICH_DAN_NGUON_SOTRANG CHECK (SoTrang IS NULL OR SoTrang > 0),
    CONSTRAINT FK_TRICH_DAN_NGUON_CAUTRALOI FOREIGN KEY (MaCTL) REFERENCES cautraloi (MaCTL),
    CONSTRAINT FK_TRICH_DAN_NGUON_DOANNOIDUNG FOREIGN KEY (MaDoan) REFERENCES doannoidung (MaDoan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE phieudanhgia (
    MaPhieuDG BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    MaND BIGINT UNSIGNED NOT NULL,
    MaCTL BIGINT UNSIGNED NOT NULL,
    Thich TINYINT UNSIGNED NULL,
    Diem TINYINT UNSIGNED NULL,
    NhanXet TEXT NULL,
    NgayDanhGia DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT UQ_PhieuDanhGia_CauTraLoi UNIQUE (MaCTL),
    INDEX IX_DanhGia_NguoiDung_Ngay (MaND, NgayDanhGia),
    CONSTRAINT CK_PHIEUDANHGIA_MUC CHECK (
        (Thich IS NOT NULL OR Diem IS NOT NULL)
        AND (Thich IS NULL OR Thich IN (0, 1))
        AND (Diem IS NULL OR Diem BETWEEN 1 AND 5)
    ),
    CONSTRAINT FK_PHIEUDANHGIA_NGUOIDUNG FOREIGN KEY (MaND) REFERENCES nguoidung (MaND),
    CONSTRAINT FK_PHIEUDANHGIA_CAUTRALOI FOREIGN KEY (MaCTL) REFERENCES cautraloi (MaCTL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


/* ============================================================
   RÀNG BUỘC NGHIỆP VỤ: KHÓA NỘI DUNG SAU KHI PHÁT HÀNH
   - Không sửa/xóa tệp của phiên bản đã phát hành.
   - Không thêm/sửa/xóa đoạn nội dung của phiên bản đã phát hành.
   - Phải hoàn tất OCR/tách đoạn trước khi chuyển phiên bản sang CO_HIEU_LUC.
   - Sau phát hành chỉ cho cập nhật MaChiMucVector; nội dung gốc vẫn bị khóa.
   - Không sửa thông tin nội dung cốt lõi của phiên bản đã phát hành.
   - Muốn sửa tài liệu đã phát hành: tạo phienbantailieu mới.
   ============================================================ */
DELIMITER $$

CREATE TRIGGER TRG_PHIENBANTAILIEU_BU_KHOA_NOI_DUNG
BEFORE UPDATE ON phienbantailieu
FOR EACH ROW
BEGIN
    IF (
        OLD.NgayPhatHanh IS NOT NULL
        OR OLD.TrangThai IN ('CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU')
    ) AND (
        NEW.MaHS <> OLD.MaHS
        OR NEW.MaNVTaiLen <> OLD.MaNVTaiLen
        OR NEW.SoPhienBan <> OLD.SoPhienBan
        OR COALESCE(NEW.MoTaThayDoi, '') <> COALESCE(OLD.MoTaThayDoi, '')
        OR NOT (NEW.NgayPhatHanh <=> OLD.NgayPhatHanh)
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Phien ban da phat hanh khong duoc chinh sua noi dung hoac thong tin phien ban.';
    END IF;
END$$

CREATE TRIGGER TRG_PHIENBANTAILIEU_BD_KHOA_XOA
BEFORE DELETE ON phienbantailieu
FOR EACH ROW
BEGIN
    IF OLD.NgayPhatHanh IS NOT NULL
       OR OLD.TrangThai IN ('CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU') THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Khong duoc xoa phien ban tai lieu da phat hanh.';
    END IF;
END$$

CREATE TRIGGER TRG_TEPTAILIEU_BI_KHOA_THEM
BEFORE INSERT ON teptailieu
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1
        FROM phienbantailieu pb
        WHERE pb.MaPB = NEW.MaPB
          AND (
              pb.NgayPhatHanh IS NOT NULL
              OR pb.TrangThai IN ('CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU')
          )
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Khong duoc them tep cho phien ban tai lieu da phat hanh.';
    END IF;
END$$

CREATE TRIGGER TRG_TEPTAILIEU_BU_KHOA_SUA
BEFORE UPDATE ON teptailieu
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1
        FROM phienbantailieu pb
        WHERE pb.MaPB IN (OLD.MaPB, NEW.MaPB)
          AND (
              pb.NgayPhatHanh IS NOT NULL
              OR pb.TrangThai IN ('CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU')
          )
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Khong duoc sua tep cua phien ban tai lieu da phat hanh.';
    END IF;
END$$

CREATE TRIGGER TRG_TEPTAILIEU_BD_KHOA_XOA
BEFORE DELETE ON teptailieu
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1
        FROM phienbantailieu pb
        WHERE pb.MaPB = OLD.MaPB
          AND (
              pb.NgayPhatHanh IS NOT NULL
              OR pb.TrangThai IN ('CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU')
          )
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Khong duoc xoa tep cua phien ban tai lieu da phat hanh.';
    END IF;
END$$

CREATE TRIGGER TRG_DOANNOIDUNG_BI_KHOA_THEM
BEFORE INSERT ON doannoidung
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1
        FROM phienbantailieu pb
        WHERE pb.MaPB = NEW.MaPB
          AND (
              pb.NgayPhatHanh IS NOT NULL
              OR pb.TrangThai IN ('CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU')
          )
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Khong duoc them doan noi dung cho phien ban da phat hanh.';
    END IF;
END$$

CREATE TRIGGER TRG_DOANNOIDUNG_BU_KHOA_SUA
BEFORE UPDATE ON doannoidung
FOR EACH ROW
BEGIN
    IF (
        NEW.MaPB <> OLD.MaPB
        OR NEW.ThuTuDoan <> OLD.ThuTuDoan
        OR NOT (NEW.SoTrang <=> OLD.SoTrang)
        OR COALESCE(NEW.DieuKhoan, '') <> COALESCE(OLD.DieuKhoan, '')
        OR NEW.NoiDung <> OLD.NoiDung
    ) AND EXISTS (
        SELECT 1
        FROM phienbantailieu pb
        WHERE pb.MaPB IN (OLD.MaPB, NEW.MaPB)
          AND (
              pb.NgayPhatHanh IS NOT NULL
              OR pb.TrangThai IN ('CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU')
          )
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Khong duoc sua noi dung trich doan cua phien ban da phat hanh.';
    END IF;
END$$

CREATE TRIGGER TRG_DOANNOIDUNG_BD_KHOA_XOA
BEFORE DELETE ON doannoidung
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1
        FROM phienbantailieu pb
        WHERE pb.MaPB = OLD.MaPB
          AND (
              pb.NgayPhatHanh IS NOT NULL
              OR pb.TrangThai IN ('CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU')
          )
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Khong duoc xoa doan noi dung cua phien ban da phat hanh.';
    END IF;
END$$

CREATE TRIGGER TRG_HOSOTAILIEU_BU_KHOA_THONG_TIN
BEFORE UPDATE ON hosotailieu
FOR EACH ROW
BEGIN
    IF (
        NEW.TenTaiLieu <> OLD.TenTaiLieu
        OR NEW.LoaiTaiLieu <> OLD.LoaiTaiLieu
        OR NEW.MoTa <> OLD.MoTa
    ) AND EXISTS (
        SELECT 1
        FROM phienbantailieu pb
        WHERE pb.MaHS = NEW.MaHS
          AND (
              pb.NgayPhatHanh IS NOT NULL
              OR pb.TrangThai IN ('CO_HIEU_LUC', 'HET_HIEU_LUC', 'LUU_TRU')
          )
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Ho so da co phien ban phat hanh; khong duoc sua ten, loai hoac mo ta truc tiep.';
    END IF;
END$$

DELIMITER ;

SET FOREIGN_KEY_CHECKS = @OLD_FOREIGN_KEY_CHECKS;

-- Khởi tạo đơn vị gốc toàn trường.
INSERT INTO donvi (TenDV, MaDVCha, MoTa, LaDonViGoc, TrangThai)
VALUES ('Đơn vị gốc toàn trường', NULL, 'Đơn vị quản lý tài liệu dùng chung toàn trường', 1, 'HOAT_DONG');
-- Dữ liệu ban đầu: vai trò, quyền, tài khoản
SET FOREIGN_KEY_CHECKS=0;
/*M!999999\- enable the sandbox mode */ 
INSERT INTO `loainguoidung` (`MaLoaiND`, `TenLoaiND`, `MoTa`) VALUES (1,'SINH_VIEN','Người dùng là sinh viên'),
(2,'GIANG_VIEN','Người dùng là giảng viên'),
(3,'NHAN_VIEN','Người dùng là nhân viên'),
(4,'QUAN_TRI','Người dùng thuộc nhóm quản trị');
INSERT INTO `vaitro_quyen` (`MaVT`, `MaQuyen`) VALUES (1,1),
(1,2),
(1,3),
(1,4),
(1,5),
(2,1),
(2,2),
(2,3),
(2,4),
(2,5),
(3,1),
(3,2),
(3,3);
INSERT INTO `nhanvien` (`MaNV`, `MaND`, `ChucVu`, `TrangThai`) VALUES (1,1,'Quản trị viên hệ thống','HOAT_DONG'),
(2,2,'Quản lý đơn vị','HOAT_DONG');
INSERT INTO `nguoidung` (`MaND`, `MaLoaiND`, `HoTen`, `TrangThai`) VALUES (1,4,'Quản trị viên hệ thống','HOAT_DONG'),
(2,3,'Người kiểm duyệt','HOAT_DONG');
INSERT INTO `gan_vai_tro` (`MaGanVaiTro`, `MaVT`, `MaTK`, `MaDV`, `NgayGan`, `NgayHetHan`) VALUES (1,1,1,1,'2026-12-12 23:46:16',NULL),
(2,2,2,1,'2026-12-12 23:46:16',NULL);
INSERT INTO `vaitro` (`MaVT`, `TenVaiTro`, `MoTa`) VALUES (1,'QUAN_TRI_HE_THONG','Quản trị và cấu hình hệ thống'),
(2,'QUAN_LY_DON_VI','Quản lý hoạt động tài liệu của đơn vị'),
(3,'NGUOI_DUNG','Người dùng thông thường');
INSERT INTO `taikhoan` (`MaTK`, `MaND`, `TenDangNhap`, `MatKhauHash`, `Email`, `TrangThai`, `NgayTao`) VALUES (1,1,'admin','$2y$12$aMppgIhi.oZZ1RE1gXAPlu0mSf2D.goaRCUYk.OplMjJoq6mJIprO','admin@example.com','HOAT_DONG','2026-12-12 23:46:16'),
(2,2,'user','$2y$12$/xfRQUfufQfXVUxw9ogatukYOhCbhXm5o62xLB1hNpMxGCuWt3fVy','user@example.com','HOAT_DONG','2026-12-12 23:46:16');
INSERT INTO `thanhviendonvi` (`MaTVDV`, `MaND`, `MaDV`, `NgayThamGia`, `NgayKetThuc`, `TrangThai`) VALUES (1,1,1,'2026-12-12',NULL,'HOAT_DONG'),
(2,2,1,'2026-12-12',NULL,'HOAT_DONG');
INSERT INTO `quyentruycap` (`MaQuyen`, `LoaiQuyen`, `MoTa`) VALUES (1,'XEM','Xem tài liệu'),
(2,'TAI_XUONG','Tải xuống tài liệu'),
(3,'HOI_AI','Đặt câu hỏi cho AI'),
(4,'CHINH_SUA','Chỉnh sửa nội dung tài liệu'),
(5,'KIEM_DUYET','Kiểm duyệt tài liệu');
SET FOREIGN_KEY_CHECKS=1;

-- Vai trò nhân viên
INSERT IGNORE INTO vaitro (TenVaiTro, MoTa) VALUES ('NHAN_VIEN', 'Nhân viên soạn và gửi tài liệu');
INSERT IGNORE INTO vaitro_quyen (MaVT, MaQuyen)
SELECT v.MaVT, q.MaQuyen FROM vaitro v, quyentruycap q
WHERE v.TenVaiTro = 'NHAN_VIEN' AND q.LoaiQuyen IN ('XEM','TAI_XUONG','HOI_AI','CHINH_SUA');


UPDATE taikhoan SET MatKhauHash = '$2y$10$1VwhkOF22xkig5ZmheK5mO1mMFLHqsAEzMA2lYYorV6dukFKhTbr6' WHERE TenDangNhap = 'admin';
UPDATE taikhoan SET MatKhauHash = '$2y$10$YsnRRbwmByZ0D1BxvLCc7uPPWQYDWjOFJ8Fag3mduL4ASvpY8KKP6' WHERE TenDangNhap = 'user';
