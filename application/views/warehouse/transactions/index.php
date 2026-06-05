<div class="card">
    <div class="card-header">
        <h2>Filter Transaksi</h2>
        <div class="button-group">
            <a class="btn btn-primary" href="<?= site_url('warehouse/transactions/create/IN'); ?>">+ Barang Masuk</a>
            <a class="btn" href="<?= site_url('warehouse/transactions/create/OUT'); ?>">+ Barang Keluar</a>
            <a class="btn" href="<?= site_url('warehouse/transactions/create/USED_PICKUP'); ?>">+ Pengambilan Bekas</a>
        </div>
    </div>

    <form method="get" class="filter-form">
        <label>Mulai
            <input type="date" name="date_from" value="<?= html_escape($filters['date_from']); ?>">
        </label>
        <label>Sampai
            <input type="date" name="date_to" value="<?= html_escape($filters['date_to']); ?>">
        </label>
        <label>Tipe
            <select name="trx_type">
                <option value="">Semua</option>
                <?php foreach (['IN'=>'IN', 'OUT'=>'OUT', 'USED_PICKUP'=>'USED_PICKUP'] as $key=>$label): ?>
                    <option value="<?= $key; ?>" <?= $filters['trx_type'] === $key ? 'selected' : ''; ?>><?= $label; ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Customer
            <select name="customer_id">
                <option value="">Semua</option>
                <?php foreach ($customers as $customer): ?>
                    <option value="<?= $customer['id']; ?>" <?= (string)$filters['customer_id'] === (string)$customer['id'] ? 'selected' : ''; ?>>
                        <?= html_escape($customer['customer_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Status
            <select name="status">
                <option value="">Semua</option>
                <?php foreach (['DRAFT','SUBMITTED','INTERNAL_APPROVED','REJECTED','POSTED','CANCELLED'] as $status): ?>
                    <option value="<?= $status; ?>" <?= $filters['status'] === $status ? 'selected' : ''; ?>><?= $status; ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-primary" type="submit">Filter</button>
        <a class="btn" href="<?= site_url('warehouse/transactions'); ?>">Reset</a>
    </form>
</div>

<div class="card mt-16">
    <div class="card-header">
        <h2>Daftar Transaksi</h2>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No Transaksi</th>
                <th>Tipe</th>
                <th>Customer</th>
                <th>Pihak Serah</th>
                <th>Pihak Terima</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $trx): ?>
                <tr>
                    <td><?= html_escape($trx['trx_date']); ?></td>
                    <td><strong><?= html_escape($trx['trx_no']); ?></strong></td>
                    <td><span class="badge badge-<?= strtolower($trx['trx_type']); ?>"><?= html_escape($trx['trx_type']); ?></span></td>
                    <td><?= html_escape($trx['customer_name']); ?></td>
                    <td><?= html_escape($trx['giver_name']); ?></td>
                    <td><?= html_escape($trx['receiver_name']); ?></td>
                    <td><span class="badge badge-<?= strtolower($trx['status']); ?>"><?= html_escape($trx['status']); ?></span></td>
                    <td>
                        <a class="btn btn-sm" href="<?= site_url('warehouse/transactions/detail/' . $trx['id']); ?>">Detail</a>
                        <a class="btn btn-sm" target="_blank" href="<?= site_url('warehouse/transactions/print/' . $trx['id']); ?>">Print</a>
                        <a class="btn btn-sm" href="<?= site_url('warehouse/transactions/export-csv/' . $trx['id']); ?>">CSV</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($transactions)): ?>
                <tr><td colspan="8" class="empty">Data transaksi belum tersedia.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
