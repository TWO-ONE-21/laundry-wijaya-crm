<?php $store = store_profile_cached(); ?>
<footer class="mt-auto border-t border-slate-200/80 dark:border-ocean-700 bg-white/70 dark:bg-ocean-900/60 px-4 sm:px-6 lg:px-8 py-4 text-xs text-slate-500 dark:text-slate-400 no-print">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
        <div>
            &copy; <?= date('Y') ?> <strong class="text-slate-700 dark:text-slate-200"><?= esc($store['store_name']) ?></strong> &bull; Owner: <?= esc($store['owner_name']) ?>
        </div>
        <div class="text-center sm:text-right">
            <?= esc($store['address']) ?> &bull; WA: <?= esc($store['contact_whatsapp']) ?>
        </div>
    </div>
</footer>
