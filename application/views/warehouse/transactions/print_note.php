<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota <?= html_escape($transaction['trx_no']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; color:#111; margin: 24px; }
        .header { display:flex; justify-content:space-between; border-bottom:2px solid #111; padding-bottom:12px; }
        .brand h1 { margin:0; font-size:22px; }
        .brand p { margin:4px 0; font-size:12px; }
        .meta { text-align:right; font-size:12px; }
        table { width:100%; border-collapse:collapse; margin-top:16px; font-size:12px; }
        th,td { border:1px solid #333; padding:7px; vertical-align:top; }
        th { background:#eee; }
        .grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:16px; font-size:12px; }
        .box { border:1px solid #333; padding:10px; min-height:64px; }
        .signatures { display:grid; grid-template-columns:1fr 1fr; gap:40px; margin-top:32px; }
        .signature-box { text-align:center; font-size:12px; }
        .signature-img { max-width:220px; max-height:90px; border-bottom:1px solid #111; }
        .signature-line { height:90px; border-bottom:1px solid #111; }
        .print-actions { margin-bottom:16px; }
        @media print { .print-actions { display:none; } body { margin:0; } }
    </style>
</head>
<body>
    <?php $trx_flow = warehouse_trx_flow($transaction['trx_type']); ?>
    <div class="print-actions"><button onclick="window.print()">Print / Save PDF</button></div>
    <div class="header">
        <div class="brand">
            <h1>Warehouse Mini ERP</h1>
            <p>Nota / Bukti Transaksi Barang</p>
            <p><?= html_escape($trx_flow['summary']); ?></p>
        </div>
        <div class="meta">
            <strong><?= html_escape($transaction['trx_no']); ?></strong><br>
            <?= html_escape($transaction['trx_type']); ?><br>
            <?= html_escape($transaction['trx_date']); ?>
        </div>
    </div>

    <div class="grid">
        <div class="box"><strong><?= html_escape($trx_flow['customer_label']); ?></strong><br><?= html_escape($transaction['customer_code'] . ' - ' . $transaction['customer_name']); ?></div>
        <div class="box"><strong>No Referensi</strong><br><?= html_escape($transaction['reference_no']); ?></div>
        <div class="box"><strong><?= html_escape($trx_flow['giver_short']); ?></strong><br><?= html_escape($transaction['giver_name']); ?></div>
        <div class="box"><strong><?= html_escape($trx_flow['receiver_short']); ?></strong><br><?= html_escape($transaction['receiver_name']); ?></div>
    </div>

    <table>
        <thead>
            <tr><th>No</th><th>Barang</th><th>Lokasi</th><th>Kondisi</th><th>IN</th><th>OUT</th><th>Before</th><th>After</th><th>SN/MAC</th><th>Keterangan</th></tr>
        </thead>
        <tbody>
            <?php $no=1; foreach ($transaction['items'] as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= html_escape($row['item_code_snapshot'] . ' - ' . $row['item_name_snapshot']); ?></td>
                    <td><?= html_escape($row['location_name']); ?></td>
                    <td><?= html_escape($row['condition_status']); ?></td>
                    <td style="text-align:right"><?= number_format($row['qty_in'], 2); ?></td>
                    <td style="text-align:right"><?= number_format($row['qty_out'], 2); ?></td>
                    <td style="text-align:right"><?= number_format($row['stock_before'], 2); ?></td>
                    <td style="text-align:right"><?= number_format($row['stock_after'], 2); ?></td>
                    <td><?= html_escape(($row['serial_no'] ?: '-') . ' / ' . ($row['mac_address'] ?: '-')); ?></td>
                    <td><?= html_escape($row['remarks']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="box" style="margin-top:16px"><strong>Catatan</strong><br><?= nl2br(html_escape($transaction['notes'])); ?></div>

    <div class="signatures">
        <div class="signature-box">
            <p><?= html_escape($trx_flow['giver_signature_label']); ?></p>
            <?php if (!empty($transaction['giver_signature_path'])): ?>
                <img class="signature-img" src="<?= base_url($transaction['giver_signature_path']); ?>">
            <?php else: ?><div class="signature-line"></div><?php endif; ?>
            <p><strong><?= html_escape($transaction['giver_name']); ?></strong></p>
        </div>
        <div class="signature-box">
            <p><?= html_escape($trx_flow['receiver_signature_label']); ?></p>
            <?php if (!empty($transaction['receiver_signature_path'])): ?>
                <img class="signature-img" src="<?= base_url($transaction['receiver_signature_path']); ?>">
            <?php else: ?><div class="signature-line"></div><?php endif; ?>
            <p><strong><?= html_escape($transaction['receiver_name']); ?></strong></p>
        </div>
    </div>
</body>
</html>
