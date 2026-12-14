<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6" x-data="{ replyId: 0, replySender: '', replyChannel: '' }">
    <!-- Ringkasan Kanal Omnichannel -->
    <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <a href="<?= site_url($baseRoute . '/inbox') ?>"
           class="rounded-2xl p-4 border shadow-sm transition <?= ($filters['channel'] ?? '') === '' ? 'bg-ocean-900 text-white border-ocean-700' : 'bg-white dark:bg-ocean-900 border-slate-200/80 dark:border-ocean-700' ?>">
            <div class="text-xs font-bold opacity-75">Semua Pesan</div>
            <div class="text-2xl font-extrabold mt-1"><?= (int) ($counts['all'] ?? 0) ?></div>
            <div class="text-[11px] text-rose-400 font-bold mt-0.5"><?= (int) ($counts['unread'] ?? 0) ?> belum dibalas</div>
        </a>
        <?php foreach ($channels as $ck => $cm): ?>
            <a href="<?= site_url($baseRoute . '/inbox?channel=' . $ck) ?>"
               class="rounded-2xl p-4 border shadow-sm transition <?= ($filters['channel'] ?? '') === $ck ? 'bg-ocean-900 text-white border-aqua-500' : 'bg-white dark:bg-ocean-900 border-slate-200/80 dark:border-ocean-700 hover:border-aqua-400' ?>">
                <div class="text-xs font-bold opacity-75 flex items-center gap-1.5">
                    <i class="bi <?= esc($cm['icon']) ?>"></i> <?= esc($cm['label']) ?>
                </div>
                <div class="text-2xl font-extrabold mt-1 <?= ($filters['channel'] ?? '') === $ck ? 'text-aqua-300' : '' ?>"><?= (int) ($counts[$ck] ?? 0) ?></div>
            </a>
        <?php endforeach; ?>
    </section>

    <!-- Catat Pesan Masuk dari WA / Instagram / Email ke Dashboard Terpadu -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold">Catat Pesan Masuk Eksternal (WhatsApp / Instagram DM / Email)</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Pesan dari Form Kontak &amp; Live Chat Web masuk otomatis. Untuk pesan yang diterima di WhatsApp, Instagram DM, atau Email outlet, catat di sini agar tersinkron ke 1 dashboard dan profil pelanggan.
            </p>
        </div>

        <form action="<?= site_url($baseRoute . '/inbox/simpan') ?>" method="post" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <?= csrf_field() ?>
            <select name="channel" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <option value="whatsapp">WhatsApp</option>
                <option value="instagram">Instagram DM</option>
                <option value="email">Email</option>
                <option value="contact_form">Form Kontak Web</option>
            </select>
            <select name="user_id" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                <option value="">-- Cocokkan via Email/HP atau Pilih Member --</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['phone'] ?: $c['email']) ?>)</option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="sender_name" placeholder="Nama Pengirim (jika bukan member)"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="sender_contact" placeholder="No. WA / Email / @IG"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="subject" placeholder="Topik pesan"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">

            <textarea name="message" rows="2" required placeholder="Isi pesan pelanggan..."
                      class="sm:col-span-2 lg:col-span-4 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
            <button type="submit" class="py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">
                <i class="bi bi-inbox-fill mr-1"></i> Masukkan ke Inbox
            </button>
        </form>
    </section>

    <!-- Daftar Pesan Omnichannel -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold">Unified Omnichannel Inbox (<?= count($messages) ?>)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Balas langsung dari web atau konversi menjadi Tiket Komplain resmi hanya dengan 1 klik.</p>
            </div>
            <form method="get" action="<?= site_url($baseRoute . '/inbox') ?>" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Cari pengirim, kontak, isi pesan..."
                       class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs w-52">
                <select name="channel" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Kanal</option>
                    <?php foreach ($channels as $ck => $cm): ?>
                        <option value="<?= esc($ck) ?>" <?= ($filters['channel'] ?? '') === $ck ? 'selected' : '' ?>><?= esc($cm['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="status" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Status</option>
                    <?php foreach ($statusMeta as $sk => $sm): ?>
                        <option value="<?= esc($sk) ?>" <?= ($filters['status'] ?? '') === $sk ? 'selected' : '' ?>><?= esc($sm['label']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Filter</button>
                <a href="<?= site_url($baseRoute . '/inbox') ?>" class="px-3 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Reset</a>
            </form>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-ocean-800">
            <?php if (empty($messages)): ?>
                <div class="p-10 text-center text-xs text-slate-500">Belum ada pesan pada Omnichannel Inbox.</div>
            <?php else: ?>
                <?php foreach ($messages as $m):
                    $cm         = $channels[$m['channel']] ?? ['label' => $m['channel'], 'badge' => 'secondary', 'icon' => 'bi-chat'];
                    $sm         = $statusMeta[$m['status']] ?? ['label' => $m['status'], 'badge' => 'secondary'];
                    $isOutbound = ($m['direction'] ?? 'inbound') === 'outbound';
                ?>
                    <article class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 <?= $isOutbound ? 'bg-emerald-50/40 dark:bg-emerald-950/20' : '' ?>">
                        <div class="space-y-1.5 min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($cm['badge']) ?>">
                                    <i class="bi <?= esc($cm['icon']) ?> mr-1"></i> <?= esc($cm['label']) ?>
                                </span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold <?= $isOutbound ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-slate-100 text-slate-700 dark:bg-ocean-800 dark:text-slate-300' ?>">
                                    <?= $isOutbound ? 'Balasan CS' : 'Pesan Masuk' ?>
                                </span>
                                <?php if (! $isOutbound): ?>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold border <?= badge_classes($sm['badge']) ?>"><?= esc($sm['label']) ?></span>
                                <?php endif; ?>
                                <?php if (! empty($m['user_id'])): ?>
                                    <a href="<?= site_url($baseRoute . '/pelanggan/' . $m['user_id']) ?>" class="text-[11px] font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">
                                        <i class="bi bi-person-check-fill"></i> Terhubung ke: <?= esc($m['customer_name']) ?>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <div class="text-sm font-extrabold text-slate-900 dark:text-white">
                                <?= esc($m['sender_name']) ?>
                                <span class="text-xs font-normal text-slate-500"> (<?= esc($m['sender_contact'] ?: '-') ?>)</span>
                                <?php if (! empty($m['subject'])): ?>
                                    &mdash; <span class="text-aqua-600 dark:text-aqua-400"><?= esc($m['subject']) ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-slate-700 dark:text-slate-200"><?= nl2br(esc($m['message'])) ?></p>
                            <div class="text-[11px] text-slate-400 flex flex-wrap gap-3">
                                <span><i class="bi bi-clock"></i> <?= esc(indo_date($m['created_at'] ?? null, true)) ?></span>
                                <?php if (! empty($m['ticket_code'])): ?>
                                    <a href="<?= site_url($baseRoute . '/komplain/' . $m['complaint_id']) ?>" class="font-bold text-mint-600 dark:text-mint-400 hover:underline">
                                        <i class="bi bi-ticket-detailed"></i> Tiket <?= esc($m['ticket_code']) ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (! $isOutbound): ?>
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button"
                                        @click="replyId = <?= (int) $m['id'] ?>; replySender = '<?= esc($m['sender_name'], 'js') ?>'; replyChannel = '<?= esc($cm['label'], 'js') ?>'"
                                        class="px-3 py-1.5 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">
                                    <i class="bi bi-reply-fill mr-1"></i> Balas
                                </button>
                                <?php if ($m['channel'] === 'whatsapp' || (! str_contains((string) $m['sender_contact'], '@') && preg_match('/\d{8,}/', (string) $m['sender_contact']))): ?>
                                    <a href="<?= esc(wa_link($m['sender_contact'], 'Halo Kak ' . $m['sender_name'] . ', menindaklanjuti pesan Anda di Laundry Wijaya: ')) ?>" target="_blank"
                                       class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold">
                                        <i class="bi bi-whatsapp"></i> WA
                                    </a>
                                <?php endif; ?>
                                <?php if (empty($m['complaint_id'])): ?>
                                    <form action="<?= site_url($baseRoute . '/inbox/komplain/' . $m['id']) ?>" method="post" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 text-xs font-extrabold">
                                            Jadikan Tiket Komplain
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Modal Balas Pesan Omnichannel -->
    <div x-show="replyId > 0" x-cloak class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="replyId = 0" class="w-full max-w-md rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold">Balas Pesan (<span x-text="replyChannel"></span>)</h3>
                <button type="button" @click="replyId = 0" class="p-1 text-slate-400"><i class="bi bi-x-lg"></i></button>
            </div>
            <p class="text-xs text-slate-500">Balasan ke <strong x-text="replySender"></strong> akan tersimpan di thread Live Chat / Outbox Email &amp; notifikasi member.</p>
            <form action="<?= site_url($baseRoute . '/inbox/simpan') ?>" method="post" class="space-y-3">
                <?= csrf_field() ?>
                <input type="hidden" name="reply_to_id" :value="replyId">
                <textarea name="message" rows="4" required placeholder="Tulis balasan resmi dari tim CS Laundry Wijaya..."
                          class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">
                    Kirim Balasan Sekarang
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
