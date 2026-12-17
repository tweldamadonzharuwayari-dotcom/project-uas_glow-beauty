<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Pembuat file Excel untuk laporan Glow Beauty (memakai phpoffice/phpspreadsheet).
 * Pasang dengan:  composer require phpoffice/phpspreadsheet
 */
class LaporanExcel
{
    private const WARNA_HEADER = 'F43F5E'; // rose
    private const WARNA_JUDUL  = '9D174D';
    private const FMT_RUPIAH   = '"Rp" #,##0';
    private const FMT_ANGKA    = '#,##0';
    private const FMT_TANGGAL  = 'dd/mm/yyyy';

    public static function tersedia(): bool
    {
        return class_exists(Spreadsheet::class);
    }

    public function keString(Spreadsheet $book): string
    {
        ob_start();
        (new Xlsx($book))->save('php://output');
        $isi = (string) ob_get_clean();
        $book->disconnectWorksheets();

        return $isi;
    }

    // =================================================================
    //  LAPORAN PENJUALAN (5 sheet)
    // =================================================================
    public function penjualan(array $d, array $f, string $pembuat): Spreadsheet
    {
        $book = new Spreadsheet();
        $book->getProperties()->setCreator('Glow Beauty')->setTitle('Laporan Penjualan');

        $periode = $this->tgl($f['dari']) . ' s/d ' . $this->tgl($f['sampai']);
        $toko    = ($d['nama_toko'] ?? '') !== '' ? $d['nama_toko'] : 'Semua toko';
        $kasir   = ($d['nama_kasir'] ?? '') !== '' ? $d['nama_kasir'] : 'Semua kasir';
        $info    = [
            'Periode : ' . $periode,
            'Toko    : ' . $toko,
            'Kasir   : ' . $kasir,
            'Dicetak : ' . date('d/m/Y H:i') . ' oleh ' . $pembuat,
        ];

        // ---------- 1. Ringkasan ----------
        $ws = $book->getActiveSheet();
        $ws->setTitle('Ringkasan');
        $baris = $this->kepala($ws, 'LAPORAN PENJUALAN GLOW BEAUTY', $info, 'D');

        $r     = $d['ringkas'];
        $baris = $this->ringkasan($ws, $baris, [
            ['Jumlah transaksi', $r['jml'], self::FMT_ANGKA],
            ['Item terjual (pcs)', $r['item'], self::FMT_ANGKA],
            ['Penjualan kotor (subtotal)', $r['subtotal'], self::FMT_RUPIAH],
            ['Total diskon', $r['diskon'], self::FMT_RUPIAH],
            ['Omzet bersih', $r['omzet'], self::FMT_RUPIAH],
            ['Rata-rata per transaksi', $r['rata'], self::FMT_RUPIAH],
        ]);

        $ws->setCellValue('A' . ($baris + 1), 'Penjualan Harian');
        $ws->getStyle('A' . ($baris + 1))->getFont()->setBold(true)->setSize(12);
        $this->tabel($ws, $baris + 2, [
            ['Tanggal', 'tanggal', 16], ['Jumlah Transaksi', 'angka', 20], ['Omzet', 'rupiah', 22],
        ], array_map(static fn ($h) => [$h['tanggal'], $h['jml'], $h['total']], $d['harian']), [1, 2]);
        $ws->getColumnDimension('A')->setWidth(34);
        $ws->getColumnDimension('B')->setWidth(22);
        $ws->getColumnDimension('C')->setWidth(22);

        // ---------- 2. Transaksi ----------
        $ws    = $book->createSheet();
        $ws->setTitle('Transaksi');
        $baris = $this->kepala($ws, 'DAFTAR TRANSAKSI', [$info[0], $info[1], $info[2]], 'J');
        $awal  = $baris;
        $this->tabel($ws, $baris, [
            ['No. Struk', 'teks', 11], ['Tanggal', 'tanggal', 12], ['Jam', 'teks', 8], ['Toko', 'teks', 24], ['Kasir', 'teks', 18],
            ['Subtotal', 'rupiah', 16], ['Diskon', 'rupiah', 14], ['Total', 'rupiah', 16], ['Tunai', 'rupiah', 16], ['Kembali', 'rupiah', 16],
        ], array_map(static fn ($t) => [
            $t['no_struk'], $t['tanggal'], substr((string) $t['waktu'], 0, 5), $t['nama_toko'], $t['kasir'],
            $t['subtotal'], $t['diskon'], $t['total_transaksi'], $t['tunai'], $t['kembali'],
        ], $d['transaksi']), [5, 6, 7], true);
        $ws->freezePane('A' . ($awal + 1));

        // ---------- 3. Detail Item ----------
        $ws    = $book->createSheet();
        $ws->setTitle('Detail Item');
        $baris = $this->kepala($ws, 'DETAIL ITEM TERJUAL', [$info[0], $info[1], $info[2]], 'G');
        $awal  = $baris;
        $this->tabel($ws, $baris, [
            ['No. Struk', 'teks', 11], ['Tanggal', 'tanggal', 12], ['Kode', 'teks', 9], ['Produk', 'teks', 28],
            ['Qty', 'angka', 8], ['Harga Satuan', 'rupiah', 16], ['Subtotal', 'rupiah', 16],
        ], array_map(static fn ($t) => [
            $t['no_struk'], $t['tanggal'], $t['kode_produk'], $t['nama_produk'], $t['qty'], $t['harga_satuan'], $t['subtotal_item'],
        ], $d['detail']), [4, 6], true);
        $ws->freezePane('A' . ($awal + 1));

        // ---------- 4. Produk Terlaris ----------
        $ws    = $book->createSheet();
        $ws->setTitle('Produk Terlaris');
        $baris = $this->kepala($ws, 'PRODUK TERLARIS', [$info[0], $info[1], $info[2]], 'E');
        $no    = 0;
        $this->tabel($ws, $baris, [
            ['Peringkat', 'angka', 11], ['Kode', 'teks', 10], ['Produk', 'teks', 30], ['Qty Terjual', 'angka', 14], ['Total Penjualan', 'rupiah', 20],
        ], array_map(static function ($p) use (&$no) {
            return [++$no, $p['kode_produk'], $p['nama_produk'], $p['qty'], $p['total']];
        }, $d['produk']), [3, 4]);

        // ---------- 5. Per Kasir ----------
        $ws    = $book->createSheet();
        $ws->setTitle('Per Kasir');
        $baris = $this->kepala($ws, 'KINERJA PER KASIR', [$info[0], $info[1], $info[2]], 'C');
        $this->tabel($ws, $baris, [
            ['Kasir', 'teks', 26], ['Jumlah Transaksi', 'angka', 20], ['Omzet', 'rupiah', 22],
        ], array_map(static fn ($k) => [$k['kasir'], $k['jml'], $k['total']], $d['kasir']), [1, 2]);

        $book->setActiveSheetIndex(0);

        return $book;
    }

    // =================================================================
    //  LAPORAN STOK
    // =================================================================
    public function stok(array $produk, string $pembuat): Spreadsheet
    {
        $book = new Spreadsheet();
        $ws   = $book->getActiveSheet();
        $ws->setTitle('Stok Produk');

        $baris = $this->kepala($ws, 'LAPORAN STOK PRODUK GLOW BEAUTY', [
            'Per tanggal : ' . date('d/m/Y H:i'),
            'Dicetak oleh : ' . $pembuat,
        ], 'G');
        $awal = $baris;

        $this->tabel($ws, $baris, [
            ['Kode', 'teks', 10], ['Nama Produk', 'teks', 30], ['Harga Satuan', 'rupiah', 16], ['Stok', 'angka', 10],
            ['Stok Minimum', 'angka', 14], ['Status', 'teks', 12], ['Nilai Stok', 'rupiah', 18],
        ], array_map(static function ($p) {
            $stok   = (int) $p['stok'];
            $status = $stok <= 0 ? 'HABIS' : ($stok <= (int) $p['stok_minimum'] ? 'MENIPIS' : 'Aman');

            return [$p['kode_produk'], $p['nama_produk'], $p['harga_satuan'], $stok, $p['stok_minimum'], $status, (float) $p['harga_satuan'] * $stok];
        }, $produk), [3, 6], true);
        $ws->freezePane('A' . ($awal + 1));

        // Tandai merah baris yang habis / menipis
        $akhir = $awal + count($produk);
        for ($i = $awal + 1; $i <= $akhir; $i++) {
            $status = (string) $ws->getCell('F' . $i)->getValue();
            if ($status === 'HABIS' || $status === 'MENIPIS') {
                $ws->getStyle("A{$i}:G{$i}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($status === 'HABIS' ? 'FECACA' : 'FEF3C7');
            }
        }

        return $book;
    }

    // =================================================================
    //  PEMBANTU
    // =================================================================

    /** Tabel 2 kolom (Keterangan | Nilai) dengan format angka berbeda per baris. */
    private function ringkasan(Worksheet $ws, int $baris, array $items): int
    {
        $ws->setCellValueExplicit("A{$baris}", 'Keterangan', DataType::TYPE_STRING);
        $ws->setCellValueExplicit("B{$baris}", 'Nilai', DataType::TYPE_STRING);
        $ws->getStyle("A{$baris}:B{$baris}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::WARNA_HEADER]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $r = $baris + 1;
        foreach ($items as [$label, $nilai, $fmt]) {
            $ws->setCellValueExplicit("A{$r}", $label, DataType::TYPE_STRING);
            $ws->setCellValue("B{$r}", (float) $nilai);
            $ws->getStyle("B{$r}")->getNumberFormat()->setFormatCode($fmt);
            $r++;
        }
        $ws->getStyle("A{$baris}:B" . ($r - 1))->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('FDA4AF');
        $ws->getStyle('A' . ($r - 2) . ':B' . ($r - 2))->getFont()->setBold(true); // omzet bersih

        return $r;
    }

    /** Judul + baris info di atas sheet. Mengembalikan nomor baris tempat tabel dimulai. */
    private function kepala(Worksheet $ws, string $judul, array $info, string $kolomAkhir): int
    {
        $ws->setCellValue('A1', $judul);
        $ws->mergeCells("A1:{$kolomAkhir}1");
        $ws->getStyle('A1')->getFont()->setBold(true)->setSize(15)->getColor()->setRGB(self::WARNA_JUDUL);

        $r = 2;
        foreach ($info as $teks) {
            $ws->setCellValueExplicit("A{$r}", (string) $teks, DataType::TYPE_STRING);
            $ws->getStyle("A{$r}")->getFont()->setSize(10)->getColor()->setRGB('64748B');
            $r++;
        }
        $ws->getPageSetup()->setOrientation('landscape');

        return $r + 1; // satu baris kosong
    }

    /**
     * Menulis tabel berborder.
     *
     * @param array $kolom      [[judul, tipe(teks|angka|rupiah|tanggal), lebar], ...]
     * @param array $rows       baris data (urutan sesuai kolom)
     * @param array $totalKolom indeks kolom (mulai 0) yang dijumlahkan di baris TOTAL
     * @param bool  $filter     pasang auto-filter pada header
     *
     * @return int nomor baris kosong berikutnya
     */
    private function tabel(Worksheet $ws, int $baris, array $kolom, array $rows, array $totalKolom = [], bool $filter = false): int
    {
        $n     = count($kolom);
        $akhir = Coordinate::stringFromColumnIndex($n);

        foreach ($kolom as $i => [$judul, , $lebar]) {
            $c = Coordinate::stringFromColumnIndex($i + 1);
            $ws->setCellValueExplicit($c . $baris, (string) $judul, DataType::TYPE_STRING);
            $ws->getColumnDimension($c)->setWidth($lebar);
        }
        $ws->getStyle("A{$baris}:{$akhir}{$baris}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::WARNA_HEADER]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $ws->getRowDimension($baris)->setRowHeight(22);

        $mulai = $baris + 1;
        $r     = $mulai;
        foreach ($rows as $row) {
            foreach ($kolom as $i => [, $tipe]) {
                $this->isi($ws, Coordinate::stringFromColumnIndex($i + 1) . $r, $row[$i] ?? null, $tipe);
            }
            $r++;
        }
        $akhirData = $r - 1;
        $akhirTabel = $akhirData;

        if ($rows && $totalKolom) {
            $ws->setCellValueExplicit("A{$r}", 'TOTAL', DataType::TYPE_STRING);
            foreach ($totalKolom as $idx) {
                $c = Coordinate::stringFromColumnIndex($idx + 1);
                // SUBTOTAL ikut menyesuaikan bila data difilter di Excel
                $ws->setCellValue("{$c}{$r}", "=SUBTOTAL(9,{$c}{$mulai}:{$c}{$akhirData})");
            }
            $ws->getStyle("A{$r}:{$akhir}{$r}")->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFE4E6']],
            ]);
            $akhirTabel = $r;
            $r++;
        }

        if ($rows) {
            $ws->getStyle("A{$baris}:{$akhir}{$akhirTabel}")->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('FDA4AF');

            foreach ($kolom as $i => [, $tipe]) {
                $c   = Coordinate::stringFromColumnIndex($i + 1);
                $fmt = ['rupiah' => self::FMT_RUPIAH, 'angka' => self::FMT_ANGKA, 'tanggal' => self::FMT_TANGGAL][$tipe] ?? null;
                if ($fmt) {
                    $ws->getStyle("{$c}{$mulai}:{$c}{$akhirTabel}")->getNumberFormat()->setFormatCode($fmt);
                }
                if ($tipe === 'tanggal') {
                    $ws->getStyle("{$c}{$mulai}:{$c}{$akhirData}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            }
        } else {
            $ws->setCellValueExplicit("A{$r}", 'Tidak ada data pada periode/filter ini.', DataType::TYPE_STRING);
            $ws->getStyle("A{$r}")->getFont()->setItalic(true)->getColor()->setRGB('94A3B8');
            $r++;
        }

        if ($filter && $rows) {
            $ws->setAutoFilter("A{$baris}:{$akhir}{$akhirData}");
        }

        return $r;
    }

    /** Teks selalu ditulis sebagai string (aman dari injeksi rumus & menjaga nol di depan, mis. "0001"). */
    private function isi(Worksheet $ws, string $sel, $nilai, string $tipe): void
    {
        if ($nilai === null || $nilai === '') {
            return;
        }

        switch ($tipe) {
            case 'angka':
            case 'rupiah':
                $ws->setCellValue($sel, (float) $nilai);
                break;

            case 'tanggal':
                $ws->setCellValue($sel, Date::PHPToExcel(new \DateTime((string) $nilai)));
                break;

            default:
                $ws->setCellValueExplicit($sel, (string) $nilai, DataType::TYPE_STRING);
        }
    }

    private function tgl(string $ymd): string
    {
        return date('d/m/Y', strtotime($ymd));
    }
}
