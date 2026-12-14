<?php
$status = $order['status'];
$isPickup = ($order['fulfillment_type'] ?? 'pickup') === 'pickup';

$steps = [
    ['key' => 'pending',          'label' => '1. Menunggu',      'icon' => 'bi-hourglass-split'],
    ['key' => 'washing',          'label' => '2. Dicuci',        'icon' => 'bi-droplet-half'],
    ['key' => 'drying',           'label' => '3. Dikeringkan',   'icon' => 'bi-wind'],
    ['key' => 'ironing',          'label' => '4. Disetrika',     'icon' => 'bi-stars'],
    [
        'key'   => $isPickup ? 'ready_for_pickup' : 'delivering',
        'label' => $isPickup ? '5. Siap Diambil' : '5. Diantar Kurir',
        'icon'  => $isPickup ? 'bi-bag-check' : 'bi-truck',
    ],
    ['key' => 'completed',        'label' => '6. Selesai',       'icon' => 'bi-check2-circle'],
];

$orderIndex = match ($status) {
    'pending'          => 0,
    'washing'          => 1,
    'drying'           => 2,
    'ironing'          => 3,
    'ready_for_pickup' => 4,
    'delivering'       => 4,
    'completed'        => 5,
    default            => -1,
};
?>
<div class="space-y-4">
    <?php if ($status === 'cancelled'): ?>
        <div class="rounded-2xl p-4 bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 text-sm font-bold text-rose-700 dark:text-rose-300">
            <i class="bi bi-x-circle-fill mr-1"></i> Pesanan ini dibatalkan.
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
            <?php foreach ($steps as $idx => $step):
                $isDone    = $orderIndex > $idx;
                $isCurrent = $orderIndex === $idx;
            ?>
                <div class="rounded-xl p-3 border text-center transition <?= $isCurrent
                    ? 'bg-gradient-to-br from-aqua-600 to-mint-600 text-white border-transparent shadow-md'
                    : ($isDone
                        ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-mint-400 border-emerald-200 dark:border-emerald-800'
                        : 'bg-ocean-50 dark:bg-ocean-800/60 text-slate-400 border-slate-200 dark:border-ocean-700') ?>">
                    <i class="bi <?= esc($step['icon']) ?> text-lg block mb-1"></i>
                    <div class="text-[11px] font-extrabold leading-tight"><?= esc($step['label']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="rounded-xl p-3.5 bg-ocean-50 dark:bg-ocean-800/70 border border-slate-200/80 dark:border-ocean-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs space-y-0.5">
            <div class="font-bold text-slate-700 dark:text-slate-200">
                <i class="bi bi-info-circle-fill text-aqua-500 mr-1"></i>
                <?= esc($order['tracking_note'] ?: 'Sedang diproses oleh Laundry Wijaya.') ?>
            </div>
            <?php if (! empty($order['estimated_ready_at']) && $status !== 'completed'): ?>
                <div class="text-slate-500 dark:text-slate-400">Estimasi selesai: <strong><?= esc(indo_date($order['estimated_ready_at'])) ?></strong></div>
            <?php endif; ?>
        </div>

        <?php if (in_array($status, ['ready_for_pickup', 'delivering'], true)): ?>
            <form action="<?= site_url('user/pesanan/terima/' . $order['id']) ?>" method="post" class="shrink-0">
                <?= csrf_field() ?>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold shadow-md">
                    <i class="bi bi-check2-circle mr-1"></i> Pesanan Diterima
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>
