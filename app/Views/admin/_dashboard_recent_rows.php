<?php if (empty($recentOrders)): ?>
    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada pesanan tercatat.</td></tr>
<?php else: ?>
    <?php foreach ($recentOrders as $ord):
        $st       = order_status_badge($ord['status']);
        $pst      = order_payment_badge($ord);
        $proof    = (string) ($ord['payment_proof'] ?? '');
        $proofUrl = $proof !== '' ? base_url($proof) : '';
    ?>
        <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
            <td class="px-4 py-3">
                <a href="<?= site_url('admin/transaksi/' . $ord['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($ord['invoice_code']) ?></a>
                <div class="text-[11px] text-slate-500"><?= esc(indo_date($ord['created_at'], true)) ?></div>
            </td>
            <td class="px-4 py-3 text-xs">
                <?php if ($proofUrl !== ''): ?>
                    <button type="button"
                            data-lightbox-src="<?= esc($proofUrl) ?>"
                            data-lightbox-title="Bukti Bayar <?= esc($ord['invoice_code']) ?>"
                            data-lightbox-subtitle="<?= esc($ord['customer_name'] ?: 'Pelanggan') ?> • <?= rupiah($ord['total_amount']) ?>"
                            data-lightbox-url="<?= site_url('admin/transaksi/' . $ord['id']) ?>"
                            class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline text-left">
                        <?= esc($ord['customer_name'] ?: 'Pelanggan Outlet') ?> <i class="bi bi-image ml-0.5"></i>
                    </button>
                <?php else: ?>
                    <span class="font-bold"><?= esc($ord['customer_name'] ?: 'Pelanggan Outlet') ?></span>
                <?php endif; ?>
                <div class="text-[11px] text-slate-500"><?= $ord['order_channel'] === 'walk_in' ? 'Kasir Outlet' : 'Online' ?></div>
            </td>
            <td class="px-4 py-3 text-xs">
                <strong><?= esc(payment_method_label($ord['payment_method'])) ?></strong>
                <div><span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes($pst['badge']) ?>"><?= esc($pst['label']) ?></span></div>
            </td>
            <td class="px-4 py-3 font-extrabold"><?= rupiah($ord['total_amount']) ?></td>
            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold border <?= badge_classes($st['badge']) ?>"><?= esc($st['label']) ?></span></td>
            <td class="px-4 py-3 text-right">
                <a href="<?= site_url('admin/transaksi/' . $ord['id']) ?>" class="px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Kelola</a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
