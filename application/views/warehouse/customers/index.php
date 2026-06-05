<div class="card">
    <div class="card-header"><h2>Daftar Customer / User Barang</h2><a href="<?= site_url('warehouse/customers/create'); ?>" class="btn btn-primary">Tambah Customer</a></div>
    <form method="get" class="filter-form">
        <label>Keyword<input type="text" name="q" value="<?= html_escape($filters['q'] ?? ''); ?>" placeholder="Kode / nama / PIC"></label>
        <label>Status<select name="status"><option value="">Semua</option><option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option><option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option></select></label>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Filter</button><a class="btn" href="<?= site_url('warehouse/customers'); ?>">Reset</a></div>
    </form>
    <div class="table-responsive mt-16"><table class="table compact"><thead><tr><th>Kode</th><th>Nama</th><th>PIC</th><th>Kontak</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    <?php if (!$rows): ?><tr><td colspan="6" class="empty">Belum ada data customer.</td></tr><?php endif; ?>
    <?php foreach ($rows as $row): ?><tr><td><strong><?= html_escape($row['customer_code']); ?></strong></td><td><?= html_escape($row['customer_name']); ?></td><td><?= html_escape($row['contact_person']); ?></td><td><?= html_escape($row['phone']); ?><br><?= html_escape($row['email']); ?></td><td><span class="badge"><?= html_escape($row['status']); ?></span></td><td><div class="button-group"><a class="btn btn-sm" href="<?= site_url('warehouse/customers/edit/' . $row['id']); ?>">Edit</a><form method="post" action="<?= site_url('warehouse/customers/delete/' . $row['id']); ?>" onsubmit="return confirm('Hapus customer ini?');"><button class="btn btn-danger btn-sm">Hapus</button></form></div></td></tr><?php endforeach; ?>
    </tbody></table></div>
</div>
