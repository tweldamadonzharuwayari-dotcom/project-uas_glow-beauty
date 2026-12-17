<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<form method="get" class="glass rounded-3xl border border-rose-100 p-4 mb-6 flex flex-col lg:flex-row gap-3 lg:items-end">
    <div class="flex-1">
        <label class="block text-xs font-semibold text-slate-400 mb-1">Cari</label>
        <input type="text" name="q" value="<?= esc($q) ?>" placeholder="No. struk atau kasir…" class="field">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-400 mb-1">Dari</label>
        <input type="date" name="dari" value="<?= esc($dari) ?>" class="field">
    </div>
    <div>
        <label class="block text-xs font-semibold text-slate-400 mb-1">Sampai</label>
        <input type="date" name="sampai" value="<?= esc($sampai) ?>" class="field">
    </div>
    <button class="btn btn-soft justify-center"><i class="bi bi-funnel-fill"></i> Filter</button>
    <a href="<?= site_url('transaksi/create') ?>" class="btn btn-primary justify-center"><i class="bi bi-plus-lg"></i> Transaksi Baru</a>
</form>

<div class="glass rounded-3xl border border-rose-100 p-3 sm:p-6 overflow-x-auto">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-xs uppercase tracking-wide text-slate-400">
            <th class="py-2">No. Struk</th><th>Tanggal</th><th>Toko</th><th>Kasir</th>
            <th class="text-right">Subtotal</th><th class="text-right">Diskon</th><th class="text-right">Total</th><th></th>
        </tr></thead>
        <tbody class="divide-y divide-rose-50">
        <?php foreach ($transaksi as $t): ?>
            <tr class="hover:bg-rose-50/50">
                <td class="py-3 font-bold text-rose-600">#<?= esc($t['no_struk']) ?></td>
                <td class="whitespace-nowrap"><?= tgl_indo($t['tanggal']) ?> · <?= substr($t['waktu'], 0, 5) ?></td>
                <td><?= esc($t['nama_toko']) ?></td>
                <td><?= esc($t['kasir']) ?></td>
                <td class="text-right"><?= rupiah($t['subtotal']) ?></td>
                <td class="text-right text-rose-500">-<?= rupiah($t['diskon']) ?></td>
                <td class="text-right font-extrabold"><?= rupiah($t['total_transaksi']) ?></td>
                <td class="text-right whitespace-nowrap">
                    <a class="btn btn-soft !py-1.5" href="<?= site_url('transaksi/show/' . $t['no_struk']) ?>"><i class="bi bi-eye"></i></a>
                    <?php if (has_role('admin', 'manajer')): ?>
                    <form class="inline" method="post" action="<?= site_url('transaksi/delete/' . $t['no_struk']) ?>" onsubmit="return confirm('Batalkan transaksi ini? Stok produk akan dikembalikan.')">
                        <?= csrf_field() ?>
                        <button class="btn !py-1.5 bg-slate-100 text-slate-500 hover:bg-red-50 hover:text-red-500"><i class="bi bi-trash3"></i></button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (! $transaksi): ?><tr><td colspan="8" class="py-14 text-center text-slate-400">Belum ada transaksi.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
