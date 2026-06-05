<?php
$action = $mode === 'edit' ? site_url('warehouse/items/update/' . $row['id']) : site_url('warehouse/items/store');
?>
<div class="card">
    <div class="card-header">
        <h2><?= html_escape($title); ?></h2>
        <a class="btn" href="<?= site_url('warehouse/items'); ?>">Kembali</a>
    </div>

    <form method="post" action="<?= $action; ?>">
        <div class="form-grid">
            <label>Kode Barang <span class="required">*</span>
                <input type="text" name="item_code" value="<?= html_escape(set_value('item_code', $row['item_code'] ?? '')); ?>" required>
            </label>
            <label>Nama Barang <span class="required">*</span>
                <input type="text" name="item_name" value="<?= html_escape(set_value('item_name', $row['item_name'] ?? '')); ?>" required>
            </label>
            <label>Kategori
                <select name="category_id">
                    <option value="">-</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id']; ?>" <?= (string)set_value('category_id', $row['category_id'] ?? '') === (string)$category['id'] ? 'selected' : ''; ?>><?= html_escape($category['category_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Satuan <span class="required">*</span>
                <select name="unit_id" required>
                    <option value="">Pilih satuan</option>
                    <?php foreach ($units as $unit): ?>
                        <option value="<?= $unit['id']; ?>" <?= (string)set_value('unit_id', $row['unit_id'] ?? '') === (string)$unit['id'] ? 'selected' : ''; ?>><?= html_escape($unit['unit_code'] . ' - ' . $unit['unit_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Lokasi Default
                <select name="default_location_id">
                    <option value="">-</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?= $location['id']; ?>" <?= (string)set_value('default_location_id', $row['default_location_id'] ?? '') === (string)$location['id'] ? 'selected' : ''; ?>><?= html_escape($location['location_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Minimum Stock
                <input type="number" step="0.01" name="minimum_stock" value="<?= html_escape(set_value('minimum_stock', $row['minimum_stock'] ?? '0')); ?>">
                <span class="form-hint">Email low stock dikirim saat total stok barang berada pada atau di bawah angka ini.</span>
            </label>
            <label>Status
                <select name="status">
                    <option value="active" <?= set_value('status', $row['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?= set_value('status', $row['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </label>
            <label class="checkbox-row">
                <input type="checkbox" name="is_serialized" value="1" <?= set_value('is_serialized', $row['is_serialized'] ?? 0) ? 'checked' : ''; ?>> Pakai Serial Number
            </label>
            <label class="checkbox-row">
                <input type="checkbox" name="allow_mac_address" value="1" <?= set_value('allow_mac_address', $row['allow_mac_address'] ?? 0) ? 'checked' : ''; ?>> Pakai MAC Address
            </label>
        </div>
        <div class="mt-16">
            <label>Deskripsi
                <textarea name="description" rows="4"><?= html_escape(set_value('description', $row['description'] ?? '')); ?></textarea>
            </label>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn" href="<?= site_url('warehouse/items'); ?>">Batal</a>
        </div>
    </form>
</div>
