<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Ringkasan Status Tiket Saya -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div class="rounded-2xl bg-ocean-900 text-white p-4 border border-ocean-700 shadow-sm">
            <div class="text-xs opacity-75 font-bold">Total Tiket Saya</div>
            <div class="text-2xl font-extrabold mt-1"><?= (int) ($counts['all'] ?? 0) ?></div>
        </div>
        <div class="rounded-2xl bg-white dark:bg-ocean-900 p-4 border border-slate-200/80 dark:border-ocean-700 shadow-sm">
            <div class="text-xs text-slate-500 font-bold">Terbuka</div>
            <div class="text-2xl font-extrabold text-rose-600 dark:text-rose-400 mt-1"><?= (int) ($counts['terbuka'] ?? 0) ?></div>
        </div>
        <div class="rounded-2xl bg-white dark:bg-ocean-900 p-4 border border-slate-200/80 dark:border-ocean-700 shadow-sm">
            <div class="text-xs text-slate-500 font-bold">Sedang Diproses</div>
            <div class="text-2xl font-extrabold text-amber-600 dark:text-amber-400 mt-1"><?= (int) ($counts['diproses'] ?? 0) ?></div>
        </div>
        <div class="rounded-2xl bg-white dark:bg-ocean-900 p-4 border border-slate-200/80 dark:border-ocean-700 shadow-sm">
            <div class="text-xs text-slate-500 font-bold">Selesai</div>
            <div class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1"><?= (int) ($counts['selesai'] ?? 0) ?></div>
        </div>
    </section>

    <!-- Form Buat Tiket Komplain Baru (Self-Service) -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold">Buat Tiket Komplain / Pengaduan Layanan</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Laporkan kendala cucian atau pembayaran langsung dari portal ini tanpa harus chat manual. Tim CS &amp; Admin langsung menerima notifikasi otomatis.
            </p>
        </div>

        <form action="<?= site_url('user/komplain/buat') ?>" method="post" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs font-bold mb-1">Terkait Nomor Faktur (Opsional)</label>
                <select name="order_id" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">-- Umum / Tidak terkait faktur tertentu --</option>
                    <?php foreach ($orders as $ord): ?>
                        <option value="<?= (int) $ord['id'] ?>"><?= esc($ord['invoice_code']) ?> &bull; <?= rupiah($ord['total_amount']) ?> (<?= esc(order_status_badge($ord['status'])['label']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kategori Keluhan</label>
                <select name="category" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat) ?>"><?= esc($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Prioritas</label>
                <select name="priority" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <?php foreach ($priorities as $pk => $pm): ?>
                        <option value="<?= esc($pk) ?>" <?= $pk === 'normal' ? 'selected' : '' ?>><?= esc($pm['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold mb-1">Judul / Ringkasan Masalah *</label>
                <input type="text" name="subject" required placeholder="Contoh: Kemeja putih masih terdapat noda di kerah"
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Foto Bukti (Opsional, JPG/PNG)</label>
                <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full px-3 py-1.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <label class="block text-xs font-bold mb-1">Deskripsi Lengkap Kendala *</label>
                <textarea name="description" rows="3" required placeholder="Ceritakan detail keluhan atau barang yang perlu dicek ulang..."
                          class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
            </div>

            <div class="sm:col-span-2 lg:col-span-3 flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold shadow-md">
                    <i class="bi bi-send-check-fill mr-1"></i> Kirim Tiket Komplain
                </button>
            </div>
        </form>
    </section>

    <!-- Daftar Tiket Komplain Pelanggan -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800">
            <h2 class="text-base font-extrabold">Riwayat Tiket Komplain Saya (<?= count($complaints) ?>)</h2>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-ocean-800">
            <?php if (empty($complaints)): ?>
                <div class="p-10 text-center text-xs text-slate-500">Anda belum pernah membuat tiket komplain.</div>
            <?php else: ?>
                <?php foreach ($complaints as $cp):
                    $st = $statusMeta[$cp['status']] ?? ['label' => $cp['status'], 'badge' => 'secondary'];
                    $pr = $priorities[$cp['priority']] ?? ['label' => $cp['priority'], 'badge' => 'info'];
                ?>
                    <a href="<?= site_url('user/komplain/' . $cp['id']) ?>" class="block p-5 hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40 transition">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400"><?= esc($cp['ticket_code']) ?></span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($st['badge']) ?>"><?= esc($st['label']) ?></span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes($pr['badge']) ?>"><?= esc($pr['label']) ?></span>
                                <?php if (! empty($cp['invoice_code'])): ?>
                                    <span class="text-[11px] font-bold text-slate-500">Faktur: <?= esc($cp['invoice_code']) ?></span>
                                <?php endif; ?>
                            </div>
                            <span class="text-[11px] text-slate-400"><?= esc(indo_date($cp['created_at'] ?? null, true)) ?></span>
                        </div>
                        <div class="text-sm font-extrabold text-slate-900 dark:text-white mt-1.5"><?= esc($cp['subject']) ?></div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 mt-0.5"><?= esc($cp['description']) ?></p>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
