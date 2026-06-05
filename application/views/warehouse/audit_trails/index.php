<div class="card">
    <div class="card-header"><h2>Filter Audit Trail</h2></div>
    <form method="get" class="filter-form filter-form-wide">
        <label>Mulai <input type="date" name="date_from" value="<?= html_escape($filters['date_from']); ?>"></label>
        <label>Sampai <input type="date" name="date_to" value="<?= html_escape($filters['date_to']); ?>"></label>
        <label>Module <input type="text" name="module_name" value="<?= html_escape($filters['module_name']); ?>" placeholder="Master Item / Auth"></label>
        <label>Action <input type="text" name="action_name" value="<?= html_escape($filters['action_name']); ?>" placeholder="create / update / delete"></label>
        <label>Keyword <input type="text" name="q" value="<?= html_escape($filters['q']); ?>" placeholder="User / IP / reference"></label>
        <button class="btn btn-primary" type="submit">Filter</button>
        <a class="btn" href="<?= site_url('warehouse/audit-trails'); ?>">Reset</a>
    </form>
</div>

<div class="card mt-16">
    <div class="card-header">
        <h2>Riwayat Audit</h2>
        <span class="muted-text">Menampilkan maksimal 300 aktivitas terbaru sesuai filter.</span>
    </div>
    <div class="table-responsive">
        <table class="table compact">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Module</th>
                    <th>Action</th>
                    <th>Reference</th>
                    <th>IP</th>
                    <th>Old</th>
                    <th>New</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= html_escape($row['created_at']); ?></td>
                        <td><?= html_escape(($row['full_name'] ?: $row['username']) ?: 'System'); ?></td>
                        <td><?= html_escape($row['module_name']); ?></td>
                        <td><span class="badge"><?= html_escape($row['action_name']); ?></span></td>
                        <td><?= html_escape(($row['reference_table'] ?: '-') . ($row['reference_id'] ? ' #' . $row['reference_id'] : '')); ?></td>
                        <td><?= html_escape($row['ip_address']); ?></td>
                        <td><pre class="audit-json"><?= html_escape($row['old_data'] ?: '-'); ?></pre></td>
                        <td><pre class="audit-json"><?= html_escape($row['new_data'] ?: '-'); ?></pre></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="8" class="empty">Belum ada audit trail.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
