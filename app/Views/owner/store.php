<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Banner Cadangkan Data Usaha (.SQL) -->
    <section class="rounded-2xl bg-gradient-to-r from-ocean-900 to-ocean-800 text-white p-5 sm:p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 text-xs font-extrabold text-aqua-300 mb-1">
                <i class="bi bi-shield-lock-fill"></i> Keamanan &amp; Arsip Data Usaha
            </div>
            <h2 class="text-lg font-extrabold">Cadangkan Data Usaha (.SQL)</h2>
            <p class="text-xs text-ocean-100 mt-0.5">
                Simpan salinan lengkap data pelanggan, transaksi, layanan, promo, dan pengaturan outlet ke perangkat Anda.
            </p>
        </div>
        <a href="<?= site_url('owner/backup-db') ?>"
           class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-aqua-500 to-mint-500 hover:from-aqua-400 hover:to-mint-400 text-ocean-950 text-xs sm:text-sm font-extrabold inline-flex items-center gap-2 shadow-md">
            <i class="bi bi-database-down text-base"></i> Unduh Salinan Data (.SQL)
        </a>
    </section>

    <!-- Form Profil Outlet, Rekening Bank, QRIS Statis & Visi/Misi -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-5">
        <div>
            <h2 class="text-base sm:text-lg font-extrabold flex items-center gap-2">
                <i class="bi bi-shop text-aqua-500"></i> Identitas Outlet, Rekening Transfer &amp; QRIS Statis
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Informasi outlet ini digunakan pada halaman layanan, petunjuk pembayaran pelanggan, serta nota cetak.</p>
        </div>

        <form action="<?= site_url('owner/profil/simpan') ?>" method="post" enctype="multipart/form-data" class="space-y-5">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Outlet</label>
                    <input type="text" name="store_name" value="<?= esc($store['store_name']) ?>" required
                           class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Pemilik (Owner)</label>
                    <input type="text" name="owner_name" value="<?= esc($store['owner_name']) ?>" required
                           class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Tagline Layanan</label>
                    <input type="text" name="tagline" value="<?= esc($store['tagline']) ?>"
                           class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Alamat Lengkap Outlet</label>
                    <input type="text" name="address" value="<?= esc($store['address']) ?>"
                           class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Tautan Google Maps</label>
                    <input type="text" name="maps_url" value="<?= esc($store['maps_url']) ?>"
                           class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Jam Operasional</label>
                    <input type="text" name="operating_hours" value="<?= esc($store['operating_hours']) ?>"
                           class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">WhatsApp Utama (CS &amp; Order)</label>
                    <input type="text" name="contact_whatsapp" value="<?= esc($store['contact_whatsapp']) ?>"
                           class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">WhatsApp Alternatif</label>
                    <input type="text" name="contact_whatsapp_2" value="<?= esc($store['contact_whatsapp_2']) ?>"
                           class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
            </div>

            <!-- Rekening Bank & QRIS Statis -->
            <div class="rounded-xl p-4 bg-ocean-50/70 dark:bg-ocean-800/50 border border-slate-200/80 dark:border-ocean-700 space-y-4">
                <h3 class="text-sm font-extrabold">Rekening Transfer &amp; Konfigurasi QRIS Statis</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <div class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400">Bank BCA (Rekening Utama)</div>
                        <input type="text" name="bank_bca_account" value="<?= esc($banks['bca']['account'] ?? '') ?>" placeholder="Nomor Rekening BCA"
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs">
                        <input type="text" name="bank_bca_holder" value="<?= esc($banks['bca']['holder'] ?? '') ?>" placeholder="Atas Nama"
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div class="space-y-2">
                        <div class="text-xs font-extrabold text-amber-600 dark:text-amber-400">Bank Mandiri (Opsional)</div>
                        <input type="text" name="bank_mandiri_account" value="<?= esc($banks['mandiri']['account'] ?? '') ?>" placeholder="Nomor Rekening Mandiri"
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs">
                        <input type="text" name="bank_mandiri_holder" value="<?= esc($banks['mandiri']['holder'] ?? '') ?>" placeholder="Atas Nama"
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div class="space-y-2">
                        <div class="text-xs font-extrabold text-emerald-600 dark:text-emerald-400">Bank BRI (Opsional)</div>
                        <input type="text" name="bank_bri_account" value="<?= esc($banks['bri']['account'] ?? '') ?>" placeholder="Nomor Rekening BRI"
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs">
                        <input type="text" name="bank_bri_holder" value="<?= esc($banks['bri']['holder'] ?? '') ?>" placeholder="Atas Nama"
                               class="w-full px-3 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center pt-2 border-t border-slate-200/70 dark:border-ocean-700">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold">NMID QRIS Statis Outlet</label>
                        <input type="text" name="qris_nmid" value="<?= esc($store['qris_nmid']) ?>"
                               class="w-full px-3.5 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs">
                        <label class="block text-xs font-bold pt-1">Unggah Gambar Kartu QRIS Statis Baru (opsional)</label>
                        <input type="file" name="qris_image" accept="image/*"
                               class="w-full text-xs file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-aqua-600 file:text-white file:font-bold">
                    </div>
                    <div class="flex items-center gap-4">
                        <img src="<?= base_url(($store['qris_image_path'] ?? '') ?: 'assets/images/qris-laundry-wijaya.svg') ?>"
                             alt="QRIS Statis <?= esc($store['store_name']) ?>"
                             class="w-24 h-24 object-contain rounded-xl bg-white p-1.5 border border-slate-200 cursor-pointer"
                             data-lightbox-src="<?= base_url(($store['qris_image_path'] ?? '') ?: 'assets/images/qris-laundry-wijaya.svg') ?>"
                             data-lightbox-title="QRIS Statis <?= esc($store['store_name']) ?>"
                             data-lightbox-subtitle="NMID: <?= esc($store['qris_nmid']) ?>">
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            <div class="font-extrabold text-slate-700 dark:text-slate-200">Pratinjau QRIS Aktif</div>
                            <div>Klik gambar untuk memperbesar. Format didukung: JPG, PNG, WEBP, SVG.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Narasi Sejarah, Visi & Misi -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold mb-1">Sejarah / Cerita UMKM</label>
                    <textarea name="history_text" rows="3" class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"><?= esc($store['history_text']) ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Visi Laundry Wijaya</label>
                    <textarea name="vision_text" rows="3" class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"><?= esc($store['vision_text']) ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Misi Layanan</label>
                    <textarea name="mission_text" rows="3" class="w-full px-3.5 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"><?= esc($store['mission_text']) ?></textarea>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 hover:from-aqua-500 hover:to-mint-500 text-white text-xs sm:text-sm font-extrabold shadow-sm">
                    Simpan Profil &amp; Rekening Outlet
                </button>
            </div>
        </form>
    </section>

    <!-- Target Penjualan Bulanan & Konfigurasi Ambang RFM -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section id="target-section" class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
            <div>
                <h2 class="text-base font-extrabold flex items-center gap-2">
                    <i class="bi bi-bullseye text-mint-500"></i> Target Omzet Bulanan
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Target bulanan tampil sebagai garis pembanding omzet pada grafik pendapatan di Dashboard.</p>
            </div>

            <form action="<?= site_url('owner/target/simpan') ?>" method="post" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-[11px] font-bold mb-1">Tahun</label>
                    <input type="number" name="period_year" min="2024" max="2035" value="<?= date('Y') ?>" required
                           class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold mb-1">Bulan (1–12)</label>
                    <input type="number" name="period_month" min="1" max="12" value="<?= (int) date('n') ?>" required
                           class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold mb-1">Target (Rp)</label>
                    <div class="flex gap-2">
                        <input type="number" name="target_amount" min="100000" step="50000" value="3500000" required
                               class="flex-1 min-w-0 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-mint-600 hover:bg-mint-500 text-white text-xs font-extrabold shrink-0">Simpan</button>
                    </div>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-ocean-50 dark:bg-ocean-800 uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2">Periode</th>
                            <th class="px-3 py-2 text-right">Target Omzet</th>
                            <th class="px-3 py-2 text-right">Diperbarui</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                        <?php foreach ($targets as $tg): ?>
                            <tr>
                                <td class="px-3 py-2 font-bold"><?= sprintf('%04d-%02d', (int) $tg['period_year'], (int) $tg['period_month']) ?></td>
                                <td class="px-3 py-2 text-right font-extrabold text-aqua-600 dark:text-aqua-400"><?= rupiah($tg['target_amount']) ?></td>
                                <td class="px-3 py-2 text-right text-slate-500"><?= esc(indo_date($tg['updated_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Pengaturan Ambang Skor RFM -->
        <section id="rfm-config-section" class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
            <div>
                <h2 class="text-base font-extrabold flex items-center gap-2">
                    <i class="bi bi-sliders text-aqua-500"></i> Kriteria Penilaian Segmen Pelanggan (RFM)
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Atur ambang batas hari kunjungan terakhir (R), jumlah transaksi (F), dan total belanja (M).</p>
            </div>

            <form action="<?= site_url('owner/rfm-config/simpan') ?>" method="post" class="space-y-4 text-xs">
                <?= csrf_field() ?>

                <div>
                    <div class="font-extrabold text-aqua-600 dark:text-aqua-400 mb-1.5">Recency (Maksimal Hari Terakhir Cuci)</div>
                    <div class="grid grid-cols-4 gap-2">
                        <?php foreach ([5, 4, 3, 2] as $sc): ?>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-0.5">Skor <?= $sc ?> (&le;hari)</label>
                                <input type="number" min="1" name="r_s<?= $sc ?>" value="<?= (int) ($rfmConfig['recency']['s' . $sc] ?? 7) ?>" required
                                       class="w-full px-2.5 py-1.5 rounded-lg bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <div class="font-extrabold text-mint-600 dark:text-mint-400 mb-1.5">Frequency (Minimal Jumlah Transaksi Selesai)</div>
                    <div class="grid grid-cols-4 gap-2">
                        <?php foreach ([5, 4, 3, 2] as $sc): ?>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-0.5">Skor <?= $sc ?> (&ge;x)</label>
                                <input type="number" min="1" name="f_s<?= $sc ?>" value="<?= (int) ($rfmConfig['frequency']['s' . $sc] ?? 2) ?>" required
                                       class="w-full px-2.5 py-1.5 rounded-lg bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <div class="font-extrabold text-emerald-600 dark:text-emerald-400 mb-1.5">Monetary (Minimal Akumulasi Belanja Rp)</div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <?php foreach ([5, 4, 3, 2] as $sc): ?>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 mb-0.5">Skor <?= $sc ?> (&ge;Rp)</label>
                                <input type="number" min="1000" step="5000" name="m_s<?= $sc ?>" value="<?= (int) ($rfmConfig['monetary']['s' . $sc] ?? 40000) ?>" required
                                       class="w-full px-2.5 py-1.5 rounded-lg bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit" class="px-5 py-2 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 font-extrabold">
                        Simpan Kriteria Segmen Pelanggan
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
