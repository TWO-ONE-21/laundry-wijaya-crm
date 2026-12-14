<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-5"
     x-data="{
         pendingProofs: <?= (int) $pendingPaymentProofs ?>,
         async refreshOrders() {
             try {
                 const qs = new URLSearchParams(window.location.search).toString();
                 const url = '<?= site_url('admin/transaksi/data') ?>' + (qs ? '?' + qs : '');
                 const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                 const d = await res.json();
                 if (d.ok) {
                     this.pendingProofs = Number(d.pending_proofs || 0);
                     const tb = document.getElementById('admin-orders-tbody');
                     if (tb && typeof d.rows_html === 'string') tb.innerHTML = d.rows_html;
                 }
             } catch (e) {}
         }
     }"
     x-init="setInterval(() => refreshOrders(), 12000)">

    <!-- Filter Toolbar -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
        <form method="get" action="<?= site_url('admin/transaksi') ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <select name="status" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Semua Status Cucian</option>
                <?php foreach (\App\Models\OrderModel::STATUS_META as $sk => $sm): ?>
                    <option value="<?= esc($sk) ?>" <?= $status === $sk ? 'selected' : '' ?>><?= esc($sm['label']) ?></option>
                <?php endforeach; ?>
            </select>

            <select name="channel" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <option value="all" <?= $channel === 'all' ? 'selected' : '' ?>>Semua Kanal</option>
                <option value="online" <?= $channel === 'online' ? 'selected' : '' ?>>Pemesanan Online</option>
                <option value="walk_in" <?= $channel === 'walk_in' ? 'selected' : '' ?>>Kasir Outlet</option>
            </select>

            <select name="payment" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <option value="all" <?= $payment === 'all' ? 'selected' : '' ?>>Semua Pembayaran</option>
                <option value="proof_pending" <?= $payment === 'proof_pending' ? 'selected' : '' ?>>Butuh Cek Bukti Bayar</option>
                <option value="transfer" <?= $payment === 'transfer' ? 'selected' : '' ?>>Transfer Bank</option>
                <option value="qris" <?= $payment === 'qris' ? 'selected' : '' ?>>QRIS Statis</option>
                <option value="cod" <?= $payment === 'cod' ? 'selected' : '' ?>>Tunai / COD</option>
            </select>

            <input type="search" name="q" value="<?= esc($search) ?>" placeholder="Cari faktur / nama..."
                   class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-3 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">Terapkan</button>
                <button type="button" @click="refreshOrders()" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold" title="Segarkan">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
        </form>
    </section>

    <!-- Tabel Pesanan -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Daftar Pesanan &amp; Verifikasi Pembayaran</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Klik nama pelanggan atau tombol Lihat Bukti untuk memperbesar foto bukti bayar langsung.</p>
            </div>
            <span x-show="pendingProofs > 0" x-cloak class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes('warning') ?>">
                <span x-text="pendingProofs"></span> Bukti Menunggu Verifikasi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Faktur &amp; Tanggal</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Layanan</th>
                        <th class="px-4 py-3">Pembayaran &amp; Bukti</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status Cucian</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-orders-tbody" class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?= $this->include('admin/_orders_rows') ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
