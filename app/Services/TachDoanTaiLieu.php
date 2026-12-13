<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

class TachDoanTaiLieu
{
    // Độ dài tối đa của một đoạn (ký tự)
    const DO_DAI_DOAN = 1000;

    public function tach(iterable $teps): array
    {
        $cacDoan = [];

        foreach ($teps as $tep) {
            $duongDan = Storage::disk('local')->path($tep->DuongDanLuuTru);

            if (!is_file($duongDan)) {
                throw new RuntimeException('Không tìm thấy tệp ' . $tep->TenTep);
            }

            $cacTrang = $tep->DinhDang === 'PDF'
                ? $this->docPdf($duongDan)
                : $this->docDocx($duongDan);

            foreach ($cacTrang as [$soTrang, $noiDung]) {
                foreach ($this->chiaDoan($noiDung) as $doan) {
                    preg_match('/^Điều\s+\d+/iu', $doan, $khop);

                    $cacDoan[] = [
                        'SoTrang' => $soTrang,
                        'DieuKhoan' => $khop[0] ?? null,
                        'NoiDung' => $doan,
                    ];
                }
            }
        }

        if (!$cacDoan) {
            throw new RuntimeException('Tệp không có chữ để tách (có thể là bản scan).');
        }

        return $cacDoan;
    }

    private function docPdf(string $duongDan): array
    {
        if (!class_exists(\Smalot\PdfParser\Parser::class)) {
            throw new RuntimeException('Chưa cài thư viện đọc PDF, hãy chạy: composer require smalot/pdfparser');
        }

        $pdf = (new \Smalot\PdfParser\Parser())->parseFile($duongDan);
        $cacTrang = [];

        foreach ($pdf->getPages() as $i => $trang) {
            $cacTrang[] = [$i + 1, mb_scrub($trang->getText(), 'UTF-8')];
        }

        return $cacTrang;
    }

    // File docx thực chất là file zip, nội dung nằm trong word/document.xml
    private function docDocx(string $duongDan): array
    {
        $zip = new ZipArchive();

        if ($zip->open($duongDan) !== true) {
            throw new RuntimeException('Không mở được tệp DOCX.');
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if ($xml === false) {
            throw new RuntimeException('Tệp DOCX không hợp lệ.');
        }

        $xml = str_replace(['</w:p>', '<w:tab/>', '<w:br/>'], ["\n", ' ', "\n"], $xml);
        $noiDung = html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');

        // DOCX không lưu số trang cố định
        return [[null, $noiDung]];
    }

    private function chiaDoan(string $noiDung): array
    {
        $cacDoan = [];
        $hienTai = '';

        foreach (preg_split('/\R/u', $noiDung) as $dong) {
            $dong = trim($dong);

            if ($dong === '') {
                continue;
            }

            // Sang đoạn mới khi gặp "Điều ..." hoặc đoạn hiện tại đã đủ dài
            $laDieuMoi = preg_match('/^Điều\s+\d+/iu', $dong);

            if ($hienTai !== '' && ($laDieuMoi || mb_strlen($hienTai . $dong) > self::DO_DAI_DOAN)) {
                $cacDoan[] = $hienTai;
                $hienTai = '';
            }

            foreach (mb_str_split($dong, self::DO_DAI_DOAN) as $manh) {
                if ($hienTai !== '' && mb_strlen($hienTai . $manh) > self::DO_DAI_DOAN) {
                    $cacDoan[] = $hienTai;
                    $hienTai = '';
                }

                $hienTai .= ($hienTai === '' ? '' : "\n") . $manh;
            }
        }

        if ($hienTai !== '') {
            $cacDoan[] = $hienTai;
        }

        return $cacDoan;
    }
}
