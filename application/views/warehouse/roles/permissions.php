<div class="card">
    <div class="card-header">
        <h2><?= html_escape($row['role_name']); ?></h2>
        <a class="btn" href="<?= site_url('warehouse/roles'); ?>">Kembali</a>
    </div>
    <form method="post" action="<?= site_url('warehouse/roles/update-permissions/' . $row['id']); ?>">
        <?php foreach ($modules as $module => $permissions): ?>
            <div class="permission-group">
                <h3><?= html_escape($module); ?></h3>
                <div class="permission-grid">
                    <?php foreach ($permissions as $permission): ?>
                        <label class="checkbox-row">
                            <input type="checkbox" name="permission_ids[]" value="<?= $permission['id']; ?>" <?= in_array((int)$permission['id'], $selected, true) ? 'checked' : ''; ?>>
                            <?= html_escape($permission['permission_code']); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan Permission</button></div>
    </form>
</div>
