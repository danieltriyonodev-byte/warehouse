<div class="grid grid-2">
    <div class="card metric-card danger">
        <span>Total Barang Low Stock</span>
        <strong><?= number_format($summary['item_count']); ?></strong>
    </div>
    <div class="card metric-card danger">
        <span>Total Gap Qty</span>
        <strong><?= number_format($summary['total_gap'], 2); ?></strong>
    </div>
</div>

<div class="card mt-16">
    <div class="card-header">
        <h2>Filter Low Stock</h2>
        <a class="btn btn-primary" href="<?= site_url('warehouse/inventory/low-stock/export-csv?' . http_build_query($filters)); ?>">Export CSV</a>
    </div>
    <form method="get" class="filter-form">
        <label>Cari Barang
            <input type="text" name="q" value="<?= html_escape($filters['q']); ?>" placeholder="Kode / nama barang">
        </label>
        <button class="btn btn-primary" type="submit">Filter</button>
        <a class="btn" href="<?= site_url('warehouse/inventory/low-stock'); ?>">Reset</a>
    </form>
</div>

<div class="card mt-16">
    <div class="card-header">
        <h2>Daftar Low Stock</h2>
        <span class="muted-text">Item muncul jika total stok semua customer/lokasi <= minimum stock.</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Total Qty</th>
                    <th>Minimum</th>
                    <th>Gap</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr class="row-danger-soft">
                        <td><?= html_escape($row['item_code']); ?></td>
                        <td><?= html_escape($row['item_name']); ?></td>
                        <td><?= html_escape($row['category_name']); ?></td>
                        <td><?= html_escape($row['unit_code']); ?></td>
                        <td><strong><?= number_format($row['total_qty'], 2); ?></strong></td>
                        <td><?= number_format($row['minimum_stock'], 2); ?></td>
                        <td><span class="badge badge-out"><?= number_format($row['stock_gap'], 2); ?></span></td>
                        <td>
                            <a class="btn btn-sm" href="<?= site_url('warehouse/inventory/stock-on-hand?item_id=' . $row['id']); ?>">Lihat Stok</a>
                            <a class="btn btn-sm" href="<?= site_url('warehouse/stock-cards?item_id=' . $row['id']); ?>">Stock Card</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="8" class="empty">Tidak ada barang low stock.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
