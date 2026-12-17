<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="grid lg:grid-cols-2 gap-6 max-w-4xl">
    <div class="glass rounded-3xl border border-rose-100 p-7">
        <h2 class="font-extrabold text-xl text-slate-800 mb-5">Profil</h2>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between"><dt class="text-slate-400">Nama</dt><dd class="font-bold"><?= esc($user['nama']) ?></dd></div>
            <div class="flex justify-between"><dt class="text-slate-400">Username</dt><dd class="font-bold"><?= esc($user['username']) ?></dd></div>
            <div class="flex justify-between"><dt class="text-slate-400">Role</dt>
                <dd><span class="text-xs font-bold text-rose-500 bg-rose-50 rounded-full px-3 py-1"><?= label_role($user['role']) ?></span></dd></div>
            <div class="flex justify-between"><dt class="text-slate-400">Login terakhir</dt>
                <dd class="font-bold"><?= $user['terakhir_login'] ? tgl_indo($user['terakhir_login']) . ' ' . substr($user['terakhir_login'], 11, 5) : '-' ?></dd></div>
        </dl>
    </div>

    <div class="glass rounded-3xl border border-rose-100 p-7">
        <h2 class="font-extrabold text-xl text-slate-800 mb-5">Ganti Password</h2>
        <form method="post" action="<?= site_url('akun/password') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Password lama</label>
                <input type="password" name="password_lama" class="field" autocomplete="current-password" required>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Password baru <span class="text-slate-400 font-normal">(min. 8 karakter)</span></label>
                <input type="password" name="password_baru" class="field" minlength="8" autocomplete="new-password" required>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Ulangi password baru</label>
                <input type="password" name="konfirmasi" class="field" minlength="8" autocomplete="new-password" required>
            </div>
            <button class="btn btn-primary"><i class="bi bi-shield-lock-fill"></i> Simpan Password</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
