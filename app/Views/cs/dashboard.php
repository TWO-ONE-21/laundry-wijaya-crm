<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Hero Panel CS / Sales -->
    <section class="rounded-2xl bg-gradient-to-br from-ocean-900 via-ocean-800 to-ocean-700 text-white p-6 shadow-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-extrabold text-mint-400 mb-2">
                    <i class="bi bi-headset"></i> Panel Kerja CS &amp; Penjualan
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Halo, <?= esc(session('user_name') ?? 'CS / Sales') ?>!</h2>
                <p class="text-xs sm:text-sm text-ocean-100 mt-1">
                    Kelola komunikasi pelanggan, tindak lanjuti prospek penjualan, tangani tiket komplain, dan pantau pesan omnichannel dari satu dashboard.
                </p>
            </div>
            <a href="<?= site_url('cs/log-aktivitas') ?>"
               class="px-4 py-2.5 rounded-xl bg-aqua-500 hover:bg-aqua-400 text-ocean-950 text-xs font-extrabold inline-flex items-center gap-2 shrink-0">
                <i class="bi bi-activity"></i> Log Aktivitas
            </a>
        </div>
    </section>

    <!-- KPI Ringkas CS / Sales -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Member Aktif</span>
                <i class="bi bi-people-fill text-aqua-500 text-base"></i>
            </div>
            <div class="text-2xl font-extrabold mt-2"><?= (int) $totalCustomers ?> Orang</div>
            <div class="text-[11px] text-slate-400 mt-1">Database pelanggan terdaftar</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Cucian Dalam Proses</span>
                <i class="bi bi-basket2-fill text-mint-500 text-base"></i>
            </div>
            <div class="text-2xl font-extrabold mt-2"><?= (int) $pendingOrders ?> Nota</div>
            <div class="text-[11px] text-slate-400 mt-1">Sedang diproses di outlet</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Komplain Aktif</span>
                <i class="bi bi-life-preserver text-amber-500 text-base"></i>
            </div>
            <div class="text-2xl font-extrabold mt-2"><?= (int) $openComplaints ?> Tiket</div>
            <div class="text-[11px] text-slate-400 mt-1">Terbuka &amp; dalam penanganan</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Pesan Omnichannel</span>
                <i class="bi bi-chat-dots-fill text-indigo-500 text-base"></i>
            </div>
            <div class="text-2xl font-extrabold mt-2"><?= (int) $unreadInbox ?> Pesan</div>
            <div class="text-[11px] text-slate-400 mt-1">Menunggu balasan CS</div>
        </article>
    </section>

    <!-- Aktivitas CS Terakhir -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold">Aktivitas CS / Sales Terakhir</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Jejak audit sesi dan tindak lanjut yang dilakukan tim CS.</p>
            </div>
            <a href="<?= site_url('cs/log-aktivitas') ?>" class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">Lihat semua &rarr;</a>
        </div>

        <?php if (empty($recentLogs)): ?>
            <div class="p-6 text-center text-xs text-slate-500 rounded-xl bg-ocean-50 dark:bg-ocean-800/50">
                Belum ada riwayat aktivitas CS yang tercatat.
            </div>
        <?php else: ?>
            <div class="divide-y divide-slate-100 dark:divide-ocean-800">
                <?php foreach ($recentLogs as $l): ?>
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="font-extrabold text-slate-800 dark:text-slate-100"><?= esc($l['actor_name']) ?></span>
                            <span class="text-slate-500"> — <?= esc($l['description']) ?></span>
                        </div>
                        <span class="text-[11px] text-slate-400 whitespace-nowrap"><?= esc(indo_date($l['created_at'] ?? null, true)) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?= $this->endSection() ?>
