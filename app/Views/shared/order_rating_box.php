<?php
$canSubmit = $canSubmit ?? false;
$canReply  = $canReply ?? false;
$replyUrl  = $replyUrl ?? '';
$rating    = $rating ?? null;
?>
<section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 sm:p-6 shadow-sm space-y-4">
    <div class="flex items-center justify-between gap-2">
        <div>
            <h2 class="text-base font-extrabold flex items-center gap-2">
                <i class="bi bi-star-fill text-amber-400"></i>
                <span>Rating &amp; Ulasan Pelanggan</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Penilaian kualitas cuci, wangi parfum, dan ketepatan waktu.</p>
        </div>
        <?php if ($rating): ?>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes('success') ?>">
                <?= (int) $rating['rating'] ?> / 5 Bintang
            </span>
        <?php endif; ?>
    </div>

    <?php if ($rating): ?>
        <div class="rounded-2xl p-4 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200 dark:border-ocean-700 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <div class="text-amber-400 text-base">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                        <i class="bi <?= $s <= (int) $rating['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                    <?php endfor; ?>
                </div>
                <span class="text-xs text-slate-500 dark:text-slate-400"><?= esc(indo_date($rating['created_at'], true)) ?></span>
            </div>
            <p class="text-sm text-slate-700 dark:text-slate-200">
                <?= ! empty($rating['review_text']) ? nl2br(esc($rating['review_text'])) : '<em class="text-slate-400">Tidak ada komentar tambahan.</em>' ?>
            </p>

            <?php if (! empty($rating['admin_reply'])): ?>
                <div class="rounded-xl p-3 bg-white dark:bg-ocean-900 border-l-4 border-aqua-500 text-xs space-y-1">
                    <div class="font-extrabold text-aqua-600 dark:text-aqua-400">
                        Balasan <?= ($rating['replied_role'] ?? '') === 'owner' ? 'Owner' : 'Admin' ?> (<?= esc($rating['replier_name'] ?? 'Laundry Wijaya') ?>)
                    </div>
                    <p class="text-slate-700 dark:text-slate-200"><?= nl2br(esc($rating['admin_reply'])) ?></p>
                </div>
            <?php elseif ($canReply && $replyUrl !== ''): ?>
                <form action="<?= esc($replyUrl) ?>" method="post" class="space-y-2 pt-2 border-t border-slate-200 dark:border-ocean-700">
                    <?= csrf_field() ?>
                    <label for="admin_reply" class="block text-xs font-bold">Balas Ulasan Pelanggan</label>
                    <textarea id="admin_reply" name="admin_reply" rows="2" required placeholder="Tulis balasan ramah untuk pelanggan..."
                              class="w-full px-3 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">
                        <i class="bi bi-reply-fill mr-1"></i> Kirim Balasan
                    </button>
                </form>
            <?php endif; ?>
        </div>
    <?php elseif ($canSubmit): ?>
        <form action="<?= site_url('user/pesanan/rating/' . $order['id']) ?>" method="post"
              x-data="{ stars: 5 }" class="space-y-3">
            <?= csrf_field() ?>
            <div>
                <div class="text-xs font-bold mb-1.5">Pilih Penilaian Bintang</div>
                <div class="flex items-center gap-1.5">
                    <?php for ($s = 1; $s <= 5; $s++): ?>
                        <button type="button" @click="stars = <?= $s ?>"
                                class="text-2xl transition transform hover:scale-110"
                                :class="stars >= <?= $s ?> ? 'text-amber-400' : 'text-slate-300 dark:text-ocean-700'">
                            <i class="bi bi-star-fill"></i>
                        </button>
                    <?php endfor; ?>
                    <span class="ml-2 text-xs font-extrabold text-aqua-600 dark:text-aqua-400" x-text="stars + ' Bintang'"></span>
                </div>
                <input type="hidden" name="rating" :value="stars">
            </div>

            <div>
                <label for="review_text" class="block text-xs font-bold mb-1">Ulasan Anda (opsional)</label>
                <textarea id="review_text" name="review_text" rows="3"
                          placeholder="Ceritakan kebersihan, keharuman parfum, dan pelayanan Laundry Wijaya..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm"></textarea>
            </div>

            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold shadow-md">
                <i class="bi bi-send-check-fill mr-1"></i> Kirim Rating &amp; Ulasan
            </button>
        </form>
    <?php else: ?>
        <div class="text-xs text-slate-500 dark:text-slate-400">Pelanggan belum memberikan rating pada pesanan ini.</div>
    <?php endif; ?>
</section>
