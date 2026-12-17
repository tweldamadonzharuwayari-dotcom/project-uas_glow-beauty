<?php

namespace App\Controllers;

class Dashboard extends GlowController
{
    public function index()
    {
        $db = db_connect();

        // Kasir hanya melihat angka penjualannya sendiri; admin & manajer melihat seluruh toko.
        $uid   = has_role('kasir') ? auth_user('id') : null;
        $where = $uid ? 'WHERE id_user = ?' : '';
        $bind  = $uid ? [$uid] : [];
        $and   = $uid ? 'AND id_user = ?' : '';

        $ringkas = $db->query(
            "SELECT COUNT(*) AS jml, COALESCE(SUM(total_transaksi),0) AS omzet FROM v_struk $where",
            $bind
        )->getRowArray();

        $hariIni = $db->query(
            "SELECT COALESCE(SUM(total_transaksi),0) AS omzet FROM v_struk WHERE tanggal = ? $and",
            array_merge([date('Y-m-d')], $bind)
        )->getRow()->omzet;

        $item = $db->query("SELECT COALESCE(SUM(qty),0) AS total FROM v_struk_detail $where", $bind)->getRow()->total;

        $topProduk = $db->query(
            "SELECT nama_produk, SUM(qty) AS qty, SUM(subtotal_item) AS total
               FROM v_struk_detail $where
           GROUP BY kode_produk, nama_produk
           ORDER BY qty DESC, total DESC
              LIMIT 5",
            $bind
        )->getResultArray();

        $harian = $db->query(
            "SELECT tanggal, SUM(total_transaksi) AS total
               FROM v_struk $where GROUP BY tanggal
           ORDER BY tanggal DESC LIMIT 7",
            $bind
        )->getResultArray();
        $harian = array_reverse($harian);

        $terbaru = $db->query(
            "SELECT * FROM v_struk $where ORDER BY tanggal DESC, waktu DESC LIMIT 5",
            $bind
        )->getResultArray();

        $stokMenipis = $db->query(
            'SELECT kode_produk, nama_produk, stok, stok_minimum FROM produk
              WHERE stok <= stok_minimum ORDER BY stok ASC, nama_produk LIMIT 5'
        )->getResultArray();
        $jumlahMenipis = $db->query('SELECT COUNT(*) AS n FROM produk WHERE stok <= stok_minimum')->getRow()->n;

        return view('dashboard', [
            'title'         => 'Dashboard',
            'ringkas'       => $ringkas,
            'hariIni'       => $hariIni,
            'item'          => $item,
            'jumlahMenipis' => (int) $jumlahMenipis,
            'stokMenipis'   => $stokMenipis,
            'topProduk'     => $topProduk,
            'harian'        => $harian,
            'terbaru'       => $terbaru,
        ]);
    }
}
