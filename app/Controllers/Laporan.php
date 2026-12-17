<?php

namespace App\Controllers;

use App\Libraries\LaporanExcel;
use App\Models\ProdukModel;
use App\Models\TokoModel;
use App\Models\UserModel;

/** Laporan penjualan & stok + export Excel — admin & manajer (diatur di Routes.php). */
class Laporan extends GlowController
{
    public function index()
    {
        $f = $this->filter();

        return view('laporan/index', [
            'title'  => 'Laporan',
            'f'      => $f,
            'data'   => $this->ambilData($f),
            'toko'   => model(TokoModel::class)->orderBy('kode_toko')->findAll(),
            'users'  => model(UserModel::class)->orderBy('nama')->findAll(),
            'excelOk' => LaporanExcel::tersedia(),
        ]);
    }

    /** Unduh laporan penjualan (.xlsx) sesuai filter. */
    public function excel()
    {
        if (! LaporanExcel::tersedia()) {
            return redirect()->to('laporan')->with('error', 'Library Excel belum terpasang. Jalankan: composer require phpoffice/phpspreadsheet');
        }

        $f    = $this->filter();
        $data = $this->ambilData($f, true);
        $xl   = new LaporanExcel();
        $book = $xl->penjualan($data, $f, (string) auth_user('nama'));

        catat_log('export_excel', 'Laporan penjualan ' . $f['dari'] . ' s/d ' . $f['sampai']);

        return $this->unduh($xl->keString($book), 'laporan-penjualan_' . $f['dari'] . '_sd_' . $f['sampai'] . '.xlsx');
    }

    /** Unduh daftar produk & stok (.xlsx). */
    public function stokExcel()
    {
        if (! LaporanExcel::tersedia()) {
            return redirect()->back()->with('error', 'Library Excel belum terpasang. Jalankan: composer require phpoffice/phpspreadsheet');
        }

        $xl   = new LaporanExcel();
        $book = $xl->stok(model(ProdukModel::class)->orderBy('kode_produk')->findAll(), (string) auth_user('nama'));

        catat_log('export_excel', 'Laporan stok produk');

        return $this->unduh($xl->keString($book), 'laporan-stok_' . date('Y-m-d') . '.xlsx');
    }

    // -----------------------------------------------------------------

    /** Membaca & merapikan filter dari query string (default: awal bulan s/d hari ini). */
    private function filter(): array
    {
        $valid = static function ($v): bool {
            return is_string($v) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
        };

        $dari   = $this->request->getGet('dari');
        $sampai = $this->request->getGet('sampai');
        $dari   = $valid($dari) ? $dari : date('Y-m-01');
        $sampai = $valid($sampai) ? $sampai : date('Y-m-d');
        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $toko  = trim((string) $this->request->getGet('toko'));
        $kasir = (int) $this->request->getGet('kasir');

        return ['dari' => $dari, 'sampai' => $sampai, 'toko' => $toko, 'kasir' => $kasir > 0 ? $kasir : 0];
    }

    private function terapkan($builder, array $f)
    {
        $builder->where('tanggal >=', $f['dari'])->where('tanggal <=', $f['sampai']);
        if ($f['toko'] !== '') {
            $builder->where('kode_toko', $f['toko']);
        }
        if ($f['kasir']) {
            $builder->where('id_user', $f['kasir']);
        }

        return $builder;
    }

    private function ambilData(array $f, bool $lengkap = false): array
    {
        $db = db_connect();

        $ringkas = $this->terapkan($db->table('v_struk'), $f)
            ->select('COUNT(*) AS jml, COALESCE(SUM(subtotal),0) AS subtotal, COALESCE(SUM(diskon),0) AS diskon, COALESCE(SUM(total_transaksi),0) AS omzet', false)
            ->get()->getRowArray();

        $ringkas['item'] = $this->terapkan($db->table('v_struk_detail'), $f)
            ->select('COALESCE(SUM(qty),0) AS item', false)->get()->getRow()->item;
        $ringkas['rata'] = $ringkas['jml'] > 0 ? $ringkas['omzet'] / $ringkas['jml'] : 0;

        $harian = $this->terapkan($db->table('v_struk'), $f)
            ->select('tanggal, COUNT(*) AS jml, SUM(total_transaksi) AS total', false)
            ->groupBy('tanggal')->orderBy('tanggal')->get()->getResultArray();

        $produk = $this->terapkan($db->table('v_struk_detail'), $f)
            ->select('kode_produk, nama_produk, SUM(qty) AS qty, SUM(subtotal_item) AS total', false)
            ->groupBy('kode_produk, nama_produk')->orderBy('qty', 'DESC')->orderBy('total', 'DESC')
            ->get()->getResultArray();

        $kasir = $this->terapkan($db->table('v_struk'), $f)
            ->select('kasir, COUNT(*) AS jml, SUM(total_transaksi) AS total', false)
            ->groupBy('kasir')->orderBy('total', 'DESC')->get()->getResultArray();

        $out = ['ringkas' => $ringkas, 'harian' => $harian, 'produk' => $produk, 'kasir' => $kasir];

        if ($lengkap) { // data baris-per-baris hanya untuk Excel
            $out['transaksi'] = $this->terapkan($db->table('v_struk'), $f)
                ->orderBy('tanggal')->orderBy('waktu')->get()->getResultArray();
            $out['detail'] = $this->terapkan($db->table('v_struk_detail'), $f)
                ->orderBy('tanggal')->orderBy('no_struk')->orderBy('kode_produk')->get()->getResultArray();

            $nmToko  = '';
            $nmKasir = '';
            if ($f['toko'] !== '') {
                $nmToko = (string) ($db->table('toko')->where('kode_toko', $f['toko'])->get()->getRow()->nama_toko ?? '');
            }
            if ($f['kasir']) {
                $nmKasir = (string) ($db->table('users')->where('id', $f['kasir'])->get()->getRow()->nama ?? '');
            }
            $out['nama_toko']  = $nmToko;
            $out['nama_kasir'] = $nmKasir;
        }

        return $out;
    }

    private function unduh(string $isi, string $namaFile)
    {
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $namaFile . '"')
            ->setHeader('Cache-Control', 'no-store, max-age=0')
            ->setBody($isi);
    }
}
