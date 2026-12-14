<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Form Catat Jejak Interaksi Baru -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold">Catat Interaksi &amp; Komunikasi Pelanggan</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Simpan riwayat chat WA/IG, keluhan, penawaran paket, atau janji jemput-antar agar seluruh tim punya konteks pelanggan yang utuh.</p>
        </div>
        <form action="<?= site_url($baseRoute . '/interaksi/tambah') ?>" method="post" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <?= csrf_field() ?>
            <select name="user_id" required class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <option value="">-- Pilih Pelanggan --</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['phone'] ?: $c['email']) ?>)</option>
                <?php endforeach; ?>
            </select>
            <select name="channel" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <?php foreach ($channels as $ck => $cl): ?>
                    <option value="<?= esc($ck) ?>"><?= esc($cl) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="interaction_type" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <?php foreach ($intTypes as $tk => $tl): ?>
                    <option value="<?= esc($tk) ?>"><?= esc($tl) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <?php foreach ($statusMeta as $sk => $sm): ?>
                    <option value="<?= esc($sk) ?>"><?= esc($sm['label']) ?></option>
                <?php endforeach; ?>
            </select>

            <input type="text" name="subject" required placeholder="Topik / Ringkasan komunikasi (mis. Janji jemput selimut besok pagi)"
                   class="sm:col-span-2 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="datetime-local" name="follow_up_date" title="Jadwal Follow-Up (opsional)"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <button type="submit" class="py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">
                <i class="bi bi-journal-plus mr-1"></i> Simpan Jejak Interaksi
            </button>
            <textarea name="notes" rows="2" placeholder="Detail catatan percakapan, janji, atau permintaan khusus pelanggan..."
                      class="sm:col-span-2 lg:col-span-4 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
        </form>
    </section>

    <!-- Daftar Riwayat Interaksi -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold">Riwayat Komunikasi &amp; Janji Pelanggan (<?= count($interactions) ?>)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Filter berdasarkan kanal, jenis interaksi, atau status tindak lanjut.</p>
            </div>
            <form method="get" action="<?= site_url($baseRoute . '/interaksi') ?>" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Cari nama / topik..."
                       class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs w-44">
                <select name="channel" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Kanal</option>
                    <?php foreach ($channels as $ck => $cl): ?>
                        <option value="<?= esc($ck) ?>" <?= ($filters['channel'] ?? '') === $ck ? 'selected' : '' ?>><?= esc($cl) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="type" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Jenis</option>
                    <?php foreach ($intTypes as $tk => $tl): ?>
                        <option value="<?= esc($tk) ?>" <?= ($filters['type'] ?? '') === $tk ? 'selected' : '' ?>><?= esc($tl) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="status" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Status</option>
                    <?php foreach ($statusMeta as $sk => $sm): ?>
                        <option value="<?= esc($sk) ?>" <?= ($filters['status'] ?? '') === $sk ? 'selected' : '' ?>><?= esc($sm['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Filter</button>
                <a href="<?= site_url($baseRoute . '/interaksi') ?>" class="px-3 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Reset</a>
            </form>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-ocean-800">
            <?php if (empty($interactions)): ?>
                <div class="p-10 text-center text-xs text-slate-500">Belum ada jejak interaksi pelanggan yang tercatat.</div>
            <?php else: ?>
                <?php foreach ($interactions as $row):
                    $sm   = $statusMeta[$row['status']] ?? ['label' => $row['status'], 'badge' => 'secondary'];
                    $catB = customer_category_badge($row['customer_category'] ?? 'Baru');
                ?>
                    <article class="p-5 hover:bg-ocean-50/50 dark:hover:bg-ocean-800/30 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1.5 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="<?= site_url($baseRoute . '/pelanggan/' . $row['user_id']) ?>" class="text-sm font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">
                                    <?= esc($row['customer_name'] ?? 'Pelanggan') ?>
                                </a>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($catB['badge']) ?>"><?= esc($catB['label']) ?></span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-ocean-100 dark:bg-ocean-800 text-slate-700 dark:text-slate-300">
                                    <?= esc($channels[$row['channel']] ?? strtoupper($row['channel'])) ?>
                                </span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-100 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300">
                                    <?= esc($intTypes[$row['interaction_type']] ?? $row['interaction_type']) ?>
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($sm['badge']) ?>">
                                    <?= esc($sm['label']) ?>
                                </span>
                            </div>
                            <div class="text-sm font-bold text-slate-900 dark:text-white"><?= esc($row['subject']) ?></div>
                            <?php if (! empty($row['notes'])): ?>
                                <p class="text-xs text-slate-600 dark:text-slate-300"><?= esc($row['notes']) ?></p>
                            <?php endif; ?>
                            <div class="text-[11px] text-slate-400 flex flex-wrap gap-3">
                                <span><i class="bi bi-clock"></i> <?= esc(indo_date($row['created_at'] ?? null, true)) ?></span>
                                <span><i class="bi bi-person-check"></i> Dicatat oleh: <?= esc($row['staff_name'] ?: 'Sistem') ?></span>
                                <?php if (! empty($row['follow_up_date'])): ?>
                                    <span class="text-amber-600 dark:text-amber-400 font-bold"><i class="bi bi-calendar-event"></i> Jadwal Follow-Up: <?= esc(indo_date($row['follow_up_date'], true)) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <?php if (($row['status'] ?? '') !== 'done'): ?>
                                <form action="<?= site_url($baseRoute . '/interaksi/status/' . $row['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="done">
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold">
                                        <i class="bi bi-check2-circle mr-1"></i> Tandai Selesai
                                    </button>
                                </form>
                            <?php else: ?>
                                <form action="<?= site_url($baseRoute . '/interaksi/status/' . $row['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="open">
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">
                                        Buka Kembali
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
