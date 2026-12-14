<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Penjelasan Metodologi RFM + Aksi Pengaturan -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold flex items-center gap-2">
                    <i class="bi bi-pie-chart-fill text-aqua-500"></i> Analisis Segmentasi Pelanggan (RFM) &amp; Loyalitas
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Setiap member dinilai otomatis berdasarkan <strong>Recency (1–5)</strong>, <strong>Frequency (1–5)</strong>, dan <strong>Monetary (1–5)</strong> hingga skor maksimal <strong>15</strong> sebagai panduan promosi yang tepat sasaran.
                </p>
            </div>
            <a href="<?= site_url('owner/profil#rfm-config-section') ?>" class="px-3.5 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 hover:bg-ocean-200 text-xs font-extrabold">
                <i class="bi bi-sliders mr-1"></i> Ubah Ambang Skor RFM
            </a>
        </div>

        <!-- Ambang Aktif Saat Ini -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 text-xs">
            <div class="rounded-xl p-4 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200/70 dark:border-ocean-700 space-y-2.5">
                <div class="font-extrabold text-aqua-600 dark:text-aqua-400">R &mdash; Recency (Terakhir Cuci)</div>
                <div class="space-y-1.5 text-slate-700 dark:text-slate-200">
                    <?php foreach ([5, 4, 3, 2] as $sc): ?>
                        <div class="flex items-center justify-between gap-2 py-1 px-2.5 rounded-lg bg-white/80 dark:bg-ocean-900/70 border border-slate-200/60 dark:border-ocean-700/70">
                            <span class="font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">Skor <?= $sc ?></span>
                            <strong class="whitespace-nowrap">&le; <?= (int) ($rfmConfig['recency']['s' . $sc] ?? 7) ?> hari</strong>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">Skor 1: &gt; <?= (int) ($rfmConfig['recency']['s2'] ?? 60) ?> hari</div>
            </div>

            <div class="rounded-xl p-4 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200/70 dark:border-ocean-700 space-y-2.5">
                <div class="font-extrabold text-mint-600 dark:text-mint-400">F &mdash; Frequency (Jumlah Order)</div>
                <div class="space-y-1.5 text-slate-700 dark:text-slate-200">
                    <?php foreach ([5, 4, 3, 2] as $sc): ?>
                        <div class="flex items-center justify-between gap-2 py-1 px-2.5 rounded-lg bg-white/80 dark:bg-ocean-900/70 border border-slate-200/60 dark:border-ocean-700/70">
                            <span class="font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">Skor <?= $sc ?></span>
                            <strong class="whitespace-nowrap">&ge; <?= (int) ($rfmConfig['frequency']['s' . $sc] ?? 2) ?>x selesai</strong>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">Skor 1: &lt; <?= (int) ($rfmConfig['frequency']['s2'] ?? 2) ?>x transaksi</div>
            </div>

            <div class="rounded-xl p-4 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200/70 dark:border-ocean-700 space-y-2.5">
                <div class="font-extrabold text-emerald-600 dark:text-emerald-400">M &mdash; Monetary (Total Belanja)</div>
                <div class="space-y-1.5 text-slate-700 dark:text-slate-200">
                    <?php foreach ([5, 4, 3, 2] as $sc): ?>
                        <div class="flex items-center justify-between gap-2 py-1 px-2.5 rounded-lg bg-white/80 dark:bg-ocean-900/70 border border-slate-200/60 dark:border-ocean-700/70">
                            <span class="font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">Skor <?= $sc ?></span>
                            <strong class="whitespace-nowrap">&ge; <?= rupiah($rfmConfig['monetary']['s' . $sc] ?? 30000) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-[11px] text-slate-500 dark:text-slate-400">Skor 1: &lt; <?= rupiah($rfmConfig['monetary']['s2'] ?? 30000) ?></div>
            </div>
        </div>

        <!-- 5 Kartu Filter Segmen RFM + Semua -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
            <a href="<?= site_url('owner/rfm?segmen=all') ?>"
               class="rounded-xl p-3.5 border text-xs transition flex flex-col justify-between <?= $segmen === 'all' ? 'border-aqua-500 bg-aqua-500/10 ring-1 ring-aqua-500' : 'border-slate-200 dark:border-ocean-700 hover:border-aqua-400' ?>">
                <div>
                    <div class="font-extrabold text-sm">Semua Segmen</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">Skor total 3–15</div>
                </div>
                <div class="text-[11px] text-aqua-600 dark:text-aqua-400 font-bold mt-2">Tampilkan seluruh member</div>
            </a>
            <?php foreach ($segments as $sKey => $sMeta): ?>
                <a href="<?= site_url('owner/rfm?segmen=' . $sKey) ?>"
                   class="rounded-xl p-3.5 border text-xs transition flex flex-col justify-between <?= $segmen === $sKey ? 'border-aqua-500 bg-aqua-500/10 ring-1 ring-aqua-500' : 'border-slate-200 dark:border-ocean-700 hover:border-aqua-400' ?>">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-extrabold text-sm"><?= esc($sMeta['label']) ?></span>
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: <?= esc($sMeta['color']) ?>"></span>
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Skor <?= esc($sMeta['range']) ?></div>
                    </div>
                    <div class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug mt-2"><?= esc($sMeta['action']) ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Tabel Matriks RFM Pelanggan -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Matriks Pelanggan RFM (<?= count($customers) ?> Member)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Klik nama pelanggan untuk membuka riwayat pesanan, bukti pembayaran, dan tombol tindak lanjut WhatsApp.</p>
            </div>
            <?php if ($segmen !== 'all' && isset($segments[$segmen])): ?>
                <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($segments[$segmen]['badge']) ?>">
                    Filter: <?= esc($segments[$segmen]['label']) ?>
                </span>
            <?php endif; ?>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3 text-center">R</th>
                        <th class="px-4 py-3 text-center">F</th>
                        <th class="px-4 py-3 text-center">M</th>
                        <th class="px-4 py-3 text-center">Skor</th>
                        <th class="px-4 py-3">Segmen &amp; Saran Layanan</th>
                        <th class="px-4 py-3">Total Belanja</th>
                        <th class="px-4 py-3 text-right">Hubungi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada pelanggan pada segmen ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c):
                            $waMsg = 'Halo Kak ' . $c['name'] . ', ada salam spesial dari Laundry Wijaya! Yuk manfaatkan promo member kami minggu ini.';
                        ?>
                            <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                                <td class="px-4 py-3.5">
                                    <a href="<?= site_url('owner/pelanggan/' . $c['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($c['name']) ?></a>
                                    <div class="text-[11px] text-slate-500">Terakhir cuci <?= (int) $c['recency_days'] ?> hari lalu &bull; <?= (int) $c['frequency'] ?>x</div>
                                </td>
                                <td class="px-4 py-3.5 text-center font-bold"><?= (int) $c['r_score'] ?></td>
                                <td class="px-4 py-3.5 text-center font-bold"><?= (int) $c['f_score'] ?></td>
                                <td class="px-4 py-3.5 text-center font-bold"><?= (int) $c['m_score'] ?></td>
                                <td class="px-4 py-3.5 text-center font-extrabold text-aqua-600 dark:text-aqua-400"><?= (int) $c['total_score'] ?></td>
                                <td class="px-4 py-3.5 text-xs space-y-1">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes($c['segment_badge']) ?>"><?= esc($c['segment_label']) ?></span>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 max-w-xs"><?= esc($c['segment_action']) ?></div>
                                </td>
                                <td class="px-4 py-3.5 font-extrabold whitespace-nowrap"><?= rupiah($c['monetary']) ?></td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <?php if (! empty($c['phone'])): ?>
                                            <a href="<?= esc(wa_link($c['phone'], $waMsg)) ?>" target="_blank"
                                               class="px-2.5 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white text-xs font-extrabold inline-flex items-center gap-1">
                                                <i class="bi bi-whatsapp"></i> Sapa
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= site_url('owner/pelanggan/' . $c['id']) ?>" class="px-2.5 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Leaderboard Gamifikasi PBL Lengkap -->
    <section id="leaderboard-section" class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800">
            <h2 class="text-base font-extrabold flex items-center gap-2">
                <i class="bi bi-trophy-fill text-amber-500"></i> Peringkat Pelanggan Paling Loyal
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Level keanggotaan otomatis: Bronze (&lt;8 poin), Silver (&ge;8), Gold (&ge;15), Platinum (&ge;30).</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Peringkat</th>
                        <th class="px-4 py-3">Member</th>
                        <th class="px-4 py-3">Lencana Tier</th>
                        <th class="px-4 py-3">Segmen RFM</th>
                        <th class="px-4 py-3 text-right">Poin Loyalitas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php foreach ($leaderboard as $idx => $lb): ?>
                        <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                            <td class="px-4 py-3 font-extrabold text-aqua-600 dark:text-aqua-400">#<?= $idx + 1 ?></td>
                            <td class="px-4 py-3">
                                <a href="<?= site_url('owner/pelanggan/' . $lb['id']) ?>" class="font-extrabold hover:text-aqua-600"><?= esc($lb['name']) ?></a>
                                <div class="text-[11px] text-slate-500"><?= (int) $lb['frequency'] ?>x transaksi &bull; <?= rupiah($lb['monetary']) ?></div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes($lb['tier_badge']) ?>">
                                    <i class="bi <?= esc($lb['tier_icon']) ?>"></i> <?= esc($lb['tier_label']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes($lb['segment_badge']) ?>"><?= esc($lb['segment_label']) ?></span>
                            </td>
                            <td class="px-4 py-3 text-right font-extrabold text-aqua-600 dark:text-aqua-400"><?= number_format((int) $lb['points'], 0, ',', '.') ?> Poin</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
