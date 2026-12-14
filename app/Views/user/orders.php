<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden"
         x-data="{
             rowsHtml: '',
             async refreshOrders() {
                 try {
                     const res = await fetch('<?= site_url('user/pesanan/data') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                     const data = await res.json();
                     if (data.ok && typeof data.rows_html === 'string') {
                         document.getElementById('user-orders-tbody').innerHTML = data.rows_html;
                     }
                 } catch (e) {}
             }
         }"
         x-init="setInterval(() => refreshOrders(), 12000)">
    <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-extrabold">Daftar Pesanan &amp; Progres Cucian</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Status cucian diperbarui otomatis oleh Admin Laundry Wijaya secara real-time.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="refreshOrders()" class="px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-bold">
                <i class="bi bi-arrow-clockwise mr-1"></i> Segarkan
            </button>
            <a href="<?= site_url('user/katalog') ?>" class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 text-white text-xs font-extrabold">
                <i class="bi bi-plus-lg mr-1"></i> Pesan Lagi
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <tr>
                    <th class="px-4 py-3">Faktur &amp; Tanggal</th>
                    <th class="px-4 py-3">Layanan</th>
                    <th class="px-4 py-3">Pembayaran</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status Cucian</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="user-orders-tbody" class="divide-y divide-slate-100 dark:divide-ocean-800">
                <?= $this->include('user/_orders_rows') ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
