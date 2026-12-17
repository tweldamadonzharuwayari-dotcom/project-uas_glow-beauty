<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$qs  = static fn (array $extra) => http_build_query(array_filter(array_merge(['aksi' => $aksi, 'dari' => $dari, 'sampai' => $sampai], $extra), static fn ($v) => $v !== '' && $v !== null));
?>
<form method="get" class="glass rounded-3xl border border-rose-100 p-4 mb-6 flex flex-col lg:flex-row gap-3 lg:items-end">
    <div class="flex-1">
        <label class="block text-xs font-semibold text-slate-400 mb-1">Aksi</label>
        <input type="text" name="aksi" value="<?= esc($aksi) ?>" placeholder="mis. login, hapus, export…" class="field">
    </div>
    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Dari</label><input type="date" name="dari" value="<?= esc($dari) ?>" class="field"></div>
    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Sampai</label><input type="date" name="sampai" value="<?= esc($sampai) ?>" class="field"></div>
    <button class="btn btn-soft justify-center"><i class="bi bi-funnel-fill"></i> Filter</button>
</form>

<div class="glass rounded-3xl border border-rose-100 p-3 sm:p-6 overflow-x-auto">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-xs uppercase tracking-wide text-slate-400">
            <th class="py-2">Waktu</th><th>User</th><th>Aksi</th><th>Keterangan</th><th>IP</th>
        </tr></thead>
        <tbody class="divide-y divide-rose-50">
        <?php foreach ($rows as $r): ?>
            <tr class="hover:bg-rose-50/50">
                <td class="py-2.5 whitespace-nowrap text-slate-500"><?= tgl_indo($r['created_at']) ?> · <?= substr($r['created_at'], 11, 8) ?></td>
                <td class="font-semibold"><?= esc($r['username'] ?? '-') ?></td>
                <td><span class="text-xs font-bold text-rose-500 bg-rose-50 rounded-full px-2.5 py-1"><?= esc($r['aksi']) ?></span></td>
                <td><?= esc($r['keterangan']) ?></td>
                <td class="text-slate-400 text-xs"><?= esc($r['ip']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (! $rows): ?><tr><td colspan="5" class="py-14 text-center text-slate-400">Belum ada aktivitas tercatat.</td></tr><?php endif; ?>
        </tbody>
    </table>

    <?php if ($pages > 1): ?>
        <div class="flex items-center justify-between mt-5 text-sm">
            <span class="text-slate-400"><?= number_format($total, 0, ',', '.') ?> catatan · halaman <?= $page ?> dari <?= $pages ?></span>
            <div class="flex gap-2">
                <?php if ($page > 1): ?><a class="btn btn-soft !py-1.5" href="?<?= $qs(['page' => $page - 1]) ?>">← Sebelumnya</a><?php endif; ?>
                <?php if ($page < $pages): ?><a class="btn btn-soft !py-1.5" href="?<?= $qs(['page' => $page + 1]) ?>">Berikutnya →</a><?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
