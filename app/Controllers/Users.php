<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Manajemen pengguna — hanya role admin (diatur di Routes.php). */
class Users extends GlowController
{
    public function index()
    {
        return view('users/index', [
            'title' => 'Pengguna',
            'users' => model(UserModel::class)->orderBy('role')->orderBy('nama')->findAll(),
        ]);
    }

    public function create()
    {
        return view('users/form', ['title' => 'Tambah Pengguna', 'item' => null, 'action' => site_url('users/store')]);
    }

    public function store()
    {
        $rules = [
            'nama'     => 'required|max_length[100]',
            'username' => 'required|min_length[3]|max_length[50]|alpha_dash|is_unique[users.username]',
            'password' => 'required|min_length[8]|max_length[72]',
            'role'     => 'required|in_list[admin,manajer,kasir]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = strtolower(trim((string) $this->request->getPost('username')));
        model(UserModel::class)->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'username' => $username,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
            'aktif'    => $this->request->getPost('aktif') ? 1 : 0,
        ]);
        catat_log('tambah_user', 'Menambah pengguna ' . $username);

        return redirect()->to('users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = model(UserModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('users/form', ['title' => 'Edit Pengguna', 'item' => $item, 'action' => site_url('users/update/' . $id)]);
    }

    public function update($id)
    {
        $model = model(UserModel::class);
        $item  = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        $rules = [
            'nama'     => 'required|max_length[100]',
            'password' => 'permit_empty|min_length[8]|max_length[72]',
            'role'     => 'required|in_list[admin,manajer,kasir]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role  = (string) $this->request->getPost('role');
        $aktif = $this->request->getPost('aktif') ? 1 : 0;

        // Admin tidak boleh menurunkan/menonaktifkan akunnya sendiri (hindari terkunci).
        if ((int) $id === auth_user('id')) {
            $role  = $item['role'];
            $aktif = 1;
        }
        // Harus selalu ada minimal satu admin aktif.
        if ($item['role'] === 'admin' && ($role !== 'admin' || ! $aktif) && $this->adminAktifLain((int) $id) === 0) {
            return redirect()->back()->withInput()->with('error', 'Minimal harus ada satu admin aktif.');
        }

        $data = ['nama' => trim((string) $this->request->getPost('nama')), 'role' => $role, 'aktif' => $aktif];
        if ((string) $this->request->getPost('password') !== '') {
            $data['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        $model->update($id, $data);
        catat_log('ubah_user', 'Mengubah pengguna ' . $item['username']);

        return redirect()->to('users')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = model(UserModel::class);
        $item  = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();

        if ((int) $id === auth_user('id')) {
            return redirect()->to('users')->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }
        if ($item['role'] === 'admin' && $this->adminAktifLain((int) $id) === 0) {
            return redirect()->to('users')->with('error', 'Minimal harus ada satu admin aktif.');
        }

        try {
            $model->delete($id); // transaksi lama tetap ada (id_user menjadi NULL, nama kasir tetap tersimpan)
        } catch (\Throwable $e) {
            return redirect()->to('users')->with('error', 'Pengguna tidak dapat dihapus. Nonaktifkan saja akunnya.');
        }
        catat_log('hapus_user', 'Menghapus pengguna ' . $item['username']);

        return redirect()->to('users')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function adminAktifLain(int $kecuali): int
    {
        return model(UserModel::class)->where('role', 'admin')->where('aktif', 1)->where('id !=', $kecuali)->countAllResults();
    }
}
