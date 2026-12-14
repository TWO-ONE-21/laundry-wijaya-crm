<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-5">
    <div>
        <a href="<?= site_url($baseRoute . '/pelanggan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs font-bold hover:border-aqua-500">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Pelanggan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-2">
            <h2 class="text-base font-extrabold mb-2">Profil Member Laundry</h2>
            <p class="text-sm"><strong>Nama:</strong> <?= esc($customer['name']) ?> <span class="text-slate-400">(@<?= esc($customer['username']) ?>)</span></p>
            <p class="text-sm"><strong>Email:</strong> <?= esc($customer['email']) ?></p>
            <p class="text-sm"><strong>WhatsApp:</strong> <?= esc($customer['phone'] ?: '-') ?></p>
            <p class="text-sm"><strong>Alamat:</strong> <?= esc($customer['address'] ?: '-') ?></p>
            <p class="text-sm"><strong>Bergabung:</strong> <?= esc(indo_date($customer['created_at'])) ?></p>
            <?php if (! empty($customer['phone'])): ?>
                <div class="pt-2">
                    <a href="<?= esc(wa_link($customer['phone'], 'Halo Kak ' . $customer['name'] . ' dari Laundry Wijaya!')) ?>" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-extrabold">
                        <i class="bi bi-whatsapp"></i> Hubungi Pelanggan
                    </a>
                </div>
            <?php endif; ?>
        </section>

        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-extrabold">Profil Loyalitas &amp; Segmen (RFM)</h2>
                <div class="flex items-center gap-1.5">
                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($rfm['segment_badge']) ?>"><?= esc($rfm['segment_label']) ?></span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($rfm['tier_badge']) ?>"><?= esc($rfm['tier_label']) ?> (<?= (int) $rfm['points'] ?> Poin)</span>
                </div>
            </div>
            <p class="text-sm"><strong>Skor Total RFM:</strong> <?= (int) $rfm['total_score'] ?> / 15 (R=<?= (int) $rfm['r_score'] ?>, F=<?= (int) $rfm['f_score'] ?>, M=<?= (int) $rfm['m_score'] ?>)</p>
            <p class="text-sm"><strong>Frekuensi Selesai:</strong> <?= (int) $rfm['frequency'] ?> transaksi</p>
            <p class="text-sm"><strong>Total Belanja:</strong> <?= rupiah($rfm['monetary']) ?></p>
            <p class="text-xs text-slate-500 dark:text-slate-400 pt-1"><strong>Saran Pelayanan:</strong> <?= esc($rfm['segment_action']) ?></p>
        </section>
    </div>

    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800">
            <h2 class="text-base font-extrabold">Riwayat Pesanan &amp; Bukti Pembayaran Member</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Faktur</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Layanan</th>
                        <th class="px-4 py-3">Pembayaran &amp; Bukti Bayar</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada pesanan tercatat.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $ord):
                            $st       = order_status_badge($ord['status']);
                            $pst      = order_payment_badge($ord);
                            $tb       = ($ord['payment_method'] ?? '') === 'transfer' ? transfer_bank_info($ord['transfer_bank'] ?? null) : null;
                            $proof    = (string) ($ord['payment_proof'] ?? '');
                            $proofUrl = $proof !== '' ? base_url($proof) : '';
                            $proofExt = $proof !== '' ? strtolower(pathinfo($proof, PATHINFO_EXTENSION)) : '';
                            $isImg    = in_array($proofExt, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true);
                        ?>
                            <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                                <td class="px-4 py-3.5 whitespace-nowrap"><a href="<?= site_url($baseRoute . '/transaksi/' . $ord['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($ord['invoice_code']) ?></a></td>
                                <td class="px-4 py-3.5 text-xs whitespace-nowrap"><?= esc(indo_date($ord['created_at'], true)) ?></td>
                                <td class="px-4 py-3.5 text-xs whitespace-nowrap"><?= count($ord['items']) ?> layanan</td>
                                <td class="px-4 py-3.5 text-xs">
                                    <div class="flex flex-col items-start gap-1">
                                        <strong class="whitespace-nowrap"><?= esc(payment_method_label($ord['payment_method'])) ?></strong>
                                        <span class="inline-flex items-center whitespace-nowrap px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes($pst['badge']) ?>"><?= esc($pst['label']) ?></span>
                                    </div>
                                    <?php if ($tb !== null): ?>
                                        <div class="text-[11px] text-slate-500 whitespace-nowrap mt-1"><?= esc($tb['name']) ?> (<?= esc($tb['account']) ?>)</div>
                                    <?php endif; ?>
                                    <?php if ($proofUrl !== ''): ?>
                                        <div class="mt-1.5">
                                            <?php if ($isImg): ?>
                                                <button type="button"
                                                        data-lightbox-src="<?= esc($proofUrl) ?>"
                                                        data-lightbox-title="Bukti Pembayaran <?= esc($ord['invoice_code']) ?>"
                                                        data-lightbox-subtitle="<?= esc($customer['name']) ?> • <?= rupiah($ord['total_amount']) ?>"
                                                        data-lightbox-url="<?= site_url($baseRoute . '/transaksi/' . $ord['id']) ?>"
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 hover:border-aqua-500 text-[11px] font-bold whitespace-nowrap">
                                                    <img src="<?= esc($proofUrl) ?>" alt="Bukti" class="w-5 h-5 object-cover rounded">
                                                    <span>Lihat Bukti Bayar</span>
                                                </button>
                                            <?php else: ?>
                                                <a href="<?= esc($proofUrl) ?>" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-ocean-50 dark:bg-ocean-800 border border-slate-200 text-[11px] font-bold whitespace-nowrap">
                                                    <i class="bi bi-file-earmark-pdf-fill text-rose-500"></i> Buka Bukti PDF
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3.5 font-extrabold whitespace-nowrap"><?= rupiah($ord['total_amount']) ?></td>
                                <td class="px-4 py-3.5 whitespace-nowrap"><span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-[11px] font-extrabold border <?= badge_classes($st['badge']) ?>"><?= esc($st['label']) ?></span></td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap"><a href="<?= site_url($baseRoute . '/transaksi/' . $ord['id']) ?>" class="inline-block px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold"><?= $baseRoute === 'owner' ? 'Detail' : 'Kelola' ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
