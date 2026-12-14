<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6" x-data="{ editModal: false, editCust: {} }">
    <!-- Form Tambah Member -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold">Daftarkan Member Pelanggan Baru</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Lengkapi data pelanggan di bawah ini untuk membuat akun member baru.</p>
        </div>
        <form action="<?= site_url('admin/pelanggan/tambah') ?>" method="post" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <?= csrf_field() ?>
            <input type="text" name="name" required placeholder="Nama Lengkap" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="username" required placeholder="Username" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="email" name="email" required placeholder="Email" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="phone" placeholder="No. WhatsApp" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="address" placeholder="Alamat" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <div class="flex gap-2">
                <input type="password" name="password" placeholder="Kata sandi (opsional)" class="flex-1 min-w-0 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold shrink-0">Tambah</button>
            </div>
        </form>
    </section>

    <!-- Daftar Member -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800">
            <h2 class="text-base font-extrabold">Daftar Member Pelanggan (<?= count($customers) ?>)</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Klik nama pelanggan untuk melihat detail riwayat cucian serta bukti pembayarannya.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Kontak</th>
                        <th class="px-4 py-3">Status &amp; Level</th>
                        <th class="px-4 py-3">Frekuensi</th>
                        <th class="px-4 py-3">Total Belanja</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php foreach ($customers as $c): ?>
                        <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                            <td class="px-4 py-3.5">
                                <a href="<?= site_url('admin/pelanggan/' . $c['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($c['name']) ?></a>
                                <div class="text-[11px] text-slate-500">@<?= esc($c['username']) ?> &bull; <?= esc($c['address'] ?: '-') ?></div>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <div><?= esc($c['phone'] ?: '-') ?></div>
                                <div class="text-slate-500"><?= esc($c['email']) ?></div>
                            </td>
                            <td class="px-4 py-3.5 text-xs space-y-1">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes($c['segment_badge']) ?>"><?= esc($c['segment_label']) ?></span>
                                <div class="text-[11px] font-bold text-slate-500">Skor <?= (int) $c['total_score'] ?>/15 &bull; <?= (int) $c['points'] ?> Poin (<?= esc($c['tier_label']) ?>)</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-bold whitespace-nowrap"><?= (int) $c['frequency'] ?>x</td>
                            <td class="px-4 py-3.5 font-extrabold whitespace-nowrap"><?= rupiah($c['monetary']) ?></td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="<?= site_url('admin/pelanggan/' . $c['id']) ?>" class="px-3 py-1.5 rounded-lg bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Bukti &amp; Detail</a>
                                    <button type="button"
                                            @click='editCust = <?= json_encode($c, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; editModal = true'
                                            class="px-3 py-1.5 rounded-lg bg-sky-100 dark:bg-sky-950/50 text-sky-700 dark:text-sky-300 text-xs font-bold">Edit</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal Edit Pelanggan -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="editModal = false" class="w-full max-w-md rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold">Edit Data Member</h3>
                <button type="button" @click="editModal = false" class="p-1 text-slate-400"><i class="bi bi-x-lg"></i></button>
            </div>
            <form :action="'<?= site_url('admin/pelanggan/update') ?>/' + editCust.id" method="post" class="space-y-3">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editCust.name" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Username</label>
                        <input type="text" name="username" x-model="editCust.username" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Email</label>
                        <input type="email" name="email" x-model="editCust.email" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">No. WhatsApp</label>
                    <input type="text" name="phone" x-model="editCust.phone" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Alamat</label>
                    <textarea name="address" x-model="editCust.address" rows="2" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
