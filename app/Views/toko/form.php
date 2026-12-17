<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-xl">
    <div class="glass rounded-3xl border border-rose-100 p-7">
        <h2 class="font-extrabold text-xl text-slate-800 mb-5"><?= esc($title) ?></h2>
        <form method="post" action="<?= $action ?>" class="space-y-5">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Kode Toko</label>
                <?php if ($item): ?>
                    <input class="field bg-slate-50" value="<?= esc($item['kode_toko']) ?>" disabled>
                <?php else: ?>
                    <input name="kode_toko" class="field" maxlength="10" required value="<?= old('kode_toko', $kodeBaru ?? '') ?>">
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Nama Toko</label>
                <input name="nama_toko" class="field" maxlength="100" required value="<?= old('nama_toko', $item['nama_toko'] ?? '') ?>">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Alamat</label>
                <textarea name="alamat" rows="3" maxlength="255" class="field" required><?= old('alamat', $item['alamat'] ?? '') ?></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan</button>
                <a href="<?= site_url('toko') ?>" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
