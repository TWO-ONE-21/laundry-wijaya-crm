<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$kpis        = $dashboard['kpis'] ?? [];
$lineChart   = $dashboard['line_chart'] ?? ['labels' => [], 'actual' => [], 'target' => []];
$donutChart  = $dashboard['donut_chart'] ?? ['labels' => [], 'values' => [], 'colors' => []];
$segCounts   = $dashboard['segment_counts'] ?? [];
$periodOpts  = $dashboard['period_options'] ?? [];
$recentOrds  = $dashboard['recent_orders'] ?? [];
?>
<div class="space-y-6">
    <!-- Header Analitik + Filter Periode -->
    <section class="rounded-2xl bg-gradient-to-br from-ocean-900 via-ocean-800 to-ocean-700 text-white p-6 shadow-md relative overflow-hidden">
        <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-aqua-500/15 blur-2xl pointer-events-none"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-extrabold text-aqua-300 mb-2">
                    <i class="bi bi-graph-up-arrow"></i> Ringkasan Kinerja Usaha &bull; <?= esc($store['store_name']) ?>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Ringkasan Kinerja &amp; Retensi Pelanggan</h2>
                <p class="text-xs sm:text-sm text-ocean-100 mt-1">
                    Pantau indikator utama usaha, pencapaian target bulanan, sebaran segmen RFM, serta loyalitas poin pelanggan secara terpusat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <form method="get" action="<?= site_url('owner/dashboard') ?>" class="flex items-center gap-2">
                    <label for="periode" class="text-xs font-bold text-ocean-100">Periode:</label>
                    <select id="periode" name="periode" onchange="this.form.submit()"
                            class="px-3 py-2 rounded-xl bg-white/10 border border-white/20 text-white text-xs font-bold focus:outline-none focus:ring-2 focus:ring-aqua-400">
                        <option value="all" class="text-slate-900" <?= $periode === 'all' ? 'selected' : '' ?>>Semua Periode (Total)</option>
                        <?php foreach ($periodOpts as $pKey => $pLabel): ?>
                            <option value="<?= esc($pKey) ?>" class="text-slate-900" <?= $periode === $pKey ? 'selected' : '' ?>><?= esc($pLabel) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <a href="<?= site_url('owner/laporan') ?>" class="px-3.5 py-2 rounded-xl bg-aqua-500 hover:bg-aqua-400 text-ocean-950 text-xs font-extrabold inline-flex items-center gap-1.5">
                    <i class="bi bi-printer-fill"></i> Laporan Cetak
                </a>
                <a href="<?= site_url('owner/backup-db') ?>" class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-extrabold inline-flex items-center gap-1.5">
                    <i class="bi bi-database-down"></i> Cadangkan Data (.SQL)
                </a>
            </div>
        </div>
    </section>

    <!-- 10 KPI Utama (Analytical CRM) -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Total Omzet Bersih</span>
                <i class="bi bi-cash-coin text-emerald-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1.5"><?= rupiah($kpis['total_revenue'] ?? 0) ?></div>
            <div class="text-[11px] text-slate-400 mt-0.5">Pesanan selesai periode dipilih</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Member Aktif</span>
                <i class="bi bi-people-fill text-aqua-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-1.5"><?= (int) ($kpis['active_members'] ?? 0) ?> Member</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Total anggota terdaftar</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Pelanggan Champions</span>
                <i class="bi bi-trophy-fill text-amber-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-amber-600 dark:text-amber-400 mt-1.5"><?= (int) ($kpis['champions_count'] ?? 0) ?> Orang</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Skor RFM &ge; 13 (Prioritas VIP)</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Tingkat Retensi</span>
                <i class="bi bi-arrow-repeat text-mint-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-mint-600 dark:text-mint-400 mt-1.5"><?= number_format((float) ($kpis['retention_rate'] ?? 0), 1, ',', '.') ?>%</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Member repeat order (&ge;2x cuci)</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Rata-rata CLV</span>
                <i class="bi bi-gem text-sky-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-1.5"><?= rupiah($kpis['avg_clv'] ?? 0) ?></div>
            <div class="text-[11px] text-slate-400 mt-0.5">Customer Lifetime Value</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Rata-rata Nota (AOV)</span>
                <i class="bi bi-receipt text-aqua-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-aqua-600 dark:text-aqua-400 mt-1.5"><?= rupiah($kpis['aov'] ?? 0) ?></div>
            <div class="text-[11px] text-slate-400 mt-0.5">Average Order Value selesai</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Rata-rata Skor RFM</span>
                <i class="bi bi-bar-chart-steps text-indigo-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-1.5"><?= number_format((float) ($kpis['avg_rfm_score'] ?? 0), 1, ',', '.') ?> / 15</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Tingkat keaktifan pelanggan</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Transaksi Selesai</span>
                <i class="bi bi-check2-circle text-emerald-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-1.5"><?= (int) ($kpis['completed_transactions'] ?? 0) ?> Nota</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Dari <?= (int) ($kpis['total_invoices'] ?? 0) ?> total faktur</div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Kampanye Promo Aktif</span>
                <i class="bi bi-ticket-perforated-fill text-rose-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-1.5"><?= (int) ($kpis['active_campaigns'] ?? 0) ?> Voucher</div>
            <div class="text-[11px] text-slate-400 mt-0.5"><a href="<?= site_url('owner/promo') ?>" class="text-aqua-600 dark:text-aqua-400 hover:underline">Kelola kampanye &rarr;</a></div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500 dark:text-slate-400">
                <span>Keranjang Aktif (Cart)</span>
                <i class="bi bi-cart-check-fill text-amber-500 text-base"></i>
            </div>
            <div class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-1.5"><?= (int) $activeCartCount ?> Keranjang</div>
            <div class="text-[11px] text-slate-400 mt-0.5"><a href="<?= site_url('owner/keranjang') ?>" class="text-aqua-600 dark:text-aqua-400 hover:underline">Hubungi via WhatsApp &rarr;</a></div>
        </article>
    </section>

    <!-- Chart.js: Line Omzet vs Target & Donut Segmen RFM -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <article class="lg:col-span-2 rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-base font-extrabold">Tren Pendapatan Aktual vs Target Penjualan (6 Bulan Terakhir)</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Perbandingan omzet riil pesanan selesai terhadap target bulanan yang ditetapkan Owner.</p>
                </div>
                <a href="<?= site_url('owner/profil#target-section') ?>" class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">
                    Atur Target &rarr;
                </a>
            </div>
            <div class="relative h-72">
                <canvas id="ownerRevenueChart"></canvas>
            </div>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <h3 class="text-base font-extrabold">Distribusi Segmen RFM</h3>
                    <a href="<?= site_url('owner/rfm') ?>" class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">Matriks &rarr;</a>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">Sebaran pelanggan berdasarkan skor Recency, Frequency, dan Monetary.</p>
                <div class="relative h-52">
                    <canvas id="ownerRfmDonut"></canvas>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-1.5 pt-3 border-t border-slate-100 dark:border-ocean-800 text-[11px]">
                <?php foreach (\App\Models\RfmAnalyticsModel::SEGMENTS as $segKey => $segMeta): ?>
                    <a href="<?= site_url('owner/rfm?segmen=' . $segKey) ?>" class="flex items-center justify-between px-2 py-1 rounded-lg bg-ocean-50/70 dark:bg-ocean-800/60 hover:bg-ocean-100 dark:hover:bg-ocean-800">
                        <span class="truncate font-bold flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full shrink-0" style="background: <?= esc($segMeta['color']) ?>"></span>
                            <?= esc($segMeta['label']) ?>
                        </span>
                        <strong class="ml-1"><?= (int) ($segCounts[$segKey] ?? 0) ?></strong>
                    </a>
                <?php endforeach; ?>
            </div>
        </article>
    </section>

    <!-- Leaderboard PBL Top 5 & Ulasan Terbaru -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-extrabold flex items-center gap-2">
                        <i class="bi bi-award-fill text-aqua-500"></i> Pelanggan Paling Loyal (Top 5)
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Program Poin: 1 poin tiap kelipatan Rp 10.000 cucian selesai.</p>
                </div>
                <a href="<?= site_url('owner/rfm#leaderboard-section') ?>" class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-ocean-800">
                <?php foreach ($leaderboard as $idx => $lb): ?>
                    <div class="py-2.5 flex items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-7 h-7 rounded-xl <?= $idx === 0 ? 'bg-amber-500 text-slate-950' : ($idx === 1 ? 'bg-slate-300 text-slate-900' : 'bg-ocean-100 dark:bg-ocean-800 text-slate-700 dark:text-slate-200') ?> font-extrabold flex items-center justify-center shrink-0">
                                #<?= $idx + 1 ?>
                            </span>
                            <div class="min-w-0">
                                <a href="<?= site_url('owner/pelanggan/' . $lb['id']) ?>" class="font-extrabold hover:text-aqua-600 truncate block"><?= esc($lb['name']) ?></a>
                                <span class="text-[11px] text-slate-500"><?= esc($lb['segment_label']) ?> &bull; <?= (int) $lb['frequency'] ?>x transaksi</span>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="font-extrabold text-aqua-600 dark:text-aqua-400"><?= number_format((int) $lb['points'], 0, ',', '.') ?> Poin</div>
                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes($lb['tier_badge']) ?>"><?= esc($lb['tier_label']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>

        <?= view('shared/recent_reviews_card', [
            'ratingSummary' => $ratingSummary,
            'recentReviews' => $recentReviews,
            'baseRoute'     => 'owner',
        ]) ?>
    </section>

    <!-- 4 Indikator Analisis Pelanggan E-CRM (Poin 5) -->
    <?= view('shared/executive_indicators_card', ['baseRoute' => 'owner', 'indicators' => $indicators]) ?>

    <!-- Transaksi Terbaru -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-extrabold">6 Transaksi Terbaru Masuk</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Klik nama pelanggan atau ikon bukti bayar untuk memperbesar foto bukti transfer.</p>
            </div>
            <a href="<?= site_url('owner/transaksi') ?>" class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">Semua Transaksi &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Faktur</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php foreach ($recentOrds as $ord):
                        $st       = order_status_badge($ord['status']);
                        $pst      = order_payment_badge($ord);
                        $proof    = (string) ($ord['payment_proof'] ?? '');
                        $proofUrl = $proof !== '' ? base_url($proof) : '';
                        $proofExt = $proof !== '' ? strtolower(pathinfo($proof, PATHINFO_EXTENSION)) : '';
                        $isImg    = in_array($proofExt, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true);
                    ?>
                        <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="<?= site_url('owner/transaksi/' . $ord['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($ord['invoice_code']) ?></a>
                                <div class="text-[11px] text-slate-500"><?= esc(indo_date($ord['created_at'], true)) ?></div>
                            </td>
                            <td class="px-4 py-3 text-xs whitespace-nowrap">
                                <?php if ($proofUrl !== '' && $isImg): ?>
                                    <button type="button"
                                            data-lightbox-src="<?= esc($proofUrl) ?>"
                                            data-lightbox-title="Bukti Pembayaran <?= esc($ord['invoice_code']) ?>"
                                            data-lightbox-subtitle="<?= esc($ord['customer_name'] ?: 'Pelanggan') ?> • <?= rupiah($ord['total_amount']) ?>"
                                            data-lightbox-url="<?= site_url('owner/transaksi/' . $ord['id']) ?>"
                                            class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline inline-flex items-center gap-1.5 text-left">
                                        <span><?= esc($ord['customer_name'] ?: 'Pelanggan Outlet') ?></span>
                                        <i class="bi bi-image shrink-0"></i>
                                    </button>
                                <?php elseif (! empty($ord['user_id'])): ?>
                                    <a href="<?= site_url('owner/pelanggan/' . $ord['user_id']) ?>" class="font-extrabold hover:text-aqua-600"><?= esc($ord['customer_name'] ?: 'Member') ?></a>
                                <?php else: ?>
                                    <span class="font-bold"><?= esc($ord['customer_name'] ?: 'Pelanggan Outlet') ?></span>
                                <?php endif; ?>
                                <div class="text-[11px] text-slate-500"><?= $ord['order_channel'] === 'walk_in' ? 'Kasir Outlet' : 'Online' ?></div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="flex flex-col items-start gap-1">
                                    <strong class="whitespace-nowrap"><?= esc(payment_method_label($ord['payment_method'])) ?></strong>
                                    <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes($pst['badge']) ?>"><?= esc($pst['label']) ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-extrabold whitespace-nowrap"><?= rupiah($ord['total_amount']) ?></td>
                            <td class="px-4 py-3 whitespace-nowrap"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-[11px] font-extrabold border <?= badge_classes($st['badge']) ?>"><?= esc($st['label']) ?></span></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="<?= site_url('owner/transaksi/' . $ord['id']) ?>" class="inline-block px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 hover:bg-ocean-200 dark:hover:bg-ocean-700 text-xs font-bold">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const lineData  = <?= json_encode($lineChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const donutData = <?= json_encode($donutChart, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    let revChart = null;
    let rfmChart = null;

    function themePalette(isDark) {
        return {
            text: isDark ? '#CBD5E1' : '#475569',
            grid: isDark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(15, 23, 42, 0.08)',
            cardBg: isDark ? '#081523' : '#FFFFFF',
        };
    }

    function renderCharts() {
        if (typeof Chart === 'undefined') return;
        const isDark = document.documentElement.classList.contains('dark');
        const pal = themePalette(isDark);

        const revCtx = document.getElementById('ownerRevenueChart');
        if (revCtx) {
            if (revChart) revChart.destroy();
            revChart = new Chart(revCtx, {
                type: 'line',
                data: {
                    labels: lineData.labels || [],
                    datasets: [
                        {
                            label: 'Omzet Aktual',
                            data: lineData.actual || [],
                            borderColor: '#0EA5E9',
                            backgroundColor: 'rgba(14, 165, 233, 0.16)',
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: '#0EA5E9',
                        },
                        {
                            label: 'Target Penjualan',
                            data: lineData.target || [],
                            borderColor: '#14B8A6',
                            borderDash: [6, 5],
                            borderWidth: 2,
                            tension: 0.25,
                            fill: false,
                            pointRadius: 3,
                            pointBackgroundColor: '#14B8A6',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { labels: { color: pal.text, font: { family: 'Plus Jakarta Sans', weight: '600', size: 12 } } },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ctx.dataset.label + ': Rp ' + Number(ctx.parsed.y || 0).toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        x: { ticks: { color: pal.text }, grid: { color: pal.grid } },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: pal.text,
                                callback: (v) => 'Rp ' + (Number(v) / 1000000).toFixed(1).replace('.', ',') + ' jt'
                            },
                            grid: { color: pal.grid }
                        }
                    }
                }
            });
        }

        const rfmCtx = document.getElementById('ownerRfmDonut');
        if (rfmCtx) {
            if (rfmChart) rfmChart.destroy();
            rfmChart = new Chart(rfmCtx, {
                type: 'doughnut',
                data: {
                    labels: donutData.labels || [],
                    datasets: [{
                        data: donutData.values || [],
                        backgroundColor: donutData.colors || [],
                        borderColor: pal.cardBg,
                        borderWidth: 3,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', renderCharts);
    window.addEventListener('laundry-theme-changed', renderCharts);
})();
</script>
<?= $this->endSection() ?>
