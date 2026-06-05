<div class="card">
    <div class="card-header"><h2><?= html_escape($title); ?></h2><a class="btn btn-primary" href="<?= site_url('warehouse/reports/friday-pickup/csv?'.http_build_query($filters)); ?>">Export CSV</a></div>
    <form method="get" class="filter-bar">
        <select name="customer_id" required><option value="">Pilih Customer</option><?php foreach($customers as $c): ?><option value="<?= $c['id']; ?>" <?= $filters['customer_id']==$c['id']?'selected':''; ?>><?= html_escape($c['customer_code'].' - '.$c['customer_name']); ?></option><?php endforeach; ?></select>
        <input type="date" name="date_from" value="<?= html_escape($filters['date_from']); ?>">
        <input type="date" name="date_to" value="<?= html_escape($filters['date_to']); ?>">
        <button class="btn">Tampilkan</button>
    </form>
</div>
<div class="card mt-16"><table class="table"><thead><tr><th>No</th><th>Tanggal</th><th>Customer</th><th>Pihak Serah</th><th>Pihak Terima</th><th>Referensi</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($pickups as $t): ?><tr><td><?= html_escape($t['trx_no']); ?></td><td><?= html_escape($t['trx_date']); ?></td><td><?= html_escape($t['customer_name']); ?></td><td><?= html_escape($t['giver_name']); ?></td><td><?= html_escape($t['receiver_name']); ?></td><td><?= html_escape($t['reference_no']); ?></td><td><a class="btn btn-sm" href="<?= site_url('warehouse/transactions/detail/'.$t['id']); ?>">Detail</a></td></tr><?php endforeach; ?>
</tbody></table></div>
