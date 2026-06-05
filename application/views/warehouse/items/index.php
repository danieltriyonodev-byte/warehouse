<div class="card">
    <div class="card-header">
        <h2>Daftar Barang</h2>
        <a href="<?= site_url('warehouse/items/create'); ?>" class="btn btn-primary">Tambah Barang</a>
    </div>

    <form method="get" class="filter-form">
        <label>Keyword
            <input type="text" name="q" value="<?= html_escape($filters['q'] ?? ''); ?>" placeholder="Kode / nama barang">
        </label>
        <label>Kategori
            <select name="category_id">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id']; ?>" <?= (string)($filters['category_id'] ?? '') === (string)$category['id'] ? 'selected' : ''; ?>><?= html_escape($category['category_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Status
            <select name="status">
                <option value="">Semua</option>
                <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </label>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn" href="<?= site_url('warehouse/items'); ?>">Reset</a>
        </div>
    </form>

    <div class="table-responsive mt-16">
        <table class="table compact">
            <thead>
                <tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th>Lokasi Default</th><th>SN/MAC</th><th>Min Stock</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (!$items): ?>
                <tr><td colspan="9" class="empty">Belum ada data barang.</td></tr>
            <?php endif; ?>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><strong><?= html_escape($item['item_code']); ?></strong></td>
                    <td><?= html_escape($item['item_name']); ?></td>
                    <td><?= html_escape($item['category_name'] ?? '-'); ?></td>
                    <td><?= html_escape($item['unit_code'] ?? '-'); ?></td>
                    <td><?= html_escape($item['location_name'] ?? '-'); ?></td>
                    <td><?= $item['is_serialized'] ? 'SN' : '-'; ?> <?= $item['allow_mac_address'] ? '/ MAC' : ''; ?></td>
                    <td><?= number_format((float)$item['minimum_stock'], 2); ?></td>
                    <td><span class="badge"><?= html_escape($item['status']); ?></span></td>
                    <td>
                        <div class="button-group">
                            <a class="btn btn-sm" href="<?= site_url('warehouse/items/edit/' . $item['id']); ?>">Edit</a>
                            <form method="post" action="<?= site_url('warehouse/items/delete/' . $item['id']); ?>" onsubmit="return confirm('Hapus barang ini?');">
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
