<?php

namespace App\Controllers;

use App\Models\TokoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Toko extends GlowController
{
    public function index()
    {
        return view('toko/index', [
            'title' => 'Toko',
            'toko'  => model(TokoModel::class)->orderBy('kode_toko')->findAll(),
        ]);
    }

    public function create()
    {
        $terakhir = model(TokoModel::class)->orderBy('kode_toko', 'DESC')->first();

        return view('toko/form', [
            'title'    => 'Tambah Toko',
            'item'     => null,
            'kodeBaru' => next_kode($terakhir['kode_toko'] ?? null, 'T'),
            'action'   => site_url('toko/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'kode_toko' => 'required|max_length[10]|is_unique[toko.kode_toko]',
            'nama_toko' => 'required|max_length[100]',
            'alamat'    => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(TokoModel::class)->insert([
            'kode_toko' => strtoupper(trim($this->request->getPost('kode_toko'))),
            'nama_toko' => trim($this->request->getPost('nama_toko')),
            'alamat'    => trim($this->request->getPost('alamat')),
        ], false);
        catat_log('tambah_toko', 'Menambah toko ' . strtoupper(trim($this->request->getPost('kode_toko'))));

        return redirect()->to('toko')->with('success', 'Toko berhasil ditambahkan.');
    }

    public function edit($kode)
    {
        $item = model(TokoModel::class)->find($kode) ?? throw PageNotFoundException::forPageNotFound();

        return view('toko/form', [
            'title'  => 'Edit Toko',
            'item'   => $item,
            'action' => site_url('toko/update/' . $kode),
        ]);
    }

    public function update($kode)
    {
        $rules = [
            'nama_toko' => 'required|max_length[100]',
            'alamat'    => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(TokoModel::class)->update($kode, [
            'nama_toko' => trim($this->request->getPost('nama_toko')),
            'alamat'    => trim($this->request->getPost('alamat')),
        ]);
        catat_log('ubah_toko', 'Mengubah toko ' . $kode);

        return redirect()->to('toko')->with('success', 'Toko berhasil diperbarui.');
    }

    public function delete($kode)
    {
        try {
            model(TokoModel::class)->delete($kode);
        } catch (\Throwable $e) {
            return redirect()->to('toko')->with('error', 'Toko tidak dapat dihapus karena masih memiliki transaksi.');
        }

        catat_log('hapus_toko', 'Menghapus toko ' . $kode);

        return redirect()->to('toko')->with('success', 'Toko berhasil dihapus.');
    }
}
