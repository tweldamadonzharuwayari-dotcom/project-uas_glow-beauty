<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Produk extends GlowController
{
    public function index()
    {
        $q    = trim((string) $this->request->getGet('q'));
        $stok = (string) $this->request->getGet('stok'); // '' | 'menipis'
        $m    = model(ProdukModel::class);

        if ($q !== '') {
            $m->groupStart()->like('nama_produk', $q)->orLike('kode_produk', $q)->groupEnd();
        }
        if ($stok === 'menipis') {
            $m->where('stok <= stok_minimum', null, false);
        }

        return view('produk/index', [
            'title'  => 'Produk',
            'q'      => $q,
            'stok'   => $stok,
            'produk' => $m->orderBy('kode_produk')->findAll(),
        ]);
    }

    public function create()
    {
        $terakhir = model(ProdukModel::class)->orderBy('kode_produk', 'DESC')->first();

        return view('produk/form', [
            'title'    => 'Tambah Produk',
            'item'     => null,
            'kodeBaru' => next_kode($terakhir['kode_produk'] ?? null, 'P'),
            'action'   => site_url('produk/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'kode_produk'  => 'required|max_length[10]|is_unique[produk.kode_produk]',
            'nama_produk'  => 'required|max_length[100]',
            'harga_satuan' => 'required|numeric|greater_than_equal_to[0]',
            'stok'         => 'required|is_natural',
            'stok_minimum' => 'required|is_natural',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $kode = strtoupper(trim((string) $this->request->getPost('kode_produk')));
        model(ProdukModel::class)->insert([
            'kode_produk'  => $kode,
            'nama_produk'  => trim((string) $this->request->getPost('nama_produk')),
            'harga_satuan' => $this->request->getPost('harga_satuan'),
            'stok'         => (int) $this->request->getPost('stok'),
            'stok_minimum' => (int) $this->request->getPost('stok_minimum'),
        ], false);
        catat_log('tambah_produk', 'Menambah produk ' . $kode);

        return redirect()->to('produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($kode)
    {
        $item = model(ProdukModel::class)->find($kode) ?? throw PageNotFoundException::forPageNotFound();

        return view('produk/form', [
            'title'  => 'Edit Produk',
            'item'   => $item,
            'action' => site_url('produk/update/' . $kode),
        ]);
    }

    public function update($kode)
    {
        $rules = [
            'nama_produk'  => 'required|max_length[100]',
            'harga_satuan' => 'required|numeric|greater_than_equal_to[0]',
            'stok'         => 'required|is_natural',
            'stok_minimum' => 'required|is_natural',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(ProdukModel::class)->update($kode, [
            'nama_produk'  => trim((string) $this->request->getPost('nama_produk')),
            'harga_satuan' => $this->request->getPost('harga_satuan'),
            'stok'         => (int) $this->request->getPost('stok'),
            'stok_minimum' => (int) $this->request->getPost('stok_minimum'),
        ]);
        catat_log('ubah_produk', 'Mengubah produk ' . $kode);

        return redirect()->to('produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($kode)
    {
        try {
            model(ProdukModel::class)->delete($kode);
        } catch (\Throwable $e) {
            return redirect()->to('produk')->with('error', 'Produk tidak dapat dihapus karena sudah dipakai pada transaksi.');
        }
        catat_log('hapus_produk', 'Menghapus produk ' . $kode);

        return redirect()->to('produk')->with('success', 'Produk berhasil dihapus.');
    }
}
