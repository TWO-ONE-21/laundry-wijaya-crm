<section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-3">
    <div class="flex items-center justify-between gap-2">
        <div>
            <h2 class="text-base font-extrabold flex items-center gap-2">
                <i class="bi bi-star-fill text-amber-400"></i> Ulasan Pelanggan Terbaru
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Rata-rata <?= number_format((float) ($ratingSummary['avg_rating'] ?? 0), 1, ',', '.') ?>/5,0 dari <?= (int) ($ratingSummary['total_reviews'] ?? 0) ?> ulasan
            </p>
        </div>
        <a href="<?= site_url($baseRoute . '/ulasan') ?>" class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">
            Kelola Semua &rarr;
        </a>
    </div>

    <?php if (empty($recentReviews)): ?>
        <p class="text-xs text-slate-500">Belum ada ulasan masuk.</p>
    <?php else: ?>
        <div class="divide-y divide-slate-100 dark:divide-ocean-800">
            <?php foreach ($recentReviews as $rv): ?>
                <div class="py-2.5 flex items-start justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <div class="font-bold"><?= esc($rv['customer_name'] ?? 'Pelanggan') ?> <span class="text-slate-400">&bull; <?= esc($rv['invoice_code'] ?? '') ?></span></div>
                        <div class="text-slate-600 dark:text-slate-300 truncate mt-0.5"><?= esc($rv['review_text'] ?: 'Memberi rating bintang.') ?></div>
                    </div>
                    <div class="shrink-0 text-right">
                        <span class="font-extrabold text-amber-500"><i class="bi bi-star-fill"></i> <?= (int) $rv['rating'] ?>/5</span>
                        <?php if (empty($rv['admin_reply'])): ?>
                            <div class="text-[10px] font-bold text-rose-500">Belum dibalas</div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
