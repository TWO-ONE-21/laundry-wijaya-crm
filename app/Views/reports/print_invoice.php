<?php
$st  = order_status_badge($order['status']);
$pst = order_payment_badge($order);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? ('Nota ' . $order['invoice_code'])) ?></title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; margin: 0; padding: 24px; background: #f8fafc; }
        .sheet { max-width: 720px; margin: 0 auto; background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 28px; }
        .head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0284c7; padding-bottom: 14px; margin-bottom: 18px; }
        .brand h1 { margin: 0; font-size: 20px; color: #082032; }
        .brand p { margin: 3px 0 0; font-size: 12px; color: #475569; }
        .inv { text-align: right; font-size: 12px; }
        .inv strong { font-size: 15px; color: #0284c7; display: block; }
        table { width: 100%; border-collapse: collapse; margin: 14px 0; font-size: 13px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 9px 6px; text-align: left; }
        th { background: #f1f5f9; font-size: 12px; text-transform: uppercase; color: #475569; }
        .right { text-align: right; }
        .totals { width: 280px; margin-left: auto; font-size: 13px; }
        .totals div { display: flex; justify-content: space-between; padding: 4px 0; }
        .totals .grand { font-size: 16px; font-weight: 800; color: #0284c7; border-top: 2px solid #cbd5e1; margin-top: 6px; padding-top: 8px; }
        .note-box { margin-top: 18px; padding: 12px; border-radius: 8px; background: #f0f9ff; font-size: 11.5px; color: #0c4a6e; }
        .actions { text-align: center; margin-bottom: 14px; }
        .btn { background: #0284c7; color: #fff; border: 0; padding: 9px 16px; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 13px; }
        @media print { body { background: #fff; padding: 0; } .sheet { border: 0; } .actions { display: none; } }
    </style>
</head>
<body>
    <div class="actions">
        <button class="btn" onclick="window.print()">Cetak Nota / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="head">
            <div class="brand">
                <h1><?= esc($store['store_name']) ?></h1>
                <p><?= esc($store['tagline']) ?></p>
                <p><?= esc($store['address']) ?> &bull; WA: <?= esc($store['contact_whatsapp']) ?></p>
            </div>
            <div class="inv">
                <strong><?= esc($order['invoice_code']) ?></strong>
                <div>Masuk: <?= esc(indo_date($order['created_at'], true)) ?></div>
                <div>Status: <?= esc($st['label']) ?> &bull; <?= esc($pst['label']) ?></div>
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; gap:16px; font-size:13px; margin-bottom:14px;">
            <div>
                <strong>Pelanggan:</strong> <?= esc($order['customer_name'] ?: '-') ?><br>
                <strong>Layanan:</strong> <?= $order['fulfillment_type'] === 'pickup' ? 'Ambil Sendiri di Outlet' : 'Antar-Jemput Kurir Lokal' ?><br>
                <strong>Alamat:</strong> <?= esc($order['shipping_address'] ?: '-') ?>
            </div>
            <div style="text-align:right;">
                <strong>Kanal:</strong> <?= $order['order_channel'] === 'walk_in' ? 'Kasir Outlet' : 'Pemesanan Online' ?><br>
                <strong>Pembayaran:</strong> <?= esc(payment_method_label($order['payment_method'])) ?><br>
                <?php if (! empty($order['estimated_ready_at'])): ?>
                    <strong>Estimasi Selesai:</strong> <?= esc(indo_date($order['estimated_ready_at'])) ?>
                <?php endif; ?>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Parfum &amp; Perawatan</th>
                    <th class="right">Berat/Qty</th>
                    <th class="right">Tarif</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['items'] as $it): ?>
                    <tr>
                        <td>
                            <strong><?= esc($it['service_name'] ?? 'Layanan Laundry') ?></strong>
                            <?php if (! empty($it['notes'])): ?>
                                <div style="font-size:11px; color:#64748b;">Catatan: <?= esc($it['notes']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= esc($it['fragrance_option'] ?: 'Standar') ?><br>
                            <small style="color:#64748b;"><?= esc($it['extra_treatment'] ?: '') ?></small>
                        </td>
                        <td class="right"><?= esc(qty_fmt($it['quantity'], $it['unit_label'] ?? 'kg')) ?></td>
                        <td class="right"><?= rupiah($it['unit_price']) ?></td>
                        <td class="right"><strong><?= rupiah($it['item_subtotal']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals">
            <div><span>Subtotal Layanan</span><strong><?= rupiah($order['subtotal']) ?></strong></div>
            <?php if ((int) $order['discount_amount'] > 0): ?>
                <div><span>Diskon Promo<?= ! empty($order['promo_code']) ? ' (' . esc($order['promo_code']) . ')' : '' ?></span><strong style="color:#059669;">-<?= rupiah($order['discount_amount']) ?></strong></div>
            <?php endif; ?>
            <?php if ((int) $order['shipping_cost'] > 0): ?>
                <div><span>Ongkos Jemput-Antar</span><strong><?= rupiah($order['shipping_cost']) ?></strong></div>
            <?php endif; ?>
            <div class="grand"><span>Total Bayar</span><span><?= rupiah($order['total_amount']) ?></span></div>
        </div>

        <div class="note-box">
            <strong>Ketentuan Laundry Wijaya:</strong> 1 Mesin 1 Pelanggan agar pakaian tidak tertukar. Mohon periksa jumlah dan kondisi pakaian saat pengambilan. Pengaduan berlaku maksimal 24 jam setelah cucian diterima.
        </div>
    </div>
</body>
</html>
