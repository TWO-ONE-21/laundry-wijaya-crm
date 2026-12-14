<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kiri: Skor RFM & Poin PBL -->
    <div class="space-y-5">
        <section class="rounded-2xl bg-gradient-to-br from-ocean-950 via-ocean-900 to-ocean-700 text-white p-6 shadow-md space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-aqua-500/20 text-aqua-300 border border-aqua-400/30">
                    <?= esc($rfm['segment_label']) ?>
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-amber-400/20 text-amber-200 border border-amber-300/30">
                    Kategori <?= esc($user['customer_category'] ?? ($rfm['customer_category'] ?? 'Baru')) ?> &bull; <?= esc($rfm['tier_label']) ?>
                </span>
            </div>

            <div>
                <div class="text-xs text-slate-300">Total Poin Loyalitas</div>
                <div class="text-3xl font-extrabold text-mint-400 mt-0.5"><?= (int) $rfm['points'] ?> Poin</div>
                <div class="text-[11px] text-slate-300 mt-1">1 poin otomatis setiap transaksi Rp 10.000 selesai.</div>
            </div>

            <div class="grid grid-cols-3 gap-2 pt-2 border-t border-white/10 text-center">
                <div class="rounded-xl bg-white/5 p-2.5">
                    <div class="text-[10px] text-slate-300">Terakhir Cuci</div>
                    <div class="text-sm font-extrabold text-aqua-300 mt-0.5"><?= $rfm['recency_days'] !== null ? (int) $rfm['recency_days'] . ' Hari Lalu' : 'Belum Pernah' ?></div>
                </div>
                <div class="rounded-xl bg-white/5 p-2.5">
                    <div class="text-[10px] text-slate-300">Kunjungan</div>
                    <div class="text-sm font-extrabold text-aqua-300 mt-0.5"><?= (int) $rfm['frequency'] ?>x Selesai</div>
                </div>
                <div class="rounded-xl bg-white/5 p-2.5">
                    <div class="text-[10px] text-slate-300">Status Member</div>
                    <div class="text-sm font-extrabold text-aqua-300 mt-0.5 truncate"><?= esc($rfm['segment_label']) ?></div>
                </div>
            </div>

            <div class="text-xs text-slate-200 space-y-1 pt-1">
                <div>Total Transaksi Selesai: <strong><?= (int) $rfm['frequency'] ?>x</strong></div>
                <div>Total Belanja: <strong><?= rupiah($rfm['monetary']) ?></strong></div>
            </div>
        </section>
    </div>

    <!-- Kanan: Form Profil -->
    <div class="lg:col-span-2 space-y-5">
        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm">
            <h2 class="text-base font-extrabold mb-4">Perbarui Profil &amp; Akun Member</h2>
            <form action="<?= site_url('user/profil/simpan') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="<?= esc(old('name', $user['name'])) ?>" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Username</label>
                        <input type="text" name="username" value="<?= esc(old('username', $user['username'])) ?>" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Email</label>
                        <input type="email" name="email" value="<?= esc(old('email', $user['email'])) ?>" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">No. WhatsApp</label>
                        <input type="text" name="phone" value="<?= esc(old('phone', $user['phone'])) ?>" required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Tanggal Lahir (untuk Voucher Ulang Tahun)</label>
                        <input type="date" name="birth_date" value="<?= esc(old('birth_date', $user['birth_date'] ?? '')) ?>"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" required
                              class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm"><?= esc(old('address', $user['address'])) ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Password Baru (opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold shadow-md">
                        <i class="bi bi-save2 mr-1"></i> Simpan Profil
                    </button>
                </div>
            </form>
        </section>

        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm">
            <h2 class="text-base font-extrabold mb-3">Riwayat Transaksi Terakhir</h2>
            <div class="divide-y divide-slate-100 dark:divide-ocean-800 text-sm">
                <?php foreach (array_slice($orders, 0, 5) as $ord): $st = order_status_badge($ord['status']); ?>
                    <div class="py-2.5 flex items-center justify-between gap-2">
                        <div>
                            <a href="<?= site_url('user/pesanan/' . $ord['id']) ?>" class="font-bold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($ord['invoice_code']) ?></a>
                            <div class="text-xs text-slate-500"><?= esc(indo_date($ord['created_at'], true)) ?></div>
                        </div>
                        <div class="text-right">
                            <div class="font-extrabold"><?= rupiah($ord['total_amount']) ?></div>
                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes($st['badge']) ?>"><?= esc($st['label']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
