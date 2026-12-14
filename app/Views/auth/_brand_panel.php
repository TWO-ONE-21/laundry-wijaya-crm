<?php $store = $store ?? store_profile_cached(); ?>
<div class="relative bg-gradient-to-br from-ocean-950 via-ocean-900 to-ocean-700 text-white p-8 sm:p-10 flex flex-col justify-between overflow-hidden">
    <div class="absolute -top-24 -right-24 w-64 h-64 rounded-full bg-aqua-500/15 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-mint-500/15 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 space-y-5">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-aqua-500/15 border border-aqua-400/30 text-aqua-300 text-xs font-extrabold tracking-wide uppercase">
            <i class="bi bi-droplet-half"></i>
            <span>1 Mesin 1 Pelanggan</span>
        </div>

        <div class="space-y-2">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight"><?= esc($store['store_name']) ?></h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Layanan cuci kiloan, express, dan satuan higienis dengan pelacakan status cucian langsung, pilihan parfum premium, serta promo khusus member.
            </p>
        </div>

        <!-- Thumbnail Galeri Nyata Outlet -->
        <div class="rounded-2xl bg-ocean-950/60 border border-white/10 p-3.5 backdrop-blur">
            <div class="flex items-center gap-3">
                <div class="flex -space-x-2 shrink-0">
                    <img src="<?= base_url('assets/images/docs/outlet-depan.jpg') ?>" alt="Outlet Laundry Wijaya" class="w-11 h-11 rounded-xl object-cover ring-2 ring-ocean-900">
                    <img src="<?= base_url('assets/images/docs/owner-1.jpg') ?>" alt="Owner Saskia" class="w-11 h-11 rounded-xl object-cover ring-2 ring-ocean-900">
                    <img src="<?= base_url('assets/images/docs/hasil-rapi-1.jpg') ?>" alt="Hasil Cucian Rapi" class="w-11 h-11 rounded-xl object-cover ring-2 ring-ocean-900">
                </div>
                <div class="min-w-0 text-xs">
                    <div class="font-bold text-white truncate"><?= esc($store['address']) ?></div>
                    <div class="text-aqua-300 mt-0.5"><i class="bi bi-clock"></i> <?= esc($store['operating_hours']) ?></div>
                </div>
            </div>
        </div>
    </div>

    <ul class="relative z-10 mt-8 space-y-2.5 text-xs sm:text-sm text-slate-200">
        <li class="flex items-center gap-2.5">
            <span class="w-6 h-6 rounded-lg bg-mint-500/20 text-mint-400 flex items-center justify-center shrink-0"><i class="bi bi-check2"></i></span>
            <span>Pesan cuci kiloan &amp; satuan online atau ambil langsung</span>
        </li>
        <li class="flex items-center gap-2.5">
            <span class="w-6 h-6 rounded-lg bg-aqua-500/20 text-aqua-400 flex items-center justify-center shrink-0"><i class="bi bi-check2"></i></span>
            <span>Pantau progres: Dicuci &rarr; Dikeringkan &rarr; Disetrika &rarr; Selesai</span>
        </li>
        <li class="flex items-center gap-2.5">
            <span class="w-6 h-6 rounded-lg bg-amber-400/20 text-amber-300 flex items-center justify-center shrink-0"><i class="bi bi-check2"></i></span>
            <span>Kumpulkan poin loyalitas &amp; nikmati voucher segmen member</span>
        </li>
    </ul>
</div>
