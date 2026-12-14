<?php
$isLoggedIn = (bool) session('is_logged_in');
$role       = $isLoggedIn ? (string) (session('user_role') ?? 'customer') : 'guest';
$uri        = trim(uri_string(), '/');
$store      = store_profile_cached();

$linkClass = static function (string $prefix) use ($uri): string {
    $active = str_starts_with($uri, $prefix);
    return $active
        ? 'bg-gradient-to-r from-aqua-600 to-mint-600 text-white shadow-md shadow-aqua-600/20'
        : 'text-slate-600 dark:text-slate-300 hover:bg-ocean-100/70 dark:hover:bg-ocean-800/80 hover:text-ocean-900 dark:hover:text-white';
};
?>
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-ocean-900 border-r border-slate-200/80 dark:border-ocean-700 flex flex-col transition-transform duration-200 no-print">

    <!-- Brand -->
    <div class="h-16 px-4 border-b border-slate-200/80 dark:border-ocean-700 flex items-center justify-between gap-2 shrink-0">
        <a href="<?= role_home_url($role) ?>" class="flex items-center gap-3 min-w-0">
            <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-aqua-500 to-mint-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-aqua-500/25">
                <i class="bi bi-droplet-half text-lg"></i>
            </span>
            <div class="min-w-0">
                <div class="font-extrabold text-sm truncate tracking-tight"><?= esc($store['store_name']) ?></div>
                <div class="text-[11px] font-semibold text-aqua-600 dark:text-aqua-400 truncate"><?= in_array($role, ['owner', 'admin', 'cs'], true) ? 'Manajemen Outlet' : '1 Mesin 1 Pelanggan' ?></div>
            </div>
        </a>
        <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 dark:hover:bg-ocean-800">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm font-semibold" aria-label="Navigasi Utama">
        <?php if ($role === 'owner'): ?>
            <div class="px-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Ringkasan Bisnis</div>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/dashboard') ?>" href="<?= site_url('owner/dashboard') ?>"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard Utama</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/rfm') ?>" href="<?= site_url('owner/rfm') ?>"><i class="bi bi-pie-chart-fill"></i><span>Analisis Pelanggan (RFM)</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/pelanggan') ?>" href="<?= site_url('owner/pelanggan') ?>"><i class="bi bi-people-fill"></i><span>Data Pelanggan</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/interaksi') ?>" href="<?= site_url('owner/interaksi') ?>"><i class="bi bi-chat-left-text-fill"></i><span>Jejak Interaksi</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/pipeline') ?>" href="<?= site_url('owner/pipeline') ?>"><i class="bi bi-kanban-fill"></i><span>Sales Pipeline</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/keranjang') ?>" href="<?= site_url('owner/keranjang') ?>"><i class="bi bi-cart-check-fill"></i><span>Keranjang Pelanggan</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/transaksi') ?>" href="<?= site_url('owner/transaksi') ?>"><i class="bi bi-receipt-cutoff"></i><span>Transaksi &amp; Cucian</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/layanan') ?>" href="<?= site_url('owner/layanan') ?>"><i class="bi bi-basket2-fill"></i><span>Layanan &amp; Tarif</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/promo') ?>" href="<?= site_url('owner/promo') ?>"><i class="bi bi-ticket-perforated-fill"></i><span>Promo &amp; Voucher</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/komplain') ?>" href="<?= site_url('owner/komplain') ?>"><i class="bi bi-life-preserver"></i><span>Tiket Komplain</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/inbox') ?>" href="<?= site_url('owner/inbox') ?>"><i class="bi bi-inbox-fill"></i><span>Omnichannel Inbox</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/otomatisasi') ?>" href="<?= site_url('owner/otomatisasi') ?>"><i class="bi bi-robot"></i><span>Otomatisasi Email</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/ulasan') ?>" href="<?= site_url('owner/ulasan') ?>"><i class="bi bi-star-fill"></i><span>Rating &amp; Ulasan</span></a>

            <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Pengaturan, Keamanan &amp; Laporan</div>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/staff') ?>" href="<?= site_url('owner/staff') ?>"><i class="bi bi-shield-lock-fill"></i><span>Kelola Staff (Admin / CS)</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/log-aktivitas') ?>" href="<?= site_url('owner/log-aktivitas') ?>"><i class="bi bi-activity"></i><span>Log Aktivitas</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/profil') ?>" href="<?= site_url('owner/profil') ?>"><i class="bi bi-sliders"></i><span>Profil Usaha &amp; Data</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('owner/laporan') ?>" href="<?= site_url('owner/laporan') ?>"><i class="bi bi-printer-fill"></i><span>Laporan Penjualan</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('dokumentasi') ?>" href="<?= site_url('dokumentasi') ?>"><i class="bi bi-images"></i><span>Dokumentasi UMKM</span></a>

        <?php elseif ($role === 'admin'): ?>
            <div class="px-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Operasional Harian</div>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/dashboard') ?>" href="<?= site_url('admin/dashboard') ?>"><i class="bi bi-speedometer2"></i><span>Dashboard Operasional</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/kasir') ?>" href="<?= site_url('admin/kasir') ?>"><i class="bi bi-calculator-fill"></i><span>Kasir Langsung (POS)</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/transaksi') ?>" href="<?= site_url('admin/transaksi') ?>"><i class="bi bi-clipboard-check-fill"></i><span>Pesanan &amp; Proses Cucian</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/layanan') ?>" href="<?= site_url('admin/layanan') ?>"><i class="bi bi-basket2-fill"></i><span>Layanan &amp; Tarif</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/pelanggan') ?>" href="<?= site_url('admin/pelanggan') ?>"><i class="bi bi-people-fill"></i><span>Data Pelanggan</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/interaksi') ?>" href="<?= site_url('admin/interaksi') ?>"><i class="bi bi-chat-left-text-fill"></i><span>Jejak Interaksi</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/pipeline') ?>" href="<?= site_url('admin/pipeline') ?>"><i class="bi bi-kanban-fill"></i><span>Sales Pipeline</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/keranjang') ?>" href="<?= site_url('admin/keranjang') ?>"><i class="bi bi-cart-check-fill"></i><span>Keranjang Pelanggan</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/promo') ?>" href="<?= site_url('admin/promo') ?>"><i class="bi bi-ticket-perforated-fill"></i><span>Promo &amp; Voucher</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/komplain') ?>" href="<?= site_url('admin/komplain') ?>"><i class="bi bi-life-preserver"></i><span>Tiket Komplain</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/inbox') ?>" href="<?= site_url('admin/inbox') ?>"><i class="bi bi-inbox-fill"></i><span>Omnichannel Inbox</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/otomatisasi') ?>" href="<?= site_url('admin/otomatisasi') ?>"><i class="bi bi-robot"></i><span>Otomatisasi Email</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/ulasan') ?>" href="<?= site_url('admin/ulasan') ?>"><i class="bi bi-star-fill"></i><span>Rating &amp; Ulasan</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('admin/log-aktivitas') ?>" href="<?= site_url('admin/log-aktivitas') ?>"><i class="bi bi-activity"></i><span>Log Aktivitas</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('dokumentasi') ?>" href="<?= site_url('dokumentasi') ?>"><i class="bi bi-images"></i><span>Dokumentasi UMKM</span></a>

        <?php elseif ($role === 'cs'): ?>
            <div class="px-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Layanan CS &amp; Sales</div>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('cs/dashboard') ?>" href="<?= site_url('cs/dashboard') ?>"><i class="bi bi-headset"></i><span>Dashboard CS / Sales</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('cs/pelanggan') ?>" href="<?= site_url('cs/pelanggan') ?>"><i class="bi bi-people-fill"></i><span>Data Pelanggan</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('cs/interaksi') ?>" href="<?= site_url('cs/interaksi') ?>"><i class="bi bi-chat-left-text-fill"></i><span>Jejak Interaksi</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('cs/pipeline') ?>" href="<?= site_url('cs/pipeline') ?>"><i class="bi bi-kanban-fill"></i><span>Sales Pipeline</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('cs/komplain') ?>" href="<?= site_url('cs/komplain') ?>"><i class="bi bi-life-preserver"></i><span>Tiket Komplain</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('cs/inbox') ?>" href="<?= site_url('cs/inbox') ?>"><i class="bi bi-inbox-fill"></i><span>Omnichannel Inbox</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('cs/log-aktivitas') ?>" href="<?= site_url('cs/log-aktivitas') ?>"><i class="bi bi-activity"></i><span>Log Aktivitas</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('dokumentasi') ?>" href="<?= site_url('dokumentasi') ?>"><i class="bi bi-images"></i><span>Dokumentasi UMKM</span></a>

        <?php else: ?>
            <div class="px-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400"><?= $role === 'customer' ? 'Portal Member' : 'Layanan Online' ?></div>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('user/katalog') ?>" href="<?= site_url('user/katalog') ?>"><i class="bi bi-stars"></i><span>Katalog Layanan</span></a>
            <a class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition <?= $linkClass('user/checkout') ?>" href="<?= site_url('user/checkout') ?>">
                <span class="flex items-center gap-3"><i class="bi bi-bag-check-fill"></i><span>Keranjang &amp; Checkout</span></span>
                <span x-show="cartCount > 0" x-cloak x-text="cartCount" class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-amber-400 text-slate-900"></span>
            </a>
            <?php if ($role === 'customer'): ?>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('user/pesanan') ?>" href="<?= site_url('user/pesanan') ?>"><i class="bi bi-box-seam-fill"></i><span>Pesanan &amp; Status Cucian</span></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('user/komplain') ?>" href="<?= site_url('user/komplain') ?>"><i class="bi bi-life-preserver"></i><span>Komplain &amp; Bantuan</span></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('user/promo') ?>" href="<?= site_url('user/promo') ?>"><i class="bi bi-ticket-perforated-fill"></i><span>Promo &amp; Voucher</span></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('user/profil') ?>" href="<?= site_url('user/profil') ?>"><i class="bi bi-person-badge-fill"></i><span>Profil, Poin &amp; Riwayat</span></a>
            <?php endif; ?>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('user/ulasan') ?>" href="<?= site_url('user/ulasan') ?>"><i class="bi bi-chat-heart-fill"></i><span>Ulasan Pelanggan</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('user/dokumentasi') ?>" href="<?= site_url('user/dokumentasi') ?>"><i class="bi bi-images"></i><span>Dokumentasi UMKM</span></a>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('kontak') ?>" href="<?= site_url('kontak') ?>"><i class="bi bi-envelope-paper-fill"></i><span>Hubungi Kami</span></a>

            <?php if ($role === 'guest'): ?>
                <div class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Akun Member</div>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('login') ?>" href="<?= site_url('login') ?>"><i class="bi bi-box-arrow-in-right"></i><span>Masuk / Login</span></a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?= $linkClass('register') ?>" href="<?= site_url('register') ?>"><i class="bi bi-person-plus-fill"></i><span>Daftar Member</span></a>
            <?php endif; ?>
        <?php endif; ?>
    </nav>

    <!-- Footer Outlet Info -->
    <div class="p-4 border-t border-slate-200/80 dark:border-ocean-700 text-xs text-slate-500 dark:text-slate-400 space-y-1 shrink-0">
        <div class="font-bold text-slate-700 dark:text-slate-200 truncate"><i class="bi bi-geo-alt-fill text-aqua-500"></i> Simpang Desa Gajah</div>
        <div><i class="bi bi-clock"></i> <?= esc($store['operating_hours']) ?></div>
    </div>
</aside>
