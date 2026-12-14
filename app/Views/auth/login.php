<?php $store = $store ?? store_profile_cached(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login - Laundry Wijaya') ?></title>
    <script>
        (function () {
            const saved = localStorage.getItem('laundry_theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
            window.__lwToggleTheme = function () {
                const isDark = !document.documentElement.classList.contains('dark');
                document.documentElement.classList.toggle('dark', isDark);
                localStorage.setItem('laundry_theme', isDark ? 'dark' : 'light');
            };
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap-icons/bootstrap-icons.css') ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        ocean: { 50: '#F2F7FB', 100: '#E2EFF8', 700: '#10283E', 800: '#0B1D2E', 900: '#081523', 950: '#06131F' },
                        aqua: { 300: '#7DD3FC', 400: '#38BDF8', 500: '#0EA5E9', 600: '#0284C7' },
                        mint: { 400: '#2DD4BF', 500: '#14B8A6', 600: '#0D9488' }
                    }
                }
            }
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body x-data="{ showPass: false, username: '<?= esc(old('username') ?? '', 'js') ?>', password: '' }"
      class="bg-ocean-50 text-slate-900 dark:bg-ocean-950 dark:text-slate-100 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-4xl">
        <div class="flex items-center justify-between mb-4">
            <a href="<?= site_url('user/katalog') ?>" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-aqua-600 dark:hover:text-aqua-400">
                <i class="bi bi-arrow-left"></i> Lihat Katalog Layanan
            </a>
            <button type="button" onclick="window.__lwToggleTheme && window.__lwToggleTheme()"
                    title="Ganti Tema Terang / Gelap"
                    aria-label="Ganti Tema Terang / Gelap"
                    class="w-9 h-9 inline-flex items-center justify-center rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-slate-700 dark:text-aqua-400 shadow-xs">
                <svg class="w-4 h-4 dark:hidden" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path d="M6 .278a.77.77 0 0 1 .08.858 7.2 7.2 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277q.792-.001 1.533-.16a.79.79 0 0 1 .81.316.73.73 0 0 1-.031.893A8.35 8.35 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.75.75 0 0 1 6 .278"/>
                    <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.73 1.73 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.73 1.73 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.73 1.73 0 0 0 1.097-1.097zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
                </svg>
                <svg class="w-4 h-4 hidden dark:block" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8M8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0m0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13m8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5M3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8m10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0m-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0m9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707M4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708"/>
                </svg>
            </button>
        </div>

        <div class="rounded-3xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
            <?= $this->include('auth/_brand_panel') ?>

            <div class="p-8 sm:p-10 flex flex-col justify-center">
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold tracking-tight">Masuk ke Akun</h1>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Gunakan username atau email terdaftar Anda.</p>
                </div>

                <?php if ($msg = session()->getFlashdata('success')): ?>
                    <div class="mb-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 px-3.5 py-2.5 text-xs font-semibold text-emerald-800 dark:text-emerald-200">
                        <i class="bi bi-check-circle-fill mr-1"></i> <?= esc($msg) ?>
                    </div>
                <?php endif; ?>
                <?php if ($err = session()->getFlashdata('error')): ?>
                    <div class="mb-4 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 px-3.5 py-2.5 text-xs font-semibold text-rose-800 dark:text-rose-200">
                        <i class="bi bi-exclamation-triangle-fill mr-1"></i> <?= esc($err) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('login') ?>" method="post" class="space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label for="username" class="block text-xs font-bold mb-1.5 text-slate-700 dark:text-slate-300">Username atau Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400"><i class="bi bi-person"></i></span>
                            <input type="text" id="username" name="username" x-model="username" required autofocus
                                   placeholder="Masukkan username atau email"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm focus:outline-none focus:ring-2 focus:ring-aqua-500">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold mb-1.5 text-slate-700 dark:text-slate-300">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400"><i class="bi bi-lock"></i></span>
                            <input :type="showPass ? 'text' : 'password'" id="password" name="password" x-model="password" required
                                   placeholder="Masukkan password"
                                   class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm focus:outline-none focus:ring-2 focus:ring-aqua-500">
                            <button type="button" @click="showPass = !showPass"
                                    class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-aqua-500">
                                <i class="bi" :class="showPass ? 'bi-eye-slash' : 'bi-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 hover:from-aqua-500 hover:to-mint-500 text-white font-extrabold text-sm shadow-lg shadow-aqua-600/25 transition">
                        <i class="bi bi-box-arrow-in-right mr-1"></i> LOGIN
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">
                    Belum punya akun pelanggan?
                    <a href="<?= site_url('register') ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">Daftar Member</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
