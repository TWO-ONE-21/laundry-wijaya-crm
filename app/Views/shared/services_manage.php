<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6" x-data="{ editModal: false, editSrv: {} }">
    <!-- Form Tambah Layanan -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold">Tambah Layanan &amp; Tarif Laundry Baru</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola tarif kiloan, express, kilat 6 jam, satuan, maupun paket hemat serta unggah foto langsung dari web.</p>
        </div>

        <form action="<?= site_url($actionBase . '/simpan') ?>" method="post" enctype="multipart/form-data"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs font-bold mb-1">Nama Layanan</label>
                <input type="text" name="name" required placeholder="Contoh: Cuci Bed Cover Jumbo"
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kategori</label>
                <select name="category" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <?php foreach ($categories as $ck => $cl): ?>
                        <option value="<?= esc($ck) ?>"><?= esc($cl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Satuan</label>
                <select name="unit_label" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="kg">Kilogram (kg)</option>
                    <option value="pcs">Satuan (pcs)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Tarif (Rp per satuan)</label>
                <input type="number" name="price" min="500" required placeholder="7000"
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Minimal Order</label>
                <input type="number" step="0.5" name="min_qty" value="1" min="0.5" required
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Estimasi Selesai</label>
                <input type="text" name="estimated_duration" value="2 Hari" required placeholder="Contoh: 6 Jam / 1 Hari"
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kuota Harian</label>
                <input type="number" name="daily_quota" value="100" min="1" required
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Foto Layanan (JPG/PNG/WEBP)</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-[11px] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:font-bold file:bg-aqua-500/15 file:text-aqua-600 rounded-xl border border-slate-200 dark:border-ocean-700 bg-ocean-50 dark:bg-ocean-800 p-1">
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <input type="text" name="description" placeholder="Deskripsi layanan (misal 1 mesin 1 pelanggan, termasuk parfum & setrika)..."
                       class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 text-xs font-bold">
                    <label class="inline-flex items-center gap-1"><input type="checkbox" name="allow_fragrance_choice" value="1" checked> Pilih Parfum</label>
                    <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_available" value="1" checked> Aktif</label>
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">
                    <i class="bi bi-plus-circle mr-1"></i> Tambah
                </button>
            </div>
        </form>
    </section>

    <!-- Daftar Layanan -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-base font-extrabold">Daftar Layanan Aktif &amp; Tarif (<?= count($services) ?>)</h2>
            <form method="get" action="<?= site_url($actionBase) ?>" class="flex flex-wrap items-center gap-2">
                <select name="kategori" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                    <option value="all">Semua Kategori</option>
                    <?php foreach ($categories as $ck => $cl): ?>
                        <option value="<?= esc($ck) ?>" <?= $category === $ck ? 'selected' : '' ?>><?= esc($cl) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="search" name="q" value="<?= esc($keyword) ?>" placeholder="Cari layanan..."
                       class="px-3 py-1.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-ocean-900 dark:bg-aqua-500 text-white dark:text-ocean-950 text-xs font-extrabold">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Layanan</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Tarif</th>
                        <th class="px-4 py-3">Min &amp; Estimasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php foreach ($services as $srv): ?>
                        <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?= base_url($srv['image_path'] ?: 'assets/images/docs/outlet-depan.jpg') ?>" alt="<?= esc($srv['name']) ?>"
                                         class="w-11 h-11 rounded-xl object-cover shrink-0 border border-slate-200 dark:border-ocean-700">
                                    <div>
                                        <div class="font-extrabold text-sm"><?= esc($srv['name']) ?></div>
                                        <div class="text-[11px] text-slate-500 line-clamp-1 max-w-xs"><?= esc($srv['description']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs font-bold"><?= esc($categories[$srv['category']] ?? $srv['category']) ?></td>
                            <td class="px-4 py-3 font-extrabold text-aqua-600 dark:text-aqua-400"><?= rupiah($srv['price']) ?> / <?= esc($srv['unit_label']) ?></td>
                            <td class="px-4 py-3 text-xs">
                                <div>Min. <?= qty_fmt($srv['min_qty'], $srv['unit_label']) ?></div>
                                <div class="text-slate-500"><?= esc($srv['estimated_duration']) ?></div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes((int) $srv['is_available'] === 1 ? 'success' : 'secondary') ?>">
                                    <?= (int) $srv['is_available'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            @click='editSrv = <?= json_encode($srv, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; editModal = true'
                                            class="px-2.5 py-1.5 rounded-lg bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Edit</button>
                                    <form action="<?= site_url($actionBase . '/hapus/' . $srv['id']) ?>" method="post" onsubmit="return confirm('Hapus layanan ini?')">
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

    <!-- Modal Edit Layanan -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="editModal = false" class="w-full max-w-lg rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold">Edit Layanan Laundry</h3>
                <button type="button" @click="editModal = false" class="p-1 text-slate-400"><i class="bi bi-x-lg"></i></button>
            </div>
            <form :action="'<?= site_url($actionBase . '/update') ?>/' + editSrv.id" method="post" enctype="multipart/form-data" class="space-y-3">
                <?= csrf_field() ?>
                <div class="grid grid-cols-2 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold mb-1">Nama Layanan</label>
                        <input type="text" name="name" x-model="editSrv.name" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Kategori</label>
                        <select name="category" x-model="editSrv.category" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                            <?php foreach ($categories as $ck => $cl): ?>
                                <option value="<?= esc($ck) ?>"><?= esc($cl) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Satuan</label>
                        <select name="unit_label" x-model="editSrv.unit_label" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                            <option value="kg">kg</option>
                            <option value="pcs">pcs</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Tarif (Rp)</label>
                        <input type="number" name="price" x-model="editSrv.price" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Minimal Order</label>
                        <input type="number" step="0.5" name="min_qty" x-model="editSrv.min_qty" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Estimasi</label>
                        <input type="text" name="estimated_duration" x-model="editSrv.estimated_duration" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Kuota Harian</label>
                        <input type="number" name="daily_quota" x-model="editSrv.daily_quota" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold mb-1">Ganti Foto (opsional)</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-xs">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold mb-1">Deskripsi</label>
                        <textarea name="description" x-model="editSrv.description" rows="2" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2">
                    <div class="flex items-center gap-3 text-xs font-bold">
                        <label class="inline-flex items-center gap-1"><input type="checkbox" name="allow_fragrance_choice" value="1" :checked="Number(editSrv.allow_fragrance_choice) === 1"> Pilih Parfum</label>
                        <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_available" value="1" :checked="Number(editSrv.is_available) === 1"> Aktif</label>
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
