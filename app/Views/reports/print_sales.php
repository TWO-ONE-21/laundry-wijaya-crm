<?php $sum = $report['summary'] ?? []; $rows = $report['rows'] ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Laporan Penjualan & CRM') ?></title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; margin: 0; padding: 24px; background: #f8fafc; font-size: 12.5px; }
        .sheet { max-width: 960px; margin: 0 auto; background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 28px; }
        .actions { text-align: center; margin-bottom: 14px; }
        .btn { background: #0284c7; color: #fff; border: 0; padding: 9px 16px; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; }
        .head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0284c7; padding-bottom: 14px; margin-bottom: 18px; }
        .brand h1 { margin: 0; font-size: 20px; color: #082032; }
        .brand p { margin: 3px 0 0; font-size: 12px; color: #475569; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 18px; }
        .kpi { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; background: #f8fafc; }
        .kpi span { display: block; font-size: 11px; color: #64748b; font-weight: 700; }
        .kpi strong { font-size: 15px; color: #082032; }
        table { width: 100%; border-collapse: collapse; margin: 12px 0 18px; font-size: 12px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 7px 6px; text-align: left; }
        th { background: #f1f5f9; font-size: 11px; text-transform: uppercase; color: #475569; }
        .right { text-align: right; }
        .sign { margin-top: 28px; display: flex; justify-content: flex-end; }
        .sign-box { text-align: center; width: 220px; }
        @media print { body { background: #fff; padding: 0; } .sheet { border: 0; } .actions { display: none; } }
    </style>
</head>
<body>
    <div class="actions">
        <button class="btn" onclick="window.print()">Cetak Laporan / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="head">
            <div class="brand">
                <h1><?= esc($store['store_name']) ?> &mdash; Laporan Pendapatan &amp; CRM</h1>
                <p><?= esc($store['tagline']) ?> &bull; <?= esc($store['address']) ?></p>
                <p>WhatsApp: <?= esc($store['contact_whatsapp']) ?> &bull; Owner: <?= esc($store['owner_name']) ?></p>
            </div>
            <div style="text-align:right; font-size:12px;">
                <strong>Periode Laporan</strong><br>
                <?= esc(indo_date($startDate)) ?> s/d <?= esc(indo_date($endDate)) ?><br>
                Dicetak: <?= esc(indo_date(date('Y-m-d H:i:s'), true)) ?>
            </div>
        </div>

        <div class="grid-4">
            <div class="kpi">
                <span>Pendapatan Bersih</span>
                <strong><?= rupiah($sum['net_revenue'] ?? 0) ?></strong>
            </div>
            <div class="kpi">
                <span>Jumlah Nota Selesai</span>
                <strong><?= (int) ($sum['total_orders'] ?? 0) ?> Transaksi</strong>
            </div>
            <div class="kpi">
                <span>Omzet Online / Outlet</span>
                <strong><?= rupiah($sum['online_revenue'] ?? 0) ?> / <?= rupiah($sum['walk_in_revenue'] ?? 0) ?></strong>
            </div>
            <div class="kpi">
                <span>Retensi &amp; Rata-rata RFM</span>
                <strong><?= number_format((float) ($kpis['retention_rate'] ?? 0), 1, ',', '.') ?>% (<?= number_format((float) ($kpis['avg_rfm_score'] ?? 0), 1, ',', '.') ?>/15)</strong>
            </div>
        </div>

        <h3 style="margin:0 0 6px; font-size:14px;">Efektivitas Voucher &amp; Segmen Pelanggan</h3>
        <table>
            <thead>
                <tr>
                    <th>Kode Voucher</th>
                    <th>Segmen Target</th>
                    <th class="right">Terpakai</th>
                    <th class="right">Omzet Terkait</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($promos as $pr): ?>
                    <tr>
                        <td><strong><?= esc($pr['code']) ?></strong> &mdash; <?= esc($pr['title']) ?></td>
                        <td><?= esc($pr['target_segment']) ?></td>
                        <td class="right"><?= (int) ($pr['actual_used_count'] ?? $pr['used_count'] ?? 0) ?>x</td>
                        <td class="right"><strong><?= rupiah($pr['revenue_generated'] ?? 0) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3 style="margin:12px 0 6px; font-size:14px;">Daftar Transaksi Selesai</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Faktur</th>
                    <th>Pelanggan</th>
                    <th>Kanal</th>
                    <th>Metode</th>
                    <th class="right">Diskon</th>
                    <th class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="7" style="text-align:center;">Tidak ada transaksi selesai pada rentang tanggal ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= esc(indo_date($r['created_at'])) ?></td>
                            <td><strong><?= esc($r['invoice_code']) ?></strong></td>
                            <td><?= esc($r['customer_name'] ?: 'Pelanggan Outlet') ?></td>
                            <td><?= $r['order_channel'] === 'walk_in' ? 'Kasir Outlet' : 'Online' ?></td>
                            <td><?= esc(payment_method_label($r['payment_method'])) ?></td>
                            <td class="right"><?= (int) $r['discount_amount'] > 0 ? '-' . rupiah($r['discount_amount']) : '-' ?></td>
                            <td class="right"><strong><?= rupiah($r['total_amount']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="sign">
            <div class="sign-box">
                <div>Simpang Desa Gajah, <?= esc(indo_date(date('Y-m-d'))) ?></div>
                <div style="margin-top:4px;">Pemilik <?= esc($store['store_name']) ?>,</div>
                <div style="height:54px;"></div>
                <div><strong><?= esc($store['owner_name']) ?></strong></div>
            </div>
        </div>
    </div>
</body>
</html>
