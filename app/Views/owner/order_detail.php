<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$st       = order_status_badge($order['status']);
$pst      = order_payment_badge($order);
$isPickup = ($order['fulfillment_type'] ?? 'pickup') === 'pickup';
?>
<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="<?= site_url('owner/transaksi') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs font-bold hover:border-aqua-500">
            <i class="bi bi-arrow-left"></i> Kembali ke Transaksi
        </a>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-full text-xs font-extrabold border <?= badge_classes($st['badge']) ?>"><?= esc($st['label']) ?></span>
            <span class="px-3 py-1.5 rounded-full text-xs font-extrabold border <?= badge_classes($pst['badge']) ?>"><?= esc($pst['label']) ?></span>
            <a href="<?= site_url('owner/transaksi/struk/' . $order['id']) ?>" target="_blank"
               class="px-3.5 py-2 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 text-xs font-extrabold">
                <i class="bi bi-printer mr-1"></i> Cetak Nota
            </a>
        </div>
    </div>

    <!-- Ringkasan Status & Jejak Cucian -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Status Operasional Pesanan</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Ringkasan progres pencucian &bull; Pembaruan tahap cucian dikelola oleh Kasir / Admin Outlet.</p>
            </div>
            <?php if (! empty($order['user_id'])): ?>
                <a href="<?= site_url('owner/pelanggan/' . $order['user_id']) ?>" class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">
                    Lihat Profil &amp; Riwayat <?= esc($order['customer_name']) ?> &rarr;
                </a>
            <?php endif; ?>
        </div>
        <div class="rounded-xl p-3.5 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200/70 dark:border-ocean-700 text-xs">
            <strong>Catatan Terkini:</strong> <?= esc($order['tracking_note'] ?: '-') ?>
        </div>
    </section>

    <!-- Bukti Pembayaran -->
    <?= view('shared/payment_box', ['order' => $order, 'store' => $store, 'canUploadProof' => false]) ?>

    <!-- Rincian Layanan & Tagihan -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <section class="lg:col-span-2 rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm">
            <h2 class="text-base font-extrabold mb-3">Rincian Item Cucian</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-ocean-50 dark:bg-ocean-800 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2.5">Layanan</th>
                            <th class="px-3 py-2.5">Parfum &amp; Perawatan</th>
                            <th class="px-3 py-2.5 text-right">Berat / Qty</th>
                            <th class="px-3 py-2.5 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                        <?php foreach ($order['items'] as $it): ?>
                            <tr>
                                <td class="px-3 py-3">
                                    <div class="font-bold"><?= esc($it['service_name'] ?? 'Layanan') ?></div>
                                    <?php if (! empty($it['notes'])): ?>
                                        <div class="text-[11px] text-aqua-600 dark:text-aqua-400"><?= esc($it['notes']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 py-3 text-xs">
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

        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-3 text-xs">
            <h2 class="text-base font-extrabold">Info Pelanggan &amp; Biaya</h2>
            <div class="space-y-1.5">
                <div class="flex justify-between"><span class="text-slate-500">Nama</span><strong><?= esc($order['customer_name'] ?: '-') ?></strong></div>
                <div class="flex justify-between"><span class="text-slate-500">WhatsApp</span><strong><?= esc($order['member_phone'] ?: '-') ?></strong></div>
                <div class="flex justify-between"><span class="text-slate-500">Kanal</span><strong><?= $order['order_channel'] === 'walk_in' ? 'Kasir Outlet' : 'Online' ?></strong></div>
                <div class="flex justify-between"><span class="text-slate-500">Pemenuhan</span><strong><?= $isPickup ? 'Ambil Sendiri' : 'Kurir Lokal' ?></strong></div>
                <div class="flex justify-between"><span class="text-slate-500">Alamat</span><strong class="text-right max-w-44"><?= esc($order['shipping_address'] ?: '-') ?></strong></div>
            </div>
            <div class="pt-3 border-t border-slate-100 dark:border-ocean-800 space-y-1.5">
                <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><strong><?= rupiah($order['subtotal']) ?></strong></div>
                <?php if ((int) $order['discount_amount'] > 0): ?>
                    <div class="flex justify-between text-emerald-600 dark:text-mint-400"><span>Diskon</span><strong>-<?= rupiah($order['discount_amount']) ?></strong></div>
                <?php endif; ?>
                <div class="flex justify-between"><span class="text-slate-500">Ongkir</span><strong><?= rupiah($order['shipping_cost']) ?></strong></div>
                <div class="flex justify-between items-center pt-2 border-t border-slate-100 dark:border-ocean-800 text-sm">
                    <span class="font-extrabold">Total</span>
                    <strong class="text-lg font-extrabold text-aqua-600 dark:text-aqua-400"><?= rupiah($order['total_amount']) ?></strong>
                </div>
            </div>
        </section>
    </div>

    <?php if (! empty($rating)): ?>
        <?= view('shared/order_rating_box', [
            'order'     => $order,
            'rating'    => $rating,
            'canSubmit' => false,
            'canReply'  => true,
            'replyUrl'  => site_url('owner/ulasan/balas/' . $rating['id']),
        ]) ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
