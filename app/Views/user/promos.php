<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <?php if ($rfm):
        $custCat = $rfm['customer_category'] ?? 'Baru';
    ?>
        <section class="rounded-2xl p-6 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-white <?= $custCat === 'VIP'
            ? 'bg-gradient-to-r from-amber-700 via-amber-600 to-ocean-800'
            : 'bg-gradient-to-r from-ocean-900 to-ocean-700' ?>">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-white/15 text-white border border-white/25">
                        Kategori Member: <?= esc($custCat) ?>
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-aqua-500/20 text-aqua-200 border border-aqua-400/30">
                        Segmen RFM: <?= esc($rfm['segment_label']) ?>
                    </span>
                </div>
                <h2 class="text-xl font-extrabold mt-2">
                    <?= $custCat === 'VIP' ? 'Keuntungan Eksklusif Pelanggan VIP' : ($custCat === 'Loyal' ? 'Voucher Apresiasi Member Loyal' : 'Paket Sambutan & Promo Member Baru') ?>
                </h2>
                <p class="text-xs text-slate-100 mt-1">
                    Level Anda: <strong><?= esc($rfm['tier_label']) ?></strong> &bull;
                    Total Poin: <strong><?= (int) $rfm['points'] ?> Poin Loyalitas</strong>.
                    <?= $custCat === 'VIP' ? 'Sebagai VIP, voucher diskon tertinggi (CHAMP20) aktif otomatis untuk akun Anda.' : 'Semakin rutin mencuci, semakin besar promo eksklusif yang terbuka.' ?>
                </p>
            </div>
            <a href="<?= site_url('user/katalog') ?>" class="shrink-0 px-4 py-2.5 rounded-xl bg-gradient-to-r from-aqua-500 to-mint-500 text-white text-xs font-extrabold">
                Gunakan Voucher Sekarang
            </a>
        </section>
    <?php endif; ?>

    <section class="space-y-3">
        <h2 class="text-base font-extrabold">Promo yang Bisa Anda Pakai Saat Ini</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($eligiblePromos as $pr): ?>
                <article class="rounded-2xl bg-white dark:bg-ocean-900 border-2 border-aqua-400/60 p-5 shadow-sm flex flex-col justify-between space-y-3">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-xl bg-aqua-500/15 text-aqua-600 dark:text-aqua-400 font-extrabold text-sm tracking-wide"><?= esc($pr['code']) ?></span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes('success') ?>">Tersedia</span>
                        </div>
                        <h3 class="font-extrabold text-sm"><?= esc($pr['title']) ?></h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400"><?= esc($pr['description']) ?></p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 dark:border-ocean-800 flex items-center justify-between gap-2 text-xs">
                        <div>
                            <div class="font-extrabold text-mint-600 dark:text-mint-400">
                                <?= $pr['discount_type'] === 'percent' ? 'Diskon ' . $pr['discount_value'] . '%' : 'Potongan ' . rupiah($pr['discount_value']) ?>
                            </div>
                            <div class="text-[11px] text-slate-400">Min. transaksi <?= rupiah($pr['min_purchase']) ?></div>
                        </div>
                        <button type="button" data-copy-code="<?= esc($pr['code']) ?>"
                                class="px-3 py-1.5 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 font-extrabold">
                            <i class="bi bi-copy"></i> Salin
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="space-y-3">
        <h2 class="text-base font-extrabold">Program Promo Laundry Wijaya</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($allPromos as $pr): ?>
                <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-sm text-aqua-600 dark:text-aqua-400"><?= esc($pr['code']) ?></strong>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes('info') ?>">
                            <?= esc($segmentLabels[$pr['target_segment']] ?? $pr['target_segment']) ?>
                        </span>
                    </div>
                    <div class="font-bold text-sm"><?= esc($pr['title']) ?></div>
                    <p class="text-xs text-slate-500 dark:text-slate-400"><?= esc($pr['description']) ?></p>
                    <div class="text-[11px] text-slate-400 pt-1">
                        Berlaku s/d <?= esc(indo_date($pr['end_date'])) ?> &bull; Min. <?= rupiah($pr['min_purchase']) ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
