<?php $action = $mode === 'edit' ? site_url('warehouse/customers/update/' . $row['id']) : site_url('warehouse/customers/store'); ?>
<div class="card"><div class="card-header"><h2><?= html_escape($title); ?></h2><a class="btn" href="<?= site_url('warehouse/customers'); ?>">Kembali</a></div>
<form method="post" action="<?= $action; ?>">
<div class="form-grid">
<label>Kode Customer <span class="required">*</span><input type="text" name="customer_code" value="<?= html_escape(set_value('customer_code', $row['customer_code'] ?? '')); ?>" required></label>
<label>Nama Customer <span class="required">*</span><input type="text" name="customer_name" value="<?= html_escape(set_value('customer_name', $row['customer_name'] ?? '')); ?>" required></label>
<label>PIC / Contact Person<input type="text" name="contact_person" value="<?= html_escape(set_value('contact_person', $row['contact_person'] ?? '')); ?>"></label>
<label>No HP<input type="text" name="phone" value="<?= html_escape(set_value('phone', $row['phone'] ?? '')); ?>"></label>
<label>Email<input type="email" name="email" value="<?= html_escape(set_value('email', $row['email'] ?? '')); ?>"></label>
<label>Status<select name="status"><option value="active" <?= set_value('status', $row['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option><option value="inactive" <?= set_value('status', $row['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option></select></label>
</div>
<div class="mt-16"><label>Alamat<textarea name="address" rows="3"><?= html_escape(set_value('address', $row['address'] ?? '')); ?></textarea></label></div>
<div class="mt-16"><label>Catatan<textarea name="notes" rows="3"><?= html_escape(set_value('notes', $row['notes'] ?? '')); ?></textarea></label></div>
<div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn" href="<?= site_url('warehouse/customers'); ?>">Batal</a></div>
</form></div>
