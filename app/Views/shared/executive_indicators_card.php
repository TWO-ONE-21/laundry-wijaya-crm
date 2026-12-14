<?php
$newCusts    = $indicators['new_customers_month'] ?? [];
$mostActive  = $indicators['most_active_customers'] ?? [];
$topServices = $indicators['top_services'] ?? [];
$inactive    = $indicators['inactive_customers'] ?? [];
$idleDays    = (int) ($indicators['inactive_days'] ?? 30);
?>
<section class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h3 class="text-base font-extrabold">4 Indikator Laporan &amp; Retensi Pelanggan</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Ringkasan pelanggan baru bulan ini, paling aktif, layanan terlaris, serta daftar pelanggan pasif &ge;<?= $idleDays ?> hari.</p>
        </div>
        <a href="<?= site_url($baseRoute . '/otomatisasi') ?>" class="px-3.5 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-extrabold hover:border-aqua-500">
            <i class="bi bi-robot mr-1"></i> Kelola Otomatisasi Email
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- 1. Pelanggan Baru Bulan Ini & 2. Pelanggan Paling Aktif -->
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h4 class="text-sm font-extrabold flex items-center gap-2">
                    <i class="bi bi-person-plus-fill text-mint-500"></i>
                    1. Pelanggan Baru Bulan Ini (<?= count($newCusts) ?> Orang)
                </h4>
                <a href="<?= site_url($baseRoute . '/pelanggan?category=Baru') ?>" class="text-[11px] font-bold text-aqua-600 dark:text-aqua-400 hover:underline">Lihat Daftar &rarr;</a>
            </div>
            <?php if (empty($newCusts)): ?>
                <p class="text-xs text-slate-400">Belum ada member baru mendaftar di bulan <?= esc(date('F Y')) ?>.</p>
            <?php else: ?>
                <div class="divide-y divide-slate-100 dark:divide-ocean-800 text-xs">
                    <?php foreach (array_slice($newCusts, 0, 5) as $nc): ?>
                        <div class="py-2 flex items-center justify-between gap-2">
                            <a href="<?= site_url($baseRoute . '/pelanggan/' . $nc['id']) ?>" class="font-bold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($nc['name']) ?></a>
                            <span class="text-slate-500"><?= esc(indo_date($nc['created_at'])) ?> &bull; <?= (int) $nc['frequency'] ?>x</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="pt-3 border-t border-slate-100 dark:border-ocean-800 space-y-2">
                <h4 class="text-sm font-extrabold flex items-center gap-2">
                    <i class="bi bi-lightning-fill text-amber-500"></i>
                    2. Pelanggan Paling Aktif (Top Frekuensi)
                </h4>
                <div class="divide-y divide-slate-100 dark:divide-ocean-800 text-xs">
                    <?php foreach ($mostActive as $ma): ?>
                        <div class="py-2 flex items-center justify-between gap-2">
                            <div>
                                <a href="<?= site_url($baseRoute . '/pelanggan/' . $ma['id']) ?>" class="font-bold hover:underline"><?= esc($ma['name']) ?></a>
                                <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes(customer_category_badge($ma['customer_category'])['badge']) ?>"><?= esc($ma['customer_category']) ?></span>
                            </div>
                            <span class="font-extrabold text-emerald-600 dark:text-emerald-400"><?= (int) $ma['frequency'] ?>x &bull; <?= rupiah($ma['monetary']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>

        <!-- 3. Layanan Paling Laku & 4. Pelanggan Sudah Lama Tidak Belanja (>=30 Hari) -->
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-3">
            <h4 class="text-sm font-extrabold flex items-center gap-2">
                <i class="bi bi-fire text-rose-500"></i>
                3. Layanan Laundry Paling Laku
            </h4>
            <div class="divide-y divide-slate-100 dark:divide-ocean-800 text-xs">
                <?php foreach ($topServices as $ts): ?>
                    <div class="py-2 flex items-center justify-between gap-2">
                        <span class="font-bold text-slate-800 dark:text-slate-100 truncate"><?= esc($ts['name']) ?></span>
                        <span class="font-extrabold text-aqua-600 dark:text-aqua-400 whitespace-nowrap"><?= (int) $ts['order_count'] ?> order &bull; <?= rupiah($ts['total_revenue']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="pt-3 border-t border-slate-100 dark:border-ocean-800 space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <h4 class="text-sm font-extrabold flex items-center gap-2">
                        <i class="bi bi-clock-history text-rose-500"></i>
                        4. Pasif &ge;<?= $idleDays ?> Hari Tidak Belanja (<?= count($inactive) ?>)
                    </h4>
                </div>
                <?php if (empty($inactive)): ?>
                    <p class="text-xs text-slate-400">Semua member aktif mencuci dalam <?= $idleDays ?> hari terakhir.</p>
                <?php else: ?>
                    <div class="divide-y divide-slate-100 dark:divide-ocean-800 text-xs">
                        <?php foreach (array_slice($inactive, 0, 5) as $ic): ?>
                            <div class="py-2 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <a href="<?= site_url($baseRoute . '/pelanggan/' . $ic['id']) ?>" class="font-bold text-rose-600 dark:text-rose-400 hover:underline truncate block"><?= esc($ic['name']) ?></a>
                                    <div class="text-[11px] text-slate-500">
                                        <?= $ic['recency_days'] !== null ? ((int) $ic['recency_days'] . ' hari lalu') : 'Belum pernah order' ?> &bull; <?= (int) $ic['frequency'] ?>x transaksi
                                    </div>
                                </div>
                                <form action="<?= site_url($baseRoute . '/otomatisasi/winback/' . $ic['id']) ?>" method="post" class="shrink-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 text-[11px] font-extrabold">
                                        Kirim WINBACK15
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>
