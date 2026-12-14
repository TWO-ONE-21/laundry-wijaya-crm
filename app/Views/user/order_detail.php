<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$st  = order_status_badge($order['status']);
$pst = order_payment_badge($order);
?>
<div class="space-y-5"
     x-data="{
         statusLabel: '<?= esc($st['label'], 'js') ?>',
         payLabel: '<?= esc($pst['label'], 'js') ?>',
         async pollOrder() {
             try {
                 const res = await fetch('<?= site_url('user/pesanan/status/' . $order['id']) ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                 const data = await res.json();
                 if (data.ok) {
                     this.statusLabel = data.status_label;
                     this.payLabel    = data.payment_label;
                     const box = document.getElementById('tracking-panel-box');
                     if (box && data.tracking_html) box.innerHTML = data.tracking_html;
                 }
             } catch (e) {}
         }
     }"
     x-init="setInterval(() => pollOrder(), 10000)">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="<?= site_url('user/pesanan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs font-bold hover:border-aqua-500">
            <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
        </a>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-full text-xs font-extrabold border <?= badge_classes($st['badge']) ?>" x-text="statusLabel"></span>
            <a href="<?= site_url('user/pesanan/struk/' . $order['id']) ?>" target="_blank"
               class="px-3.5 py-2 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 text-xs font-extrabold">
                <i class="bi bi-printer mr-1"></i> Cetak Nota
            </a>
        </div>
    </div>

    <!-- Panel 6 Tahap Cucian -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Pelacakan Proses Cucian <?= esc($order['invoice_code']) ?></h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Masuk: <?= esc(indo_date($order['created_at'], true)) ?></p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold border <?= badge_classes($pst['badge']) ?>" x-text="payLabel"></span>
        </div>

        <div id="tracking-panel-box">
            <?= $this->include('user/_order_tracking_panel') ?>
        </div>
    </section>

    <!-- Pembayaran (Transfer / QRIS Statis) -->
    <?= view('shared/payment_box', ['order' => $order, 'store' => $store, 'canUploadProof' => true]) ?>

    <!-- Rincian Layanan & Biaya -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <section class="lg:col-span-2 rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm">
            <h2 class="text-base font-extrabold mb-3">Rincian Layanan Laundry</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-ocean-50 dark:bg-ocean-800 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2.5">Layanan</th>
                            <th class="px-3 py-2.5">Parfum &amp; Perawatan</th>
                            <th class="px-3 py-2.5 text-right">Qty</th>
                            <th class="px-3 py-2.5 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                        <?php foreach ($order['items'] as $it): ?>
                            <tr>
                                <td class="px-3 py-3">
                                    <div class="font-bold"><?= esc($it['service_name'] ?? 'Layanan') ?></div>
                                    <?php if (! empty($it['notes'])): ?>
                                        <div class="text-[11px] text-aqua-600 dark:text-aqua-400">Catatan: <?= esc($it['notes']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-600 dark:text-slate-300">
                                    <div><?= esc($it['fragrance_option'] ?: '-') ?></div>
                                    <div class="text-[11px] text-slate-400"><?= esc($it['extra_treatment'] ?: '') ?></div>
                                </td>
                                <td class="px-3 py-3 text-right font-semibold"><?= esc(qty_fmt($it['quantity'], $it['unit_label'] ?? 'kg')) ?></td>
                                <td class="px-3 py-3 text-right font-extrabold"><?= rupiah($it['item_subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-3">
            <h2 class="text-base font-extrabold">Ringkasan Tagihan</h2>
            <div class="space-y-1.5 text-xs">
                <div class="flex justify-between"><span class="text-slate-500">Pengambilan / Antar</span><strong><?= $order['fulfillment_type'] === 'pickup' ? 'Ambil Sendiri' : 'Kurir Lokal' ?></strong></div>
                <div class="flex justify-between"><span class="text-slate-500">Alamat</span><strong class="text-right max-w-44"><?= esc($order['shipping_address'] ?: '-') ?></strong></div>
                <div class="flex justify-between"><span class="text-slate-500">Metode Bayar</span><strong><?= esc(payment_method_label($order['payment_method'])) ?></strong></div>
            </div>
            <div class="pt-3 border-t border-slate-100 dark:border-ocean-800 space-y-1.5 text-xs">
                <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><strong><?= rupiah($order['subtotal']) ?></strong></div>
                <?php if ((int) $order['discount_amount'] > 0): ?>
                    <div class="flex justify-between text-emerald-600 dark:text-mint-400">
                        <span>Diskon<?= ! empty($order['promo_code']) ? ' (' . esc($order['promo_code']) . ')' : '' ?></span>
                        <strong>-<?= rupiah($order['discount_amount']) ?></strong>
                    </div>
                <?php endif; ?>
                <div class="flex justify-between"><span class="text-slate-500">Ongkos Kurir</span><strong><?= rupiah($order['shipping_cost']) ?></strong></div>
                <div class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-ocean-800 text-sm">
                    <span class="font-extrabold">Total Bayar</span>
                    <strong class="text-lg font-extrabold text-aqua-600 dark:text-aqua-400"><?= rupiah($order['total_amount']) ?></strong>
                </div>
            </div>
        </section>
    </div>

    <?php if ($order['status'] === 'completed' || ! empty($rating)): ?>
        <?= view('shared/order_rating_box', ['order' => $order, 'rating' => $rating, 'canSubmit' => $order['status'] === 'completed', 'canReply' => false]) ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
