<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="max-w-xl">
    <div class="glass rounded-3xl border border-rose-100 p-7">
        <h2 class="font-extrabold text-xl text-slate-800 mb-5"><?= esc($title) ?></h2>
        <form method="post" action="<?= $action ?>" class="space-y-5">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Kode Produk</label>
                <?php if ($item): ?>
                    <input class="field bg-slate-50" value="<?= esc($item['kode_produk']) ?>" disabled>
                <?php else: ?>
                    <input name="kode_produk" class="field" maxlength="10" required value="<?= old('kode_produk', $kodeBaru ?? '') ?>">
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Nama Produk</label>
                <input name="nama_produk" class="field" maxlength="100" required placeholder="mis. Sunscreen SPF50" value="<?= old('nama_produk', $item['nama_produk'] ?? '') ?>">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5">Harga Satuan (Rp)</label>
                <input name="harga_satuan" type="number" min="0" step="1" class="field" required value="<?= old('harga_satuan', isset($item) ? (int) $item['harga_satuan'] : '') ?>">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1.5">Stok</label>
                    <input name="stok" type="number" min="0" step="1" class="field" required value="<?= old('stok', isset($item) ? (int) $item['stok'] : 0) ?>">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5">Stok Minimum</label>
                    <input name="stok_minimum" type="number" min="0" step="1" class="field" required value="<?= old('stok_minimum', isset($item) ? (int) $item['stok_minimum'] : 5) ?>">
                </div>
            </div>
            <p class="text-xs text-slate-400 -mt-2">Peringatan stok menipis muncul di dashboard bila stok ≤ stok minimum.</p>
            <div class="flex gap-3 pt-2">
                <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan</button>
                <a href="<?= site_url('produk') ?>" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
