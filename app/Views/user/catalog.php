<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Hero Ringkas Laundry Wijaya -->
    <section class="rounded-3xl bg-gradient-to-br from-ocean-950 via-ocean-900 to-ocean-700 text-white p-6 sm:p-8 shadow-xl relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-aqua-500/20 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-aqua-500/20 border border-aqua-400/30 text-aqua-300 text-xs font-extrabold">
                        <i class="bi bi-droplet-half mr-1"></i> <?= esc($store['tagline']) ?>
                    </span>
                    <span class="px-3 py-1 rounded-full bg-amber-400/20 border border-amber-300/30 text-amber-200 text-xs font-bold">
                        <i class="bi bi-star-fill text-amber-300 mr-1"></i>
                        <?= number_format((float) ($ratingSummary['avg_rating'] ?? 0), 1, ',', '.') ?> / 5,0
                        (<?= (int) ($ratingSummary['total_reviews'] ?? 0) ?> ulasan)
                    </span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Pesan Laundry Online Praktis &amp; Terpantau</h2>
                <p class="text-sm text-slate-300">
                    Pilih layanan kiloan, express, kilat 6 jam, atau satuan. Bebas pilih parfum laundry favorit (<strong class="text-white">Reverie / Superzet</strong>) serta perawatan anti noda <strong class="text-white">Alkalite</strong>.
                </p>
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <?php if ($rfm):
                        $custCat  = $rfm['customer_category'] ?? 'Baru';
                        $catStyle = match ($custCat) {
                            'VIP'   => 'bg-amber-400/20 border-amber-300/50 text-amber-200',
                            'Loyal' => 'bg-sky-400/20 border-sky-300/50 text-sky-200',
                            default => 'bg-emerald-400/20 border-emerald-300/50 text-emerald-200',
                        };
                    ?>
                        <span class="px-3 py-1.5 rounded-xl border text-xs font-extrabold <?= $catStyle ?>">
                            <i class="bi <?= $custCat === 'VIP' ? 'bi-crown-fill' : ($custCat === 'Loyal' ? 'bi-award-fill' : 'bi-stars') ?> mr-1"></i>
                            Kategori <?= esc($custCat) ?>
                        </span>
                        <span class="px-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-bold">
                            Segmen: <span class="text-aqua-300"><?= esc($rfm['segment_label']) ?></span>
                            &bull; <span class="text-mint-400"><?= (int) $rfm['points'] ?> Poin (<?= esc($rfm['tier_label']) ?>)</span>
                        </span>
                    <?php else: ?>
                        <a href="<?= site_url('register') ?>" class="px-4 py-2 rounded-xl bg-gradient-to-r from-aqua-500 to-mint-500 text-white text-xs font-extrabold shadow-lg shadow-aqua-500/25">
                            <i class="bi bi-person-plus-fill mr-1"></i> Daftar Member &amp; Kumpulkan Poin
                        </a>
                    <?php endif; ?>
                    <a href="<?= site_url('user/dokumentasi') ?>" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-xs font-bold transition">
                        <i class="bi bi-images mr-1"></i> Lihat Outlet &amp; Bahan Cuci
                    </a>
                </div>
            </div>

            <!-- Promo Strip -->
            <?php if (! empty($promos)): ?>
                <div class="lg:w-80 shrink-0 rounded-2xl bg-ocean-950/70 border border-white/15 p-4 space-y-2.5 backdrop-blur">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-aqua-300 flex items-center gap-1.5">
                        <i class="bi bi-ticket-perforated-fill"></i> Promo Tersedia Untuk Anda
                    </div>
                    <div class="space-y-2 max-h-36 overflow-y-auto pr-1">
                        <?php foreach (array_slice($promos, 0, 3) as $pr): ?>
                            <div class="flex items-center justify-between gap-2 rounded-xl bg-white/5 border border-white/10 px-3 py-2">
                                <div class="min-w-0">
                                    <div class="text-xs font-extrabold text-white"><?= esc($pr['code']) ?></div>
                                    <div class="text-[11px] text-slate-300 truncate"><?= esc($pr['title']) ?></div>
                                </div>
                                <button type="button" data-copy-code="<?= esc($pr['code']) ?>"
                                        class="px-2.5 py-1 rounded-lg bg-aqua-500/20 text-aqua-300 hover:bg-aqua-500/30 text-[11px] font-bold shrink-0">
                                    Salin
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($rfm):
        $custCat = $rfm['customer_category'] ?? 'Baru';
    ?>
        <!-- Personalisasi Pengalaman Pelanggan: Baru vs Loyal vs VIP (Soal B.3) -->
        <section class="rounded-2xl p-4 sm:p-5 border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4 <?= $custCat === 'VIP'
            ? 'bg-gradient-to-r from-amber-50 via-yellow-50 to-orange-50 dark:from-amber-950/40 dark:via-ocean-900 dark:to-ocean-900 border-amber-300 dark:border-amber-700'
            : ($custCat === 'Loyal'
                ? 'bg-gradient-to-r from-sky-50 to-indigo-50 dark:from-ocean-900 dark:to-ocean-800 border-sky-200 dark:border-aqua-700'
                : 'bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-ocean-900 dark:to-ocean-800 border-emerald-200 dark:border-mint-700') ?>">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 <?= $custCat === 'VIP'
                    ? 'bg-amber-500 text-white'
                    : ($custCat === 'Loyal' ? 'bg-aqua-600 text-white' : 'bg-mint-600 text-white') ?>">
                    <i class="bi <?= $custCat === 'VIP' ? 'bi-gem' : ($custCat === 'Loyal' ? 'bi-award-fill' : 'bi-stars') ?> text-lg"></i>
                </div>
                <div>
                    <div class="text-xs font-extrabold uppercase tracking-wider <?= $custCat === 'VIP' ? 'text-amber-700 dark:text-amber-300' : ($custCat === 'Loyal' ? 'text-aqua-700 dark:text-aqua-300' : 'text-mint-700 dark:text-mint-400') ?>">
                        <?= $custCat === 'VIP'
                            ? 'Hak Istimewa Member VIP (Prioritas Utama)'
                            : ($custCat === 'Loyal' ? 'Apresiasi Member Loyal Laundry Wijaya' : 'Selamat Datang Member Baru') ?>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">
                        <?php if ($custCat === 'VIP'): ?>
                            Anda menikmati <strong>prioritas antrean mesin 1-pelanggan</strong>, bebas pilih parfum premium tanpa tambahan biaya, serta voucher eksklusif <strong>CHAMP20 (Diskon 20%)</strong>.
                        <?php elseif ($custCat === 'Loyal'): ?>
                            Terima kasih telah mencuci rutin bersama kami! Manfaatkan voucher pelanggan setia <strong>LOYAL10</strong> dan kumpulkan poin menuju level VIP.
                        <?php else: ?>
                            Nikmati potongan perkenalan order pertama dengan kode <strong>NONMEMBER3K</strong> atau <strong>WIJAYAUMUM</strong> saat checkout!
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="<?= site_url('user/promo') ?>" class="px-3.5 py-2 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 text-xs font-extrabold">Lihat Voucher Saya</a>
                <a href="<?= site_url('user/komplain') ?>" class="px-3.5 py-2 rounded-xl bg-white dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">Butuh Bantuan?</a>
            </div>
        </section>
    <?php endif; ?>

    <!-- Filter & Search -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="<?= site_url('user/katalog') ?>"
               class="px-3.5 py-2 rounded-xl text-xs font-bold border transition <?= $category === 'all' ? 'bg-gradient-to-r from-aqua-600 to-mint-600 text-white border-transparent shadow-sm' : 'bg-ocean-50 dark:bg-ocean-800 border-slate-200 dark:border-ocean-700 hover:border-aqua-400' ?>">
                Semua Layanan
            </a>
            <?php foreach ($categories as $catKey => $catLabel): ?>
                <a href="<?= site_url('user/katalog?kategori=' . $catKey . ($keyword !== '' ? '&q=' . urlencode($keyword) : '')) ?>"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold border transition <?= $category === $catKey ? 'bg-gradient-to-r from-aqua-600 to-mint-600 text-white border-transparent shadow-sm' : 'bg-ocean-50 dark:bg-ocean-800 border-slate-200 dark:border-ocean-700 hover:border-aqua-400' ?>">
                    <?= esc($catLabel) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <form method="get" action="<?= site_url('user/katalog') ?>" class="flex items-center gap-2">
            <input type="hidden" name="kategori" value="<?= esc($category) ?>">
            <div class="relative flex-1 sm:w-64">
                <span class="absolute inset-y-0 left-3 flex items-center text-slate-400"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="<?= esc($keyword) ?>" placeholder="Cari layanan laundry..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs focus:outline-none focus:ring-2 focus:ring-aqua-500">
            </div>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 text-xs font-extrabold">Cari</button>
        </form>
    </section>

    <!-- Grid Layanan -->
    <?php if (empty($services)): ?>
        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-12 text-center space-y-2">
            <i class="bi bi-basket2 text-4xl text-slate-400"></i>
            <p class="text-sm font-bold">Layanan tidak ditemukan pada kategori / kata kunci tersebut.</p>
        </section>
    <?php else: ?>
        <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <?php foreach ($services as $srv):
                $srvId  = (int) $srv['id'];
                $rStat  = $serviceRatings[$srvId] ?? null;
                $minQty = (float) ($srv['min_qty'] ?? 1);
                $step   = $srv['unit_label'] === 'pcs' ? '1' : '0.5';
                $imgUrl = base_url($srv['image_path'] ?: 'assets/images/docs/outlet-depan.jpg');
            ?>
                <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden flex flex-col justify-between hover:border-aqua-400/70 transition"
                         x-data="{
                             qty: <?= $minQty ?>,
                             fragrance: '<?= esc($fragrances[0], 'js') ?>',
                             treatment: '<?= esc($treatments[0], 'js') ?>',
                             notes: '',
                             loading: false,
                             async submitCart() {
                                 this.loading = true;
                                 try {
                                     const res = await window.$laundry.postAjax('user/keranjang/tambah', {
                                         service_id: <?= $srvId ?>,
                                         qty: this.qty,
                                         fragrance: this.fragrance,
                                         treatment: this.treatment,
                                         notes: this.notes
                                     });
                                     if (res.ok) {
                                         window.$laundry.applyCartPayload(res.data);
                                         window.$laundry.showToast(res.data.message || 'Berhasil masuk keranjang!', 'success');
                                     } else {
                                         window.$laundry.showToast((res.data && res.data.message) || 'Gagal menambah ke keranjang.', 'error');
                                     }
                                 } catch (e) {
                                     window.$laundry.showToast('Koneksi bermasalah.', 'error');
                                 } finally {
                                     this.loading = false;
                                 }
                             }
                         }">
                    <div>
                        <div class="relative h-44 overflow-hidden bg-ocean-100 dark:bg-ocean-800">
                            <img src="<?= esc($imgUrl) ?>" alt="<?= esc($srv['name']) ?>"
                                 data-lightbox-src="<?= esc($imgUrl) ?>"
                                 data-lightbox-title="<?= esc($srv['name']) ?>"
                                 data-lightbox-subtitle="<?= rupiah($srv['price']) ?> / <?= esc($srv['unit_label']) ?> • Estimasi <?= esc($srv['estimated_duration']) ?>"
                                 class="w-full h-full object-cover cursor-pointer hover:scale-105 transition duration-300" loading="lazy">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-ocean-950/80 text-aqua-300 backdrop-blur">
                                <?= esc($categories[$srv['category']] ?? $srv['category']) ?>
                            </span>
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/90 dark:bg-ocean-900/90 text-slate-800 dark:text-slate-100">
                                <i class="bi bi-clock text-aqua-600 dark:text-aqua-400"></i> <?= esc($srv['estimated_duration']) ?>
                            </span>
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-extrabold text-base leading-snug"><?= esc($srv['name']) ?></h3>
                                <?php if ($rStat): ?>
                                    <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-300 text-xs font-extrabold">
                                        <i class="bi bi-star-fill text-amber-400"></i> <?= number_format($rStat['avg'], 1, ',', '.') ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed line-clamp-2"><?= esc($srv['description']) ?></p>

                            <div class="flex items-baseline justify-between">
                                <div>
                                    <span class="text-lg font-extrabold text-aqua-600 dark:text-aqua-400"><?= rupiah($srv['price']) ?></span>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">/ <?= esc($srv['unit_label']) ?></span>
                                </div>
                                <span class="text-[11px] font-bold text-mint-600 dark:text-mint-400">
                                    Min. <?= qty_fmt($minQty, $srv['unit_label']) ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <form @submit.prevent="submitCart()" class="px-5 pb-5 pt-3 border-t border-slate-100 dark:border-ocean-800 space-y-2.5 bg-ocean-50/40 dark:bg-ocean-950/30">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1">
                                    <?= $srv['unit_label'] === 'kg' ? 'Perkiraan Berat (Kg)' : 'Jumlah (Pcs)' ?>
                                </label>
                                <div class="flex items-center rounded-xl bg-white dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 overflow-hidden">
                                    <button type="button" @click="qty = Math.max(<?= $minQty ?>, Number((Number(qty) - <?= $step ?>).toFixed(2)))"
                                            class="px-2.5 py-1.5 text-xs font-extrabold hover:bg-ocean-100 dark:hover:bg-ocean-700">-</button>
                                    <input type="number" step="<?= $step ?>" min="<?= $minQty ?>" x-model.number="qty"
                                           class="w-full text-center text-xs font-extrabold bg-transparent focus:outline-none py-1.5">
                                    <button type="button" @click="qty = Number((Number(qty) + <?= $step ?>).toFixed(2))"
                                            class="px-2.5 py-1.5 text-xs font-extrabold hover:bg-ocean-100 dark:hover:bg-ocean-700">+</button>
                                </div>
                            </div>

                            <?php if ((int) $srv['allow_fragrance_choice'] === 1): ?>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1">Parfum Laundry</label>
                                    <select x-model="fragrance"
                                            class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                                        <?php foreach ($fragrances as $frag): ?>
                                            <option value="<?= esc($frag) ?>"><?= esc($frag) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php else: ?>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1">Perawatan</label>
                                    <select x-model="treatment"
                                            class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                                        <?php foreach ($treatments as $tr): ?>
                                            <option value="<?= esc($tr) ?>"><?= esc($tr) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ((int) $srv['allow_fragrance_choice'] === 1): ?>
                            <div class="grid grid-cols-2 gap-2">
                                <select x-model="treatment"
                                        class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                                    <?php foreach ($treatments as $tr): ?>
                                        <option value="<?= esc($tr) ?>"><?= esc($tr) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="text" x-model="notes" placeholder="Catatan (misal pisah putih)"
                                       class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                            </div>
                        <?php endif; ?>

                        <button type="submit" :disabled="loading"
                                class="w-full py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 hover:from-aqua-500 hover:to-mint-500 text-white text-xs font-extrabold shadow-md shadow-aqua-600/20 transition flex items-center justify-center gap-2 disabled:opacity-60">
                            <i class="bi bi-bag-plus-fill"></i>
                            <span x-text="loading ? 'Menambahkan...' : 'Tambah ke Keranjang (' + formatRupiah(qty * <?= (int) $srv['price'] ?>) + ')'"></span>
                        </button>
                    </form>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
