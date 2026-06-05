<div class="card">
    <div class="card-header"><h2><?= html_escape($title); ?></h2><a class="btn btn-primary" href="<?= site_url('warehouse/stock-adjustments/create'); ?>">+ Buat Adjustment</a></div>
    <form method="get" class="filter-bar">
        <input type="date" name="date_from" value="<?= html_escape($filters['date_from']); ?>">
        <input type="date" name="date_to" value="<?= html_escape($filters['date_to']); ?>">
        <select name="customer_id"><option value="">Semua Customer</option><?php foreach($customers as $c): ?><option value="<?= $c['id']; ?>" <?= $filters['customer_id']==$c['id']?'selected':''; ?>><?= html_escape($c['customer_name']); ?></option><?php endforeach; ?></select>
        <select name="status"><option value="">Semua Status</option><?php foreach(['SUBMITTED','INTERNAL_APPROVED','REJECTED','POSTED','CANCELLED'] as $status): ?><option value="<?= $status; ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : ''; ?>><?= $status; ?></option><?php endforeach; ?></select>
        <button class="btn">Filter</button>
    </form>
    <table class="table"><thead><tr><th>No</th><th>Tanggal</th><th>Customer</th><th>Status</th><th>Approval Internal</th><th>Approval Owner</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach($documents as $row): ?><tr><td><?= html_escape($row['trx_no']); ?></td><td><?= html_escape($row['trx_date']); ?></td><td><?= html_escape($row['customer_name']); ?></td><td><span class="badge"><?= html_escape($row['status']); ?></span></td><td><?= html_escape($row['internal_approver'] ?: '-'); ?></td><td><?= html_escape($row['owner_approver'] ?: '-'); ?></td><td><a class="btn btn-sm" href="<?= site_url('warehouse/transactions/detail/'.$row['id']); ?>">Detail / Approval</a></td></tr><?php endforeach; ?>
        <?php if (!$documents): ?><tr><td colspan="7" class="empty">Belum ada stock adjustment.</td></tr><?php endif; ?>
    </tbody></table>
</div>
