<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Hero -->
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-rose-500 via-pink-500 to-fuchsia-600 p-7 lg:p-9 text-white shadow-xl shadow-fuchsia-300/40 mb-8">
    <div class="absolute -right-10 -top-10 w-56 h-56 rounded-full bg-white/10"></div>
    <div class="absolute right-24 -bottom-16 w-40 h-40 rounded-full bg-white/10"></div>
    <p class="text-rose-100 text-sm font-medium">Halo, <?= esc(auth_user('nama')) ?> ✨ <span class="opacity-80">· <?= label_role(auth_user('role')) ?></span></p>
    <h2 class="text-2xl lg:text-3xl font-extrabold mt-1">Glow Beauty Store</h2>
    <p class="text-rose-100 mt-1 text-sm max-w-md">
        <?= has_role('kasir') ? 'Ringkasan penjualan Anda. Selamat bertugas!' : 'Pantau penjualan, kelola produk, dan cetak struk dengan mudah.' ?>
    </p>
    <div class="flex flex-wrap gap-3 mt-5">
        <a href="<?= site_url('transaksi/create') ?>" class="btn bg-white text-rose-600 hover:bg-rose-50"><i class="bi bi-plus-circle-fill"></i> Transaksi Baru</a>
        <a href="<?= site_url('produk') ?>" class="btn bg-white/20 text-white hover:bg-white/30"><i class="bi bi-bag-heart"></i> Lihat Produk</a>
        <?php if (has_role('admin', 'manajer')): ?>
            <a href="<?= site_url('laporan') ?>" class="btn bg-white/20 text-white hover:bg-white/30"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
        <?php endif; ?>
    </div>
</div>

<!-- Statistik -->
<?php
$kartu = [
    ['Total Omzet',       rupiah($ringkas['omzet']), 'bi-cash-coin',      'from-rose-500 to-pink-500'],
    ['Omzet Hari Ini',    rupiah($hariIni),          'bi-sun-fill',       'from-sky-400 to-blue-500'],
    ['Jumlah Transaksi',  $ringkas['jml'],           'bi-receipt',        'from-fuchsia-500 to-purple-500'],
    ['Item Terjual',      $item,                     'bi-box2-heart',     'from-amber-400 to-orange-500'],
    ['Stok Menipis',      $jumlahMenipis . ' produk', 'bi-exclamation-triangle-fill', $jumlahMenipis > 0 ? 'from-red-400 to-rose-600' : 'from-emerald-400 to-teal-500'],
];
?>
<div class="grid grid-cols-2 xl:grid-cols-5 gap-4 lg:gap-5 mb-8">
    <?php foreach ($kartu as [$label, $nilai, $ikon, $grad]): ?>
        <div class="glass rounded-3xl border border-rose-100 p-5 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition">
            <span class="grid place-items-center w-11 h-11 rounded-2xl bg-gradient-to-br <?= $grad ?> text-white text-xl shadow-md"><i class="bi <?= $ikon ?>"></i></span>
            <p class="text-xs text-slate-400 font-semibold mt-4"><?= $label ?></p>
            <p class="text-xl lg:text-2xl font-extrabold text-slate-800 mt-0.5"><?= esc($nilai) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-8">
    <div class="glass rounded-3xl border border-rose-100 p-6 lg:col-span-2">
        <h3 class="font-extrabold text-slate-800">Penjualan Harian</h3>
        <p class="text-xs text-slate-400 mb-4">7 hari transaksi terakhir</p>
        <?php if ($harian): ?>
            <div class="h-64"><canvas id="chartHarian"></canvas></div>
        <?php else: ?>
            <p class="text-sm text-slate-400 py-16 text-center">Belum ada data penjualan.</p>
        <?php endif; ?>
    </div>

    <div class="glass rounded-3xl border border-rose-100 p-6">
        <h3 class="font-extrabold text-slate-800">Produk Terlaris</h3>
        <p class="text-xs text-slate-400 mb-4">Berdasarkan jumlah terjual</p>
        <div class="space-y-4">
            <?php foreach ($topProduk as $i => $p): ?>
                <div class="flex items-center gap-3">
                    <span class="grid place-items-center w-9 h-9 rounded-xl bg-rose-50 text-rose-500 font-extrabold text-sm"><?= $i + 1 ?></span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-700 truncate"><?= esc($p['nama_produk']) ?></p>
                        <p class="text-xs text-slate-400"><?= rupiah($p['total']) ?></p>
                    </div>
                    <span class="text-xs font-bold text-fuchsia-600 bg-fuchsia-50 rounded-full px-2.5 py-1"><?= (int) $p['qty'] ?> pcs</span>
                </div>
            <?php endforeach; ?>
            <?php if (! $topProduk): ?><p class="text-sm text-slate-400 text-center py-8">Belum ada data.</p><?php endif; ?>
        </div>
    </div>
</div>

<?php if ($stokMenipis): ?>
<div class="rounded-3xl border border-amber-200 bg-amber-50/70 p-6 mb-8">
    <div class="flex items-center justify-between mb-3">
        <h3 class="font-extrabold text-amber-800"><i class="bi bi-exclamation-triangle-fill"></i> Perlu Restok</h3>
        <a href="<?= site_url('produk?stok=menipis') ?>" class="text-sm font-semibold text-amber-700 hover:underline">Lihat semua →</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
        <?php foreach ($stokMenipis as $p): ?>
            <div class="flex items-center justify-between bg-white rounded-2xl px-4 py-3 text-sm">
                <span class="font-bold text-slate-700 truncate"><?= esc($p['nama_produk']) ?></span>
                <span class="text-xs font-extrabold rounded-full px-2.5 py-1 <?= (int) $p['stok'] <= 0 ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-700' ?>">
                    <?= (int) $p['stok'] <= 0 ? 'Habis' : 'Sisa ' . (int) $p['stok'] ?>
                </span>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="glass rounded-3xl border border-rose-100 p-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-extrabold text-slate-800">Transaksi Terbaru</h3>
        <a href="<?= site_url('transaksi') ?>" class="text-sm font-semibold text-rose-500 hover:underline">Lihat semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-xs uppercase tracking-wide text-slate-400">
                <th class="py-2">No. Struk</th><th>Tanggal</th><th>Kasir</th><th class="text-right">Total</th><th></th>
            </tr></thead>
            <tbody class="divide-y divide-rose-50">
            <?php foreach ($terbaru as $t): ?>
                <tr class="hover:bg-rose-50/50">
                    <td class="py-3 font-bold text-rose-600">#<?= esc($t['no_struk']) ?></td>
                    <td><?= tgl_indo($t['tanggal']) ?> · <?= substr($t['waktu'], 0, 5) ?></td>
                    <td><?= esc($t['kasir']) ?></td>
                    <td class="text-right font-bold"><?= rupiah($t['total_transaksi']) ?></td>
                    <td class="text-right"><a class="btn btn-soft !py-1.5" href="<?= site_url('transaksi/show/' . $t['no_struk']) ?>">Struk</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $terbaru): ?><tr><td colspan="5" class="py-10 text-center text-slate-400">Belum ada transaksi.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($harian): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('chartHarian').getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 0, 260);
    grad.addColorStop(0, 'rgba(244,63,94,.85)');
    grad.addColorStop(1, 'rgba(217,70,239,.35)');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_map(fn($h) => tgl_indo($h['tanggal']), $harian)) ?>,
            datasets: [{ data: <?= json_encode(array_map(fn($h) => (float) $h['total'], $harian)) ?>, backgroundColor: grad, borderRadius: 12, maxBarThickness: 46 }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => 'Rp ' + new Intl.NumberFormat('id-ID').format(c.parsed.y) } } },
            scales: { y: { beginAtZero: true, grid: { color: '#ffe4e6' }, ticks: { callback: v => new Intl.NumberFormat('id-ID').format(v) } }, x: { grid: { display: false } } }
        }
    });
</script>
<?php endif; ?>
<?= $this->endSection() ?>
