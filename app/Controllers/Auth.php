<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends GlowController
{
    private const MAKS_GAGAL   = 5;   // percobaan gagal sebelum diblokir
    private const BLOKIR_DETIK = 300; // lama blokir (5 menit)

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function attempt()
    {
        $cacheKey = 'login_gagal_' . md5((string) $this->request->getIPAddress());
        $gagal    = (int) cache($cacheKey);

        if ($gagal >= self::MAKS_GAGAL) {
            return redirect()->to('login')->with('error', 'Terlalu banyak percobaan login. Coba lagi dalam 5 menit.');
        }

        if (! $this->validate(['username' => 'required', 'password' => 'required'])) {
            return redirect()->to('login')->with('error', 'Username dan password wajib diisi.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $model    = model(UserModel::class);
        $user     = $model->where('username', $username)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            cache()->save($cacheKey, $gagal + 1, self::BLOKIR_DETIK);
            catat_log('login_gagal', 'Username: ' . $username);

            return redirect()->to('login')->with('error', 'Username atau password salah.')->with('username', $username);
        }

        if ((int) $user['aktif'] !== 1) {
            return redirect()->to('login')->with('error', 'Akun Anda dinonaktifkan. Hubungi admin.')->with('username', $username);
        }

        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $model->update($user['id'], ['password' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        cache()->delete($cacheKey);
        session()->regenerate(true); // cegah session fixation
        session()->set([
            'user_id'       => (int) $user['id'],
            'user_nama'     => $user['nama'],
            'user_username' => $user['username'],
            'user_role'     => $user['role'],
        ]);
        $model->update($user['id'], ['terakhir_login' => date('Y-m-d H:i:s')]);
        catat_log('login', 'Berhasil login');

        return redirect()->to('/')->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function logout()
    {
        catat_log('logout', 'Keluar dari aplikasi');
        session()->destroy();

        return redirect()->to('login');
    }

    public function akun()
    {
        $user = model(UserModel::class)->find(auth_user('id'));

        return view('auth/akun', ['title' => 'Akun Saya', 'user' => $user]);
    }

    public function ubahPassword()
    {
        $rules = [
            'password_lama'  => 'required',
            'password_baru'  => 'required|min_length[8]|max_length[72]',
            'konfirmasi'     => 'required|matches[password_baru]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model = model(UserModel::class);
        $user  = $model->find(auth_user('id'));

        if (! password_verify((string) $this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }

        $model->update($user['id'], [
            'password' => password_hash((string) $this->request->getPost('password_baru'), PASSWORD_DEFAULT),
        ]);
        catat_log('ganti_password', 'Mengganti password sendiri');

        return redirect()->to('akun')->with('success', 'Password berhasil diganti.');
    }
}
