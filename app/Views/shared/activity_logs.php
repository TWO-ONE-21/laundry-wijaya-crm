<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Filter Audit Log -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-extrabold">Jejak Audit &amp; Log Aktivitas Sistem</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Merekam seluruh aktivitas login, penonaktifan staff, serta perubahan data penting lengkap dengan IP pengguna.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-extrabold text-aqua-600 dark:text-aqua-400 self-start">
                Menampilkan <?= count($logs) ?> aktivitas terbaru
            </span>
        </div>

        <form method="get" action="<?= site_url($roleBase . '/log-aktivitas') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Cari nama, aksi, keterangan, atau IP..."
                   class="px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <select name="module" class="px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <option value="">Semua Modul</option>
                <?php foreach ($modules as $mod): ?>
                    <option value="<?= esc($mod) ?>" <?= ($filters['module'] ?? '') === $mod ? 'selected' : '' ?>><?= esc(strtoupper($mod)) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="actor_role" class="px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <option value="">Semua Role</option>
                <?php foreach (['owner' => 'Owner', 'admin' => 'Admin', 'cs' => 'CS / Sales', 'customer' => 'Member', 'guest' => 'Tamu'] as $rk => $rl): ?>
                    <option value="<?= esc($rk) ?>" <?= ($filters['actor_role'] ?? '') === $rk ? 'selected' : '' ?>><?= esc($rl) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">Terapkan</button>
                <a href="<?= site_url($roleBase . '/log-aktivitas') ?>" class="px-3.5 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold flex items-center">Reset</a>
            </div>
        </form>
    </section>

    <!-- Tabel Log Aktivitas -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Pelaku</th>
                        <th class="px-4 py-3">Modul &amp; Aksi</th>
                        <th class="px-4 py-3">Deskripsi Perubahan</th>
                        <th class="px-4 py-3">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-xs text-slate-500">Belum ada catatan aktivitas yang sesuai filter.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log):
                            $tone = match ($log['action']) {
                                'deactivate', 'force_logout', 'login_blocked', 'login_failed', 'delete' => 'danger',
                                'create', 'register', 'activate', 'login' => 'success',
                                default => 'info',
                            };
                        ?>
                            <tr class="hover:bg-ocean-50/60 dark:hover:bg-ocean-800/40 align-top">
                                <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">
                                    <?= esc(indo_date($log['created_at'] ?? null, true)) ?>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-xs font-extrabold text-slate-900 dark:text-white"><?= esc($log['actor_name']) ?></div>
                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-ocean-100 dark:bg-ocean-800 text-aqua-600 dark:text-aqua-400">
                                        <?= esc(strtoupper($log['actor_role'])) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($tone) ?>">
                                        <?= esc(strtoupper($log['module']) . ' • ' . $log['action']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-semibold text-slate-800 dark:text-slate-100"><?= esc($log['description']) ?></div>
                                    <?php if (! empty($log['changes_json'])): ?>
                                        <div class="mt-1 px-2 py-1 rounded-lg bg-ocean-50 dark:bg-ocean-950/70 text-[11px] font-mono text-slate-500 dark:text-slate-400 break-all">
                                            <?= esc($log['changes_json']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-xs font-mono text-slate-500 whitespace-nowrap">
                                    <?= esc($log['ip_address']) ?>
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
