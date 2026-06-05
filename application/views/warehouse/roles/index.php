<div class="card">
    <div class="card-header"><h2>Daftar Role</h2><a href="<?= site_url('warehouse/roles/create'); ?>" class="btn btn-primary">Tambah Role</a></div>
    <div class="table-responsive"><table class="table compact"><thead><tr><th>Kode</th><th>Nama Role</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    <?php if (!$rows): ?><tr><td colspan="5" class="empty">Belum ada role.</td></tr><?php endif; ?>
    <?php foreach ($rows as $row): ?><tr><td><strong><?= html_escape($row['role_code']); ?></strong></td><td><?= html_escape($row['role_name']); ?></td><td><?= html_escape($row['description']); ?></td><td><span class="badge"><?= $row['is_active'] ? 'active' : 'inactive'; ?></span></td><td><div class="button-group"><a class="btn btn-sm" href="<?= site_url('warehouse/roles/edit/' . $row['id']); ?>">Edit</a><a class="btn btn-primary btn-sm" href="<?= site_url('warehouse/roles/permissions/' . $row['id']); ?>">Permission</a></div></td></tr><?php endforeach; ?>
    </tbody></table></div>
</div>
