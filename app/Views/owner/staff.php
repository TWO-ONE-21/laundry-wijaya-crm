<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6" x-data="{ editModal: false, editStaff: {} }">
    <!-- Header Keamanan & Multi-User -->
    <section class="rounded-2xl bg-gradient-to-br from-ocean-900 via-ocean-800 to-ocean-700 text-white p-6 shadow-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-extrabold text-aqua-300 mb-2">
                    <i class="bi bi-shield-lock-fill"></i> Manajemen Multi-User &amp; Kontrol Akses Staff
                </div>
                <h2 class="text-xl font-extrabold tracking-tight">Kelola Akun Admin &amp; CS / Sales</h2>
                <p class="text-xs sm:text-sm text-ocean-100 mt-1">
                    Tambah petugas CS / Sales atau Admin, reset kata sandi, dan nonaktifkan akun petugas yang sudah tidak bekerja agar sesi serta akses datanya langsung terputus.
                </p>
            </div>
            <a href="<?= site_url('owner/log-aktivitas') ?>"
               class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-extrabold inline-flex items-center gap-2 shrink-0">
                <i class="bi bi-activity"></i> Lihat Log Aktivitas
            </a>
        </div>
    </section>

    <!-- Form Tambah Staff Baru -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
        <div>
            <h3 class="text-base font-extrabold">Tambah Petugas Baru (Admin / CS / Sales)</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Petugas baru langsung aktif dengan password terenkripsi bcrypt.</p>
        </div>
        <form action="<?= site_url('owner/staff/simpan') ?>" method="post" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <?= csrf_field() ?>
            <input type="text" name="name" required placeholder="Nama Lengkap"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="username" required placeholder="Username"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="email" name="email" required placeholder="Email Kerja"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <input type="text" name="phone" placeholder="No. HP / WhatsApp"
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            <select name="role" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <option value="cs">CS / Sales</option>
                <option value="admin">Admin Operasional</option>
            </select>
            <div class="flex gap-2">
                <input type="password" name="password" required minlength="6" placeholder="Password min. 6"
                       class="flex-1 min-w-0 px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold shrink-0">
                    Tambah
                </button>
            </div>
        </form>
    </section>

    <!-- Daftar Akun Staff -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-extrabold">Daftar Akun Staff (<?= count($staffList) ?>)</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Menonaktifkan staff langsung memutus sesi login aktif pada permintaan berikutnya.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Petugas</th>
                        <th class="px-4 py-3">Level Akses</th>
                        <th class="px-4 py-3">Kontak</th>
                        <th class="px-4 py-3">Login Terakhir</th>
                        <th class="px-4 py-3">Status Akun</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?php foreach ($staffList as $s):
                        $isActive = (int) ($s['is_active'] ?? 1) === 1;
                        $isOwner  = $s['role'] === 'owner';
                    ?>
                        <tr class="hover:bg-ocean-50/60 dark:hover:bg-ocean-800/40 <?= $isActive ? '' : 'opacity-75' ?>">
                            <td class="px-4 py-3.5">
                                <div class="font-extrabold text-slate-900 dark:text-white"><?= esc($s['name']) ?></div>
                                <div class="text-[11px] text-slate-500">@<?= esc($s['username']) ?></div>
                            </td>
                            <td class="px-4 py-3.5">
                                <?php $rBadge = match ($s['role']) { 'owner' => 'primary', 'admin' => 'info', default => 'mint' }; ?>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold border <?= badge_classes($rBadge) ?>">
                                    <?= esc(role_label($s['role'])) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <div><?= esc($s['email']) ?></div>
                                <div class="text-slate-500"><?= esc($s['phone'] ?: '-') ?></div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                <?= ! empty($s['last_login_at']) ? esc(indo_date($s['last_login_at'], true)) : 'Belum pernah login' ?>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold border <?= badge_classes($isActive ? 'success' : 'danger') ?>">
                                    <?= $isActive ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <?php if ($isOwner): ?>
                                    <span class="text-xs font-bold text-slate-400">Akun Pemilik</span>
                                <?php else: ?>
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                @click='editStaff = <?= json_encode(['id' => $s['id'], 'name' => $s['name'], 'username' => $s['username'], 'email' => $s['email'], 'phone' => $s['phone'], 'role' => $s['role']], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>; editModal = true'
                                                class="px-3 py-1.5 rounded-lg bg-sky-100 dark:bg-sky-950/50 text-sky-700 dark:text-sky-300 text-xs font-bold">
                                            Edit / Reset Sandi
                                        </button>
                                        <form action="<?= site_url('owner/staff/toggle/' . $s['id']) ?>" method="post" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                    onclick="return confirm('<?= $isActive ? 'Nonaktifkan akses petugas ini? Sesi login aktif petugas akan langsung dihentikan.' : 'Aktifkan kembali akun petugas ini?' ?>')"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-bold <?= $isActive ? 'bg-rose-100 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300' : 'bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300' ?>">
                                                <?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal Edit Staff -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="editModal = false" class="w-full max-w-md rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold">Edit Data &amp; Reset Kata Sandi Staff</h3>
                <button type="button" @click="editModal = false" class="p-1 text-slate-400"><i class="bi bi-x-lg"></i></button>
            </div>
            <form :action="'<?= site_url('owner/staff/update') ?>/' + editStaff.id" method="post" class="space-y-3">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editStaff.name" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Username</label>
                        <input type="text" name="username" x-model="editStaff.username" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Level Akses</label>
                        <select name="role" x-model="editStaff.role" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                            <option value="cs">CS / Sales</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold mb-1">Email</label>
                        <input type="email" name="email" x-model="editStaff.email" required class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">No. HP</label>
                        <input type="text" name="phone" x-model="editStaff.phone" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Kata Sandi Baru (kosongkan jika tidak diganti)</label>
                    <input type="password" name="password" minlength="6" placeholder="Min. 6 karakter" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-aqua-600 text-white text-xs font-extrabold">Simpan Perubahan Staff</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
