<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Ringkasan Rating -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
            <div class="text-center md:text-left space-y-1">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Skor Kepuasan Pelanggan</div>
                <div class="text-4xl font-extrabold text-aqua-600 dark:text-aqua-400">
                    <?= number_format((float) ($ratingSummary['avg_rating'] ?? 0), 1, ',', '.') ?>
                    <span class="text-lg font-semibold text-slate-400">/ 5,0</span>
                </div>
                <div class="text-amber-400 text-lg">
                    <?php $avg = (float) ($ratingSummary['avg_rating'] ?? 0); ?>
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                        <i class="bi <?= $avg >= ($s - 0.3) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                    <?php endfor; ?>
                </div>
                <div class="text-xs text-slate-500 dark:text-slate-400">Dari <?= (int) ($ratingSummary['total_reviews'] ?? 0) ?> ulasan terverifikasi</div>
            </div>

            <div class="md:col-span-2 space-y-2">
                <?php
                $totalRev = max(1, (int) ($ratingSummary['total_reviews'] ?? 0));
                $dist     = $ratingSummary['distribution'] ?? [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
                foreach ([5, 4, 3, 2, 1] as $star):
                    $cnt = (int) ($dist[$star] ?? 0);
                    $pct = (int) round(($cnt / $totalRev) * 100);
                ?>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-12 font-bold text-slate-600 dark:text-slate-300"><?= $star ?> <i class="bi bi-star-fill text-amber-400"></i></span>
                        <div class="flex-1 h-2.5 rounded-full bg-ocean-100 dark:bg-ocean-800 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-aqua-500 to-mint-500" style="width: <?= $pct ?>%;"></div>
                        </div>
                        <span class="w-10 text-right font-bold text-slate-500"><?= $cnt ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Filter -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?= site_url($listRoute) ?>"
               class="px-3 py-1.5 rounded-xl text-xs font-bold border <?= $starFilter === null ? 'bg-aqua-600 text-white border-aqua-600' : 'bg-ocean-50 dark:bg-ocean-800 border-slate-200 dark:border-ocean-700' ?>">
                Semua Bintang
            </a>
            <?php for ($s = 5; $s >= 1; $s--): ?>
                <a href="<?= site_url($listRoute . '?bintang=' . $s . ($onlyUnreplied ? '&belum_dibalas=1' : '')) ?>"
                   class="px-3 py-1.5 rounded-xl text-xs font-bold border <?= $starFilter === $s ? 'bg-aqua-600 text-white border-aqua-600' : 'bg-ocean-50 dark:bg-ocean-800 border-slate-200 dark:border-ocean-700' ?>">
                    <?= $s ?> <i class="bi bi-star-fill text-amber-400"></i>
                </a>
            <?php endfor; ?>
        </div>
        <?php if ($canReply): ?>
            <a href="<?= site_url($listRoute . ($onlyUnreplied ? '' : '?belum_dibalas=1')) ?>"
               class="px-3 py-1.5 rounded-xl text-xs font-bold border <?= $onlyUnreplied ? 'bg-amber-500 text-white border-amber-500' : 'bg-ocean-50 dark:bg-ocean-800 border-slate-200 dark:border-ocean-700' ?>">
                <?= $onlyUnreplied ? 'Tampilkan Semua' : 'Belum Dibalas (' . (int) ($ratingSummary['unreplied_count'] ?? 0) . ')' ?>
            </a>
        <?php endif; ?>
    </section>

    <!-- Daftar Ulasan -->
    <section class="space-y-4">
        <?php if (empty($reviews)): ?>
            <div class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-10 text-center text-sm text-slate-500">
                Belum ada ulasan pada filter ini.
            </div>
        <?php else: ?>
            <?php foreach ($reviews as $rv): ?>
                <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <div class="font-extrabold text-sm"><?= esc($rv['customer_name'] ?? 'Pelanggan') ?></div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">
                                <?= esc($rv['invoice_code'] ?? '-') ?> &bull; <?= esc(indo_date($rv['created_at'], true)) ?>
                            </div>
                        </div>
                        <div class="text-amber-400 text-sm">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="bi <?= $s <= (int) $rv['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <?php if (! empty($rv['services'])): ?>
                        <div class="flex flex-wrap gap-1.5">
                            <?php foreach ($rv['services'] as $srvName): ?>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-ocean-50 dark:bg-ocean-800 text-aqua-600 dark:text-aqua-400 border border-slate-200/70 dark:border-ocean-700">
                                    <?= esc($srvName) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <p class="text-sm text-slate-700 dark:text-slate-200">
                        <?= ! empty($rv['review_text']) ? nl2br(esc($rv['review_text'])) : '<em class="text-slate-400">Pelanggan memberikan penilaian bintang.</em>' ?>
                    </p>

                    <?php if (! empty($rv['admin_reply'])): ?>
                        <div class="rounded-xl p-3.5 bg-ocean-50 dark:bg-ocean-800/70 border-l-4 border-aqua-500 text-xs space-y-1">
                            <div class="font-extrabold text-aqua-600 dark:text-aqua-400">
                                Balasan <?= ($rv['replied_role'] ?? '') === 'owner' ? 'Owner' : 'Admin' ?> (<?= esc($rv['replier_name'] ?? 'Laundry Wijaya') ?>)
                            </div>
                            <p class="text-slate-700 dark:text-slate-200"><?= nl2br(esc($rv['admin_reply'])) ?></p>
                        </div>
                    <?php elseif ($canReply): ?>
                        <form action="<?= site_url($baseRoute . '/ulasan/balas/' . $rv['id']) ?>" method="post" class="flex flex-col sm:flex-row gap-2 pt-2">
                            <?= csrf_field() ?>
                            <input type="text" name="admin_reply" required placeholder="Tulis balasan untuk pelanggan..."
                                   class="flex-1 px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">
                                Balas Ulasan
                            </button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
<?= $this->endSection() ?>
