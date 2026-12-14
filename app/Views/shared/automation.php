<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6" x-data="{ previewOpen: false, previewSubject: '', previewHtml: '' }">
    <!-- Header & Trigger Manual -->
    <section class="rounded-2xl bg-gradient-to-br from-ocean-900 via-ocean-800 to-ocean-700 text-white p-6 shadow-md">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-extrabold text-mint-400 mb-2">
                    <i class="bi bi-robot"></i> Otomatisasi Layanan &amp; Promosi Pelanggan
                </div>
                <h2 class="text-xl font-extrabold tracking-tight">Otomatisasi Email &amp; Notifikasi Pelanggan</h2>
                <p class="text-xs sm:text-sm text-ocean-100 mt-1">
                    Menjalankan otomatis 1x/hari: <strong>Ucapan &amp; Voucher Ulang Tahun</strong>, <strong>Promo Pelanggan Pasif &ge;<?= (int) ($cfg['inactive_days'] ?? 30) ?> Hari</strong>, serta <strong>Pengingat Tagihan Belum Lunas</strong>.
                </p>
                <div class="text-[11px] text-aqua-300 mt-1.5 font-bold">
                    Terakhir dijalankan: <?= ! empty($cfg['last_daily_run']) ? esc(indo_date($cfg['last_daily_run'])) : 'Belum pernah' ?>
                    &bull; Pengiriman Email: <?= ! empty($cfg['smtp_enabled']) ? 'SMTP Aktif (' . esc($cfg['smtp_host']) . ')' : 'Tersimpan di Kotak Keluar (Outbox)' ?>
                </div>
            </div>

            <form action="<?= site_url($baseRoute . '/otomatisasi/jalankan') ?>" method="post" class="shrink-0">
                <?= csrf_field() ?>
                <button type="submit" class="px-5 py-3 rounded-xl bg-gradient-to-r from-aqua-500 to-mint-500 hover:from-aqua-400 hover:to-mint-400 text-ocean-950 text-xs font-extrabold shadow-lg inline-flex items-center gap-2">
                    <i class="bi bi-lightning-charge-fill"></i> Jalankan Otomatisasi Sekarang
                </button>
            </form>
        </div>
    </section>

    <!-- 3 Kartu Ringkasan Target Otomatisasi Hari Ini -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>1. Member Ulang Tahun Hari Ini</span>
                <i class="bi bi-cake2-fill text-amber-500 text-lg"></i>
            </div>
            <div class="text-2xl font-extrabold mt-2"><?= count($indicators['birthday_today'] ?? []) ?> Orang</div>
            <p class="text-[11px] text-slate-400 mt-1">Otomatis kirim email ucapan &amp; kode voucher ulang tahun.</p>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>2. Pelanggan Pasif &ge;<?= (int) ($cfg['inactive_days'] ?? 30) ?> Hari</span>
                <i class="bi bi-envelope-heart-fill text-rose-500 text-lg"></i>
            </div>
            <div class="text-2xl font-extrabold mt-2 text-rose-600 dark:text-rose-400"><?= count($indicators['inactive_customers'] ?? []) ?> Orang</div>
            <p class="text-[11px] text-slate-400 mt-1">Otomatis kirim promo win-back <strong>WINBACK15</strong> (cooldown 14 hari).</p>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>3. Transaksi Belum Lunas</span>
                <i class="bi bi-receipt text-aqua-500 text-lg"></i>
            </div>
            <div class="text-2xl font-extrabold mt-2 text-amber-600 dark:text-amber-400"><?= (int) ($indicators['unpaid_orders_count'] ?? 0) ?> Faktur</div>
            <p class="text-[11px] text-slate-400 mt-1">Otomatis kirim email pengingat nomor faktur &amp; nominal tagihan.</p>
        </article>
    </section>

    <!-- Pengaturan SMTP + Uji Kirim Email -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
            <div>
                <h3 class="text-base font-extrabold">Konfigurasi Email SMTP Nyata &amp; Aturan</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Aktifkan SMTP (mis. Gmail App Password / Brevo) agar email benar-benar masuk ke inbox pelanggan.</p>
            </div>
            <form action="<?= site_url($baseRoute . '/otomatisasi/simpan') ?>" method="post" class="space-y-3 text-xs">
                <?= csrf_field() ?>
                <div class="flex flex-wrap gap-4">
                    <label class="inline-flex items-center gap-2 font-bold">
                        <input type="checkbox" name="enabled" value="1" <?= ! empty($cfg['enabled']) ? 'checked' : '' ?> class="rounded">
                        <span>Aktifkan Otomatisasi Harian</span>
                    </label>
                    <label class="inline-flex items-center gap-2 font-bold text-aqua-600 dark:text-aqua-400">
                        <input type="checkbox" name="smtp_enabled" value="1" <?= ! empty($cfg['smtp_enabled']) ? 'checked' : '' ?> class="rounded">
                        <span>Kirim Sungguhan via SMTP</span>
                    </label>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold mb-1">SMTP Host</label>
                        <input type="text" name="smtp_host" value="<?= esc($cfg['smtp_host'] ?? 'smtp.gmail.com') ?>" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-bold mb-1">Port</label>
                            <input type="number" name="smtp_port" value="<?= (int) ($cfg['smtp_port'] ?? 587) ?>" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Enkripsi</label>
                            <select name="smtp_crypto" class="w-full px-2 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">
                                <option value="tls" <?= ($cfg['smtp_crypto'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS</option>
                                <option value="ssl" <?= ($cfg['smtp_crypto'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                                <option value="" <?= ($cfg['smtp_crypto'] ?? '') === '' ? 'selected' : '' ?>>None</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold mb-1">SMTP Username / Gmail</label>
                        <input type="text" name="smtp_user" value="<?= esc($cfg['smtp_user'] ?? '') ?>" placeholder="contoh@gmail.com" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">SMTP App Password</label>
                        <input type="password" name="smtp_pass" placeholder="<?= ! empty($cfg['smtp_pass']) ? '•••••••• (tersimpan)' : 'Isi App Password' ?>" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold mb-1">Nama Pengirim</label>
                        <input type="text" name="from_name" value="<?= esc($cfg['from_name'] ?? 'Laundry Wijaya') ?>" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Email Pengirim</label>
                        <input type="email" name="from_email" value="<?= esc($cfg['from_email'] ?? '') ?>" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Batas Pasif (Hari)</label>
                        <input type="number" name="inactive_days" min="7" value="<?= (int) ($cfg['inactive_days'] ?? 30) ?>" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold mb-1">Email Outlet (Form Kontak)</label>
                        <input type="email" name="contact_email" value="<?= esc($store['contact_email'] ?? 'owner@laundrywijaya.com') ?>" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Instagram Outlet</label>
                        <input type="text" name="contact_instagram" value="<?= esc($store['contact_instagram'] ?? '@laundrywijaya.asahan') ?>" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 font-extrabold">
                    Simpan Konfigurasi Otomatisasi
                </button>
            </form>
        </section>

        <!-- Kirim Email Pengumuman -->
        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
            <div>
                <h3 class="text-base font-extrabold">Kirim Email Pengumuman / Tes Pengiriman</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Kirim email langsung ke pelanggan (bila SMTP aktif) atau simpan pratinjau format HTML di Kotak Keluar.</p>
            </div>
            <form action="<?= site_url($baseRoute . '/otomatisasi/test-email') ?>" method="post" class="space-y-3 text-xs">
                <?= csrf_field() ?>
                <div>
                    <label class="block font-bold mb-1">Email Tujuan *</label>
                    <input type="email" name="recipient_email" required placeholder="contoh: pelanggan@gmail.com"
                           class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Subjek Email</label>
                    <input type="text" name="subject" value="Informasi Layanan &amp; Promo Laundry Wijaya"
                           class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">
                </div>
                <div>
                    <label class="block font-bold mb-1">Isi Pesan</label>
                    <textarea name="message" rows="4" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700">Halo Kak! Terima kasih telah mempercayakan perawatan pakaian Anda di Laundry Wijaya.</textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white font-extrabold">
                    <i class="bi bi-send-check-fill mr-1"></i> Kirim Email Sekarang
                </button>
            </form>
        </section>
    </div>

    <!-- Riwayat Outbox & Log Pengiriman Email -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-extrabold">Outbox &amp; Log Pengiriman Email Otomatis (<?= count($emailLogs) ?>)</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Klik <strong>Preview HTML</strong> untuk membuktikan isi email personalisasi yang dibuat sistem.</p>
            </div>
            <form method="get" action="<?= site_url($baseRoute . '/otomatisasi') ?>" class="flex items-center gap-2">
                <select name="trigger" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Pemicu</option>
                    <?php foreach ($triggerLabels as $tk => $tl): ?>
                        <option value="<?= esc($tk) ?>" <?= ($triggerFilter ?? '') === $tk ? 'selected' : '' ?>><?= esc($tl) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Pemicu</th>
                        <th class="px-4 py-3">Penerima</th>
                        <th class="px-4 py-3">Subjek</th>
                        <th class="px-4 py-3">Mode &amp; Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800 text-xs">
                    <?php if (empty($emailLogs)): ?>
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada riwayat email otomatis. Klik "Jalankan Otomatisasi Sekarang" di atas.</td></tr>
                    <?php else: ?>
                        <?php foreach ($emailLogs as $el):
                            $stTone = match ($el['status']) { 'sent' => 'success', 'failed' => 'danger', default => 'info' };
                        ?>
                            <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-500"><?= esc(indo_date($el['created_at'] ?? null, true)) ?></td>
                                <td class="px-4 py-3 whitespace-nowrap font-bold text-aqua-600 dark:text-aqua-400">
                                    <?= esc($triggerLabels[$el['trigger_type']] ?? $el['trigger_type']) ?>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold"><?= esc($el['customer_name'] ?: 'Penerima') ?></div>
                                    <div class="text-slate-500"><?= esc($el['recipient_email']) ?></div>
                                </td>
                                <td class="px-4 py-3 font-semibold max-w-xs truncate"><?= esc($el['subject']) ?></td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($stTone) ?>">
                                        <?= esc(strtoupper($el['delivery_mode']) . ' • ' . strtoupper($el['status'])) ?>
                                    </span>
                                    <?php if (! empty($el['error_message'])): ?>
                                        <div class="text-[10px] text-rose-500 mt-0.5 max-w-xs truncate" title="<?= esc($el['error_message']) ?>"><?= esc($el['error_message']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <button type="button"
                                            @click='previewSubject = <?= json_encode($el['subject'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; previewHtml = <?= json_encode($el['body_html'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; previewOpen = true'
                                            class="px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 font-bold">
                                        Preview HTML
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal Preview Email HTML -->
    <div x-show="previewOpen" x-cloak class="fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="previewOpen = false" class="w-full max-w-2xl rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 shadow-2xl overflow-hidden">
            <div class="px-5 py-3.5 bg-ocean-900 text-white flex items-center justify-between gap-2">
                <span class="text-xs font-extrabold truncate" x-text="previewSubject"></span>
                <button type="button" @click="previewOpen = false" class="p-1 text-slate-300 hover:text-white"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="p-5 bg-slate-50 max-h-[70vh] overflow-y-auto text-slate-900" x-html="previewHtml"></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
