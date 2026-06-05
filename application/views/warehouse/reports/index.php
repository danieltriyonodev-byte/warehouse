<div class="card">
    <div class="card-header">
        <h2>Filter Laporan</h2>
        <div class="button-group">
            <a class="btn btn-primary" href="<?= site_url('warehouse/reports/export-transactions-csv?' . http_build_query($filters)); ?>">Export CSV Transaksi</a>
            <a class="btn" href="<?= site_url('warehouse/reports/export-stock-csv?' . http_build_query($filters)); ?>">Export CSV Stok</a>
        </div>
    </div>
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
                <?php foreach (['IN','OUT','USED_PICKUP','RETURN','ADJUSTMENT','OPNAME'] as $type): ?>
                    <option value="<?= $type; ?>" <?= $filters['trx_type'] === $type ? 'selected' : ''; ?>><?= $type; ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-primary" type="submit">Filter</button>
        <a class="btn" href="<?= site_url('warehouse/reports'); ?>">Reset</a>
    </form>
</div>

<div class="card mt-16">
    <div class="card-header"><h2>Ringkasan Mingguan / Sesuai Filter</h2></div>
    <div class="table-responsive">
        <table class="table compact">
            <thead><tr><th>Tanggal</th><th>Jumlah Transaksi</th><th>Total IN</th><th>Total OUT</th></tr></thead>
            <tbody>
                <?php foreach ($weekly_summary as $row): ?>
                    <tr>
                        <td><?= html_escape($row['trx_day']); ?></td>
                        <td><?= number_format($row['trx_count']); ?></td>
                        <td><?= number_format($row['total_in'], 2); ?></td>
                        <td><?= number_format($row['total_out'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($weekly_summary)): ?>
                    <tr><td colspan="4" class="empty">Tidak ada ringkasan sesuai filter.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card mt-16">
    <div class="card-header"><h2>Laporan Transaksi</h2></div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>No</th>
                    <th>Tipe</th>
                    <th>Customer</th>
                    <th>Barang</th>
                    <th>Lokasi</th>
                    <th>IN</th>
                    <th>OUT</th>
                    <th>Before</th>
                    <th>After</th>
                    <th>Pihak Serah</th>
                    <th>Pihak Terima</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $row): ?>
                    <tr>
                        <td><?= html_escape($row['trx_date']); ?></td>
                        <td><?= html_escape($row['trx_no']); ?></td>
                        <td><span class="badge badge-<?= strtolower($row['trx_type']); ?>"><?= html_escape($row['trx_type']); ?></span></td>
                        <td><?= html_escape($row['customer_name']); ?></td>
                        <td><?= html_escape($row['item_name_snapshot']); ?></td>
                        <td><?= html_escape($row['location_name']); ?></td>
                        <td><?= number_format($row['qty_in'], 2); ?></td>
                        <td><?= number_format($row['qty_out'], 2); ?></td>
                        <td><?= number_format($row['stock_before'], 2); ?></td>
                        <td><?= number_format($row['stock_after'], 2); ?></td>
                        <td><?= html_escape($row['giver_name']); ?></td>
                        <td><?= html_escape($row['receiver_name']); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($transactions)): ?>
                    <tr><td colspan="12" class="empty">Tidak ada transaksi sesuai filter.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="grid grid-2 mt-16">
    <div class="card">
        <div class="card-header"><h2>Laporan Stok Saat Ini</h2></div>
        <div class="table-responsive">
            <table class="table compact">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Barang</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Qty</th>
                        <th>Min</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stock_rows as $row): ?>
                        <tr>
                            <td><?= html_escape($row['customer_name']); ?></td>
                            <td><?= html_escape($row['item_code'] . ' - ' . $row['item_name']); ?></td>
                            <td><?= html_escape($row['location_name']); ?></td>
                            <td><?= html_escape($row['condition_status']); ?></td>
                            <td><?= number_format($row['current_qty'], 2); ?></td>
                            <td><?= number_format($row['minimum_stock'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($stock_rows)): ?>
                        <tr><td colspan="6" class="empty">Stok belum tersedia.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Pengambilan Barang Bekas</h2></div>
        <div class="table-responsive">
            <table class="table compact">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No</th>
                        <th>Customer</th>
                        <th>Barang</th>
                        <th>Qty OUT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($used_pickup_rows as $row): ?>
                        <tr>
                            <td><?= html_escape($row['trx_date']); ?></td>
                            <td><?= html_escape($row['trx_no']); ?></td>
                            <td><?= html_escape($row['customer_name']); ?></td>
                            <td><?= html_escape($row['item_name_snapshot']); ?></td>
                            <td><?= number_format($row['qty_out'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($used_pickup_rows)): ?>
                        <tr><td colspan="5" class="empty">Tidak ada pengambilan barang bekas sesuai filter.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
