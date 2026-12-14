<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-5"
     x-data="{
         async refreshOrders() {
             try {
                 const qs = new URLSearchParams(window.location.search).toString();
                 const url = '<?= site_url('owner/transaksi/data') ?>' + (qs ? '?' + qs : '');
                 const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                 const d = await res.json();
                 if (d.ok) {
                     const tb = document.getElementById('owner-orders-tbody');
                     if (tb && typeof d.rows_html === 'string') tb.innerHTML = d.rows_html;
                 }
             } catch (e) {}
         }
     }"
     x-init="setInterval(() => refreshOrders(), 15000)">

    <!-- Filter Toolbar -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-4 shadow-sm">
        <form method="get" action="<?= site_url('owner/transaksi') ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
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

    <!-- Tabel Transaksi -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Monitoring Semua Transaksi (<?= count($orders) ?>)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Klik nama pelanggan atau tombol Lihat Bukti untuk memperbesar foto bukti pembayaran.</p>
            </div>
            <a href="<?= site_url('owner/laporan') ?>" class="px-3.5 py-2 rounded-xl bg-ocean-100 dark:bg-ocean-800 text-xs font-extrabold">
                <i class="bi bi-printer mr-1"></i> Laporan Penjualan
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Faktur</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Layanan</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="owner-orders-tbody" class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?= view('owner/_orders_rows', ['orders' => $orders]) ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
