<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $warna = ['admin' => 'bg-fuchsia-50 text-fuchsia-600', 'manajer' => 'bg-amber-50 text-amber-600', 'kasir' => 'bg-rose-50 text-rose-500']; ?>

<div class="flex justify-end mb-6">
    <a href="<?= site_url('users/create') ?>" class="btn btn-primary"><i class="bi bi-person-plus-fill"></i> Tambah Pengguna</a>
</div>

<div class="glass rounded-3xl border border-rose-100 p-3 sm:p-6 overflow-x-auto">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-xs uppercase tracking-wide text-slate-400">
            <th class="py-2">Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th></th>
        </tr></thead>
        <tbody class="divide-y divide-rose-50">
        <?php foreach ($users as $u): ?>
            <tr class="hover:bg-rose-50/50">
                <td class="py-3 font-bold text-slate-700"><?= esc($u['nama']) ?><?= (int) $u['id'] === auth_user('id') ? ' <span class="text-[10px] text-rose-400">(Anda)</span>' : '' ?></td>
                <td><?= esc($u['username']) ?></td>
                <td><span class="text-xs font-bold rounded-full px-3 py-1 <?= $warna[$u['role']] ?? '' ?>"><?= label_role($u['role']) ?></span></td>
                <td>
                    <?php if ((int) $u['aktif'] === 1): ?>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 rounded-full px-3 py-1">Aktif</span>
                    <?php else: ?>
                        <span class="text-xs font-bold text-slate-500 bg-slate-100 rounded-full px-3 py-1">Nonaktif</span>
                    <?php endif; ?>
                </td>
                <td class="whitespace-nowrap text-slate-500"><?= $u['terakhir_login'] ? tgl_indo($u['terakhir_login']) . ' · ' . substr($u['terakhir_login'], 11, 5) : '-' ?></td>
                <td class="text-right whitespace-nowrap">
                    <a class="btn btn-soft !py-1.5" href="<?= site_url('users/edit/' . $u['id']) ?>"><i class="bi bi-pencil-square"></i></a>
                    <?php if ((int) $u['id'] !== auth_user('id')): ?>
                        <form class="inline" method="post" action="<?= site_url('users/delete/' . $u['id']) ?>" onsubmit="return confirm('Hapus pengguna ini?')">
                            <?= csrf_field() ?>
                            <button class="btn !py-1.5 bg-slate-100 text-slate-500 hover:bg-red-50 hover:text-red-500"><i class="bi bi-trash3"></i></button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="mt-6 grid sm:grid-cols-3 gap-4 text-xs text-slate-500">
    <div class="glass rounded-2xl border border-rose-100 p-4"><b class="text-fuchsia-600">Admin</b><br>Akses penuh: pengguna, log aktivitas, produk, toko, transaksi, laporan.</div>
    <div class="glass rounded-2xl border border-rose-100 p-4"><b class="text-amber-600">Manajer</b><br>Produk, toko, batalkan transaksi, laporan &amp; Excel. Tanpa kelola pengguna.</div>
    <div class="glass rounded-2xl border border-rose-100 p-4"><b class="text-rose-500">Kasir</b><br>Membuat transaksi &amp; cetak struk, melihat produk. Hanya melihat transaksinya sendiri.</div>
</div>
<?= $this->endSection() ?>
