<div class="grid grid-3 part5-metric-row">
    <div class="card metric-card">
        <span>Total Qty Sesuai Filter</span>
        <strong><?= number_format($summary['total_qty'], 2); ?></strong>
    </div>
    <div class="card metric-card">
        <span>Baris Stok</span>
        <strong><?= number_format($summary['sku_scope_count']); ?></strong>
    </div>
    <div class="card metric-card danger">
        <span>Low Stock Scope</span>
        <strong><?= number_format($summary['low_count']); ?></strong>
    </div>
</div>

<div class="card mt-16">
    <div class="card-header">
        <h2>Filter Stock On Hand</h2>
        <a class="btn btn-primary" href="<?= site_url('warehouse/inventory/stock-on-hand/export-csv?' . http_build_query($filters)); ?>">Export CSV</a>
    </div>
    <form method="get" class="filter-form filter-form-wide">
        <label>Cari
            <input type="text" name="q" value="<?= html_escape($filters['q']); ?>" placeholder="Customer / kode barang / nama barang">
        </label>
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
        <label>Lokasi
            <select name="location_id">
                <option value="">Semua</option>
                <?php foreach ($locations as $location): ?>
                    <option value="<?= $location['id']; ?>" <?= (string)$filters['location_id'] === (string)$location['id'] ? 'selected' : ''; ?>><?= html_escape($location['location_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Kondisi
            <select name="condition_status">
                <option value="">Semua</option>
                <?php foreach (['new','used','damaged','scrap','return'] as $condition): ?>
                    <option value="<?= $condition; ?>" <?= $filters['condition_status'] === $condition ? 'selected' : ''; ?>><?= strtoupper($condition); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Low Stock Only
            <select name="low_stock_only">
                <option value="">Tidak</option>
                <option value="1" <?= $filters['low_stock_only'] ? 'selected' : ''; ?>>Ya</option>
            </select>
        </label>
        <button class="btn btn-primary" type="submit">Filter</button>
        <a class="btn" href="<?= site_url('warehouse/inventory/stock-on-hand'); ?>">Reset</a>
    </form>
</div>

<div class="card mt-16">
    <div class="card-header">
        <h2>Stock On Hand</h2>
        <span class="muted-text">Saldo stok berjalan dari tabel stock_balances</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Kode Barang</th>
                    <th>Barang</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Qty Saat Ini</th>
                    <th>Minimum</th>
                    <th>Status</th>
                    <th>Last Movement</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr class="<?= $row['stock_status'] === 'LOW' ? 'row-danger-soft' : ''; ?>">
                        <td><?= html_escape($row['customer_name']); ?></td>
                        <td><?= html_escape($row['item_code']); ?></td>
                        <td><?= html_escape($row['item_name']); ?></td>
                        <td><?= html_escape($row['location_name']); ?></td>
                        <td><span class="badge"><?= html_escape(strtoupper($row['condition_status'])); ?></span></td>
                        <td><strong><?= number_format($row['current_qty'], 2); ?></strong> <?= html_escape($row['unit_code']); ?></td>
                        <td><?= number_format($row['minimum_stock'], 2); ?></td>
                        <td>
                            <?php if ($row['stock_status'] === 'LOW'): ?>
                                <span class="badge badge-out">LOW</span>
                            <?php else: ?>
                                <span class="badge badge-in">NORMAL</span>
                            <?php endif; ?>
                        </td>
                        <td><?= html_escape($row['last_movement_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="9" class="empty">Belum ada saldo stok sesuai filter.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
