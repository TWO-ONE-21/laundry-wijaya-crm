<?php if (empty($orders)): ?>
    <tr><td colspan="7" class="px-4 py-10 text-center text-sm text-slate-500">Tidak ada pesanan yang cocok dengan filter.</td></tr>
<?php else: ?>
    <?php foreach ($orders as $ord):
        $st       = order_status_badge($ord['status']);
        $pst      = order_payment_badge($ord);
        $proof    = (string) ($ord['payment_proof'] ?? '');
        $proofUrl = $proof !== '' ? base_url($proof) : '';
        $proofExt = $proof !== '' ? strtolower(pathinfo($proof, PATHINFO_EXTENSION)) : '';
        $isImg    = in_array($proofExt, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true);
    ?>
        <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
            <td class="px-4 py-3.5">
                <a href="<?= site_url('admin/transaksi/' . $ord['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($ord['invoice_code']) ?></a>
                <div class="text-[11px] text-slate-500"><?= esc(indo_date($ord['created_at'], true)) ?></div>
            </td>
            <td class="px-4 py-3.5 text-xs">
                <?php if ($proofUrl !== '' && $isImg): ?>
                    <button type="button"
                            data-lightbox-src="<?= esc($proofUrl) ?>"
                            data-lightbox-title="Bukti Pembayaran <?= esc($ord['invoice_code']) ?>"
                            data-lightbox-subtitle="<?= esc($ord['customer_name'] ?: 'Pelanggan') ?> • <?= rupiah($ord['total_amount']) ?>"
                            data-lightbox-url="<?= site_url('admin/transaksi/' . $ord['id']) ?>"
                            title="Klik untuk langsung melihat bukti pembayaran"
                            class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline text-left inline-flex items-center gap-1">
                        <span><?= esc($ord['customer_name'] ?: 'Pelanggan Outlet') ?></span>
                        <i class="bi bi-image"></i>
                    </button>
                <?php elseif (! empty($ord['user_id'])): ?>
                    <a href="<?= site_url('admin/pelanggan/' . $ord['user_id']) ?>" class="font-extrabold hover:text-aqua-600"><?= esc($ord['customer_name'] ?: 'Member') ?></a>
                <?php else: ?>
                    <span class="font-bold"><?= esc($ord['customer_name'] ?: 'Pelanggan Outlet') ?></span>
                <?php endif; ?>
                <div class="text-[11px] text-slate-500"><?= $ord['order_channel'] === 'walk_in' ? 'Kasir Outlet' : 'Online (' . ($ord['fulfillment_type'] === 'pickup' ? 'Ambil' : 'Kurir') . ')' ?></div>
            </td>
            <td class="px-4 py-3.5 text-xs">
                <?= count($ord['items']) ?> layanan
                <?php if (! empty($ord['items'][0]['service_name'])): ?>
                    <div class="text-[11px] text-slate-500 truncate max-w-44"><?= esc($ord['items'][0]['service_name']) ?></div>
                <?php endif; ?>
            </td>
            <td class="px-4 py-3.5 text-xs space-y-1">
                <div>
                    <strong><?= esc(payment_method_label($ord['payment_method'])) ?></strong>
                    <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes($pst['badge']) ?>"><?= esc($pst['label']) ?></span>
                </div>
                <?php if ($proofUrl !== ''): ?>
                    <div>
                        <?php if ($isImg): ?>
                            <button type="button"
                                    data-lightbox-src="<?= esc($proofUrl) ?>"
                                    data-lightbox-title="Bukti Pembayaran <?= esc($ord['invoice_code']) ?>"
                                    data-lightbox-subtitle="<?= esc($ord['customer_name'] ?: '') ?> • <?= rupiah($ord['total_amount']) ?>"
                                    data-lightbox-url="<?= site_url('admin/transaksi/' . $ord['id']) ?>"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-[10px] font-bold hover:border-aqua-500">
                                <i class="bi bi-zoom-in"></i> Lihat Bukti
                            </button>
                        <?php else: ?>
                            <a href="<?= esc($proofUrl) ?>" target="_blank" class="text-[11px] font-bold text-aqua-600 hover:underline">Buka PDF</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </td>
            <td class="px-4 py-3.5 font-extrabold"><?= rupiah($ord['total_amount']) ?></td>
            <td class="px-4 py-3.5"><span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold border <?= badge_classes($st['badge']) ?>"><?= esc($st['label']) ?></span></td>
            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                <a href="<?= site_url('admin/transaksi/' . $ord['id']) ?>" class="px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 hover:bg-ocean-200 text-xs font-bold">
                    Kelola
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
