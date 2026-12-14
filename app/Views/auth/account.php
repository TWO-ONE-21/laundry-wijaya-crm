<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm">
        <div class="flex items-center justify-between gap-3 mb-5 pb-4 border-b border-slate-100 dark:border-ocean-800">
            <div>
                <h2 class="text-lg font-extrabold">Pengaturan Akun Staff</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Perbarui username, email, kontak, atau kata sandi login.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes('info') ?>">
                <?= esc(strtoupper((string) $user['role'])) ?>
            </span>
        </div>

        <form action="<?= site_url('akun/simpan') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="<?= esc(old('name', $user['name'])) ?>" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                </div>
                <div>
                    <label for="username" class="block text-xs font-bold mb-1.5">Username</label>
                    <input type="text" id="username" name="username" value="<?= esc(old('username', $user['username'])) ?>" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="<?= esc(old('email', $user['email'])) ?>" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-bold mb-1.5">No. WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="<?= esc(old('phone', $user['phone'])) ?>"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
                </div>
            </div>

            <div>
                <label for="address" class="block text-xs font-bold mb-1.5">Alamat</label>
                <textarea id="address" name="address" rows="2"
                          class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm"><?= esc(old('address', $user['address'])) ?></textarea>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold mb-1.5">Password Baru (opsional)</label>
                <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti password"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-sm">
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-sm font-extrabold shadow-lg shadow-aqua-600/20">
                    <i class="bi bi-save2 mr-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</div>
<?= $this->endSection() ?>
