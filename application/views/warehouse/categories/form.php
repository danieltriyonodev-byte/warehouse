<?php $action = $mode === 'edit' ? site_url('warehouse/categories/update/' . $row['id']) : site_url('warehouse/categories/store'); ?>
<div class="card"><div class="card-header"><h2><?= html_escape($title); ?></h2><a class="btn" href="<?= site_url('warehouse/categories'); ?>">Kembali</a></div>
<form method="post" action="<?= $action; ?>">
<div class="form-grid">
<label>Kode Kategori <span class="required">*</span><input type="text" name="category_code" value="<?= html_escape(set_value('category_code', $row['category_code'] ?? '')); ?>" required></label>
<label>Nama Kategori <span class="required">*</span><input type="text" name="category_name" value="<?= html_escape(set_value('category_name', $row['category_name'] ?? '')); ?>" required></label>
<label>Status<select name="status"><option value="active" <?= set_value('status', $row['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option><option value="inactive" <?= set_value('status', $row['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option></select></label>
</div>
<div class="mt-16"><label>Deskripsi<textarea name="description" rows="3"><?= html_escape(set_value('description', $row['description'] ?? '')); ?></textarea></label></div>
<div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn" href="<?= site_url('warehouse/categories'); ?>">Batal</a></div>
</form></div>
