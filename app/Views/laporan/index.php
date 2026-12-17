<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$r  = $data['ringkas'];
$qs = http_build_query(array_filter(['dari' => $f['dari'], 'sampai' => $f['sampai'], 'toko' => $f['toko'], 'kasir' => $f['kasir']]));
?>

<form method="get" class="glass rounded-3xl border border-rose-100 p-4 mb-6 grid sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
    <div>
        <label class="block text-xs font-semibold text-slate-400 mb-1">Dari</label>
        <input type="date" name="dari" value="<?= esc($f['dari']) ?>" class="field">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-400 mb-1">Sampai</label>
        <input type="date" name="sampai" value="<?= esc($f['sampai']) ?>" class="field">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-400 mb-1">Toko</label>
        <select name="toko" class="field">
            <option value="">Semua toko</option>
            <?php foreach ($toko as $t): ?>
                <option value="<?= esc($t['kode_toko']) ?>" <?= $f['toko'] === $t['kode_toko'] ? 'selected' : '' ?>><?= esc($t['nama_toko']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-400 mb-1">Kasir</label>
        <select name="kasir" class="field">
            <option value="">Semua kasir</option>
            <?php foreach ($users as $u): ?>
                <option value="<?= (int) $u['id'] ?>" <?= $f['kasir'] === (int) $u['id'] ? 'selected' : '' ?>><?= esc($u['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn btn-soft justify-center"><i class="bi bi-funnel-fill"></i> Tampilkan</button>
    <?php if ($excelOk): ?>
        <a href="<?= site_url('laporan/excel') . ($qs ? '?' . $qs : '') ?>" class="btn btn-primary justify-center"><i class="bi bi-file-earmark-excel-fill"></i> Export Excel</a>
    <?php else: ?>
        <span class="btn bg-slate-100 text-slate-400 justify-center cursor-not-allowed" title="Jalankan: composer require phpoffice/phpspreadsheet"><i class="bi bi-file-earmark-excel"></i> Excel belum aktif</span>
    <?php endif; ?>
</form>

<?php if (! $excelOk): ?>
    <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 text-sm">
        <b>Export Excel belum aktif.</b> Jalankan perintah ini di folder project, lalu muat ulang halaman:
        <code class="bg-white/70 rounded px-2 py-0.5">composer require phpoffice/phpspreadsheet</code>
    </div>
<?php endif; ?>

<?php
$kartu = [
    ['Omzet Bersih',   rupiah($r['omzet']),             'bi-cash-coin',    'from-rose-500 to-pink-500'],
    ['Transaksi',      number_format($r['jml'], 0, ',', '.'),  'bi-receipt',      'from-fuchsia-500 to-purple-500'],
    ['Item Terjual',   number_format($r['item'], 0, ',', '.'), 'bi-box2-heart',   'from-amber-400 to-orange-500'],
    ['Total Diskon',   rupiah($r['diskon']),            'bi-tag-fill',     'from-sky-400 to-blue-500'],
    ['Rata-rata / Transaksi', rupiah($r['rata']),       'bi-graph-up-arrow', 'from-emerald-400 to-teal-500'],
];
?>
<div class="grid grid-cols-2 xl:grid-cols-5 gap-4 mb-6">
    <?php foreach ($kartu as [$label, $nilai, $ikon, $grad]): ?>
        <div class="glass rounded-3xl border border-rose-100 p-5">
            <span class="grid place-items-center w-10 h-10 rounded-2xl bg-gradient-to-br <?= $grad ?> text-white text-lg shadow-md"><i class="bi <?= $ikon ?>"></i></span>
            <p class="text-xs text-slate-400 font-semibold mt-3"><?= $label ?></p>
            <p class="text-lg font-extrabold text-slate-800"><?= esc($nilai) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="glass rounded-3xl border border-rose-100 p-6 lg:col-span-2 overflow-x-auto">
        <h3 class="font-extrabold text-slate-800 mb-4">Penjualan Harian</h3>
        <table class="w-full text-sm">
            <thead><tr class="text-left text-xs uppercase tracking-wide text-slate-400"><th class="py-2">Tanggal</th><th class="text-right">Transaksi</th><th class="text-right">Omzet</th></tr></thead>
            <tbody class="divide-y divide-rose-50">
            <?php foreach ($data['harian'] as $h): ?>
                <tr class="hover:bg-rose-50/50"><td class="py-2.5"><?= tgl_indo($h['tanggal']) ?></td><td class="text-right"><?= (int) $h['jml'] ?></td><td class="text-right font-bold"><?= rupiah($h['total']) ?></td></tr>
            <?php endforeach; ?>
            <?php if (! $data['harian']): ?><tr><td colspan="3" class="py-10 text-center text-slate-400">Tidak ada transaksi pada periode ini.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="space-y-6">
        <div class="glass rounded-3xl border border-rose-100 p-6">
            <h3 class="font-extrabold text-slate-800 mb-4">Produk Terlaris</h3>
            <div class="space-y-3">
                <?php foreach (array_slice($data['produk'], 0, 5) as $i => $p): ?>
                    <div class="flex items-center gap-3">
                        <span class="grid place-items-center w-8 h-8 rounded-xl bg-rose-50 text-rose-500 font-extrabold text-xs"><?= $i + 1 ?></span>
                        <div class="flex-1 min-w-0"><p class="text-sm font-bold truncate"><?= esc($p['nama_produk']) ?></p><p class="text-xs text-slate-400"><?= rupiah($p['total']) ?></p></div>
                        <span class="text-xs font-bold text-fuchsia-600 bg-fuchsia-50 rounded-full px-2.5 py-1"><?= (int) $p['qty'] ?> pcs</span>
                    </div>
                <?php endforeach; ?>
                <?php if (! $data['produk']): ?><p class="text-sm text-slate-400 text-center py-4">Belum ada data.</p><?php endif; ?>
            </div>
        </div>

        <div class="glass rounded-3xl border border-rose-100 p-6">
            <h3 class="font-extrabold text-slate-800 mb-4">Per Kasir</h3>
            <div class="space-y-3">
                <?php foreach ($data['kasir'] as $k): ?>
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold"><?= esc($k['kasir']) ?> <span class="text-xs text-slate-400">· <?= (int) $k['jml'] ?> trx</span></span>
                        <span class="font-extrabold"><?= rupiah($k['total']) ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (! $data['kasir']): ?><p class="text-sm text-slate-400 text-center py-4">Belum ada data.</p><?php endif; ?>
            </div>
        </div>

        <?php if ($excelOk): ?>
            <a href="<?= site_url('laporan/stok-excel') ?>" class="btn btn-soft w-full justify-center"><i class="bi bi-box-seam"></i> Export Laporan Stok (Excel)</a>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
