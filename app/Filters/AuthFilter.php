<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Memastikan pengguna sudah login dan akunnya masih aktif. */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $id      = $session->get('user_id');

        if (! $id) {
            return redirect()->to('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cek ulang ke database: akun dihapus/dinonaktifkan/diubah role-nya langsung berlaku.
        $user = model(UserModel::class)->find($id);
        if (! $user || (int) $user['aktif'] !== 1) {
            $session->remove(['user_id', 'user_nama', 'user_username', 'user_role']);

            return redirect()->to('login')->with('error', 'Akun Anda tidak aktif. Hubungi admin.');
        }

        $session->set([
            'user_nama' => $user['nama'],
            'user_role' => $user['role'],
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
