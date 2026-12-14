<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Ringkasan Status Tiket -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <a href="<?= site_url($baseRoute . '/komplain') ?>"
           class="rounded-2xl p-4 border shadow-sm transition <?= ($filters['status'] ?? '') === '' ? 'bg-ocean-900 text-white border-ocean-700' : 'bg-white dark:bg-ocean-900 border-slate-200/80 dark:border-ocean-700' ?>">
            <div class="text-xs font-bold opacity-75">Total Tiket</div>
            <div class="text-2xl font-extrabold mt-1"><?= (int) ($counts['all'] ?? 0) ?></div>
        </a>
        <?php foreach ($statusMeta as $stKey => $stInfo): ?>
            <a href="<?= site_url($baseRoute . '/komplain?status=' . $stKey) ?>"
               class="rounded-2xl p-4 border shadow-sm transition <?= ($filters['status'] ?? '') === $stKey ? 'bg-ocean-900 text-white border-aqua-500' : 'bg-white dark:bg-ocean-900 border-slate-200/80 dark:border-ocean-700 hover:border-aqua-400' ?>">
                <div class="text-xs font-bold opacity-75">Status <?= esc($stInfo['label']) ?></div>
                <div class="text-2xl font-extrabold mt-1 <?= ($filters['status'] ?? '') === $stKey ? 'text-aqua-300' : '' ?>"><?= (int) ($counts[$stKey] ?? 0) ?></div>
            </a>
        <?php endforeach; ?>
    </section>

    <!-- Catat Komplain Lintas Kanal (WA / Instagram / Email -> 1 Profil Pelanggan) -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold">Catat Komplain Lintas Kanal (IG / WhatsApp / Email / Outlet)</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Jika pelanggan melapor lewat Instagram, WhatsApp, atau Email yang sama, masukkan Email/HP atau pilih akunnya agar otomatis terhubung sebagai <strong>1 pelanggan yang sama</strong> (tidak dobel).
            </p>
        </div>

        <form action="<?= site_url($baseRoute . '/komplain/tambah') ?>" method="post" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <?= csrf_field() ?>
            <select name="user_id" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <option value="">-- Pilih Member (atau isi Email/HP di kanan) --</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['phone'] ?: $c['email']) ?>)</option>
                <?php endforeach; ?>
            </select>
            <input type="email" name="contact_email" placeholder="Cocokkan Email (mis. dinda@gmail.com)"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="contact_phone" placeholder="Cocokkan No. WA / HP (mis. 085277889901)"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <select name="channel" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <?php foreach ($channels as $ck => $cl): ?>
                    <option value="<?= esc($ck) ?>"><?= esc($cl) ?></option>
                <?php endforeach; ?>
            </select>

            <select name="category" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= esc($cat) ?>"><?= esc($cat) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="priority" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <?php foreach ($priorities as $pk => $pm): ?>
                    <option value="<?= esc($pk) ?>" <?= $pk === 'normal' ? 'selected' : '' ?>>Prioritas: <?= esc($pm['label']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="subject" required placeholder="Judul masalah / keluhan *"
                   class="sm:col-span-2 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">

            <textarea name="description" rows="2" required placeholder="Detail pesan keluhan dari Instagram / WA / Email / Outlet..."
                      class="sm:col-span-2 lg:col-span-3 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
            <button type="submit" class="py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">
                <i class="bi bi-ticket-detailed-fill mr-1"></i> Buat Tiket &amp; Notifikasi
            </button>
        </form>
    </section>

    <!-- Daftar Semua Tiket Komplain -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold">Daftar Tiket Komplain Pelanggan (<?= count($complaints) ?>)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Klik tiket untuk membalas, mengubah status (Terbuka / Diproses / Selesai), atau menggabungkan tiket lintas kanal.</p>
            </div>
            <form method="get" action="<?= site_url($baseRoute . '/komplain') ?>" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Cari kode tiket, nama, faktur..."
                       class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs w-52">
                <select name="channel" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Kanal</option>
                    <?php foreach ($channels as $ck => $cl): ?>
                        <option value="<?= esc($ck) ?>" <?= ($filters['channel'] ?? '') === $ck ? 'selected' : '' ?>><?= esc($cl) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="status" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Status</option>
                    <?php foreach ($statusMeta as $sk => $sm): ?>
                        <option value="<?= esc($sk) ?>" <?= ($filters['status'] ?? '') === $sk ? 'selected' : '' ?>><?= esc($sm['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Cari</button>
                <a href="<?= site_url($baseRoute . '/komplain') ?>" class="px-3 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Reset</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Kode Tiket</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Kanal &amp; Faktur</th>
                        <th class="px-4 py-3">Keluhan</th>
                        <th class="px-4 py-3">Status &amp; Prioritas</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php if (empty($complaints)): ?>
                        <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-slate-500">Belum ada tiket komplain yang tercatat.</td></tr>
                    <?php else: ?>
                        <?php foreach ($complaints as $cp):
                            $st   = $statusMeta[$cp['status']] ?? ['label' => $cp['status'], 'badge' => 'secondary'];
                            $pr   = $priorities[$cp['priority']] ?? ['label' => $cp['priority'], 'badge' => 'info'];
                            $catB = customer_category_badge($cp['customer_category'] ?? 'Baru');
                        ?>
                            <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <a href="<?= site_url($baseRoute . '/komplain/' . $cp['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($cp['ticket_code']) ?></a>
                                    <div class="text-[11px] text-slate-400"><?= esc(indo_date($cp['created_at'] ?? null, true)) ?></div>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    <a href="<?= site_url($baseRoute . '/pelanggan/' . $cp['user_id']) ?>" class="font-extrabold hover:underline"><?= esc($cp['customer_name'] ?? '-') ?></a>
                                    <div><span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($catB['badge']) ?>"><?= esc($catB['label']) ?></span></div>
                                </td>
                                <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-md bg-ocean-100 dark:bg-ocean-800 font-bold"><?= esc($channels[$cp['channel']] ?? strtoupper($cp['channel'])) ?></span>
                                    <?php if (! empty($cp['invoice_code'])): ?>
                                        <div class="text-[11px] text-slate-500 mt-1"><?= esc($cp['invoice_code']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3.5 text-xs max-w-xs">
                                    <div class="font-extrabold text-slate-900 dark:text-white truncate"><?= esc($cp['subject']) ?></div>
                                    <div class="text-slate-500 truncate"><?= esc($cp['description']) ?></div>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap space-y-1">
                                    <div><span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($st['badge']) ?>"><?= esc($st['label']) ?></span></div>
                                    <div><span class="px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes($pr['badge']) ?>"><?= esc($pr['label']) ?></span></div>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <a href="<?= site_url($baseRoute . '/komplain/' . $cp['id']) ?>"
                                       class="px-3.5 py-1.5 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 text-xs font-extrabold">
                                        Tangani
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
