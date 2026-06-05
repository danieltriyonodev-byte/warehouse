<div class="card">
    <div class="card-header"><h2>Filter Stock Card</h2></div>
    <form method="get" class="filter-form">
        <label>Mulai <input type="date" name="date_from" value="<?= html_escape($filters['date_from']); ?>"></label>
        <label>Sampai <input type="date" name="date_to" value="<?= html_escape($filters['date_to']); ?>"></label>
        <label>Customer
            <select name="customer_id">
                <option value="">Semua</option>
                <?php foreach ($customers as $customer): ?>
                    <option value="<?= $customer['id']; ?>" <?= (string)$filters['customer_id'] === (string)$customer['id'] ? 'selected' : ''; ?>><?= html_escape($customer['customer_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Barang
            <select name="item_id">
                <option value="">Semua</option>
                <?php foreach ($items as $item): ?>
                    <option value="<?= $item['id']; ?>" <?= (string)$filters['item_id'] === (string)$item['id'] ? 'selected' : ''; ?>><?= html_escape($item['item_code'] . ' - ' . $item['item_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Tipe
            <select name="trx_type">
                <option value="">Semua</option>
                <?php foreach (['IN','OUT','USED_PICKUP','RETURN','ADJUSTMENT'] as $type): ?>
                    <option value="<?= $type; ?>" <?= $filters['trx_type'] === $type ? 'selected' : ''; ?>><?= $type; ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-primary" type="submit">Filter</button>
        <a class="btn" href="<?= site_url('warehouse/stock-cards'); ?>">Reset</a>
    </form>
</div>

<div class="card mt-16">
    <div class="card-header"><h2>Riwayat Mutasi Barang</h2></div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>No Transaksi</th>
                    <th>Tipe</th>
                    <th>Customer</th>
                    <th>Barang</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>IN</th>
                    <th>OUT</th>
                    <th>Before</th>
                    <th>After</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ledgers as $row): ?>
                    <tr>
                        <td><?= html_escape($row['trx_date']); ?></td>
                        <td><?= html_escape($row['trx_no']); ?></td>
                        <td><span class="badge badge-<?= strtolower($row['trx_type']); ?>"><?= html_escape($row['trx_type']); ?></span></td>
                        <td><?= html_escape($row['customer_name']); ?></td>
                        <td><?= html_escape($row['item_code'] . ' - ' . $row['item_name']); ?></td>
                        <td><?= html_escape($row['location_name']); ?></td>
                        <td><?= html_escape($row['condition_status']); ?></td>
                        <td><?= number_format($row['qty_in'], 2); ?></td>
                        <td><?= number_format($row['qty_out'], 2); ?></td>
                        <td><?= number_format($row['stock_before'], 2); ?></td>
                        <td><?= number_format($row['stock_after'], 2); ?></td>
                        <td><?= html_escape($row['movement_note']); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($ledgers)): ?>
                    <tr><td colspan="12" class="empty">Data stock card belum tersedia.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
