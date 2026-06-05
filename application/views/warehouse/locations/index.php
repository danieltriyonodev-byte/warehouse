<div class="card">
    <div class="card-header"><h2>Daftar Lokasi / Rak</h2><a href="<?= site_url('warehouse/locations/create'); ?>" class="btn btn-primary">Tambah</a></div>
    <form method="get" class="filter-form">
        <label>Keyword<input type="text" name="q" value="<?= html_escape($filters['q'] ?? ''); ?>"></label>
        <label>Status<select name="status"><option value="">Semua</option><option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option><option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option></select></label>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Filter</button><a class="btn" href="<?= site_url('warehouse/locations'); ?>">Reset</a></div>
    </form>
    <div class="table-responsive mt-16"><table class="table compact"><thead><tr><th>Kode Lokasi</th><th>Nama Lokasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    <?php if (!$rows): ?><tr><td colspan="4" class="empty">Belum ada data.</td></tr><?php endif; ?>
    <?php foreach ($rows as $row): ?><?php $status = $row['status'] ?? 'active'; ?><tr><td><strong><?= html_escape($row['location_code']); ?></strong></td><td><?= html_escape($row['location_name']); ?></td><td><span class="badge badge-<?= html_escape($status); ?>"><?= html_escape($status); ?></span></td><td><div class="button-group"><a class="btn btn-sm" href="<?= site_url('warehouse/locations/edit/' . $row['id']); ?>">Edit</a><form method="post" action="<?= site_url('warehouse/locations/delete/' . $row['id']); ?>" onsubmit="return confirm('Hapus data ini?');"><button class="btn btn-danger btn-sm">Hapus</button></form></div></td></tr><?php endforeach; ?>
    </tbody></table></div>
</div>
