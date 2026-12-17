<?php

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tgl_indo')) {
    function tgl_indo(?string $tanggal): string
    {
        if (! $tanggal) {
            return '-';
        }
        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        [$y, $m, $d] = explode('-', substr($tanggal, 0, 10));

        return $d . ' ' . $bulan[(int) $m] . ' ' . $y;
    }
}

if (! function_exists('next_kode')) {
    /** Membuat kode berurutan, mis. P004 -> P005 */
    function next_kode(?string $terakhir, string $prefix, int $pad = 3): string
    {
        $n = $terakhir ? (int) substr($terakhir, strlen($prefix)) : 0;

        return $prefix . str_pad((string) ($n + 1), $pad, '0', STR_PAD_LEFT);
    }
}

if (! function_exists('auth_user')) {
    /** Data user yang sedang login (id, nama, username, role) atau salah satu kuncinya. */
    function auth_user(?string $key = null)
    {
        $s = session();
        if (! $s->get('user_id')) {
            return null;
        }
        $u = [
            'id'       => (int) $s->get('user_id'),
            'nama'     => (string) $s->get('user_nama'),
            'username' => (string) $s->get('user_username'),
            'role'     => (string) $s->get('user_role'),
        ];

        return $key === null ? $u : ($u[$key] ?? null);
    }
}

if (! function_exists('has_role')) {
    /** has_role('admin', 'manajer') => true bila role user termasuk salah satunya. */
    function has_role(string ...$roles): bool
    {
        return in_array(auth_user('role'), $roles, true);
    }
}

if (! function_exists('catat_log')) {
    /** Mencatat aktivitas ke tabel log_aktivitas (gagal mencatat tidak mengganggu aplikasi). */
    function catat_log(string $aksi, string $keterangan = ''): void
    {
        try {
            db_connect()->table('log_aktivitas')->insert([
                'id_user'    => auth_user('id'),
                'username'   => auth_user('username'),
                'aksi'       => mb_substr($aksi, 0, 50),
                'keterangan' => mb_substr($keterangan, 0, 255),
                'ip'         => service('request')->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mencatat log: ' . $e->getMessage());
        }
    }
}

if (! function_exists('label_role')) {
    function label_role(?string $role): string
    {
        return ['admin' => 'Admin', 'manajer' => 'Manajer', 'kasir' => 'Kasir'][$role] ?? '-';
    }
}
