<?php

namespace App\Controllers;

/** Riwayat aktivitas — hanya role admin. */
class LogAktivitas extends GlowController
{
    private const PER_HALAMAN = 25;

    public function index()
    {
        $db     = db_connect();
        $aksi   = trim((string) $this->request->getGet('aksi'));
        $dari   = $this->request->getGet('dari');
        $sampai = $this->request->getGet('sampai');
        $page   = max(1, (int) $this->request->getGet('page'));

        $filter = static function ($b) use ($aksi, $dari, $sampai) {
            if ($aksi !== '') {
                $b->like('aksi', $aksi);
            }
            if ($dari) {
                $b->where('created_at >=', $dari . ' 00:00:00');
            }
            if ($sampai) {
                $b->where('created_at <=', $sampai . ' 23:59:59');
            }

            return $b;
        };

        $total = $filter($db->table('log_aktivitas'))->countAllResults();
        $rows  = $filter($db->table('log_aktivitas'))
            ->orderBy('id', 'DESC')
            ->limit(self::PER_HALAMAN, ($page - 1) * self::PER_HALAMAN)
            ->get()->getResultArray();

        return view('log/index', [
            'title'  => 'Log Aktivitas',
            'rows'   => $rows,
            'aksi'   => $aksi,
            'dari'   => $dari,
            'sampai' => $sampai,
            'page'   => $page,
            'pages'  => max(1, (int) ceil($total / self::PER_HALAMAN)),
            'total'  => $total,
        ]);
    }
}
