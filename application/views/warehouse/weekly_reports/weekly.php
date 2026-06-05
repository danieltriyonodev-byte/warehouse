<div class="card">
    <div class="card-header"><h2><?= html_escape($title); ?></h2><div><a class="btn" target="_blank" href="<?= site_url('warehouse/reports/weekly/print?'.http_build_query($filters)); ?>">Print</a> <a class="btn btn-primary" href="<?= site_url('warehouse/reports/weekly/csv?'.http_build_query($filters)); ?>">Export CSV</a></div></div>
    <form method="get" class="filter-bar">
        <select name="customer_id" required><option value="">Pilih Customer</option><?php foreach($customers as $c): ?><option value="<?= $c['id']; ?>" <?= $filters['customer_id']==$c['id']?'selected':''; ?>><?= html_escape($c['customer_code'].' - '.$c['customer_name']); ?></option><?php endforeach; ?></select>
        <input type="date" name="date_from" value="<?= html_escape($filters['date_from']); ?>">
        <input type="date" name="date_to" value="<?= html_escape($filters['date_to']); ?>">
        <button class="btn">Tampilkan</button>
    </form>
</div>
<div class="card mt-16"><h3>Summary Stok</h3><table class="table"><thead><tr><th>Barang</th><th>Lokasi</th><th>Kondisi</th><th>Opening</th><th>IN</th><th>OUT</th><th>Closing</th></tr></thead><tbody>
<?php foreach($summary as $row): ?><tr><td><?= html_escape($row['item_code'].' - '.$row['item_name']); ?></td><td><?= html_escape($row['location_name']); ?></td><td><?= html_escape($row['condition_status']); ?></td><td><?= number_format($row['opening_qty'],2); ?></td><td><?= number_format($row['total_in'],2); ?></td><td><?= number_format($row['total_out'],2); ?></td><td><?= number_format($row['closing_qty'],2); ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<div class="card mt-16"><h3>Daftar Transaksi</h3><table class="table"><thead><tr><th>No</th><th>Tanggal</th><th>Tipe</th><th>Pihak Serah</th><th>Pihak Terima</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($transactions as $t): ?><tr><td><?= html_escape($t['trx_no']); ?></td><td><?= html_escape($t['trx_date']); ?></td><td><?= html_escape($t['trx_type']); ?></td><td><?= html_escape($t['giver_name']); ?></td><td><?= html_escape($t['receiver_name']); ?></td><td><a class="btn btn-sm" href="<?= site_url('warehouse/transactions/detail/'.$t['id']); ?>">Detail</a></td></tr><?php endforeach; ?>
</tbody></table></div>
