<?php $store = $store ?? store_profile_cached(); ?>
<!DOCTYPE html>
<html lang="id"
      x-data="{
          darkMode: document.documentElement.classList.contains('dark'),
          showPass: false,
          username: '<?= esc(old('username') ?? '', 'js') ?>',
          password: '',
          toggleTheme() {
              this.darkMode = !this.darkMode;
              document.documentElement.classList.toggle('dark', this.darkMode);
              localStorage.setItem('laundry_theme', this.darkMode ? 'dark' : 'light');
          }
      }"
      :class="{ 'dark': darkMode }">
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
<body class="bg-ocean-50 text-slate-900 dark:bg-ocean-950 dark:text-slate-100 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-4xl">
        <div class="flex items-center justify-between mb-4">
            <a href="<?= site_url('user/katalog') ?>" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-aqua-600 dark:hover:text-aqua-400">
                <i class="bi bi-arrow-left"></i> Lihat Katalog Layanan
            </a>
            <button type="button" @click="toggleTheme()"
                    class="p-2.5 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-slate-700 dark:text-aqua-400 shadow-xs">
                <i class="bi" :class="darkMode ? 'bi-sun-fill' : 'bi-moon-stars-fill'"></i>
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
