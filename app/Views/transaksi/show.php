<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="print:hidden flex flex-wrap gap-3 mb-6">
    <a href="<?= site_url('transaksi') ?>" class="btn btn-soft"><i class="bi bi-arrow-left"></i> Kembali</a>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer-fill"></i> Cetak Struk</button>
    <a href="<?= site_url('transaksi/create') ?>" class="btn btn-soft"><i class="bi bi-plus-lg"></i> Transaksi Baru</a>
</div>

<div class="mx-auto max-w-sm bg-white rounded-3xl shadow-xl shadow-rose-200/60 border border-rose-100 print:shadow-none print:border-0 print:rounded-none overflow-hidden"
     style="font-family: 'Courier New', monospace">
    <div class="h-2 bg-gradient-to-r from-rose-500 via-pink-500 to-fuchsia-500 print:hidden"></div>
    <div class="p-7 text-[13px] text-slate-700">
        <div class="text-center">
            <p class="text-2xl">✨</p>
            <h2 class="text-lg font-extrabold uppercase tracking-wider"><?= esc($struk['nama_toko']) ?></h2>
            <p class="text-xs text-slate-500"><?= esc($struk['alamat']) ?></p>
        </div>

        <div class="border-t border-dashed border-slate-300 my-4"></div>

        <div class="space-y-0.5 text-xs">
            <div class="flex justify-between"><span>No. Struk</span><span class="font-bold">#<?= esc($struk['no_struk']) ?></span></div>
            <div class="flex justify-between"><span>Tanggal</span><span><?= tgl_indo($struk['tanggal']) ?> <?= substr($struk['waktu'], 0, 5) ?></span></div>
            <div class="flex justify-between"><span>Kasir</span><span><?= esc($struk['kasir']) ?></span></div>
        </div>

        <div class="border-t border-dashed border-slate-300 my-4"></div>

        <div class="space-y-2">
            <?php foreach ($detail as $d): ?>
                <div>
                    <p class="font-bold"><?= esc($d['nama_produk']) ?></p>
                    <div class="flex justify-between text-xs text-slate-500">
                        <span><?= (int) $d['qty'] ?> x <?= number_format($d['harga_satuan'], 0, ',', '.') ?></span>
                        <span class="text-slate-700"><?= number_format($d['subtotal_item'], 0, ',', '.') ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="border-t border-dashed border-slate-300 my-4"></div>

        <div class="space-y-1">
            <div class="flex justify-between"><span>Subtotal</span><span><?= rupiah($struk['subtotal']) ?></span></div>
            <div class="flex justify-between"><span>Diskon</span><span>-<?= rupiah($struk['diskon']) ?></span></div>
            <div class="flex justify-between text-base font-extrabold"><span>TOTAL</span><span><?= rupiah($struk['total_transaksi']) ?></span></div>
            <div class="flex justify-between"><span>Tunai</span><span><?= rupiah($struk['tunai']) ?></span></div>
            <div class="flex justify-between font-bold"><span>Kembali</span><span><?= rupiah($struk['kembali']) ?></span></div>
        </div>

        <div class="border-t border-dashed border-slate-300 my-4"></div>

        <p class="text-center text-xs text-slate-500">Terima kasih sudah berbelanja!<br>Tetap glowing 💖</p>
    </div>
</div>

<?= $this->endSection() ?>
