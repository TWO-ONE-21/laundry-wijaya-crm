<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$sum       = $report['summary'] ?? [];
$rows      = $report['rows'] ?? [];
$netRev    = (int) ($sum['net_revenue'] ?? 0);
$targetPct = $monthTarget > 0 ? min(999, round(($netRev / $monthTarget) * 100, 1)) : 0;
$printUrl  = site_url('owner/laporan/cetak?start_date=' . urlencode($startDate) . '&end_date=' . urlencode($endDate));
?>
<div class="space-y-6">
    <!-- Filter Rentang Tanggal & Tombol Cetak -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold">Laporan Pendapatan, Kanal Order &amp; Loyalitas Pelanggan</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Periode <?= esc(indo_date($startDate)) ?> s/d <?= esc(indo_date($endDate)) ?>.</p>
            </div>
            <a href="<?= esc($printUrl) ?>" target="_blank"
               class="px-4 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold inline-flex items-center gap-1.5 shadow-sm">
                <i class="bi bi-printer-fill"></i> Cetak Laporan Resmi / PDF
            </a>
        </div>

        <form method="get" action="<?= site_url('owner/laporan') ?>" class="flex flex-wrap items-end gap-3 text-xs">
            <div>
                <label class="block font-bold mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="<?= esc($startDate) ?>" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">
            </div>
            <div>
                <label class="block font-bold mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="<?= esc($endDate) ?>" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 font-extrabold">Tampilkan Laporan</button>
            <a href="<?= site_url('owner/laporan?start_date=' . date('Y-m-01') . '&end_date=' . date('Y-m-d')) ?>" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">Bulan Ini</a>
            <a href="<?= site_url('owner/laporan?start_date=' . date('Y-m-01', strtotime('-2 months')) . '&end_date=' . date('Y-m-d')) ?>" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">3 Bulan</a>
        </form>
    </section>

    <!-- Ringkasan Keuangan -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="text-xs font-bold text-slate-500">Pendapatan Bersih (Selesai)</div>
            <div class="text-xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1"><?= rupiah($netRev) ?></div>
            <div class="text-[11px] text-slate-400 mt-0.5"><?= (int) ($sum['total_orders'] ?? 0) ?> transaksi selesai</div>
        </article>
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="text-xs font-bold text-slate-500">Kanal Online vs Kasir Outlet</div>
            <div class="text-sm font-extrabold text-aqua-600 dark:text-aqua-400 mt-1">Online: <?= rupiah($sum['online_revenue'] ?? 0) ?></div>
            <div class="text-sm font-extrabold text-mint-600 dark:text-mint-400">Outlet Langsung: <?= rupiah($sum['walk_in_revenue'] ?? 0) ?></div>
        </article>
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="text-xs font-bold text-slate-500">Subsidi Promo &amp; Ongkir</div>
            <div class="text-sm font-extrabold text-rose-600 dark:text-rose-400 mt-1">Diskon: -<?= rupiah($sum['total_discount'] ?? 0) ?></div>
            <div class="text-xs text-slate-500">Ongkir Kurir: <?= rupiah($sum['total_shipping'] ?? 0) ?></div>
        </article>
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
            <div class="text-xs font-bold text-slate-500">Target Bulan Akhir Periode</div>
            <div class="text-xl font-extrabold text-slate-900 dark:text-white mt-1"><?= $monthTarget > 0 ? rupiah($monthTarget) : 'Belum disetel' ?></div>
            <div class="text-[11px] text-aqua-600 dark:text-aqua-400 font-bold mt-0.5"><?= $monthTarget > 0 ? $targetPct . '% tercapai terhadap periode ini' : 'Atur di Profil Outlet' ?></div>
        </article>
    </section>

    <!-- Efektivitas Promo & Segmen RFM -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <section class="lg:col-span-2 rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-3">
            <h3 class="text-base font-extrabold">Efektivitas Penggunaan Voucher &amp; Promo</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-ocean-50 dark:bg-ocean-800 uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2">Kode</th>
                            <th class="px-3 py-2">Segmen Target</th>
                            <th class="px-3 py-2 text-right">Terpakai</th>
                            <th class="px-3 py-2 text-right">Omzet Dihasilkan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                        <?php foreach ($promos as $pr): ?>
                            <tr>
                                <td class="px-3 py-2 font-extrabold text-aqua-600 dark:text-aqua-400"><?= esc($pr['code']) ?></td>
                                <td class="px-3 py-2"><?= esc($pr['target_segment']) ?></td>
                                <td class="px-3 py-2 text-right font-bold"><?= (int) ($pr['actual_used_count'] ?? $pr['used_count'] ?? 0) ?>x</td>
                                <td class="px-3 py-2 text-right font-extrabold"><?= rupiah($pr['revenue_generated'] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-2.5">
            <h3 class="text-base font-extrabold">Sebaran Segmen Pelanggan (RFM)</h3>
            <?php foreach (\App\Models\RfmAnalyticsModel::SEGMENTS as $sKey => $sMeta): ?>
                <div class="flex items-center justify-between text-xs py-1.5 border-b border-slate-100 dark:border-ocean-800 last:border-0">
                    <span class="font-bold flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full" style="background: <?= esc($sMeta['color']) ?>"></span>
                        <?= esc($sMeta['label']) ?>
                    </span>
                    <strong><?= (int) ($segments[$sKey] ?? 0) ?> member</strong>
                </div>
            <?php endforeach; ?>
        </section>
    </div>

    <!-- Tabel Transaksi Selesai Periode -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800">
            <h3 class="text-base font-extrabold">Rincian Transaksi Selesai (<?= count($rows) ?> Nota)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Faktur</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Kanal</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3 text-right">Diskon</th>
                        <th class="px-4 py-3 text-right">Total Bersih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Tidak ada transaksi selesai pada rentang tanggal ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                                <td class="px-4 py-2.5"><?= esc(indo_date($r['created_at'])) ?></td>
                                <td class="px-4 py-2.5 font-extrabold">
                                    <a href="<?= site_url('owner/transaksi/' . $r['id']) ?>" class="text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($r['invoice_code']) ?></a>
                                </td>
                                <td class="px-4 py-2.5 font-bold"><?= esc($r['customer_name'] ?: 'Pelanggan Outlet') ?></td>
                                <td class="px-4 py-2.5"><?= $r['order_channel'] === 'walk_in' ? 'Kasir Outlet' : 'Online' ?></td>
                                <td class="px-4 py-2.5"><?= esc(payment_method_label($r['payment_method'])) ?></td>
                                <td class="px-4 py-2.5 text-right text-rose-600"><?= (int) $r['discount_amount'] > 0 ? '-' . rupiah($r['discount_amount']) : '-' ?></td>
                                <td class="px-4 py-2.5 text-right font-extrabold"><?= rupiah($r['total_amount']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
