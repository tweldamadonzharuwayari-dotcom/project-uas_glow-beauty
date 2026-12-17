<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Glow Beauty</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] } } } };</script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        .field{width:100%;border-radius:.85rem;border:1px solid #fecdd3;background:#fff;padding:.7rem .95rem;font-size:.9rem;outline:none;transition:.15s}
        .field:focus{border-color:#f43f5e;box-shadow:0 0 0 4px rgba(244,63,94,.12)}
    </style>
</head>
<body class="font-sans text-slate-700 min-h-screen grid place-items-center p-5 bg-gradient-to-br from-rose-100 via-white to-fuchsia-100">

<div class="w-full max-w-sm">
    <div class="text-center mb-7">
        <span class="inline-grid place-items-center w-16 h-16 rounded-3xl bg-gradient-to-br from-rose-500 to-fuchsia-500 text-white text-3xl shadow-xl shadow-fuchsia-300/50">
            <i class="bi bi-stars"></i>
        </span>
        <h1 class="mt-4 text-2xl font-extrabold text-slate-800">Glow Beauty</h1>
        <p class="text-sm text-rose-400 font-medium">Store Management</p>
    </div>

    <div class="bg-white/85 backdrop-blur rounded-3xl border border-rose-100 shadow-xl shadow-rose-200/50 p-7">
        <h2 class="font-extrabold text-lg text-slate-800">Masuk ke akun Anda</h2>
        <p class="text-sm text-slate-400 mb-5">Gunakan username dan password dari admin.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 flex items-start gap-2 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm font-medium">
                <i class="bi bi-exclamation-triangle-fill mt-0.5"></i> <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm font-medium">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('login') ?>" class="space-y-4" x-data="{ lihat: false }">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-semibold mb-1.5" for="username">Username</label>
                <input id="username" name="username" class="field" autocomplete="username" autofocus required
                       value="<?= esc((string) session()->getFlashdata('username')) ?>">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5" for="password">Password</label>
                <div class="relative">
                    <input id="password" name="password" :type="lihat ? 'text' : 'password'" class="field !pr-11" autocomplete="current-password" required>
                    <button type="button" @click="lihat = !lihat" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-500" tabindex="-1">
                        <i class="bi" :class="lihat ? 'bi-eye-slash' : 'bi-eye'"></i>
                    </button>
                </div>
            </div>
            <button class="w-full rounded-2xl py-3 font-bold text-white bg-gradient-to-r from-rose-500 to-fuchsia-500 shadow-lg shadow-fuchsia-300/50 hover:brightness-105 transition">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>
    </div>
    <p class="text-[11px] text-slate-400 text-center mt-5">Glow Beauty © <?= date('Y') ?></p>
</div>
</body>
</html>
