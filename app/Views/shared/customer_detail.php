<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$catMeta      = customer_category_badge($customer['customer_category'] ?? 'Baru');
$pipeMeta     = pipeline_stage_meta($customer['pipeline_stage'] ?? 'prospek');
$canOpenOrder = in_array($baseRoute, ['admin', 'owner'], true);
?>
<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="<?= site_url($baseRoute . '/pelanggan') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs font-bold hover:border-aqua-500">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Pelanggan
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($catMeta['badge']) ?>">Kategori: <?= esc($catMeta['label']) ?></span>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($pipeMeta['badge']) ?>">Pipeline: <?= esc($pipeMeta['label']) ?></span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-2">
            <h2 class="text-base font-extrabold mb-2">Profil 360° Pelanggan</h2>
            <p class="text-sm"><strong>Nama:</strong> <?= esc($customer['name']) ?> <span class="text-slate-400">(@<?= esc($customer['username']) ?>)</span></p>
            <p class="text-sm"><strong>Email:</strong> <?= esc($customer['email']) ?></p>
            <p class="text-sm"><strong>WhatsApp:</strong> <?= esc($customer['phone'] ?: '-') ?></p>
            <p class="text-sm"><strong>Alamat:</strong> <?= esc($customer['address'] ?: '-') ?></p>
            <p class="text-sm"><strong>Tanggal Lahir:</strong> <?= ! empty($customer['birth_date']) ? esc(indo_date($customer['birth_date'])) : 'Belum diisi' ?></p>
            <p class="text-sm"><strong>Bergabung:</strong> <?= esc(indo_date($customer['created_at'])) ?></p>
            <?php if (! empty($customer['phone'])): ?>
                <div class="pt-2">
                    <a href="<?= esc(wa_link($customer['phone'], 'Halo Kak ' . $customer['name'] . ' dari Laundry Wijaya!')) ?>" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-extrabold">
                        <i class="bi bi-whatsapp"></i> Hubungi via WhatsApp
                    </a>
                </div>
            <?php endif; ?>
        </section>

        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-base font-extrabold">Loyalitas RFM &amp; Tahap Pipeline</h2>
                <div class="flex items-center gap-1.5">
                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($rfm['segment_badge']) ?>"><?= esc($rfm['segment_label']) ?></span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($rfm['tier_badge']) ?>"><?= esc($rfm['tier_label']) ?> (<?= (int) $rfm['points'] ?> Poin)</span>
                </div>
            </div>
            <p class="text-sm"><strong>Skor Total RFM:</strong> <?= (int) $rfm['total_score'] ?> / 15 (R=<?= (int) $rfm['r_score'] ?>, F=<?= (int) $rfm['f_score'] ?>, M=<?= (int) $rfm['m_score'] ?>)</p>
            <p class="text-sm"><strong>Frekuensi &amp; Total Belanja:</strong> <?= (int) $rfm['frequency'] ?>x &bull; <?= rupiah($rfm['monetary']) ?></p>
            <p class="text-xs text-slate-500 dark:text-slate-400"><strong>Saran Pelayanan:</strong> <?= esc($rfm['segment_action']) ?></p>

            <form action="<?= site_url($baseRoute . '/pipeline/pindah/' . $customer['id']) ?>" method="post" class="pt-3 border-t border-slate-100 dark:border-ocean-800 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <?= csrf_field() ?>
                <select name="pipeline_stage" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                    <?php foreach (['prospek' => 'Prospek', 'negosiasi' => 'Negosiasi', 'deal' => 'Deal', 'loyal' => 'Loyal'] as $sk => $sl): ?>
                        <option value="<?= esc($sk) ?>" <?= ($customer['pipeline_stage'] ?? 'prospek') === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="pipeline_notes" value="<?= esc($customer['pipeline_notes'] ?? '') ?>" placeholder="Catatan pipeline..."
                       class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                <button type="submit" class="py-2 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Update Pipeline</button>
            </form>
        </section>
    </div>

    <!-- Jejak Interaksi Pelanggan -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Jejak Interaksi &amp; Komunikasi (<?= count($interactions ?? []) ?>)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Catat langsung chat, janji antar-jemput, atau follow-up pelanggan ini.</p>
            </div>
        </div>
        <form action="<?= site_url($baseRoute . '/interaksi/tambah') ?>" method="post" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
            <?= csrf_field() ?>
            <input type="hidden" name="user_id" value="<?= (int) $customer['id'] ?>">
            <select name="channel" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <?php foreach ($channels as $ck => $cl): ?>
                    <option value="<?= esc($ck) ?>"><?= esc($cl) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="interaction_type" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <?php foreach ($intTypes as $tk => $tl): ?>
                    <option value="<?= esc($tk) ?>"><?= esc($tl) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="subject" required placeholder="Topik / ringkasan chat / janji..."
                   class="sm:col-span-2 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <button type="submit" class="py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">Catat Interaksi</button>
            <textarea name="notes" rows="2" placeholder="Catatan tambahan (opsional)..."
                      class="sm:col-span-2 lg:col-span-5 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
        </form>

        <?php if (! empty($interactions)): ?>
            <div class="divide-y divide-slate-100 dark:divide-ocean-800">
                <?php foreach ($interactions as $in): ?>
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div>
                            <span class="font-extrabold text-aqua-600 dark:text-aqua-400">[<?= esc(strtoupper($in['channel'])) ?> • <?= esc($intTypes[$in['interaction_type']] ?? $in['interaction_type']) ?>]</span>
                            <span class="font-bold text-slate-900 dark:text-white ml-1"><?= esc($in['subject']) ?></span>
                            <?php if (! empty($in['notes'])): ?>
                                <p class="text-slate-500 dark:text-slate-400 mt-0.5"><?= esc($in['notes']) ?></p>
                            <?php endif; ?>
                        </div>
                        <span class="text-[11px] text-slate-400 whitespace-nowrap"><?= esc(indo_date($in['created_at'] ?? null, true)) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-xs text-slate-400">Belum ada catatan interaksi untuk pelanggan ini.</p>
        <?php endif; ?>
    </section>

    <!-- Riwayat Tiket Komplain Pelanggan (Poin 4 & Soal B.2) -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-3">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Riwayat Tiket Komplain (<?= count($complaints ?? []) ?>)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Semua komplain dari Portal Web, WA, Instagram, dan Email terhimpun pada profil pelanggan ini.</p>
            </div>
            <a href="<?= site_url($baseRoute . '/komplain') ?>" class="px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Buka Manajemen Komplain</a>
        </div>
        <?php if (! empty($complaints)): ?>
            <div class="divide-y divide-slate-100 dark:divide-ocean-800 text-xs">
                <?php foreach ($complaints as $cp):
                    $stB = \App\Models\ComplaintModel::STATUS_META[$cp['status']] ?? ['label' => $cp['status'], 'badge' => 'secondary'];
                ?>
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div>
                            <a href="<?= site_url($baseRoute . '/komplain/' . $cp['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($cp['ticket_code']) ?></a>
                            <span class="ml-1 px-2 py-0.5 rounded-md bg-ocean-50 dark:bg-ocean-800 text-[10px] font-bold"><?= esc(strtoupper($cp['channel'])) ?></span>
                            <span class="font-bold ml-1"><?= esc($cp['subject']) ?></span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($stB['badge']) ?>"><?= esc($stB['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-xs text-slate-400">Belum ada tiket komplain dari pelanggan ini.</p>
        <?php endif; ?>
    </section>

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
                        <?php if ($canOpenOrder): ?><th class="px-4 py-3 text-right">Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="<?= $canOpenOrder ? 7 : 6 ?>" class="px-4 py-8 text-center text-slate-500">Belum ada pesanan tercatat.</td></tr>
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
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <?php if ($canOpenOrder): ?>
                                        <a href="<?= site_url($baseRoute . '/transaksi/' . $ord['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($ord['invoice_code']) ?></a>
                                    <?php else: ?>
                                        <span class="font-extrabold text-slate-800 dark:text-slate-100"><?= esc($ord['invoice_code']) ?></span>
                                    <?php endif; ?>
                                </td>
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
                                                        data-lightbox-url="<?= $canOpenOrder ? site_url($baseRoute . '/transaksi/' . $ord['id']) : '' ?>"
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
                                <?php if ($canOpenOrder): ?>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap"><a href="<?= site_url($baseRoute . '/transaksi/' . $ord['id']) ?>" class="inline-block px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold"><?= $baseRoute === 'owner' ? 'Detail' : 'Kelola' ?></a></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
