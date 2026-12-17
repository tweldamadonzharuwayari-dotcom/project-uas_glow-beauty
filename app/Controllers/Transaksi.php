<?php

namespace App\Controllers;

use App\Models\DetailTransaksiModel;
use App\Models\ProdukModel;
use App\Models\TokoModel;
use App\Models\TransaksiModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Transaksi extends GlowController
{
    public function index()
    {
        $db     = db_connect();
        $q      = trim((string) $this->request->getGet('q'));
        $dari   = $this->request->getGet('dari');
        $sampai = $this->request->getGet('sampai');

        $builder = $db->table('v_struk');
        if (has_role('kasir')) { // kasir hanya melihat transaksinya sendiri
            $builder->where('id_user', auth_user('id'));
        }
        if ($q !== '') {
            $builder->groupStart()->like('no_struk', $q)->orLike('kasir', $q)->groupEnd();
        }
        if ($dari) {
            $builder->where('tanggal >=', $dari);
        }
        if ($sampai) {
            $builder->where('tanggal <=', $sampai);
        }

        return view('transaksi/index', [
            'title'     => 'Transaksi',
            'q'         => $q,
            'dari'      => $dari,
            'sampai'    => $sampai,
            'transaksi' => $builder->orderBy('tanggal', 'DESC')->orderBy('waktu', 'DESC')->get()->getResultArray(),
        ]);
    }

    public function create()
    {
        return view('transaksi/create', [
            'title'  => 'Transaksi Baru',
            'toko'   => model(TokoModel::class)->orderBy('kode_toko')->findAll(),
            'produk' => model(ProdukModel::class)->orderBy('nama_produk')->findAll(),
            'noBaru' => $this->nomorBerikutnya(),
        ]);
    }

    public function store()
    {
        $kasirRole = has_role('kasir');

        $rules = [
            'kode_toko' => 'required|is_not_unique[toko.kode_toko]',
            'diskon'    => 'permit_empty|numeric|greater_than_equal_to[0]',
            'tunai'     => 'required|numeric|greater_than_equal_to[0]',
        ];
        if (! $kasirRole) {
            $rules['tanggal'] = 'required|valid_date[Y-m-d]';
            $rules['waktu']   = 'required';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Gabungkan baris produk yang sama (PK gabungan no_struk + kode_produk)
        $kodeList = (array) $this->request->getPost('kode_produk');
        $qtyList  = (array) $this->request->getPost('qty');
        $items    = [];
        foreach ($kodeList as $i => $kode) {
            $qty = (int) ($qtyList[$i] ?? 0);
            if ($kode === '' || $qty < 1) {
                continue;
            }
            $items[$kode] = ($items[$kode] ?? 0) + $qty;
        }

        if (! $items) {
            return redirect()->back()->withInput()->with('error', 'Tambahkan minimal satu produk dengan qty minimal 1.');
        }

        // Harga & stok selalu diambil dari database, bukan dari input pengguna
        $produk = model(ProdukModel::class)->whereIn('kode_produk', array_keys($items))->findAll();
        $produk = array_column($produk, null, 'kode_produk');
        if (count($produk) !== count($items)) {
            return redirect()->back()->withInput()->with('error', 'Terdapat produk yang tidak valid.');
        }

        $subtotal = 0;
        foreach ($items as $kode => $qty) {
            if ((int) $produk[$kode]['stok'] < $qty) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Stok "' . $produk[$kode]['nama_produk'] . '" tidak mencukupi (tersisa ' . (int) $produk[$kode]['stok'] . ').'
                );
            }
            $subtotal += (int) $produk[$kode]['harga_satuan'] * $qty;
        }

        $diskon = (int) $this->request->getPost('diskon');
        $tunai  = (int) $this->request->getPost('tunai');

        if ($diskon > $subtotal) {
            return redirect()->back()->withInput()->with('error', 'Diskon tidak boleh melebihi subtotal.');
        }
        if ($tunai < $subtotal - $diskon) {
            return redirect()->back()->withInput()->with('error', 'Uang tunai kurang dari total transaksi.');
        }

        // Kasir: tanggal & jam dari server (tidak bisa diubah). Admin/manajer boleh mengatur.
        if ($kasirRole) {
            $tanggal = date('Y-m-d');
            $waktu   = date('H:i:s');
        } else {
            $tanggal = (string) $this->request->getPost('tanggal');
            $waktu   = (string) $this->request->getPost('waktu');
            if (strlen($waktu) === 5) {
                $waktu .= ':00';
            }
        }

        $db = db_connect();
        $db->transBegin();
        try {
            $noStruk = $this->nomorBerikutnya(true); // dikunci di dalam transaksi DB

            model(TransaksiModel::class)->insert([
                'no_struk'  => $noStruk,
                'kode_toko' => $this->request->getPost('kode_toko'),
                'tanggal'   => $tanggal,
                'waktu'     => $waktu,
                'kasir'     => auth_user('nama'),
                'id_user'   => auth_user('id'),
                'diskon'    => $diskon,
                'tunai'     => $tunai,
            ], false);

            $detail = [];
            foreach ($items as $kode => $qty) {
                // Kurangi stok; syarat stok >= qty mencegah stok minus bila dua kasir menjual bersamaan
                $db->query('UPDATE produk SET stok = stok - ? WHERE kode_produk = ? AND stok >= ?', [$qty, $kode, $qty]);
                if ($db->affectedRows() < 1) {
                    throw new \RuntimeException('Stok "' . $produk[$kode]['nama_produk'] . '" tidak mencukupi.');
                }
                $detail[] = [
                    'no_struk'      => $noStruk,
                    'kode_produk'   => $kode,
                    'qty'           => $qty,
                    'subtotal_item' => (int) $produk[$kode]['harga_satuan'] * $qty,
                ];
            }
            model(DetailTransaksiModel::class)->insertBatch($detail);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi gagal disimpan. Silakan coba lagi.');
            }
            $db->transCommit();
        } catch (\RuntimeException $e) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Transaksi gagal: ' . $e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Transaksi gagal disimpan. Silakan coba lagi.');
        }

        catat_log('tambah_transaksi', 'Struk #' . $noStruk . ' total ' . rupiah($subtotal - $diskon));

        return redirect()->to('transaksi/show/' . $noStruk)->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show($noStruk)
    {
        $db     = db_connect();
        $struk  = $db->table('v_struk')->where('no_struk', $noStruk)->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();

        if (has_role('kasir') && (int) $struk['id_user'] !== auth_user('id')) {
            return redirect()->to('transaksi')->with('error', 'Anda hanya dapat melihat transaksi milik Anda sendiri.');
        }

        $detail = $db->table('v_struk_detail')->where('no_struk', $noStruk)->orderBy('kode_produk')->get()->getResultArray();

        return view('transaksi/show', [
            'title'  => 'Struk #' . $noStruk,
            'struk'  => $struk,
            'detail' => $detail,
        ]);
    }

    /** Membatalkan transaksi: stok dikembalikan, detail ikut terhapus (ON DELETE CASCADE). */
    public function delete($noStruk)
    {
        $db    = db_connect();
        $struk = $db->table('v_struk')->where('no_struk', $noStruk)->get()->getRowArray()
            ?? throw PageNotFoundException::forPageNotFound();

        $detail = $db->table('detail_transaksi')->where('no_struk', $noStruk)->get()->getResultArray();

        $db->transBegin();
        try {
            foreach ($detail as $d) {
                $db->query('UPDATE produk SET stok = stok + ? WHERE kode_produk = ?', [(int) $d['qty'], $d['kode_produk']]);
            }
            model(TransaksiModel::class)->delete($noStruk);
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Hapus transaksi gagal: ' . $e->getMessage());

            return redirect()->to('transaksi')->with('error', 'Transaksi gagal dibatalkan.');
        }

        catat_log('hapus_transaksi', 'Struk #' . $noStruk . ' (' . rupiah($struk['total_transaksi']) . ') dibatalkan, stok dikembalikan');

        return redirect()->to('transaksi')->with('success', 'Transaksi #' . $noStruk . ' dibatalkan dan stok dikembalikan.');
    }

    private function nomorBerikutnya(bool $kunci = false): string
    {
        $sql = 'SELECT COALESCE(MAX(CAST(no_struk AS UNSIGNED)),0) AS m FROM transaksi' . ($kunci ? ' FOR UPDATE' : '');
        $row = db_connect()->query($sql)->getRow();

        return str_pad((string) (((int) $row->m) + 1), 4, '0', STR_PAD_LEFT);
    }
}
