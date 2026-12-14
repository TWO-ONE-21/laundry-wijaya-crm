<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$docGroups = [
    [
        'title' => '1. Foto Bersama Owner & Lokasi Outlet Laundry Wijaya',
        'desc'  => 'Dokumentasi survei langsung bersama Owner (Ibu Saskia), tampak depan outlet, serta spanduk daftar harga resmi 1 Mesin 1 Pelanggan.',
        'items' => [
            ['file' => 'owner-1.jpg',       'title' => 'Foto Bersama Owner (Saskia)',       'cap' => 'Dokumentasi kunjungan lapangan bersama pemilik Laundry Wijaya.'],
            ['file' => 'owner-2.jpg',       'title' => 'Foto Bersama Owner & Area Kerja',   'cap' => 'Area penerimaan & penimbangan digital Laundry Wijaya.'],
            ['file' => 'outlet-depan.jpg',  'title' => 'Tampak Depan Outlet Laundry',       'cap' => 'Lokasi usaha di Jl. Lintas Simpang Desa Gajah.'],
            ['file' => 'spanduk-harga.jpg', 'title' => 'Spanduk Harga & Ketentuan Resmi',   'cap' => 'Daftar harga kiloan, satuan, dan kebijakan 1 Mesin 1 Pelanggan.'],
        ],
    ],
    [
        'title' => '2. Bahan Cuci Higienis: Liquid Detergent & Alkalite Anti Noda',
        'desc'  => 'Menggunakan sabun cuci cair khusus laundry dan Alkalite untuk membersihkan noda membandel tanpa merusak serat kain.',
        'items' => [
            ['file' => 'bahan-liquid-1.jpg',   'title' => 'Liquid Laundry Detergent',         'cap' => 'Sabun cuci cair pakaian: mengangkat noda, wangi, ramah kain.'],
            ['file' => 'bahan-liquid-2.jpg',   'title' => 'SoKlin Detergent Matic Liquid',    'cap' => 'Deterjen matic cair profesional untuk mesin cuci front/top load.'],
            ['file' => 'bahan-alkalite-1.jpg', 'title' => 'Alkalite Pembersih Noda (5L)',     'cap' => 'Bahan pembersih noda membandel dan prewash pakaian putih/kerja.'],
            ['file' => 'bahan-alkalite-2.jpg', 'title' => 'Alkali Chemical Laundry',          'cap' => 'Solusi penghilang noda berat agar pakaian kembali cerah.'],
        ],
    ],
    [
        'title' => '3. Pilihan Parfum Laundry (Pelicin & Pewangi Tahan Lama)',
        'desc'  => 'Pelanggan bebas memilih varian aroma parfum laundry favorit saat memesan secara online maupun di kasir.',
        'items' => [
            ['file' => 'parfum-reverie-night.jpg',    'title' => 'Reverie — Night Lady',    'cap' => 'Pewangi pakaian elegan dengan aroma lembut tahan sepanjang hari.'],
            ['file' => 'parfum-reverie-stronger.jpg', 'title' => 'Reverie — Stronger',      'cap' => 'Varian pelicin & pengharum dengan kesegaran aroma mawar kuat.'],
            ['file' => 'parfum-superzet.jpg',         'title' => 'Superzet Kuning Magic-Acha', 'cap' => 'Menghilangkan bau apek, lembut saat dipakai, wangi tahan lama.'],
        ],
    ],
    [
        'title' => '4. Hasil Cucian Siap Dicuci, Disetrika & Dikemas Per Nama Pelanggan',
        'desc'  => 'Setiap pakaian dikemas rapi dengan label nama pelanggan agar higienis dan bebas risiko tertukar.',
        'items' => [
            ['file' => 'hasil-rapi-1.jpg', 'title' => 'Rak Penyimpanan Terlabel Nama', 'cap' => 'Pakaian bersih disusun rapi di rak per nama pelanggan siap ambil.'],
            ['file' => 'hasil-rapi-2.jpg', 'title' => 'Kemasan Lipat & Setrika Rapi',  'cap' => 'Hasil akhir cucian & setrika uap terbungkus plastik anti debu.'],
        ],
    ],
];
?>

<div class="space-y-6">
    <!-- Header Info UMKM -->
    <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= badge_classes('info') ?>">
                    Dokumentasi Nyata UMKM
                </span>
                <h2 class="text-xl font-extrabold mt-2"><?= esc($store['store_name']) ?> &mdash; Owner: <?= esc($store['owner_name']) ?></h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                    <i class="bi bi-geo-alt-fill text-aqua-500"></i> <?= esc($store['address']) ?>
                </p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    <strong>Jam Buka:</strong> <?= esc($store['operating_hours']) ?> &bull;
                    <strong>WhatsApp:</strong> <?= esc($store['contact_whatsapp']) ?>
                    <?= ! empty($store['contact_whatsapp_2']) ? ' / ' . esc($store['contact_whatsapp_2']) : '' ?>
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="<?= esc($store['maps_url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="px-4 py-2.5 rounded-xl bg-aqua-600 hover:bg-aqua-500 text-white text-xs font-extrabold">
                    <i class="bi bi-map-fill mr-1"></i> Buka Google Maps
                </a>
                <a href="<?= esc(wa_link($store['contact_whatsapp'], 'Halo Laundry Wijaya, saya ingin bertanya tentang layanan cuci.')) ?>" target="_blank" rel="noopener noreferrer"
                   class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold">
                    <i class="bi bi-whatsapp mr-1"></i> Chat WhatsApp
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-slate-100 dark:border-ocean-800 text-xs leading-relaxed">
            <div class="rounded-xl p-4 bg-ocean-50 dark:bg-ocean-800/70">
                <div class="font-extrabold text-aqua-600 dark:text-aqua-400 mb-1">Sejarah Singkat</div>
                <p class="text-slate-600 dark:text-slate-300"><?= nl2br(esc($store['history_text'] ?? '')) ?></p>
            </div>
            <div class="rounded-xl p-4 bg-ocean-50 dark:bg-ocean-800/70">
                <div class="font-extrabold text-mint-600 dark:text-mint-400 mb-1">Visi UMKM</div>
                <p class="text-slate-600 dark:text-slate-300"><?= nl2br(esc($store['vision_text'] ?? '')) ?></p>
            </div>
            <div class="rounded-xl p-4 bg-ocean-50 dark:bg-ocean-800/70">
                <div class="font-extrabold text-aqua-600 dark:text-aqua-400 mb-1">Misi UMKM</div>
                <p class="text-slate-600 dark:text-slate-300"><?= nl2br(esc($store['mission_text'] ?? '')) ?></p>
            </div>
        </div>
    </section>

    <!-- Galeri 13 Foto Asli -->
    <?php foreach ($docGroups as $grp): ?>
        <section class="rounded-2xl bg-white dark:bg-ocean-900 border border-slate-200/80 dark:border-ocean-700 p-6 shadow-sm space-y-4">
            <div>
                <h3 class="text-base font-extrabold"><?= esc($grp['title']) ?></h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5"><?= esc($grp['desc']) ?></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php foreach ($grp['items'] as $item):
                    $imgUrl = base_url('assets/images/docs/' . $item['file']);
                ?>
                    <figure class="group rounded-2xl overflow-hidden bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200/80 dark:border-ocean-700 cursor-pointer"
                            data-lightbox-src="<?= esc($imgUrl) ?>"
                            data-lightbox-title="<?= esc($item['title']) ?>"
                            data-lightbox-subtitle="<?= esc($item['cap']) ?>">
                        <div class="relative h-44 overflow-hidden">
                            <img src="<?= esc($imgUrl) ?>" alt="<?= esc($item['title']) ?>"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                            <span class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg bg-slate-950/70 text-white text-[11px] font-bold">
                                <i class="bi bi-zoom-in"></i> Perbesar
                            </span>
                        </div>
                        <figcaption class="p-3.5 space-y-1">
                            <div class="font-extrabold text-xs"><?= esc($item['title']) ?></div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400"><?= esc($item['cap']) ?></div>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
