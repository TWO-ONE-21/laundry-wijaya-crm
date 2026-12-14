<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6" x-data="{ editModal: false, editCust: {} }">
    <!-- Ringkasan Kategori Pelanggan (Poin 1: Baru / Loyal / VIP) -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <a href="<?= site_url($baseRoute . '/pelanggan') ?>"
           class="rounded-2xl p-4 border shadow-sm transition <?= ($filters['category'] ?? '') === '' ? 'bg-ocean-900 text-white border-ocean-700' : 'bg-white dark:bg-ocean-900 border-slate-200/80 dark:border-ocean-700' ?>">
            <div class="text-xs font-bold opacity-75">Total Pelanggan</div>
            <div class="text-2xl font-extrabold mt-1"><?= (int) ($counts['all'] ?? 0) ?></div>
            <div class="text-[11px] opacity-70 mt-0.5">Semua member terdaftar</div>
        </a>
        <?php foreach (['Baru' => ['tone' => 'text-sky-600 dark:text-aqua-400', 'desc' => 'Prospek & member awal'], 'Loyal' => ['tone' => 'text-indigo-600 dark:text-indigo-400', 'desc' => 'Pelanggan repeat order'], 'VIP' => ['tone' => 'text-amber-600 dark:text-amber-400', 'desc' => 'Champions / prioritas utama']] as $catName => $catMeta): ?>
            <a href="<?= site_url($baseRoute . '/pelanggan?category=' . urlencode($catName)) ?>"
               class="rounded-2xl p-4 border shadow-sm transition <?= ($filters['category'] ?? '') === $catName ? 'bg-ocean-900 text-white border-aqua-500' : 'bg-white dark:bg-ocean-900 border-slate-200/80 dark:border-ocean-700 hover:border-aqua-400' ?>">
                <div class="text-xs font-bold opacity-75">Kategori <?= esc($catName) ?></div>
                <div class="text-2xl font-extrabold mt-1 <?= ($filters['category'] ?? '') === $catName ? 'text-aqua-300' : $catMeta['tone'] ?>"><?= (int) ($counts[$catName] ?? 0) ?></div>
                <div class="text-[11px] opacity-70 mt-0.5"><?= esc($catMeta['desc']) ?></div>
            </a>
        <?php endforeach; ?>
    </section>

    <!-- Form Tambah Pelanggan -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Tambah Pelanggan / Member Baru</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Lengkapi data kontak, tanggal lahir (untuk promo ulang tahun), kategori, dan tahap pipeline awal.</p>
            </div>
            <div class="flex gap-2">
                <a href="<?= site_url($baseRoute . '/interaksi') ?>" class="px-3.5 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-extrabold">
                    <i class="bi bi-chat-left-text mr-1"></i> Jejak Interaksi
                </a>
                <a href="<?= site_url($baseRoute . '/pipeline') ?>" class="px-3.5 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-extrabold">
                    <i class="bi bi-kanban mr-1"></i> Sales Pipeline
                </a>
            </div>
        </div>
        <form action="<?= site_url($baseRoute . '/pelanggan/tambah') ?>" method="post" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <?= csrf_field() ?>
            <input type="text" name="name" value="<?= esc(old('name')) ?>" required placeholder="Nama Lengkap *"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="username" value="<?= esc(old('username')) ?>" required placeholder="Username *"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="email" name="email" value="<?= esc(old('email')) ?>" required placeholder="Email *"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="phone" value="<?= esc(old('phone')) ?>" placeholder="No. HP / WhatsApp"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="date" name="birth_date" value="<?= esc(old('birth_date')) ?>" title="Tanggal Lahir (Otomasi Ultah)"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="address" value="<?= esc(old('address')) ?>" placeholder="Alamat Lengkap"
                   class="sm:col-span-2 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <select name="customer_category" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <option value="Baru">Kategori: Baru</option>
                <option value="Loyal">Kategori: Loyal</option>
                <option value="VIP">Kategori: VIP</option>
            </select>
            <select name="pipeline_stage" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <option value="prospek">Pipeline: Prospek</option>
                <option value="negosiasi">Pipeline: Negosiasi</option>
                <option value="deal">Pipeline: Deal</option>
                <option value="loyal">Pipeline: Loyal</option>
            </select>
            <div class="flex gap-2">
                <input type="password" name="password" placeholder="Sandi (default: user123)"
                       class="flex-1 min-w-0 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold shrink-0">
                    Tambah
                </button>
            </div>
        </form>
    </section>

    <!-- Pencarian & Daftar Pelanggan -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold">Daftar Database Pelanggan (<?= count($customers) ?>)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Cari berdasarkan nama, email, HP, alamat, kategori (Baru / Loyal / VIP), atau tahap pipeline.</p>
            </div>
            <form method="get" action="<?= site_url($baseRoute . '/pelanggan') ?>" class="flex flex-wrap items-center gap-2">
                <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Cari nama / email / HP / alamat..."
                       class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs w-56">
                <select name="category" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Kategori</option>
                    <?php foreach (['Baru', 'Loyal', 'VIP'] as $catOpt): ?>
                        <option value="<?= esc($catOpt) ?>" <?= ($filters['category'] ?? '') === $catOpt ? 'selected' : '' ?>><?= esc($catOpt) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="stage" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">Semua Pipeline</option>
                    <?php foreach (['prospek' => 'Prospek', 'negosiasi' => 'Negosiasi', 'deal' => 'Deal', 'loyal' => 'Loyal'] as $sk => $sl): ?>
                        <option value="<?= esc($sk) ?>" <?= ($filters['stage'] ?? '') === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Cari</button>
                <?php if (($filters['q'] ?? '') !== '' || ($filters['category'] ?? '') !== '' || ($filters['stage'] ?? '') !== ''): ?>
                    <a href="<?= site_url($baseRoute . '/pelanggan') ?>" class="px-3 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Kontak &amp; Ultah</th>
                        <th class="px-4 py-3">Kategori &amp; Pipeline</th>
                        <th class="px-4 py-3">Segmen RFM &amp; Poin</th>
                        <th class="px-4 py-3">Riwayat Belanja</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-slate-500">Tidak ada data pelanggan yang sesuai pencarian.</td></tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c):
                            $catMeta  = customer_category_badge($c['customer_category'] ?? 'Baru');
                            $pipeMeta = pipeline_stage_meta($c['pipeline_stage'] ?? 'prospek');
                        ?>
                            <tr class="hover:bg-ocean-50/70 dark:hover:bg-ocean-800/40">
                                <td class="px-4 py-3.5">
                                    <a href="<?= site_url($baseRoute . '/pelanggan/' . $c['id']) ?>" class="font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline"><?= esc($c['name']) ?></a>
                                    <div class="text-[11px] text-slate-500">@<?= esc($c['username']) ?> &bull; <?= esc($c['address'] ?: '-') ?></div>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    <div><?= esc($c['phone'] ?: '-') ?></div>
                                    <div class="text-slate-500"><?= esc($c['email']) ?></div>
                                    <?php if (! empty($c['birth_date'])): ?>
                                        <div class="text-[11px] text-mint-600 dark:text-mint-400 font-semibold mt-0.5"><i class="bi bi-cake2"></i> <?= esc(indo_date($c['birth_date'])) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3.5 text-xs space-y-1 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-extrabold border <?= badge_classes($catMeta['badge']) ?>"><?= esc($catMeta['label']) ?></span>
                                    <div>
                                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border <?= badge_classes($pipeMeta['badge']) ?>">
                                            Pipeline: <?= esc($pipeMeta['label']) ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-xs space-y-1">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= badge_classes($c['segment_badge']) ?>"><?= esc($c['segment_label']) ?></span>
                                    <div class="text-[11px] font-bold text-slate-500">Skor <?= (int) $c['total_score'] ?>/15 &bull; <?= (int) $c['points'] ?> Poin (<?= esc($c['tier_label']) ?>)</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                    <div class="font-extrabold text-slate-900 dark:text-white"><?= rupiah($c['monetary']) ?></div>
                                    <div class="text-slate-500"><?= (int) $c['frequency'] ?>x selesai <?= $c['recency_days'] !== null ? '&bull; ' . (int) $c['recency_days'] . 'h lalu' : '' ?></div>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="<?= site_url($baseRoute . '/pelanggan/' . $c['id']) ?>" class="px-3 py-1.5 rounded-lg bg-ocean-100 dark:bg-ocean-800 text-xs font-bold">Detail</a>
                                        <button type="button"
                                                @click='editCust = <?= json_encode([
                                                    'id'                => $c['id'],
                                                    'name'              => $c['name'],
                                                    'username'          => $c['username'],
                                                    'email'             => $c['email'],
                                                    'phone'             => $c['phone'] ?? '',
                                                    'address'           => $c['address'] ?? '',
                                                    'birth_date'        => $c['birth_date'] ?? '',
                                                    'customer_category' => $c['customer_category'] ?? 'Baru',
                                                    'pipeline_stage'    => $c['pipeline_stage'] ?? 'prospek',
                                                    'pipeline_notes'    => $c['pipeline_notes'] ?? '',
                                                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; editModal = true'
                                                class="px-3 py-1.5 rounded-lg bg-sky-100 dark:bg-sky-950/50 text-sky-700 dark:text-sky-300 text-xs font-bold">Edit</button>
                                        <form action="<?= site_url($baseRoute . '/pelanggan/hapus/' . $c['id']) ?>" method="post" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                    onclick="return confirm('Hapus akun pelanggan <?= esc($c['name'], 'js') ?>? Faktur transaksi lama tetap diarsipkan untuk audit keuangan.')"
                                                    class="px-3 py-1.5 rounded-lg bg-rose-100 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 text-xs font-bold">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal Edit Pelanggan -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="editModal = false" class="w-full max-w-lg rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold">Edit Data Pelanggan</h3>
                <button type="button" @click="editModal = false" class="p-1 text-slate-400"><i class="bi bi-x-lg"></i></button>
            </div>
            <form :action="'<?= site_url($baseRoute . '/pelanggan/update') ?>/' + editCust.id" method="post" class="space-y-3">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="name" x-model="editCust.name" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Username</label>
                        <input type="text" name="username" x-model="editCust.username" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Email</label>
                        <input type="email" name="email" x-model="editCust.email" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">No. WhatsApp</label>
                        <input type="text" name="phone" x-model="editCust.phone" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Tanggal Lahir</label>
                        <input type="date" name="birth_date" x-model="editCust.birth_date" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Kategori Pelanggan</label>
                        <select name="customer_category" x-model="editCust.customer_category" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                            <option value="Baru">Baru</option>
                            <option value="Loyal">Loyal</option>
                            <option value="VIP">VIP</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Tahap Sales Pipeline</label>
                        <select name="pipeline_stage" x-model="editCust.pipeline_stage" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                            <option value="prospek">Prospek</option>
                            <option value="negosiasi">Negosiasi</option>
                            <option value="deal">Deal</option>
                            <option value="loyal">Loyal</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Alamat</label>
                    <textarea name="address" x-model="editCust.address" rows="2" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Catatan Pipeline / Reset Sandi (opsional)</label>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" name="pipeline_notes" x-model="editCust.pipeline_notes" placeholder="Catatan prospek..." class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                        <input type="password" name="password" placeholder="Sandi baru (opsional)" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
