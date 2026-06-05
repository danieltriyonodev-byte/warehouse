<?php $action = $mode === 'edit' ? site_url('warehouse/users/update/' . $row['id']) : site_url('warehouse/users/store'); ?>
<div class="card"><div class="card-header"><h2><?= html_escape($title); ?></h2><a class="btn" href="<?= site_url('warehouse/users'); ?>">Kembali</a></div>
<form method="post" action="<?= $action; ?>">
<div class="form-grid">
<label>Nama Lengkap <span class="required">*</span><input type="text" name="full_name" value="<?= html_escape(set_value('full_name', $row['full_name'] ?? '')); ?>" required></label>
<label>Username <span class="required">*</span><input type="text" name="username" value="<?= html_escape(set_value('username', $row['username'] ?? '')); ?>" required></label>
<label>Email<input type="email" name="email" value="<?= html_escape(set_value('email', $row['email'] ?? '')); ?>"></label>
<label>No HP<input type="text" name="phone" value="<?= html_escape(set_value('phone', $row['phone'] ?? '')); ?>"></label>
<label>Role <span class="required">*</span><select name="role_id" required><option value="">Pilih role</option><?php foreach ($roles as $role): ?><option value="<?= $role['id']; ?>" <?= (string)set_value('role_id', $row['role_id'] ?? '') === (string)$role['id'] ? 'selected' : ''; ?>><?= html_escape($role['role_name']); ?></option><?php endforeach; ?></select></label>
<label>Pihak Perusahaan <span class="required">*</span><select name="company_side" required><option value="MANAGER" <?= set_value('company_side', $row['company_side'] ?? 'MANAGER') === 'MANAGER' ? 'selected' : ''; ?>>Pengelola Warehouse</option><option value="OWNER" <?= set_value('company_side', $row['company_side'] ?? '') === 'OWNER' ? 'selected' : ''; ?>>Pemilik Barang / Customer</option></select></label>
<label>Customer Pemilik Barang<select name="customer_id"><option value="">Tidak terkait customer</option><?php foreach ($customers as $customer): ?><option value="<?= $customer['id']; ?>" <?= (string)set_value('customer_id', $row['customer_id'] ?? '') === (string)$customer['id'] ? 'selected' : ''; ?>><?= html_escape($customer['customer_code'] . ' - ' . $customer['customer_name']); ?></option><?php endforeach; ?></select><span class="form-hint">Wajib diisi untuk user pihak pemilik barang.</span></label>
<label>Jabatan / Fungsi<input type="text" name="position_title" value="<?= html_escape(set_value('position_title', $row['position_title'] ?? '')); ?>" placeholder="Supervisor, Superintendent, Operator, Teknisi"></label>
<label>Status<select name="status"><option value="active" <?= set_value('status', $row['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option><option value="inactive" <?= set_value('status', $row['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option><option value="locked" <?= set_value('status', $row['status'] ?? '') === 'locked' ? 'selected' : ''; ?>>Locked</option></select></label>
<label>Password <?= $mode === 'create' ? '<span class="required">*</span>' : ''; ?><input type="password" name="password" <?= $mode === 'create' ? 'required' : ''; ?>><span class="form-hint"><?= $mode === 'edit' ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 6 karakter.'; ?></span></label>
</div>
<div class="form-actions"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn" href="<?= site_url('warehouse/users'); ?>">Batal</a></div>
</form></div>
