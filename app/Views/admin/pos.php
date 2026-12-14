<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<form action="<?= site_url('admin/kasir/proses') ?>" method="post"
      x-data='{
          rows: [
              <?php foreach ($services as $srv): ?>
              {
                  id: <?= (int) $srv['id'] ?>,
                  name: "<?= esc($srv['name'], 'js') ?>",
                  category: "<?= esc($srv['category'], 'js') ?>",
                  unit: "<?= esc($srv['unit_label'], 'js') ?>",
                  minQty: <?= (float) $srv['min_qty'] ?>,
                  step: <?= $srv['unit_label'] === 'pcs' ? 1 : 0.5 ?>,
                  price: <?= (int) $srv['price'] ?>,
                  qty: 0,
                  fragrance: "Reverie Night Lady",
                  treatment: "Standar Liquid Deterjen",
                  note: ""
              },
              <?php endforeach; ?>
          ],
          userId: "",
          get subtotal() {
              return this.rows.reduce((sum, r) => sum + Math.round(Number(r.qty || 0) * r.price), 0);
          },
          inc(r) {
              if (Number(r.qty) <= 0) {
                  r.qty = r.minQty;
              } else {
                  r.qty = Number((Number(r.qty) + r.step).toFixed(2));
              }
          },
          dec(r) {
              const next = Number((Number(r.qty) - r.step).toFixed(2));
              r.qty = next < r.minQty ? 0 : next;
          }
      }'
      class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <?= csrf_field() ?>

    <!-- Kiri: Daftar Layanan dengan Tombol +/- Tanpa Ketik -->
    <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold">Pilih Layanan Laundry (Klik + / -)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">Kelipatan otomatis 0,5 kg untuk layanan kiloan dan 1 pcs untuk layanan satuan.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes('info') ?>">
                Total Item: <span x-text="rows.filter(r => r.qty > 0).length"></span>
            </span>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-ocean-800">
            <template x-for="(r, idx) in rows" :key="r.id">
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                     :class="r.qty > 0 ? 'bg-sky-50/60 dark:bg-ocean-800/40 -mx-3 px-3 rounded-xl' : ''">
                    <div class="min-w-0 flex-1">
                        <div class="font-extrabold text-sm" x-text="r.name"></div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            <span class="font-bold text-aqua-600 dark:text-aqua-400" x-text="formatRupiah(r.price) + ' / ' + r.unit"></span>
                            &bull; Min. <span x-text="formatQty(r.minQty, r.unit)"></span>
                        </div>
                        <div x-show="r.qty > 0" class="mt-2 grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <select :name="'fragrance[' + idx + ']'" x-model="r.fragrance"
                                    class="px-2.5 py-1.5 rounded-lg bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-[11px] font-semibold">
                                <?php foreach ($fragrances as $frag): ?>
                                    <option value="<?= esc($frag) ?>"><?= esc($frag) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <select :name="'treatment[' + idx + ']'" x-model="r.treatment"
                                    class="px-2.5 py-1.5 rounded-lg bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-[11px] font-semibold">
                                <?php foreach ($treatments as $tr): ?>
                                    <option value="<?= esc($tr) ?>"><?= esc($tr) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" :name="'item_note[' + idx + ']'" x-model="r.note" placeholder="Catatan..."
                                   class="px-2.5 py-1.5 rounded-lg bg-white dark:bg-ocean-900 border border-slate-200 dark:border-ocean-700 text-[11px]">
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <input type="hidden" :name="'service_id[' + idx + ']'" :value="r.id">
                        <input type="hidden" :name="'qty[' + idx + ']'" :value="r.qty">

                        <div class="inline-flex items-center gap-1 bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 rounded-xl p-1">
                            <button type="button" @click="dec(r)"
                                    class="w-8 h-8 rounded-lg bg-white dark:bg-ocean-900 hover:bg-rose-50 dark:hover:bg-rose-950 text-sm font-extrabold border border-slate-200 dark:border-ocean-700">-</button>
                            <span class="w-16 text-center text-xs font-extrabold" x-text="r.qty > 0 ? formatQty(r.qty, r.unit) : '0'"></span>
                            <button type="button" @click="inc(r)"
                                    class="w-8 h-8 rounded-lg bg-aqua-600 hover:bg-aqua-500 text-white text-sm font-extrabold">+</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Kanan: Data Pelanggan, Promo & Simpan Transaksi -->
    <div class="space-y-4">
        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-5 shadow-sm space-y-4 sticky top-20">
            <h2 class="text-base font-extrabold">Detail Transaksi Kasir</h2>

            <div>
                <label for="pos_user_id" class="block text-xs font-bold mb-1">Pilih Member (kosongkan jika tanpa akun)</label>
                <select id="pos_user_id" name="user_id" x-model="userId"
                        class="w-full px-3 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                    <option value="">-- Pelanggan Tanpa Akun (Outlet) --</option>
                    <?php foreach ($customers as $cust): ?>
                        <option value="<?= (int) $cust['id'] ?>"><?= esc($cust['name']) ?> (@<?= esc($cust['username']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div x-show="!userId">
                <label for="pos_customer_name" class="block text-xs font-bold mb-1">Nama Pelanggan</label>
                <input type="text" id="pos_customer_name" name="customer_name" placeholder="Contoh: Ibu Rina"
                       class="w-full px-3 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs">
            </div>

            <div>
                <label for="pos_promo" class="block text-xs font-bold mb-1">Kode Voucher / Promo (opsional)</label>
                <input type="text" id="pos_promo" name="promo_code" placeholder="Masukkan kode voucher"
                       class="w-full px-3 py-2.5 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs uppercase font-bold">
                <div class="flex flex-wrap gap-1 mt-1.5">
                    <?php foreach (array_slice($promos, 0, 4) as $pr): ?>
                        <button type="button" onclick="document.getElementById('pos_promo').value='<?= esc($pr['code'], 'js') ?>'"
                                class="px-2 py-0.5 rounded-md bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-[10px] font-bold text-aqua-600 dark:text-aqua-400">
                            <?= esc($pr['code']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold mb-1">Pembayaran</label>
                    <select name="payment_method" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                        <option value="cod">Tunai di Kasir</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS Statis</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold mb-1">Status Awal Cucian</label>
                    <select name="initial_status" class="w-full px-3 py-2 rounded-xl bg-ocean-50 dark:bg-ocean-800 border border-slate-200 dark:border-ocean-700 text-xs font-semibold">
                        <option value="washing">Masuk Cuci Sekarang</option>
                        <option value="completed">Langsung Selesai</option>
                    </select>
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-xs font-bold">
                <input type="checkbox" name="payment_status" value="paid" checked class="accent-aqua-600">
                <span>Tandai Pembayaran Sudah Lunas</span>
            </label>

            <div class="pt-3 border-t border-slate-100 dark:border-ocean-800 flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Estimasi Subtotal</span>
                <strong class="text-xl font-extrabold text-aqua-600 dark:text-aqua-400" x-text="formatRupiah(subtotal)"></strong>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-gradient-to-r from-aqua-600 to-mint-600 hover:from-aqua-500 hover:to-mint-500 text-white text-sm font-extrabold shadow-lg shadow-aqua-600/20">
                <i class="bi bi-check2-circle mr-1"></i> Proses Transaksi Kasir
            </button>
        </section>
    </div>
</form>
<?= $this->endSection() ?>
