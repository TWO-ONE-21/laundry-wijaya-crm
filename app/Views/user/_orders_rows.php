<?php if (empty($orders)): ?>
    <tr>
        <td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">
            Belum ada pesanan laundry. <a href="<?= site_url('user/katalog') ?>" class="font-bold text-aqua-600 dark:text-aqua-400 hover:underline">Pesan layanan sekarang</a>.
        </td>
    </tr>
<?php else: ?>
    <?php foreach ($orders as $ord):
        $st     = order_status_badge($ord['status']);
        $pst    = order_payment_badge($ord);
        $rating = $ratingsMap[(int) $ord['id']] ?? null;
    ?>
        <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/50 transition">
            <td class="px-4 py-3.5 whitespace-nowrap">
                <a href="<?= site_url('user/pesanan/' . $ord['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">
                    <?= esc($ord['invoice_code']) ?>
                </a>
                <div class="text-[11px] text-slate-500 dark:text-slate-400"><?= esc(indo_date($ord['created_at'], true)) ?></div>
            </td>
            <td class="px-4 py-3.5 text-xs min-w-[150px]">
                <div class="font-semibold whitespace-nowrap"><?= count($ord['items']) ?> layanan</div>
                <?php if (! empty($ord['items'][0]['service_name'])): ?>
                    <div class="text-[11px] text-slate-500 truncate max-w-48"><?= esc($ord['items'][0]['service_name']) ?></div>
                <?php endif; ?>
            </td>
            <td class="px-4 py-3.5">
                <div class="flex flex-col items-start gap-1">
                    <div class="text-xs font-bold whitespace-nowrap"><?= esc(payment_method_label($ord['payment_method'])) ?></div>
                    <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes($pst['badge']) ?>">
                        <?= esc($pst['label']) ?>
                    </span>
                </div>
            </td>
            <td class="px-4 py-3.5 font-extrabold text-sm whitespace-nowrap"><?= rupiah($ord['total_amount']) ?></td>
            <td class="px-4 py-3.5 whitespace-nowrap">
                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-[11px] font-extrabold border <?= badge_classes($st['badge']) ?>">
                    <?= esc($st['label']) ?>
                </span>
                <?php if ($rating): ?>
                    <div class="text-[11px] text-amber-500 font-bold mt-1">
                        <i class="bi bi-star-fill"></i> <?= (int) $rating['rating'] ?>/5
                    </div>
                <?php endif; ?>
            </td>
            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                    <?php if (in_array($ord['status'], ['ready_for_pickup', 'delivering'], true)): ?>
                        <form action="<?= site_url('user/pesanan/terima/' . $ord['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold">
                                <i class="bi bi-check2-circle"></i> Pesanan Diterima
                            </button>
                        </form>
                    <?php endif; ?>
                    <a href="<?= site_url('user/pesanan/' . $ord['id']) ?>"
                       class="px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 hover:bg-ocean-200 dark:hover:bg-ocean-700 text-xs font-bold">
                        Lacak
                    </a>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
