<?php $action = $mode === 'edit' ? site_url('warehouse/locations/update/' . $row['id']) : site_url('warehouse/locations/store'); ?>
<div class="card"><div class="card-header"><h2><?= html_escape($title); ?></h2><a class="btn" href="<?= site_url('warehouse/locations'); ?>">Kembali</a></div>
<form method="post" action="<?= $action; ?>">
<div class="form-grid">
<label>Kode Lokasi <span class="required">*</span><input type="text" name="location_code" value="<?= html_escape(set_value('location_code', $row['location_code'] ?? '')); ?>" required></label>
<label>Nama Lokasi <span class="required">*</span><input type="text" name="location_name" value="<?= html_escape(set_value('location_name', $row['location_name'] ?? '')); ?>" required></label>
<label>Status<select name="status"><option value="active" <?= set_value('status', $row['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option><option value="inactive" <?= set_value('status', $row['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option></select></label>
</div>
<div class="mt-16"><label>Deskripsi<textarea name="description" rows="3"><?= html_escape(set_value('description', $row['description'] ?? '')); ?></textarea></label></div>
<div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn" href="<?= site_url('warehouse/locations'); ?>">Batal</a></div>
</form></div>
