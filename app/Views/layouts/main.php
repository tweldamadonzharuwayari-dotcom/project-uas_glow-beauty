<?php
// Menu disesuaikan dengan role: [url, segmen, label, ikon, role yang boleh]
$semua = [
    ['/',         '',          'Dashboard', 'bi-grid-1x2-fill',  ['admin', 'manajer', 'kasir']],
    ['transaksi', 'transaksi', 'Transaksi', 'bi-receipt-cutoff', ['admin', 'manajer', 'kasir']],
    ['produk',    'produk',    'Produk',    'bi-bag-heart-fill', ['admin', 'manajer', 'kasir']],
    ['toko',      'toko',      'Toko',      'bi-shop',           ['admin', 'manajer']],
    ['laporan',   'laporan',   'Laporan',   'bi-file-earmark-bar-graph-fill', ['admin', 'manajer']],
    ['users',     'users',     'Pengguna',  'bi-people-fill',    ['admin']],
    ['log',       'log',       'Log Aktivitas', 'bi-clock-history', ['admin']],
];
$menu = [];
foreach ($semua as [$url, $segmen, $label, $icon, $roles]) {
    if (has_role(...$roles)) {
        $menu[] = ['url' => $url, 'seg' => $segmen, 'label' => $label, 'icon' => $icon];
    }
}
$me = auth_user();
$seg = explode('/', trim(uri_string(), '/'))[0] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Glow Beauty') ?> · Glow Beauty</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] } } } };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        [x-cloak]{display:none!important}
        .glass{background:rgba(255,255,255,.78);backdrop-filter:blur(14px)}
        .field{width:100%;border-radius:.85rem;border:1px solid #fecdd3;background:#fff;padding:.65rem .9rem;font-size:.9rem;outline:none;transition:.15s}
        .field:focus{border-color:#f43f5e;box-shadow:0 0 0 4px rgba(244,63,94,.12)}
        .btn{display:inline-flex;align-items:center;gap:.5rem;border-radius:.85rem;padding:.6rem 1.1rem;font-weight:600;font-size:.875rem;transition:.15s}
        .btn-primary{color:#fff;background:linear-gradient(135deg,#f43f5e,#d946ef);box-shadow:0 8px 20px -8px rgba(217,70,239,.6)}
        .btn-primary:hover{transform:translateY(-1px);filter:brightness(1.05)}
        .btn-soft{color:#be123c;background:#fff1f2}
        .btn-soft:hover{background:#ffe4e6}
    </style>
</head>
<body class="font-sans text-slate-700 bg-gradient-to-br from-rose-50 via-white to-fuchsia-50 min-h-screen" x-data="{ open: false }">

<!-- Sidebar -->
<aside class="print:hidden fixed inset-y-0 left-0 z-40 w-64 glass border-r border-rose-100 p-5 flex flex-col transition-transform lg:translate-x-0"
       :class="open ? 'translate-x-0' : '-translate-x-full'">
    <a href="<?= site_url('/') ?>" class="flex items-center gap-3 mb-8">
        <span class="grid place-items-center w-11 h-11 rounded-2xl bg-gradient-to-br from-rose-500 to-fuchsia-500 text-white text-xl shadow-lg shadow-fuchsia-300/50">
            <i class="bi bi-stars"></i>
        </span>
        <span>
            <span class="block font-extrabold text-lg leading-none text-slate-800">Glow Beauty</span>
            <span class="text-xs text-rose-400 font-medium">Store Management</span>
        </span>
    </a>

    <nav class="space-y-1.5 flex-1">
        <?php foreach ($menu as $m): $aktif = $seg === $m['seg']; ?>
            <a href="<?= site_url($m['url']) ?>"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition
               <?= $aktif ? 'bg-gradient-to-r from-rose-500 to-fuchsia-500 text-white shadow-lg shadow-rose-300/40' : 'text-slate-500 hover:bg-rose-50 hover:text-rose-600' ?>">
                <i class="bi <?= $m['icon'] ?> text-lg"></i> <?= $m['label'] ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <a href="<?= site_url('transaksi/create') ?>" class="btn btn-primary justify-center w-full">
        <i class="bi bi-plus-circle-fill"></i> Transaksi Baru
    </a>
    <div class="mt-4 rounded-2xl bg-rose-50/70 p-3">
        <a href="<?= site_url('akun') ?>" class="flex items-center gap-3 group">
            <span class="grid place-items-center w-9 h-9 rounded-xl bg-white text-rose-500 font-extrabold text-sm shadow-sm"><?= esc(strtoupper(mb_substr($me['nama'] ?? '?', 0, 1))) ?></span>
            <span class="min-w-0">
                <span class="block text-sm font-bold text-slate-700 truncate group-hover:text-rose-600"><?= esc($me['nama'] ?? '') ?></span>
                <span class="block text-[11px] text-rose-400 font-semibold"><?= label_role($me['role'] ?? null) ?></span>
            </span>
        </a>
        <form method="post" action="<?= site_url('logout') ?>" class="mt-3">
            <?= csrf_field() ?>
            <button class="w-full text-xs font-semibold text-slate-500 hover:text-rose-600 flex items-center justify-center gap-1.5">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
    <p class="text-[11px] text-slate-400 text-center mt-3">Glow Beauty © <?= date('Y') ?></p>
</aside>
<div x-show="open" x-cloak @click="open=false" class="fixed inset-0 bg-slate-900/30 z-30 lg:hidden print:hidden"></div>

<!-- Konten -->
<div class="lg:pl-64 print:pl-0 min-h-screen flex flex-col">
    <header class="print:hidden sticky top-0 z-20 glass border-b border-rose-100 px-5 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <button class="lg:hidden text-2xl text-rose-500" @click="open=true"><i class="bi bi-list"></i></button>
            <h1 class="text-lg font-extrabold text-slate-800"><?= esc($title ?? '') ?></h1>
        </div>
        <span class="hidden sm:flex items-center gap-2 text-sm text-slate-500 bg-rose-50 px-3 py-1.5 rounded-full">
            <i class="bi bi-calendar3 text-rose-400"></i> <?= tgl_indo(date('Y-m-d')) ?>
        </span>
    </header>

    <main class="flex-1 p-5 lg:p-8 print:p-0">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="print:hidden mb-5 flex items-center gap-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm font-medium" x-data="{s:true}" x-show="s" x-init="setTimeout(()=>s=false,4500)">
                <i class="bi bi-check-circle-fill text-lg"></i> <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="print:hidden mb-5 flex items-center gap-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm font-medium">
                <i class="bi bi-exclamation-triangle-fill text-lg"></i> <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="print:hidden mb-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm">
                <p class="font-bold mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Periksa kembali isian Anda:</p>
                <ul class="list-disc ml-6">
                    <?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>
</div>

<?= $this->renderSection('scripts') ?>
</body>
</html>
