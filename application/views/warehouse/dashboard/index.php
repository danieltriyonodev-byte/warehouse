<section class="dashboard-command">
    <div class="dashboard-command-main">
        <span class="dashboard-kicker">Warehouse Control Tower</span>
        <h2>Operational Overview</h2>
        <p>Ringkasan eksekutif untuk stok, transaksi, risiko low stock, dan pergerakan barang lintas customer.</p>
    </div>
    <div class="dashboard-command-meta">
        <span>Realtime Clock</span>
        <strong id="dashboard-live-clock"><?= date('H:i:s'); ?></strong>
    </div>
    <div class="dashboard-command-actions">
        <a class="btn btn-primary" href="<?= site_url('warehouse/transactions/create/IN'); ?>">Barang Masuk</a>
        <a class="btn" href="<?= site_url('warehouse/transactions/create/OUT'); ?>">Barang Keluar</a>
        <a class="btn" href="<?= site_url('warehouse/inventory/stock-on-hand'); ?>">Stock On Hand</a>
    </div>
</section>

<section class="dashboard-kpi-grid" id="dashboard-summary">
    <a class="dashboard-kpi-card" href="<?= site_url('warehouse/items'); ?>">
        <span>Total Barang</span>
        <strong data-metric="total_items"><?= number_format($summary['total_items']); ?></strong>
        <em>Master SKU aktif</em>
    </a>
    <a class="dashboard-kpi-card" href="<?= site_url('warehouse/customers'); ?>">
        <span>Total Customer</span>
        <strong data-metric="total_customers"><?= number_format($summary['total_customers']); ?></strong>
        <em>Entitas pemilik barang</em>
    </a>
    <a class="dashboard-kpi-card" href="<?= site_url('warehouse/inventory/stock-on-hand'); ?>">
        <span>Total Qty Stok</span>
        <strong data-metric="total_stock_qty"><?= number_format($summary['total_stock_qty'], 2); ?></strong>
        <em>Saldo berjalan</em>
    </a>
    <a class="dashboard-kpi-card" href="<?= site_url('warehouse/transactions'); ?>">
        <span>Transaksi Hari Ini</span>
        <strong data-metric="today_transactions"><?= number_format($summary['today_transactions']); ?></strong>
        <em>Dokumen posted</em>
    </a>
    <a class="dashboard-kpi-card is-danger" href="<?= site_url('warehouse/inventory/low-stock'); ?>">
        <span>Low Stock</span>
        <strong data-metric="low_stock_count"><?= number_format($summary['low_stock_count']); ?></strong>
        <em>Butuh perhatian</em>
    </a>
</section>

<section class="dashboard-ops-grid mt-16">
    <div class="card dashboard-flow-card">
        <div class="card-header">
            <h2>Daily Throughput</h2>
            <span class="muted-text">Qty movement hari ini dan aktivitas 7 hari</span>
        </div>
        <div class="dashboard-flow-metrics">
            <div>
                <span>Qty IN Hari Ini</span>
                <strong data-metric="today_qty_in"><?= number_format($summary['today_qty_in'], 2); ?></strong>
            </div>
            <div>
                <span>Qty OUT Hari Ini</span>
                <strong data-metric="today_qty_out"><?= number_format($summary['today_qty_out'], 2); ?></strong>
            </div>
            <div>
                <span>Transaksi 7 Hari</span>
                <strong data-metric="week_transactions"><?= number_format($summary['week_transactions']); ?></strong>
            </div>
            <div>
                <span>Bekas Diambil 7 Hari</span>
                <strong data-metric="used_pickup_week_qty"><?= number_format($summary['used_pickup_week_qty'], 2); ?></strong>
            </div>
        </div>
    </div>

    <div class="card dashboard-risk-card">
        <div class="card-header">
            <h2>Inventory Risk</h2>
            <a class="btn btn-sm" href="<?= site_url('warehouse/inventory/low-stock'); ?>">Review</a>
        </div>
        <div class="dashboard-risk-score">
            <span>Low Stock Items</span>
            <strong data-metric="low_stock_count"><?= number_format($summary['low_stock_count']); ?></strong>
        </div>
        <p class="muted-text">Item muncul saat total stok berada pada atau di bawah minimum stock. Gunakan review untuk prioritas replenishment.</p>
    </div>
</section>

<section class="dashboard-analytics-grid mt-16">
    <div class="card">
        <div class="card-header">
            <h2>Transaksi Terbaru</h2>
            <a class="btn btn-sm" href="<?= site_url('warehouse/transactions'); ?>">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table compact" data-live-search="off" data-pagination="off">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No</th>
                        <th>Tipe</th>
                        <th>Customer</th>
                        <th>Item</th>
                    </tr>
                </thead>
                <tbody id="recent-transactions-body">
                    <?php foreach ($recent_transactions as $trx): ?>
                        <tr>
                            <td><?= html_escape($trx['trx_date']); ?></td>
                            <td><a href="<?= site_url('warehouse/transactions/detail/' . $trx['id']); ?>"><?= html_escape($trx['trx_no']); ?></a></td>
                            <td><span class="badge badge-<?= strtolower($trx['trx_type']); ?>"><?= html_escape($trx['trx_type']); ?></span></td>
                            <td><?= html_escape($trx['customer_name']); ?></td>
                            <td><?= number_format($trx['item_count']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_transactions)): ?>
                        <tr><td colspan="5" class="empty">Belum ada transaksi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Barang Low Stock</h2>
            <a class="btn btn-sm" href="<?= site_url('warehouse/inventory/low-stock'); ?>">Lihat Warning</a>
        </div>
        <div class="table-responsive">
            <table class="table compact" data-live-search="off" data-pagination="off">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th>Qty</th>
                        <th>Min</th>
                        <th>Gap</th>
                    </tr>
                </thead>
                <tbody id="low-stock-body">
                    <?php foreach ($low_stock_items as $item): ?>
                        <tr>
                            <td><?= html_escape($item['item_code']); ?></td>
                            <td><?= html_escape($item['item_name']); ?></td>
                            <td><?= number_format($item['total_qty'], 2); ?> <?= html_escape($item['unit_code']); ?></td>
                            <td><?= number_format($item['minimum_stock'], 2); ?></td>
                            <td><span class="badge badge-out"><?= number_format($item['stock_gap'], 2); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($low_stock_items)): ?>
                        <tr><td colspan="5" class="empty">Tidak ada low stock.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="dashboard-analytics-grid mt-16">
    <div class="card">
        <div class="card-header"><h2>Perputaran 7 Hari</h2></div>
        <div class="table-responsive">
            <table class="table compact" data-live-search="off" data-pagination="off">
                <thead><tr><th>Tanggal</th><th>Qty IN</th><th>Qty OUT</th></tr></thead>
                <tbody id="movement-by-day-body">
                    <?php foreach ($movement_by_day as $row): ?>
                        <tr>
                            <td><?= html_escape($row['movement_date']); ?></td>
                            <td><?= number_format($row['qty_in'], 2); ?></td>
                            <td><?= number_format($row['qty_out'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($movement_by_day)): ?>
                        <tr><td colspan="3" class="empty">Belum ada perputaran 7 hari terakhir.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2>Top Moving Items 30 Hari</h2></div>
        <div class="table-responsive">
            <table class="table compact" data-live-search="off" data-pagination="off">
                <thead><tr><th>Kode</th><th>Barang</th><th>Movement Qty</th></tr></thead>
                <tbody>
                    <?php foreach ($top_moving_items as $row): ?>
                        <tr>
                            <td><?= html_escape($row['item_code']); ?></td>
                            <td><?= html_escape($row['item_name']); ?></td>
                            <td><?= number_format($row['movement_qty'], 2); ?> <?= html_escape($row['unit_code']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($top_moving_items)): ?>
                        <tr><td colspan="3" class="empty">Belum ada data movement.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
window.WAREHOUSE_DASHBOARD_SUMMARY_URL = "<?= site_url('warehouse/dashboard/summary-json'); ?>";
</script>
<script src="<?= base_url('assets/warehouse/js/warehouse_dashboard.js'); ?>"></script>
