<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$isStaff  = $baseRoute !== 'user';
$stMeta   = $statusMeta[$ticket['status']] ?? ['label' => $ticket['status'], 'badge' => 'secondary'];
$prMeta   = $priorities[$ticket['priority']] ?? ['label' => $ticket['priority'], 'badge' => 'info'];
$backUrl  = $isStaff ? site_url($baseRoute . '/komplain') : site_url('user/komplain');
$replyUrl = $isStaff ? site_url($baseRoute . '/komplain/balas/' . $ticket['id']) : site_url('user/komplain/balas/' . $ticket['id']);
?>
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <a href="<?= $backUrl ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-xs font-bold hover:border-aqua-500">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Komplain
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($stMeta['badge']) ?>">Status: <?= esc($stMeta['label']) ?></span>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes($prMeta['badge']) ?>">Prioritas: <?= esc($prMeta['label']) ?></span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kiri: Detail Tiket & Kontrol Staff -->
        <div class="space-y-5">
            <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-2.5 text-xs">
                <div class="text-sm font-extrabold text-aqua-600 dark:text-aqua-400"><?= esc($ticket['ticket_code']) ?></div>
                <h2 class="text-base font-extrabold text-slate-900 dark:text-white"><?= esc($ticket['subject']) ?></h2>
                <p class="text-slate-600 dark:text-slate-300 leading-relaxed bg-ocean-50 dark:bg-ocean-800/70 p-3 rounded-xl border border-slate-200/70 dark:border-ocean-700">
                    <?= nl2br(esc($ticket['description'])) ?>
                </p>

                <?php if (! empty($ticket['attachment_path'])): ?>
                    <div class="pt-1">
                        <button type="button"
                                data-lightbox-src="<?= esc(base_url($ticket['attachment_path'])) ?>"
                                data-lightbox-title="Lampiran Tiket <?= esc($ticket['ticket_code']) ?>"
                                data-lightbox-subtitle="<?= esc($ticket['customer_name'] ?? '') ?>"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">
                            <i class="bi bi-image"></i> Lihat Foto Bukti
                        </button>
                    </div>
                <?php endif; ?>

                <div class="pt-2 border-t border-slate-100 dark:border-ocean-800 space-y-1.5">
                    <div><strong>Pelanggan:</strong> <?= esc($ticket['customer_name'] ?? '-') ?> (<?= esc($ticket['customer_category'] ?? 'Baru') ?>)</div>
                    <div><strong>Kanal Lapor:</strong> <?= esc($channels[$ticket['channel']] ?? strtoupper($ticket['channel'])) ?></div>
                    <div><strong>Kategori:</strong> <?= esc($ticket['category']) ?></div>
                    <div><strong>Faktur Terkait:</strong> <?= esc($ticket['invoice_code'] ?: 'Umum (Tanpa Faktur)') ?></div>
                    <div><strong>Penanggung Jawab:</strong> <?= esc($ticket['assigned_name'] ?: 'Belum ditugaskan') ?></div>
                    <div><strong>Dibuat:</strong> <?= esc(indo_date($ticket['created_at'] ?? null, true)) ?></div>
                    <?php if (! empty($ticket['resolved_at'])): ?>
                        <div class="text-emerald-600 dark:text-emerald-400 font-bold"><strong>Selesai Pada:</strong> <?= esc(indo_date($ticket['resolved_at'], true)) ?></div>
                    <?php endif; ?>
                </div>
            </section>

            <?php if ($isStaff): ?>
                <!-- Update Status & Penugasan Staff -->
                <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-3">
                    <h3 class="text-sm font-extrabold">Ubah Status &amp; Penugasan Tiket</h3>
                    <form action="<?= site_url($baseRoute . '/komplain/status/' . $ticket['id']) ?>" method="post" class="space-y-3 text-xs">
                        <?= csrf_field() ?>
                        <div>
                            <label class="block font-bold mb-1">Status Penanganan</label>
                            <select name="status" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">
                                <?php foreach ($statusMeta as $sk => $sm): ?>
                                    <option value="<?= esc($sk) ?>" <?= $ticket['status'] === $sk ? 'selected' : '' ?>><?= esc($sm['label']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Prioritas</label>
                            <select name="priority" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-semibold">
                                <?php foreach ($priorities as $pk => $pm): ?>
                                    <option value="<?= esc($pk) ?>" <?= $ticket['priority'] === $pk ? 'selected' : '' ?>><?= esc($pm['label']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Tugaskan ke Petugas</label>
                            <select name="assigned_to" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-semibold">
                                <option value="">-- Pilih Staff --</option>
                                <?php foreach ($staffList as $st): ?>
                                    <option value="<?= (int) $st['id'] ?>" <?= (int) ($ticket['assigned_to'] ?? 0) === (int) $st['id'] ? 'selected' : '' ?>>
                                        <?= esc($st['name']) ?> (<?= esc(strtoupper($st['role'])) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="w-full py-2 rounded-xl bg-aqua-600 text-white font-extrabold">Simpan Status Tiket</button>
                    </form>
                </section>

                <!-- Gabung Tiket Lintas Kanal milik Pelanggan yang Sama (Soal B.2) -->
                <?php if (! empty($peerTickets)): ?>
                    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-3">
                        <h3 class="text-sm font-extrabold">Gabung Tiket Pelanggan yang Sama</h3>
                        <p class="text-[11px] text-slate-500">Pelanggan ini punya tiket lain (misal dari WA / IG / Email). Gabungkan tiket ini agar ditangani dalam 1 thread terpadu.</p>
                        <form action="<?= site_url($baseRoute . '/komplain/gabung/' . $ticket['id']) ?>" method="post" class="space-y-2.5 text-xs">
                            <?= csrf_field() ?>
                            <select name="target_complaint_id" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-semibold">
                                <?php foreach ($peerTickets as $pt): ?>
                                    <option value="<?= (int) $pt['id'] ?>"><?= esc($pt['ticket_code']) ?> (<?= esc(strtoupper($pt['channel'])) ?>) - <?= esc($pt['subject']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="w-full py-2 rounded-xl bg-ocean-900 dark:bg-ocean-700 text-white font-extrabold">
                                Gabungkan ke Tiket Tujuan
                            </button>
                        </form>
                    </section>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Kanan: Thread Balasan & Komunikasi -->
        <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <h3 class="text-base font-extrabold">Percakapan Penanganan Komplain (<?= count($replies) ?> Balasan)</h3>
                <div class="space-y-3 max-h-[55vh] overflow-y-auto pr-1">
                    <?php if (empty($replies)): ?>
                        <div class="p-6 text-center text-xs text-slate-400 rounded-xl bg-ocean-50 dark:bg-ocean-800/50">
                            Belum ada balasan. Silakan tulis balasan pertama di bawah.
                        </div>
                    <?php else: ?>
                        <?php foreach ($replies as $rep):
                            $isCustMsg = ($rep['sender_role'] ?? 'customer') === 'customer';
                        ?>
                            <div class="rounded-2xl p-4 border text-xs <?= $isCustMsg
                                ? 'bg-ocean-50 dark:bg-ocean-800/60 border-slate-200/80 dark:border-ocean-700'
                                : 'bg-emerald-50/70 dark:bg-emerald-950/30 border-emerald-200 dark:border-emerald-800' ?>">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <div class="font-extrabold">
                                        <?= esc($rep['sender_name'] ?? 'Pelanggan') ?>
                                        <span class="ml-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-white/70 dark:bg-ocean-900">
                                            <?= esc(strtoupper($rep['sender_role'])) ?> &bull; <?= esc(strtoupper($rep['channel'] ?? 'web')) ?>
                                        </span>
                                    </div>
                                    <span class="text-[11px] text-slate-400"><?= esc(indo_date($rep['created_at'] ?? null, true)) ?></span>
                                </div>
                                <div class="text-slate-700 dark:text-slate-200 leading-relaxed"><?= nl2br(esc($rep['message'])) ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <form action="<?= $replyUrl ?>" method="post" class="pt-4 border-t border-slate-100 dark:border-ocean-800 space-y-3">
                <?= csrf_field() ?>
                <textarea name="message" rows="3" required placeholder="<?= $isStaff ? 'Tulis tanggapan resmi / solusi untuk pelanggan...' : 'Tulis balasan atau informasi tambahan untuk tim CS...' ?>"
                          class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs focus:outline-none focus:ring-2 focus:ring-aqua-500"></textarea>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <?php if ($isStaff): ?>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-bold text-slate-500">Sekaligus ubah status:</span>
                            <select name="next_status" class="px-3 py-1.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 font-bold">
                                <option value="">Otomatis (Diproses)</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                    <?php else: ?>
                        <span class="text-[11px] text-slate-400">Balasan Anda langsung mengirim notifikasi ke CS &amp; Admin.</span>
                    <?php endif; ?>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">
                        <i class="bi bi-reply-fill mr-1"></i> Kirim Balasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
