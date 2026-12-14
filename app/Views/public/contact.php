<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kiri: Kanal Resmi Laundry Wijaya -->
    <div class="space-y-4">
        <section class="rounded-2xl bg-gradient-to-br from-ocean-900 via-ocean-800 to-ocean-700 text-white p-6 shadow-md space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-extrabold text-aqua-300">
                <i class="bi bi-broadcast"></i> Layanan Pelanggan Terpadu
            </div>
            <h2 class="text-xl font-extrabold tracking-tight">Butuh Bantuan atau Tanya Layanan?</h2>
            <p class="text-xs text-ocean-100 leading-relaxed">
                Semua pesan dari Form Kontak ini, Live Chat Web, WhatsApp, Email, maupun Instagram akan diterima oleh tim layanan pelanggan kami dalam satu tempat.
            </p>

            <div class="space-y-2.5 pt-2 text-xs">
                <a href="<?= esc(wa_link($store['contact_whatsapp'] ?? '083159253106', 'Halo Laundry Wijaya, saya ingin bertanya tentang layanan laundry.')) ?>" target="_blank"
                   class="flex items-center justify-between px-4 py-3 rounded-xl bg-emerald-500/20 border border-emerald-400/30 hover:bg-emerald-500/30 transition font-bold">
                    <span><i class="bi bi-whatsapp mr-2 text-emerald-300"></i> WhatsApp Outlet (<?= esc($store['contact_whatsapp'] ?? '-') ?>)</span>
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>
                <a href="mailto:<?= esc($store['contact_email'] ?? 'owner@laundrywijaya.com') ?>"
                   class="flex items-center justify-between px-4 py-3 rounded-xl bg-white/10 border border-white/15 hover:bg-white/20 transition font-bold">
                    <span><i class="bi bi-envelope-fill mr-2 text-aqua-300"></i> <?= esc($store['contact_email'] ?? 'owner@laundrywijaya.com') ?></span>
                    <i class="bi bi-box-arrow-up-right"></i>
                </a>
                <div class="flex items-center justify-between px-4 py-3 rounded-xl bg-white/10 border border-white/15 font-bold">
                    <span><i class="bi bi-instagram mr-2 text-amber-300"></i> <?= esc($store['contact_instagram'] ?? '@laundrywijaya.asahan') ?></span>
                    <span class="text-[10px] text-aqua-300">DM Aktif</span>
                </div>
            </div>
        </section>

        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm text-xs space-y-2">
            <h3 class="text-sm font-extrabold">Alamat &amp; Jam Operasional</h3>
            <p class="text-slate-600 dark:text-slate-300"><?= esc($store['address']) ?></p>
            <p class="font-bold text-aqua-600 dark:text-aqua-400"><i class="bi bi-clock mr-1"></i> <?= esc($store['operating_hours']) ?></p>
        </section>
    </div>

    <!-- Kanan: Form Kontak Terintegrasi -->
    <div class="lg:col-span-2">
        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 sm:p-7 shadow-sm space-y-4">
            <div>
                <h2 class="text-lg font-extrabold">Kirim Pesan Melalui Form Kontak Website</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Jika Anda menggunakan Email atau No. WhatsApp yang terdaftar sebagai member, pesan otomatis tersinkron ke profil Anda di sistem kami.
                </p>
            </div>

            <form action="<?= site_url('kontak/kirim') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Lengkap *</label>
                        <input type="text" name="sender_name" value="<?= esc(old('sender_name', session('user_name') ?? '')) ?>" required placeholder="Nama Anda"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Email atau No. WhatsApp *</label>
                        <input type="text" name="sender_contact" value="<?= esc(old('sender_contact', session('user_email') ?? '')) ?>" required placeholder="contoh: dinda@gmail.com atau 0852..."
                               class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Subjek / Topik</label>
                    <input type="text" name="subject" value="<?= esc(old('subject')) ?>" placeholder="Mis. Tanya jadwal jemput atau paket kiloan anak kos"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Isi Pesan *</label>
                    <textarea name="message" rows="5" required placeholder="Tulis pesan Anda di sini..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm"><?= esc(old('message')) ?></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold shadow-md">
                        <i class="bi bi-send-fill mr-1"></i> Kirim Pesan ke Tim Kami
                    </button>
                </div>
            </form>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
