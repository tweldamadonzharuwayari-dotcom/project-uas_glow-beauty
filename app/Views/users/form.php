<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $diriSendiri = $item && (int) $item['id'] === auth_user('id'); ?>
<div class="max-w-xl">
    <div class="glass rounded-3xl border border-rose-100 p-7">
        <h2 class="font-extrabold text-xl text-slate-800 mb-5"><?= esc($title) ?></h2>
        <form method="post" action="<?= $action ?>" class="space-y-5">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Nama Lengkap</label>
                <input name="nama" class="field" maxlength="100" required value="<?= old('nama', $item['nama'] ?? '') ?>">
                <p class="text-xs text-slate-400 mt-1">Nama ini tercetak sebagai kasir pada struk.</p>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Username</label>
                <?php if ($item): ?>
                    <input class="field bg-slate-50" value="<?= esc($item['username']) ?>" disabled>
                <?php else: ?>
                    <input name="username" class="field" minlength="3" maxlength="50" required autocomplete="off" value="<?= old('username') ?>">
                    <p class="text-xs text-slate-400 mt-1">Huruf, angka, strip (-) dan garis bawah (_).</p>
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Password <?= $item ? '<span class="text-slate-400 font-normal">(kosongkan bila tidak diganti)</span>' : '' ?></label>
                <input type="password" name="password" class="field" minlength="8" maxlength="72" autocomplete="new-password" <?= $item ? '' : 'required' ?>>
                <p class="text-xs text-slate-400 mt-1">Minimal 8 karakter.</p>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Role</label>
                <?php $role = old('role', $item['role'] ?? 'kasir'); ?>
                <select name="role" class="field" <?= $diriSendiri ? 'disabled' : '' ?>>
                    <?php foreach (['kasir' => 'Kasir', 'manajer' => 'Manajer', 'admin' => 'Admin'] as $v => $l): ?>
                        <option value="<?= $v ?>" <?= $role === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($diriSendiri): ?><input type="hidden" name="role" value="<?= esc($item['role']) ?>">
                    <p class="text-xs text-slate-400 mt-1">Role akun yang sedang Anda pakai tidak dapat diubah.</p><?php endif; ?>
            </div>
            <label class="flex items-center gap-3 text-sm font-semibold">
                <input type="checkbox" name="aktif" value="1" class="w-5 h-5 accent-rose-500"
                       <?= old('aktif', $item ? $item['aktif'] : 1) ? 'checked' : '' ?> <?= $diriSendiri ? 'disabled' : '' ?>>
                Akun aktif (boleh login)
            </label>
            <div class="flex gap-3 pt-2">
                <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan</button>
                <a href="<?= site_url('users') ?>" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
