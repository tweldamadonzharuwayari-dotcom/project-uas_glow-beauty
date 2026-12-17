<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <form method="get" class="flex gap-2 w-full sm:w-auto">
        <div class="relative flex-1 sm:w-72">
            <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-rose-300"></i>
            <input type="text" name="q" value="<?= esc($q) ?>" placeholder="Cari kode atau nama produk…" class="field !pl-11">
        </div>
        <select name="stok" class="field !w-auto" onchange="this.form.submit()">
            <option value="">Semua stok</option>
            <option value="menipis" <?= $stok === 'menipis' ? 'selected' : '' ?>>Stok menipis</option>
        </select>
    </form>
    <?php if (has_role('admin', 'manajer')): ?>
    <div class="flex gap-2">
        <a href="<?= site_url('laporan/stok-excel') ?>" class="btn btn-soft"><i class="bi bi-file-earmark-excel-fill"></i> Excel</a>
        <a href="<?= site_url('produk/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
    </div>
    <?php endif; ?>
</div>

<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
    <?php foreach ($produk as $p): ?>
        <div class="glass rounded-3xl border border-rose-100 p-5 hover:shadow-xl hover:-translate-y-1 transition">
            <div class="flex items-start justify-between">
                <span class="grid place-items-center w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-400 to-fuchsia-500 text-white text-xl shadow-md"><i class="bi bi-droplet-half"></i></span>
                <span class="text-xs font-bold text-rose-500 bg-rose-50 rounded-full px-3 py-1"><?= esc($p['kode_produk']) ?></span>
            </div>
            <h3 class="font-extrabold text-slate-800 mt-4"><?= esc($p['nama_produk']) ?></h3>
            <p class="text-xl font-extrabold bg-gradient-to-r from-rose-500 to-fuchsia-500 bg-clip-text text-transparent"><?= rupiah($p['harga_satuan']) ?></p>
            <?php
            $habis   = (int) $p['stok'] <= 0;
            $menipis = ! $habis && (int) $p['stok'] <= (int) $p['stok_minimum'];
            ?>
            <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-bold rounded-full px-3 py-1
               <?= $habis ? 'bg-red-50 text-red-600' : ($menipis ? 'bg-amber-50 text-amber-600' : 'bg-emerald-50 text-emerald-600') ?>">
                <i class="bi <?= $habis ? 'bi-x-circle-fill' : ($menipis ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill') ?>"></i>
                Stok <?= (int) $p['stok'] ?><?= $habis ? ' · Habis' : ($menipis ? ' · Menipis' : '') ?>
            </p>
            <?php if (has_role('admin', 'manajer')): ?>
            <div class="flex gap-2 mt-4">
                <a href="<?= site_url('produk/edit/' . $p['kode_produk']) ?>" class="btn btn-soft flex-1 justify-center"><i class="bi bi-pencil-square"></i> Edit</a>
                <form method="post" action="<?= site_url('produk/delete/' . $p['kode_produk']) ?>" onsubmit="return confirm('Hapus produk ini?')">
                    <?= csrf_field() ?>
                    <button class="btn bg-slate-100 text-slate-500 hover:bg-red-50 hover:text-red-500"><i class="bi bi-trash3"></i></button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
<?php if (! $produk): ?>
    <div class="glass rounded-3xl border border-rose-100 p-14 text-center text-slate-400">
        <i class="bi bi-bag-x text-4xl text-rose-300"></i><p class="mt-2">Produk tidak ditemukan.</p>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
