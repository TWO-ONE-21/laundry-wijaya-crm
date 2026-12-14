<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php if (empty($cart)): ?>
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-12 text-center space-y-4">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-ocean-50 dark:bg-ocean-800 text-aqua-500 flex items-center justify-center">
            <i class="bi bi-basket2 text-3xl"></i>
        </div>
        <h2 class="text-lg font-extrabold">Keranjang Laundry Masih Kosong</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400">Silakan pilih layanan cuci kiloan, express, atau satuan terlebih dahulu.</p>
        <a href="<?= site_url('user/katalog') ?>" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">
            <i class="bi bi-stars"></i> Jelajahi Katalog Layanan
        </a>
    </section>
<?php else: ?>
    <?php
    $qrisImg = ! empty($store['qris_image_path']) ? base_url($store['qris_image_path']) : base_url('assets/images/qris-laundry-wijaya.svg');
    $firstBankKey = array_key_first($bankOptions) ?? 'bca';
    ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6"
         x-data='{
             subtotal: <?= (int) $subtotal ?>,
             discount: 0,
             promoCode: "",
             promoMsg: "",
             promoValid: false,
             fulfillment: "pickup",
             courierKey: "reguler",
             couriers: <?= json_encode($courierOptions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
             payMethod: "transfer",
             bankKey: "<?= esc($firstBankKey, "js") ?>",
             banks: <?= json_encode($bankOptions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
             get shippingCost() {
                 if (this.fulfillment !== "delivery") return 0;
                 return Number((this.couriers[this.courierKey] && this.couriers[this.courierKey].cost) || 5000);
             },
             get grandTotal() {
                 return Math.max(0, this.subtotal - this.discount) + this.shippingCost;
             },
             get activeBank() {
                 return this.banks[this.bankKey] || Object.values(this.banks)[0] || { name: "Bank BCA", account: "-", holder: "Saskia" };
             },
             async applyPromo(codeOverride = null) {
                 if (codeOverride !== null) this.promoCode = codeOverride;
                 if (!this.promoCode.trim()) {
                     this.discount = 0; this.promoValid = false; this.promoMsg = "Masukkan kode promo.";
                     return;
                 }
                 const res = await window.$laundry.postAjax("user/checkout/cek-promo", { promo_code: this.promoCode, subtotal: this.subtotal });
                 this.promoValid = Boolean(res.data && res.data.valid);
                 this.discount   = this.promoValid ? Number(res.data.discount || 0) : 0;
                 this.promoMsg   = (res.data && res.data.message) || "";
                 if (this.promoValid && res.data.code) this.promoCode = res.data.code;
             }
         }'>
        <!-- Kiri: Daftar Layanan di Keranjang & Promo -->
        <div class="lg:col-span-2 space-y-5">
            <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold">Rincian Layanan Dipilih</h2>
                    <form action="<?= site_url('user/keranjang/kosongkan') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="text-xs font-bold text-rose-600 dark:text-rose-400 hover:underline">
                            <i class="bi bi-trash3"></i> Kosongkan Keranjang
                        </button>
                    </form>
                </div>

                <div class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php foreach ($cart as $item): ?>
                        <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="font-extrabold text-sm"><?= esc($item['name']) ?></div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    <?= esc($item['fragrance'] ?? 'Standar') ?> &bull; <?= esc($item['treatment'] ?? '') ?>
                                    <?php if (! empty($item['notes'])): ?>
                                        &bull; <span class="text-aqua-600 dark:text-aqua-400">Catatan: <?= esc($item['notes']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    <?= qty_fmt($item['qty'], $item['unit_label']) ?> &times; <?= rupiah($item['price']) ?>
                                </div>
                            </div>
                            <div class="flex items-center justify-between sm:justify-end gap-3">
                                <strong class="text-sm font-extrabold text-aqua-600 dark:text-aqua-400">
                                    <?= rupiah(round((float) $item['qty'] * (int) $item['price'])) ?>
                                </strong>
                                <form action="<?= site_url('user/keranjang/hapus') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="key" value="<?= esc($item['key']) ?>">
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Kode Promo & Voucher -->
            <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold">Kode Promo &amp; Voucher Member</h2>
                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($rfm['segment_badge']) ?>">
                        Status Member: <?= esc($rfm['segment_label']) ?>
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="text" x-model="promoCode" placeholder="Masukkan kode promo (contoh: CHAMP20 / WIJAYAUMUM)"
                           class="flex-1 px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm uppercase">
                    <button type="button" @click="applyPromo()"
                            class="px-5 py-2.5 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 text-xs font-extrabold">
                        Terapkan Promo
                    </button>
                </div>

                <template x-if="promoMsg">
                    <div class="rounded-xl px-3.5 py-2 text-xs font-bold border"
                         :class="promoValid ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800' : 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800'"
                         x-text="promoMsg"></div>
                </template>

                <?php if (! empty($promos)): ?>
                    <div class="pt-1 flex flex-wrap gap-2">
                        <?php foreach ($promos as $pr): ?>
                            <button type="button" @click="applyPromo('<?= esc($pr['code'], 'js') ?>')"
                                    class="px-3 py-1.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 hover:border-aqua-500 text-xs font-bold">
                                <span class="text-aqua-600 dark:text-aqua-400"><?= esc($pr['code']) ?></span>
                                &bull; <?= $pr['discount_type'] === 'percent' ? $pr['discount_value'] . '%' : rupiah($pr['discount_value']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <!-- Kanan: Form Pengiriman, Pembayaran & Konfirmasi -->
        <div>
            <form action="<?= site_url('user/checkout/proses') ?>" method="post" enctype="multipart/form-data"
                  class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="promo_code" :value="promoValid ? promoCode : ''">

                <h2 class="text-base font-extrabold">Pengiriman &amp; Pembayaran</h2>

                <!-- Metode Pemenuhan -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">Opsi Serah Terima Cucian</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer rounded-xl border p-3 text-xs font-bold flex items-center gap-2 transition"
                               :class="fulfillment === 'pickup' ? 'border-aqua-500 bg-sky-50/70 dark:bg-ocean-800 text-aqua-700 dark:text-aqua-300' : 'border-slate-200 dark:border-ocean-700'">
                            <input type="radio" name="fulfillment_type" value="pickup" x-model="fulfillment" class="accent-aqua-600">
                            <span>Antar/Ambil Sendiri</span>
                        </label>
                        <label class="cursor-pointer rounded-xl border p-3 text-xs font-bold flex items-center gap-2 transition"
                               :class="fulfillment === 'delivery' ? 'border-aqua-500 bg-sky-50/70 dark:bg-ocean-800 text-aqua-700 dark:text-aqua-300' : 'border-slate-200 dark:border-ocean-700'">
                            <input type="radio" name="fulfillment_type" value="delivery" x-model="fulfillment" class="accent-aqua-600">
                            <span>Jemput-Antar Kurir</span>
                        </label>
                    </div>
                </div>

                <div x-show="fulfillment === 'delivery'" x-cloak class="space-y-3">
                    <div>
                        <label for="courier_key" class="block text-xs font-bold mb-1">Pilih Kurir Lokal</label>
                        <select id="courier_key" name="courier_key" x-model="courierKey"
                                class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                            <?php foreach ($courierOptions as $ck => $co): ?>
                                <option value="<?= esc($ck) ?>"><?= esc($co['label']) ?> (+<?= rupiah($co['cost']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="shipping_address" class="block text-xs font-bold mb-1">Alamat Lengkap Jemput-Antar</label>
                        <textarea id="shipping_address" name="shipping_address" rows="2"
                                  class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"><?= esc(old('shipping_address', $user['address'] ?? '')) ?></textarea>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="space-y-2 pt-2 border-t border-slate-100 dark:border-ocean-800">
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer rounded-xl border p-2.5 text-center text-xs font-bold transition"
                               :class="payMethod === 'transfer' ? 'border-aqua-500 bg-sky-50/70 dark:bg-ocean-800 text-aqua-700 dark:text-aqua-300' : 'border-slate-200 dark:border-ocean-700'">
                            <input type="radio" name="payment_method" value="transfer" x-model="payMethod" class="sr-only">
                            <i class="bi bi-bank block text-base mb-0.5"></i> Transfer
                        </label>
                        <label class="cursor-pointer rounded-xl border p-2.5 text-center text-xs font-bold transition"
                               :class="payMethod === 'qris' ? 'border-aqua-500 bg-sky-50/70 dark:bg-ocean-800 text-aqua-700 dark:text-aqua-300' : 'border-slate-200 dark:border-ocean-700'">
                            <input type="radio" name="payment_method" value="qris" x-model="payMethod" class="sr-only">
                            <i class="bi bi-qr-code block text-base mb-0.5"></i> QRIS
                        </label>
                        <label class="cursor-pointer rounded-xl border p-2.5 text-center text-xs font-bold transition"
                               :class="payMethod === 'cod' ? 'border-aqua-500 bg-sky-50/70 dark:bg-ocean-800 text-aqua-700 dark:text-aqua-300' : 'border-slate-200 dark:border-ocean-700'">
                            <input type="radio" name="payment_method" value="cod" x-model="payMethod" class="sr-only">
                            <i class="bi bi-cash-coin block text-base mb-0.5"></i> Tunai/COD
                        </label>
                    </div>
                </div>

                <!-- Box Transfer Bank (Pilih Bank + 1 No Rekening Salin) -->
                <div x-show="payMethod === 'transfer'" x-cloak class="rounded-2xl p-3.5 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200 dark:border-ocean-700 space-y-2.5">
                    <div>
                        <label for="transfer_bank" class="block text-[11px] font-bold mb-1">Pilih Bank Tujuan</label>
                        <select id="transfer_bank" name="transfer_bank" x-model="bankKey"
                                class="w-full px-3 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                            <?php foreach ($bankOptions as $bk => $bInfo): ?>
                                <option value="<?= esc($bk) ?>"><?= esc($bInfo['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex items-center justify-between gap-2 bg-white dark:bg-ocean-900 rounded-xl p-2.5 border border-slate-200 dark:border-ocean-700">
                        <div>
                            <div class="text-[11px] text-slate-400" x-text="activeBank.name + ' • a.n. ' + activeBank.holder"></div>
                            <div class="text-sm font-extrabold tracking-wide" x-text="activeBank.account"></div>
                        </div>
                        <button type="button" @click="copyText((activeBank.account || '').replace(/\D+/g, ''))"
                                class="px-2.5 py-1.5 rounded-lg bg-aqua-500/15 text-aqua-600 dark:text-aqua-400 text-xs font-bold">
                            <i class="bi bi-copy"></i> Salin
                        </button>
                    </div>
                </div>

                <!-- Box QRIS Statis -->
                <div x-show="payMethod === 'qris'" x-cloak class="rounded-2xl p-3.5 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200 dark:border-ocean-700 text-center space-y-2">
                    <img src="<?= esc($qrisImg) ?>" alt="QRIS Statis Laundry Wijaya" class="w-36 mx-auto rounded-xl bg-white p-1.5 border border-slate-200">
                    <div class="text-[11px] text-slate-500 dark:text-slate-400">
                        Scan QRIS Statis <strong><?= esc($store['store_name']) ?></strong>, bayar sesuai total, lalu unggah bukti bayar.
                    </div>
                </div>

                <!-- Upload Bukti Bayar (Transfer / QRIS) -->
                <div x-show="payMethod === 'transfer' || payMethod === 'qris'" x-cloak class="space-y-1.5">
                    <label for="payment_proof" class="block text-xs font-bold">Unggah Bukti Pembayaran (opsional sekarang / bisa menyusul)</label>
                    <input type="file" id="payment_proof" name="payment_proof" accept="image/*,.pdf"
                           class="w-full text-xs file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:font-bold file:bg-aqua-500/15 file:text-aqua-600 dark:file:text-aqua-400 rounded-xl border border-slate-200 dark:border-ocean-700 bg-ocean-50 dark:bg-ocean-800 p-1.5">
                </div>

                <!-- Ringkasan Total -->
                <div class="pt-3 border-t border-slate-100 dark:border-ocean-800 space-y-1.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Subtotal Layanan</span>
                        <strong x-text="formatRupiah(subtotal)"></strong>
                    </div>
                    <div x-show="discount > 0" class="flex justify-between text-emerald-600 dark:text-mint-400">
                        <span>Diskon Promo</span>
                        <strong x-text="'-' + formatRupiah(discount)"></strong>
                    </div>
                    <div x-show="shippingCost > 0" class="flex justify-between">
                        <span class="text-slate-500">Ongkos Kurir</span>
                        <strong x-text="formatRupiah(shippingCost)"></strong>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-ocean-800 text-sm">
                        <span class="font-extrabold">Total Bayar</span>
                        <strong class="text-lg font-extrabold text-aqua-600 dark:text-aqua-400" x-text="formatRupiah(grandTotal)"></strong>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 hover:from-aqua-500 hover:to-mint-500 text-white text-sm font-extrabold shadow-lg shadow-aqua-600/20 transition">
                    <i class="bi bi-check2-circle mr-1"></i> Buat Pesanan Laundry
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
