<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Direktori Pelanggan Member (<?= count($customers) ?>)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Klik nama pelanggan untuk memeriksa riwayat cucian, total CLV, skor RFM, dan galeri bukti pembayarannya.</p>
            </div>
            <a href="<?= site_url('owner/rfm') ?>" class="px-3.5 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-extrabold">
                <i class="bi bi-pie-chart-fill mr-1"></i> Lihat Matriks RFM
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Kontak</th>
                        <th class="px-4 py-3">Segmen RFM &amp; Level</th>
                        <th class="px-4 py-3">Frekuensi</th>
                        <th class="px-4 py-3">Total Belanja</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada member terdaftar.</td></tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                            <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                                <td class="px-4 py-3.5">
                                    <a href="<?= site_url('owner/pelanggan/' . $c['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($c['name']) ?></a>
                                    <div class="text-[11px] text-slate-500">@<?= esc($c['username']) ?> &bull; <?= esc($c['address'] ?: '-') ?></div>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    <div><?= esc($c['phone'] ?: '-') ?></div>
                                    <div class="text-slate-500"><?= esc($c['email']) ?></div>
                                </td>
                                <td class="px-4 py-3.5 text-xs space-y-1">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes($c['segment_badge']) ?>"><?= esc($c['segment_label']) ?></span>
                                    <div class="text-[11px] font-bold text-slate-500">Skor <?= (int) $c['total_score'] ?>/15 &bull; <?= (int) $c['points'] ?> Poin (<?= esc($c['tier_label']) ?>)</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs font-bold whitespace-nowrap"><?= (int) $c['frequency'] ?>x (<?= (int) $c['recency_days'] ?>h lalu)</td>
                                <td class="px-4 py-3.5 font-extrabold whitespace-nowrap"><?= rupiah($c['monetary']) ?></td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <a href="<?= site_url('owner/pelanggan/' . $c['id']) ?>" class="px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 hover:bg-ocean-200 text-xs font-bold">
                                        Detail &amp; Bukti
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
