<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Header & Pencarian Sales Pipeline -->
    <section class="rounded-2xl bg-gradient-to-br from-ocean-900 via-ocean-800 to-ocean-700 text-white p-6 shadow-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-extrabold text-aqua-300 mb-2">
                    <i class="bi bi-kanban-fill"></i> Manajemen Penjualan (Sales Pipeline)
                </div>
                <h2 class="text-xl font-extrabold tracking-tight">Alur Konversi: Prospek &rarr; Negosiasi &rarr; Deal &rarr; Loyal</h2>
                <p class="text-xs sm:text-sm text-ocean-100 mt-1">
                    Pantau posisi setiap pelanggan dan pindahkan tahapnya secara langsung atau otomatis saat transaksi selesai.
                </p>
            </div>
            <form method="get" action="<?= site_url($baseRoute . '/pipeline') ?>" class="flex items-center gap-2 shrink-0">
                <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama / HP pelanggan..."
                       class="px-3.5 py-2 rounded-xl bg-white/10 border border-white/20 text-white placeholder-ocean-200 text-xs focus:outline-none focus:ring-2 focus:ring-aqua-400">
                <button type="submit" class="px-4 py-2 rounded-xl bg-aqua-500 hover:bg-aqua-400 text-ocean-950 text-xs font-extrabold">Cari</button>
                <?php if (! empty($q)): ?>
                    <a href="<?= site_url($baseRoute . '/pipeline') ?>" class="px-3 py-2 rounded-xl bg-white/15 text-xs font-bold">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </section>

    <!-- Board 4 Kolom Sales Pipeline -->
    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 items-start">
        <?php foreach ($columns as $stageKey => $col):
            $meta = $col['meta'];
        ?>
            <div class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden flex flex-col">
                <div class="p-4 border-b border-slate-100 dark:border-ocean-800 bg-ocean-50/70 dark:bg-ocean-800/50 space-y-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold border <?= badge_classes($meta['badge']) ?>">
                            <?= esc($meta['label']) ?>
                        </span>
                        <span class="text-xs font-extrabold text-slate-600 dark:text-slate-300"><?= count($col['items']) ?> Orang</span>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400"><?= esc($meta['desc']) ?></p>
                    <div class="text-xs font-extrabold text-emerald-600 dark:text-emerald-400">
                        Total Nilai: <?= rupiah($col['total_monetary']) ?>
                    </div>
                </div>

                <div class="p-3 space-y-3 max-h-[70vh] overflow-y-auto">
                    <?php if (empty($col['items'])): ?>
                        <div class="p-6 text-center text-xs text-slate-400 border border-dashed border-slate-200 dark:border-ocean-700 rounded-xl">
                            Belum ada pelanggan di tahap <?= esc($meta['label']) ?>.
                        </div>
                    <?php else: ?>
                        <?php foreach ($col['items'] as $cust):
                            $catMeta = customer_category_badge($cust['customer_category'] ?? 'Baru');
                        ?>
                            <article class="rounded-xl bg-ocean-50/60 dark:bg-ocean-800/60 border border-slate-200/80 dark:border-ocean-700 p-3.5 space-y-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <a href="<?= site_url($baseRoute . '/pelanggan/' . $cust['id']) ?>" class="text-sm font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline truncate block">
                                            <?= esc($cust['name']) ?>
                                        </a>
                                        <div class="text-[11px] text-slate-500"><?= esc($cust['phone'] ?: $cust['email']) ?></div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold border shrink-0 <?= badge_classes($catMeta['badge']) ?>">
                                        <?= esc($catMeta['label']) ?>
                                    </span>
                                </div>

                                <div class="flex items-center justify-between text-[11px] font-bold text-slate-600 dark:text-slate-300">
                                    <span><?= (int) $cust['frequency'] ?>x transaksi</span>
                                    <span class="text-slate-900 dark:text-white"><?= rupiah($cust['monetary']) ?></span>
                                </div>

                                <?php if (! empty($cust['pipeline_notes'])): ?>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 bg-white dark:bg-ocean-900 px-2.5 py-1.5 rounded-lg border border-slate-200/70 dark:border-ocean-700">
                                        <?= esc($cust['pipeline_notes']) ?>
                                    </div>
                                <?php endif; ?>

                                <form action="<?= site_url($baseRoute . '/pipeline/pindah/' . $cust['id']) ?>" method="post" class="space-y-1.5 pt-1 border-t border-slate-200/70 dark:border-ocean-700">
                                    <?= csrf_field() ?>
                                    <input type="text" name="pipeline_notes" value="<?= esc($cust['pipeline_notes'] ?? '') ?>" placeholder="Catatan tindak lanjut..."
                                           class="w-full px-2.5 py-1.5 rounded-lg bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-[11px]">
                                    <div class="flex gap-1.5">
                                        <select name="pipeline_stage" class="flex-1 min-w-0 px-2 py-1.5 rounded-lg bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-[11px] font-bold">
                                            <?php foreach (['prospek' => 'Prospek', 'negosiasi' => 'Negosiasi', 'deal' => 'Deal', 'loyal' => 'Loyal'] as $sk => $sl): ?>
                                                <option value="<?= esc($sk) ?>" <?= $stageKey === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-aqua-600 text-white text-[11px] font-extrabold shrink-0">Pindah</button>
                                    </div>
                                </form>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<?= $this->endSection() ?>
