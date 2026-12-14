<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6"
     x-data="{
         pending: <?= (int) $pendingCount ?>,
         process: <?= (int) $processCount ?>,
         ready: <?= (int) $readyCount ?>,
         todayOrders: <?= (int) $todayOrders ?>,
         todayRevenue: '<?= esc(rupiah($todayRevenue), 'js') ?>',
         activeCarts: <?= (int) $activeCartCount ?>,
         pendingProofs: <?= (int) $pendingPaymentProofs ?>,
         async pollDashboard() {
             try {
                 const res = await fetch('<?= site_url('admin/dashboard/data') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                 const d = await res.json();
                 if (d.ok) {
                     this.pending = d.pendingCount;
                     this.process = d.processCount;
                     this.ready = d.readyCount;
                     this.todayOrders = d.todayOrders;
                     this.todayRevenue = d.todayRevenueFmt;
                     this.activeCarts = d.activeCartCount;
                     this.pendingProofs = d.pendingPaymentProofs;
                     const tb = document.getElementById('admin-recent-tbody');
                     if (tb && typeof d.recent_orders_html === 'string') tb.innerHTML = d.recent_orders_html;
                 }
             } catch (e) {}
         }
     }"
     x-init="setInterval(() => pollDashboard(), 12000)">

    <!-- Alert Bukti Pembayaran Menunggu Verifikasi -->
    <div x-show="pendingProofs > 0" x-cloak
         class="rounded-2xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800 p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3 text-sm text-amber-900 dark:text-amber-200">
            <span class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-600 dark:text-amber-300 flex items-center justify-center shrink-0">
                <i class="bi bi-file-earmark-check-fill text-lg"></i>
            </span>
            <div>
                <div class="font-extrabold">Ada <span x-text="pendingProofs"></span> Bukti Pembayaran Menunggu Verifikasi</div>
                <div class="text-xs opacity-90">Klik nama pelanggan atau tombol bukti di tabel transaksi untuk memperbesar foto bukti transfer.</div>
            </div>
        </div>
        <a href="<?= site_url('admin/transaksi?payment=proof_pending') ?>" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-extrabold">
            Cek Bukti Bayar
        </a>
    </div>

    <!-- 6 Kartu Operasional -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-slate-500 dark:text-slate-400">Menunggu Konfirmasi</div>
                <div class="text-2xl font-extrabold text-amber-600 dark:text-amber-400 mt-1" x-text="pending + ' Pesanan'"></div>
                <a href="<?= site_url('admin/transaksi?status=pending') ?>" class="text-[11px] font-bold text-aqua-600 dark:text-aqua-400 hover:underline">Lihat antrian &rarr;</a>
            </div>
            <span class="w-12 h-12 rounded-2xl bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl"><i class="bi bi-hourglass-split"></i></span>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-slate-500 dark:text-slate-400">Sedang Dicuci / Dikeringkan / Setrika</div>
                <div class="text-2xl font-extrabold text-aqua-600 dark:text-aqua-400 mt-1" x-text="process + ' Cucian'"></div>
                <div class="text-[11px] text-slate-500">Dalam proses mesin &amp; setrika</div>
            </div>
            <span class="w-12 h-12 rounded-2xl bg-aqua-500/15 text-aqua-600 dark:text-aqua-400 flex items-center justify-center text-xl"><i class="bi bi-droplet-half"></i></span>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-slate-500 dark:text-slate-400">Siap Diambil / Sedang Diantar</div>
                <div class="text-2xl font-extrabold text-mint-600 dark:text-mint-400 mt-1" x-text="ready + ' Cucian'"></div>
                <div class="text-[11px] text-slate-500">Menunggu serah terima pelanggan</div>
            </div>
            <span class="w-12 h-12 rounded-2xl bg-mint-500/15 text-mint-600 dark:text-mint-400 flex items-center justify-center text-xl"><i class="bi bi-bag-check-fill"></i></span>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-slate-500 dark:text-slate-400">Omzet Selesai Hari Ini</div>
                <div class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 mt-1" x-text="todayRevenue"></div>
                <div class="text-[11px] text-slate-500" x-text="todayOrders + ' transaksi selesai hari ini'"></div>
            </div>
            <span class="w-12 h-12 rounded-2xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xl"><i class="bi bi-cash-stack"></i></span>
        </article>

        <article class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-slate-500 dark:text-slate-400">Keranjang Belum Checkout</div>
                <div class="text-2xl font-extrabold text-amber-600 dark:text-amber-400 mt-1" x-text="activeCarts + ' Pelanggan'"></div>
                <a href="<?= site_url('admin/keranjang') ?>" class="text-[11px] font-bold text-aqua-600 dark:text-aqua-400 hover:underline">Hubungi via WhatsApp &rarr;</a>
            </div>
            <span class="w-12 h-12 rounded-2xl bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl"><i class="bi bi-cart-check-fill"></i></span>
        </article>

        <article class="rounded-2xl bg-gradient-to-br from-ocean-900 to-ocean-700 text-white p-5 shadow-sm flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-aqua-300">Kasir Langsung Outlet</div>
                <div class="text-base font-extrabold mt-1">Input Transaksi di Outlet</div>
                <a href="<?= site_url('admin/kasir') ?>" class="inline-flex items-center gap-1 mt-2 px-3 py-1.5 rounded-xl bg-aqua-500 text-ocean-950 text-xs font-extrabold">
                    <i class="bi bi-calculator-fill"></i> Buka Kasir POS
                </a>
            </div>
            <span class="w-12 h-12 rounded-2xl bg-white/10 text-aqua-300 flex items-center justify-center text-xl"><i class="bi bi-printer-fill"></i></span>
        </article>
    </section>

    <!-- 4 Indikator Analisis Pelanggan E-CRM (Poin 5) -->
    <?= view('shared/executive_indicators_card', ['baseRoute' => 'admin', 'indicators' => $indicators]) ?>

    <!-- Pesanan Terbaru -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 dark:border-ocean-800 flex items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Transaksi &amp; Cucian Terbaru</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Klik nama pelanggan berikon gambar untuk langsung melihat bukti transfer.</p>
            </div>
            <a href="<?= site_url('admin/transaksi') ?>" class="text-xs font-extrabold text-aqua-600 dark:text-aqua-400 hover:underline">Semua Pesanan &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-ocean-50 dark:bg-ocean-800/80 text-xs font-extrabold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Faktur</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-recent-tbody" class="divide-y divide-slate-100 dark:divide-ocean-800">
                    <?= $this->include('admin/_dashboard_recent_rows') ?>
                </tbody>
            </table>
        </div>
    </section>

    <?= view('shared/recent_reviews_card', ['baseRoute' => 'admin', 'ratingSummary' => $ratingSummary, 'recentReviews' => $recentReviews]) ?>
</div>
<?= $this->endSection() ?>
