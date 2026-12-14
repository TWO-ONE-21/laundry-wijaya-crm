<?php
$isLoggedIn = (bool) session('is_logged_in');
$role       = $isLoggedIn ? (string) (session('user_role') ?? 'customer') : 'guest';
$canUseCart = in_array($role, ['customer', 'guest'], true);
$userName   = (string) (session('user_name') ?? 'Pengunjung');
$roleLabel  = match ($role) {
    'owner'    => 'OWNER',
    'admin'    => 'ADMIN',
    'customer' => 'MEMBER',
    default    => 'TAMU',
};
$accountUrl = $role === 'customer' ? site_url('user/profil') : site_url('akun');
?>
<header class="sticky top-0 z-30 h-16 bg-white/85 dark:bg-ocean-900/90 backdrop-blur border-b border-slate-200/80 dark:border-ocean-700 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3 no-print">
    <div class="flex items-center gap-3 min-w-0">
        <button type="button" @click="sidebarOpen = true"
                class="lg:hidden p-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 text-slate-700 dark:text-slate-200 hover:bg-ocean-100">
            <i class="bi bi-list text-xl"></i>
        </button>
        <div class="min-w-0">
            <h1 class="text-sm sm:text-base font-extrabold tracking-tight truncate"><?= esc($pageTitle ?? 'Laundry Wijaya') ?></h1>
            <p class="hidden sm:block text-[11px] text-slate-500 dark:text-slate-400 truncate">1 Mesin 1 Pelanggan &bull; Bersih, Wangi &amp; Terpantau</p>
        </div>
    </div>

    <div class="flex items-center gap-2 shrink-0">
        <?php if ($canUseCart): ?>
            <button type="button" @click="cartOpen = true"
                    class="relative inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200/80 dark:border-ocean-700 text-slate-700 dark:text-slate-200 hover:border-aqua-400 transition text-xs font-bold">
                <i class="bi bi-bag-check-fill text-aqua-600 dark:text-aqua-400 text-sm"></i>
                <span class="hidden sm:inline">Keranjang</span>
                <span x-show="cartCount > 0" x-cloak x-text="cartCount"
                      class="px-1.5 py-0.2 rounded-full text-[10px] font-extrabold bg-amber-400 text-slate-900"></span>
            </button>
        <?php endif; ?>

        <?php if ($isLoggedIn): ?>
            <!-- Real-time Notification Bell -->
            <div class="relative">
                <button type="button" @click="notifOpen = !notifOpen"
                        class="relative p-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200/80 dark:border-ocean-700 text-slate-700 dark:text-slate-200 hover:border-aqua-400 transition">
                    <i class="bi bi-bell-fill"></i>
                    <span x-show="unreadNotif > 0" x-cloak x-text="unreadNotif > 9 ? '9+' : unreadNotif"
                          class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold flex items-center justify-center shadow"></span>
                </button>

                <div x-show="notifOpen" x-cloak @click.outside="notifOpen = false" x-transition
                     class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 shadow-2xl overflow-hidden z-50">
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-ocean-800 flex items-center justify-between">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-600 dark:text-slate-300">Notifikasi</span>
                        <button type="button" x-show="unreadNotif > 0" @click="markAllNotifRead()"
                                class="text-[11px] font-bold text-aqua-600 dark:text-aqua-400 hover:underline">
                            Tandai semua dibaca
                        </button>
                    </div>
                    <div class="max-h-80 overflow-y-auto divide-y divide-slate-100 dark:divide-ocean-800">
                        <template x-if="notifItems.length === 0">
                            <div class="p-6 text-center text-xs text-slate-500 dark:text-slate-400">Belum ada notifikasi.</div>
                        </template>
                        <template x-for="n in notifItems" :key="n.id">
                            <button type="button" @click="readNotif(n)"
                                    class="w-full text-left px-4 py-3 hover:bg-ocean-50 dark:hover:bg-ocean-800/70 transition flex items-start gap-2.5"
                                    :class="Number(n.is_read) === 0 ? 'bg-sky-50/70 dark:bg-ocean-800/40' : ''">
                                <span class="w-2 h-2 rounded-full mt-1.5 shrink-0"
                                      :class="Number(n.is_read) === 0 ? 'bg-aqua-500' : 'bg-slate-300 dark:bg-ocean-700'"></span>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-extrabold text-slate-800 dark:text-slate-100 truncate" x-text="n.title"></div>
                                    <div class="text-xs text-slate-600 dark:text-slate-300 mt-0.5 line-clamp-2" x-text="n.message"></div>
                                    <div class="text-[10px] text-slate-400 mt-1" x-text="n.time_fmt"></div>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Theme Toggle -->
        <button type="button" @click="toggleTheme()"
                title="Ganti Tema Terang / Gelap"
                class="p-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200/80 dark:border-ocean-700 text-slate-700 dark:text-aqua-400 hover:border-aqua-400 transition">
            <i class="bi" :class="darkMode ? 'bi-sun-fill' : 'bi-moon-stars-fill'"></i>
        </button>

        <?php if ($isLoggedIn): ?>
            <a href="<?= $accountUrl ?>"
               class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200/80 dark:border-ocean-700 hover:border-aqua-400 transition text-xs">
                <i class="bi bi-person-circle text-aqua-600 dark:text-aqua-400 text-sm"></i>
                <span class="font-bold max-w-28 truncate"><?= esc($userName) ?></span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-extrabold bg-aqua-500/15 text-aqua-600 dark:text-aqua-400"><?= esc($roleLabel) ?></span>
            </a>
            <a href="<?= site_url('logout') ?>" title="Keluar"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-300 hover:bg-rose-100 text-xs font-bold transition">
                <i class="bi bi-box-arrow-right"></i>
                <span class="hidden sm:inline">Keluar</span>
            </a>
        <?php else: ?>
            <a href="<?= site_url('login') ?>"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold shadow-md shadow-aqua-600/20 hover:from-aqua-500 hover:to-mint-500 transition">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Masuk</span>
            </a>
        <?php endif; ?>
    </div>
</header>
