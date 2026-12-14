<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden"
         x-data='{
             carts: <?= json_encode($carts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
             async refreshCarts() {
                 try {
                     const res = await fetch("<?= site_url($baseRoute . '/keranjang/data') ?>", { headers: { "X-Requested-With": "XMLHttpRequest" } });
                     const data = await res.json();
                     if (data.ok && Array.isArray(data.carts)) this.carts = data.carts;
                 } catch (e) {}
             }
         }'
         x-init="setInterval(() => refreshCarts(), 15000)">

    <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-extrabold">Keranjang Pelanggan Belum Checkout</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Daftar pelanggan yang sudah memilih layanan laundry namun belum menyelesaikan pemesanan.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes('warning') ?>" x-text="carts.length + ' Pelanggan Aktif'"></span>
            <button type="button" @click="refreshCarts()" class="px-3 py-1.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <i class="bi bi-arrow-clockwise mr-1"></i> Segarkan
            </button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <tr>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Layanan di Keranjang</th>
                    <th class="px-4 py-3">Estimasi Nilai</th>
                    <th class="px-4 py-3">Terakhir Diubah</th>
                    <th class="px-4 py-3 text-right">Tindak Lanjut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                <template x-if="carts.length === 0">
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada keranjang aktif yang tertunda checkout.</td>
                    </tr>
                </template>
                <template x-for="c in carts" :key="c.id">
                    <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                        <td class="px-4 py-3.5">
                            <a :href="'<?= site_url($baseRoute . '/pelanggan') ?>/' + c.user_id" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline" x-text="c.name"></a>
                            <div class="text-xs text-slate-500" x-text="'@' + c.username + ' • ' + (c.phone || '-')"></div>
                        </td>
                        <td class="px-4 py-3.5 text-xs space-y-1">
                            <template x-for="it in (c.items || [])" :key="it.key">
                                <div>
                                    <strong x-text="it.name"></strong>
                                    <span class="text-slate-500" x-text="' (' + formatQty(it.qty, it.unit_label) + ', ' + (it.fragrance || '') + ')'"></span>
                                </div>
                            </template>
                        </td>
                        <td class="px-4 py-3.5 font-extrabold text-mint-600 dark:text-mint-400" x-text="formatRupiah(c.subtotal)"></td>
                        <td class="px-4 py-3.5 text-xs text-slate-500" x-text="c.updated_at"></td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <a :href="'https://wa.me/' + String(c.phone || '').replace(/\D+/g, '').replace(/^0/, '62') + '?text=' + encodeURIComponent('Halo Kak ' + c.name + ', cucian di keranjang Laundry Wijaya senilai ' + formatRupiah(c.subtotal) + ' siap diproses! Bisa kami bantu jemput hari ini?')"
                               target="_blank" rel="noopener noreferrer"
                               x-show="c.phone"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold">
                                <i class="bi bi-whatsapp"></i> Hubungi WA
                            </a>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
