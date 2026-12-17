<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="flex justify-end mb-6">
    <a href="<?= site_url('toko/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Toko</a>
</div>

<div class="grid md:grid-cols-2 gap-5">
    <?php foreach ($toko as $t): ?>
        <div class="glass rounded-3xl border border-rose-100 p-6 hover:shadow-xl transition">
            <div class="flex items-center gap-4">
                <span class="grid place-items-center w-14 h-14 rounded-2xl bg-gradient-to-br from-fuchsia-500 to-rose-500 text-white text-2xl shadow-md"><i class="bi bi-shop"></i></span>
                <div class="flex-1 min-w-0">
                    <span class="text-xs font-bold text-rose-500 bg-rose-50 rounded-full px-3 py-1"><?= esc($t['kode_toko']) ?></span>
                    <h3 class="font-extrabold text-slate-800 text-lg mt-1 truncate"><?= esc($t['nama_toko']) ?></h3>
                </div>
            </div>
            <p class="text-sm text-slate-500 mt-4 flex gap-2"><i class="bi bi-geo-alt-fill text-rose-400"></i> <?= esc($t['alamat']) ?></p>
            <div class="flex gap-2 mt-5">
                <a href="<?= site_url('toko/edit/' . $t['kode_toko']) ?>" class="btn btn-soft flex-1 justify-center"><i class="bi bi-pencil-square"></i> Edit</a>
                <form method="post" action="<?= site_url('toko/delete/' . $t['kode_toko']) ?>" onsubmit="return confirm('Hapus toko ini?')">
                    <?= csrf_field() ?>
                    <button class="btn bg-slate-100 text-slate-500 hover:bg-red-50 hover:text-red-500"><i class="bi bi-trash3"></i></button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php if (! $toko): ?><p class="text-center text-slate-400 py-16">Belum ada toko.</p><?php endif; ?>

<?= $this->endSection() ?>
