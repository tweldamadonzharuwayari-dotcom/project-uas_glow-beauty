<?php
$oldKode  = old('kode_produk') ?? [];
$oldQty   = old('qty') ?? [];
$initRows = [];
foreach ((array) $oldKode as $i => $k) {
    $initRows[] = ['kode' => $k, 'qty' => (int) ($oldQty[$i] ?? 1)];
}
if (! $initRows) {
    $initRows[] = ['kode' => '', 'qty' => 1];
}
?>
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<form method="post" action="<?= site_url('transaksi/store') ?>" x-data="kasir()" class="grid lg:grid-cols-3 gap-6">
    <?= csrf_field() ?>

    <div class="lg:col-span-2 space-y-6">
        <!-- Info struk -->
        <div class="glass rounded-3xl border border-rose-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-slate-800">Informasi Struk</h3>
                <span class="text-sm font-bold text-rose-500 bg-rose-50 rounded-full px-3 py-1">No. <?= esc($noBaru) ?></span>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold mb-1.5">Toko</label>
                    <select name="kode_toko" class="field" required>
                        <?php foreach ($toko as $t): ?>
                            <option value="<?= esc($t['kode_toko']) ?>" <?= old('kode_toko') === $t['kode_toko'] ? 'selected' : '' ?>><?= esc($t['nama_toko']) ?> — <?= esc($t['alamat']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php $kasirRole = has_role('kasir'); ?>
                <div>
                    <label class="block text-sm font-semibold mb-1.5">Tanggal</label>
                    <?php if ($kasirRole): ?>
                        <input type="date" class="field bg-slate-50" value="<?= date('Y-m-d') ?>" disabled>
                    <?php else: ?>
                        <input type="date" name="tanggal" class="field" required value="<?= old('tanggal', date('Y-m-d')) ?>">
                    <?php endif; ?>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5">Waktu</label>
                    <?php if ($kasirRole): ?>
                        <input type="time" class="field bg-slate-50" value="<?= date('H:i') ?>" disabled>
                    <?php else: ?>
                        <input type="time" name="waktu" class="field" required value="<?= old('waktu', date('H:i')) ?>">
                    <?php endif; ?>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold mb-1.5">Kasir</label>
                    <input class="field bg-slate-50" value="<?= esc(auth_user('nama')) ?>" disabled>
                    <?php if ($kasirRole): ?><p class="text-xs text-slate-400 mt-1">Tanggal &amp; jam diisi otomatis oleh sistem saat transaksi disimpan.</p><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Item -->
        <div class="glass rounded-3xl border border-rose-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-slate-800">Item Belanja</h3>
                <button type="button" @click="add()" class="btn btn-soft"><i class="bi bi-plus-lg"></i> Tambah Item</button>
            </div>

            <div class="space-y-3">
                <template x-for="(r, i) in rows" :key="i">
                    <div class="grid grid-cols-12 gap-3 items-center bg-rose-50/60 rounded-2xl p-3">
                        <div class="col-span-12 sm:col-span-6">
                            <select name="kode_produk[]" x-model="r.kode" class="field" required>
                                <option value="">— Pilih produk —</option>
                                <?php foreach ($produk as $p): ?>
                                    <option value="<?= esc($p['kode_produk']) ?>" <?= (int) $p['stok'] <= 0 ? 'disabled' : '' ?>>
                                        <?= esc($p['nama_produk']) ?> (<?= rupiah($p['harga_satuan']) ?>) — stok <?= (int) $p['stok'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-span-4 sm:col-span-2">
                            <input type="number" name="qty[]" x-model.number="r.qty" min="1" :max="stok(r.kode)" class="field text-center" :class="r.qty > stok(r.kode) ? '!border-red-400 !bg-red-50' : ''" required>
                            <p class="text-[10px] text-red-500 mt-0.5" x-show="r.qty > stok(r.kode)" x-cloak>Maks. <span x-text="stok(r.kode)"></span></p>
                        </div>
                        <div class="col-span-6 sm:col-span-3 text-right font-bold text-slate-700" x-text="rp(line(r))"></div>
                        <div class="col-span-2 sm:col-span-1 text-right">
                            <button type="button" @click="remove(i)" class="text-slate-400 hover:text-red-500 text-lg"><i class="bi bi-x-circle-fill"></i></button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Ringkasan -->
    <div>
        <div class="glass rounded-3xl border border-rose-100 p-6 lg:sticky lg:top-24 space-y-4">
            <h3 class="font-extrabold text-slate-800">Pembayaran</h3>

            <div class="flex justify-between text-sm"><span class="text-slate-500">Subtotal</span><span class="font-bold" x-text="rp(subtotal)"></span></div>

            <div>
                <label class="block text-sm font-semibold mb-1.5">Diskon (Rp)</label>
                <input type="number" name="diskon" x-model.number="diskon" min="0" class="field">
            </div>

            <div class="rounded-2xl bg-gradient-to-br from-rose-500 to-fuchsia-500 text-white p-4">
                <p class="text-xs text-rose-100">Total Transaksi</p>
                <p class="text-2xl font-extrabold" x-text="rp(total)"></p>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1.5">Tunai (Rp)</label>
                <input type="number" name="tunai" x-model.number="tunai" min="0" class="field" required>
                <div class="flex flex-wrap gap-2 mt-2">
                    <button type="button" class="btn btn-soft !py-1 !px-3 !text-xs" @click="tunai = total">Uang pas</button>
                    <template x-for="n in [50000,100000,200000,300000]">
                        <button type="button" class="btn btn-soft !py-1 !px-3 !text-xs" @click="tunai = n" x-text="new Intl.NumberFormat('id-ID').format(n)"></button>
                    </template>
                </div>
            </div>

            <div class="flex justify-between items-center rounded-2xl px-4 py-3" :class="kembali >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600'">
                <span class="text-sm font-semibold" x-text="kembali >= 0 ? 'Kembali' : 'Kurang'"></span>
                <span class="font-extrabold" x-text="rp(Math.abs(kembali))"></span>
            </div>

            <button class="btn btn-primary w-full justify-center disabled:opacity-40 disabled:cursor-not-allowed" :disabled="kembali < 0 || subtotal === 0 || melebihiStok">
                <i class="bi bi-check2-circle"></i> Simpan &amp; Cetak Struk
            </button>
        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function kasir() {
        return {
            produk: <?= json_encode((object) array_column($produk, null, 'kode_produk')) ?>,
            rows: <?= json_encode($initRows) ?>,
            diskon: <?= (int) old('diskon') ?>,
            tunai: <?= (int) old('tunai') ?>,
            add() { this.rows.push({ kode: '', qty: 1 }); },
            remove(i) { if (this.rows.length > 1) this.rows.splice(i, 1); },
            harga(k) { return this.produk[k] ? Number(this.produk[k].harga_satuan) : 0; },
            line(r) { return this.harga(r.kode) * (Number(r.qty) || 0); },
            stok(k) { return this.produk[k] ? Number(this.produk[k].stok) : Infinity; },
            get melebihiStok() { return this.rows.some(r => r.kode && (Number(r.qty) || 0) > this.stok(r.kode)); },
            get subtotal() { return this.rows.reduce((a, r) => a + this.line(r), 0); },
            get total() { return Math.max(this.subtotal - (Number(this.diskon) || 0), 0); },
            get kembali() { return (Number(this.tunai) || 0) - this.total; },
            rp(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n); }
        };
    }
</script>
<?= $this->endSection() ?>
