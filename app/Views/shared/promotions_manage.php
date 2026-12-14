<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6" x-data="{ editModal: false, editItem: {} }">
    <!-- Tambah Promo Baru -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold">Buat Voucher &amp; Promo Baru</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Atur target penerima voucher untuk pelanggan tertentu, seluruh member, atau pelanggan baru.</p>
        </div>

        <form action="<?= site_url($baseRoute . '/promo/simpan') ?>" method="post" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs font-bold mb-1">Kode Voucher</label>
                <input type="text" name="code" required placeholder="CONTOH: HEMAT15"
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs uppercase font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Judul Kampanye</label>
                <input type="text" name="title" required placeholder="Diskon Akhir Pekan"
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Tipe Diskon</label>
                <select name="discount_type" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="percent">Persentase (%)</option>
                    <option value="fixed">Potongan Nominal (Rp)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Nilai Diskon</label>
                <input type="number" name="discount_value" min="1" required placeholder="15 atau 5000"
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Minimal Transaksi (Rp)</label>
                <input type="number" name="min_purchase" min="0" value="15000" required
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Target Penerima</label>
                <select name="target_segment" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <?php foreach ($segmentLabels as $segKey => $segLabel): ?>
                        <option value="<?= esc($segKey) ?>"><?= esc($segLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="<?= date('Y-m-d') ?>" required
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Tanggal Berakhir</label>
                <input type="date" name="end_date" value="<?= date('Y-m-d', strtotime('+60 days')) ?>" required
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <input type="text" name="description" placeholder="Deskripsi singkat manfaat promo..."
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div class="flex items-center justify-between gap-2">
                <label class="inline-flex items-center gap-1.5 text-xs font-bold">
                    <input type="checkbox" name="is_active" value="1" checked class="accent-aqua-600"> Aktif
                </label>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">
                    <i class="bi bi-plus-circle mr-1"></i> Simpan Promo
                </button>
            </div>
        </form>
    </section>

    <!-- Tabel Promo -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800">
            <h2 class="text-base font-extrabold">Daftar Voucher &amp; Promo Aktif</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">Kode &amp; Judul</th>
                        <th class="px-4 py-3 whitespace-nowrap">Potongan</th>
                        <th class="px-4 py-3 whitespace-nowrap">Target Penerima</th>
                        <th class="px-4 py-3 whitespace-nowrap">Periode</th>
                        <th class="px-4 py-3 whitespace-nowrap">Pemakaian</th>
                        <th class="px-4 py-3 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php foreach ($promotions as $pr): ?>
                        <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                            <td class="px-4 py-3.5 min-w-[200px]">
                                <div class="font-extrabold text-aqua-600 dark:text-aqua-400"><?= esc($pr['code']) ?></div>
                                <div class="text-xs font-bold leading-snug mt-0.5"><?= esc($pr['title']) ?></div>
                            </td>
                            <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                <strong class="text-mint-600 dark:text-mint-400">
                                    <?= $pr['discount_type'] === 'percent' ? $pr['discount_value'] . '%' : rupiah($pr['discount_value']) ?>
                                </strong>
                                <div class="text-slate-500">Min. <?= rupiah($pr['min_purchase']) ?></div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes('info') ?>">
                                    <?= esc($segmentLabels[$pr['target_segment']] ?? $pr['target_segment']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                <div><?= esc(indo_date($pr['start_date'])) ?></div>
                                <div class="text-[11px] opacity-80">s/d <?= esc(indo_date($pr['end_date'])) ?></div>
                            </td>
                            <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                <strong><?= (int) $pr['used_count'] ?>x</strong>
                                <div class="text-slate-500"><?= rupiah($pr['total_discount_given']) ?></div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes((int) $pr['is_active'] === 1 ? 'success' : 'secondary') ?>">
                                    <?= (int) $pr['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            @click='editItem = <?= json_encode($pr, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; editModal = true'
                                            class="px-2.5 py-1.5 rounded-lg bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Edit</button>
                                    <form action="<?= site_url($baseRoute . '/promo/toggle/' . $pr['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-amber-100 dark:bg-amber-950/50 text-amber-800 dark:text-amber-300 text-xs font-bold">
                                            <?= (int) $pr['is_active'] === 1 ? 'Off' : 'On' ?>
                                        </button>
                                    </form>
                                    <form action="<?= site_url($baseRoute . '/promo/hapus/' . $pr['id']) ?>" method="post" onsubmit="return confirm('Hapus promo ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-100 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 text-xs font-bold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal Edit Promo -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="editModal = false" class="w-full max-w-lg rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold">Edit Promo <span x-text="editItem.code"></span></h3>
                <button type="button" @click="editModal = false" class="p-1 text-slate-400"><i class="bi bi-x-lg"></i></button>
            </div>
            <form :action="'<?= site_url($baseRoute . '/promo/update') ?>/' + editItem.id" method="post" class="space-y-3">
                <?= csrf_field() ?>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Kode</label>
                        <input type="text" name="code" x-model="editItem.code" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Judul</label>
                        <input type="text" name="title" x-model="editItem.title" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Tipe</label>
                        <select name="discount_type" x-model="editItem.discount_type" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                            <option value="percent">Persen (%)</option>
                            <option value="fixed">Nominal (Rp)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Nilai</label>
                        <input type="number" name="discount_value" x-model="editItem.discount_value" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Min. Belanja</label>
                        <input type="number" name="min_purchase" x-model="editItem.min_purchase" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Target Segmen</label>
                        <select name="target_segment" x-model="editItem.target_segment" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                            <?php foreach ($segmentLabels as $segKey => $segLabel): ?>
                                <option value="<?= esc($segKey) ?>"><?= esc($segLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Mulai</label>
                        <input type="date" name="start_date" x-model="editItem.start_date" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Selesai</label>
                        <input type="date" name="end_date" x-model="editItem.end_date" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                </div>
                <textarea name="description" x-model="editItem.description" rows="2" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-1.5 text-xs font-bold">
                        <input type="checkbox" name="is_active" value="1" :checked="Number(editItem.is_active) === 1"> Aktif
                    </label>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
