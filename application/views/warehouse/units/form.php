<?php $action = $mode === 'edit' ? site_url('warehouse/units/update/' . $row['id']) : site_url('warehouse/units/store'); ?>
<div class="card"><div class="card-header"><h2><?= html_escape($title); ?></h2><a class="btn" href="<?= site_url('warehouse/units'); ?>">Kembali</a></div>
<form method="post" action="<?= $action; ?>">
<div class="form-grid">
<label>Kode Satuan <span class="required">*</span><input type="text" name="unit_code" value="<?= html_escape(set_value('unit_code', $row['unit_code'] ?? '')); ?>" required></label>
<label>Nama Satuan <span class="required">*</span><input type="text" name="unit_name" value="<?= html_escape(set_value('unit_name', $row['unit_name'] ?? '')); ?>" required></label>
<label>Status<select name="status"><option value="active" <?= set_value('status', $row['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option><option value="inactive" <?= set_value('status', $row['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option></select></label>
</div>

<div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn" href="<?= site_url('warehouse/units'); ?>">Batal</a></div>
</form></div>
