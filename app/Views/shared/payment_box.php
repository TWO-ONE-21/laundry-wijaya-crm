<?php
$method = $order['payment_method'] ?? 'cod';
if (! in_array($method, ['transfer', 'qris'], true)) {
    return;
}

$canUploadProof = $canUploadProof ?? false;
$store          = $store ?? store_profile_cached();
$isPaid         = (($order['payment_status'] ?? 'unpaid') === 'paid');
$isCancelled    = (($order['status'] ?? '') === 'cancelled');
$hasProof       = ! empty($order['payment_proof']);
$pst            = order_payment_badge($order);
$proofPath      = (string) ($order['payment_proof'] ?? '');
$proofUrl       = $hasProof ? base_url($proofPath) : '';
$proofExt       = $hasProof ? strtolower(pathinfo($proofPath, PATHINFO_EXTENSION)) : '';
$isImageProof   = in_array($proofExt, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true);

$bankInfo      = $method === 'transfer' ? transfer_bank_info($order['transfer_bank'] ?? null) : null;
$bankName      = $bankInfo['name'] ?? 'Transfer Bank';
$accountNo     = $bankInfo['account'] ?? '-';
$accountHolder = $bankInfo['holder'] ?? ($store['owner_name'] . ' (' . $store['store_name'] . ')');
$qrisImg       = ! empty($store['qris_image_path']) ? base_url($store['qris_image_path']) : base_url('assets/images/qris-laundry-wijaya.svg');
?>
<section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-base font-extrabold flex items-center gap-2">
                <i class="bi <?= $method === 'qris' ? 'bi-qr-code-scan' : 'bi-bank' ?> text-aqua-600 dark:text-aqua-400"></i>
                <span><?= $method === 'qris' ? 'Pembayaran QRIS Statis Laundry Wijaya' : 'Pembayaran ' . esc($bankName) ?></span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                <?php if ($isPaid): ?>
                    Pembayaran telah diverifikasi lunas<?= ! empty($order['paid_at']) ? ' pada ' . esc(indo_date($order['paid_at'], true)) : '' ?>.
                <?php elseif ($isCancelled): ?>
                    Pesanan dibatalkan.
                <?php elseif ($hasProof): ?>
                    Bukti pembayaran sudah diunggah dan menunggu verifikasi Admin.
                <?php elseif ($method === 'qris'): ?>
                    Pindai kode QRIS statis di bawah memakai aplikasi e-wallet/m-banking, masukkan nominal sesuai total, lalu unggah bukti bayar.
                <?php else: ?>
                    Silakan transfer sesuai nominal ke rekening tujuan di bawah ini, lalu unggah bukti transfer.
                <?php endif; ?>
            </p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($pst['badge']) ?>"><?= esc($pst['label']) ?></span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
        <?php if ($method === 'qris'): ?>
            <div class="rounded-2xl p-4 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200 dark:border-ocean-700 text-center space-y-3">
                <img src="<?= esc($qrisImg) ?>" alt="QRIS Statis Laundry Wijaya"
                     data-lightbox-src="<?= esc($qrisImg) ?>"
                     data-lightbox-title="QRIS Statis <?= esc($store['store_name']) ?>"
                     data-lightbox-subtitle="NMID: <?= esc($store['qris_nmid'] ?? 'ID1026003152026') ?>"
                     class="w-48 max-w-full mx-auto rounded-xl bg-white p-2 border border-slate-200 shadow-sm cursor-pointer">
                <div class="text-xs text-slate-500 dark:text-slate-400">NMID: <strong class="text-slate-700 dark:text-slate-200"><?= esc($store['qris_nmid'] ?? '-') ?></strong></div>
                <div class="flex items-center justify-center gap-2 pt-1">
                    <span class="text-lg font-extrabold text-aqua-600 dark:text-aqua-400"><?= rupiah($order['total_amount']) ?></span>
                    <button type="button" data-copy-code="<?= (int) $order['total_amount'] ?>"
                            class="px-2.5 py-1 rounded-lg bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs font-bold hover:border-aqua-500">
                        <i class="bi bi-copy"></i> Salin Nominal
                    </button>
                </div>
            </div>
        <?php else: ?>
            <div class="rounded-2xl p-4 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200 dark:border-ocean-700 space-y-3">
                <div>
                    <div class="text-[11px] font-bold uppercase text-slate-400">Bank Tujuan</div>
                    <div class="text-sm font-extrabold mt-0.5"><?= esc($bankName) ?></div>
                </div>
                <div>
                    <div class="text-[11px] font-bold uppercase text-slate-400">Nomor Rekening</div>
                    <div class="flex items-center justify-between gap-2 mt-0.5">
                        <strong class="text-base font-extrabold tracking-wide"><?= esc($accountNo) ?></strong>
                        <button type="button" data-copy-code="<?= esc(preg_replace('/\D+/', '', $accountNo)) ?>"
                                class="px-2.5 py-1 rounded-lg bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs font-bold hover:border-aqua-500">
                            <i class="bi bi-copy"></i> Salin
                        </button>
                    </div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">a.n. <?= esc($accountHolder) ?></div>
                </div>
                <div class="pt-2 border-t border-slate-200/80 dark:border-ocean-700">
                    <div class="text-[11px] font-bold uppercase text-slate-400">Total Pembayaran</div>
                    <div class="flex items-center justify-between gap-2 mt-0.5">
                        <strong class="text-xl font-extrabold text-aqua-600 dark:text-aqua-400"><?= rupiah($order['total_amount']) ?></strong>
                        <button type="button" data-copy-code="<?= (int) $order['total_amount'] ?>"
                                class="px-2.5 py-1 rounded-lg bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs font-bold hover:border-aqua-500">
                            <i class="bi bi-copy"></i> Salin Nominal
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="space-y-4">
            <?php if ($hasProof): ?>
                <div>
                    <div class="text-xs font-bold mb-2">Bukti Pembayaran Terunggah</div>
                    <?php if ($isImageProof): ?>
                        <button type="button"
                                data-lightbox-src="<?= esc($proofUrl) ?>"
                                data-lightbox-title="Bukti Pembayaran <?= esc($order['invoice_code']) ?>"
                                data-lightbox-subtitle="<?= esc($order['customer_name'] ?? '') ?> — <?= rupiah($order['total_amount']) ?>"
                                class="group relative block max-w-[260px] rounded-2xl overflow-hidden border border-slate-200 dark:border-ocean-700 shadow-sm">
                            <img src="<?= esc($proofUrl) ?>" alt="Bukti pembayaran <?= esc($order['invoice_code']) ?>" class="w-full h-44 object-cover group-hover:scale-105 transition duration-200">
                            <span class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg bg-slate-950/75 text-white text-[11px] font-bold">
                                <i class="bi bi-zoom-in"></i> Perbesar
                            </span>
                        </button>
                    <?php else: ?>
                        <a href="<?= esc($proofUrl) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold hover:border-aqua-500">
                            <i class="bi bi-file-earmark-pdf-fill text-rose-500"></i> Buka File Bukti Pembayaran
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($canUploadProof && ! $isPaid && ! $isCancelled): ?>
                <form action="<?= site_url('user/pesanan/bukti/' . $order['id']) ?>" method="post" enctype="multipart/form-data" class="space-y-2.5">
                    <?= csrf_field() ?>
                    <label for="upload_payment_proof" class="block text-xs font-bold">
                        <?= $hasProof ? 'Ganti Bukti Pembayaran' : 'Unggah Bukti Pembayaran' ?>
                    </label>
                    <input type="file" id="upload_payment_proof" name="payment_proof" accept="image/*,.pdf" required
                           class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:font-bold file:bg-aqua-500/15 file:text-aqua-600 dark:file:text-aqua-400 rounded-xl border border-slate-200 dark:border-ocean-700 bg-ocean-50 dark:bg-ocean-800 p-1.5">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold shadow-md shadow-aqua-600/20">
                        <i class="bi bi-upload"></i> <?= $hasProof ? 'Perbarui Bukti Bayar' : 'Kirim Bukti Bayar' ?>
                    </button>
                </form>
            <?php elseif (! $hasProof && ! $canUploadProof && ! $isPaid): ?>
                <div class="rounded-xl p-3.5 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-xs font-semibold text-amber-800 dark:text-amber-200">
                    <i class="bi bi-clock-history mr-1"></i> Pelanggan belum mengunggah bukti pembayaran.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
