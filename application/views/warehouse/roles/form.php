<?php $action = $mode === 'edit' ? site_url('warehouse/roles/update/' . $row['id']) : site_url('warehouse/roles/store'); ?>
<div class="card"><div class="card-header"><h2><?= html_escape($title); ?></h2><a class="btn" href="<?= site_url('warehouse/roles'); ?>">Kembali</a></div>
<form method="post" action="<?= $action; ?>">
<div class="form-grid">
<label>Kode Role <span class="required">*</span><input type="text" name="role_code" value="<?= html_escape(set_value('role_code', $row['role_code'] ?? '')); ?>" required></label>
<label>Nama Role <span class="required">*</span><input type="text" name="role_name" value="<?= html_escape(set_value('role_name', $row['role_name'] ?? '')); ?>" required></label>
<label class="checkbox-row"><input type="checkbox" name="is_active" value="1" <?= (int)set_value('is_active', $row['is_active'] ?? 1) === 1 ? 'checked' : ''; ?>> Active</label>
</div>
<div class="mt-16"><label>Deskripsi<textarea name="description" rows="3"><?= html_escape(set_value('description', $row['description'] ?? '')); ?></textarea></label></div>
<div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn" href="<?= site_url('warehouse/roles'); ?>">Batal</a></div>
</form></div>
