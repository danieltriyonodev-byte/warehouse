<div class="card">
    <div class="card-header"><h2>System Health</h2></div>
    <table class="table"><thead><tr><th>Check</th><th>Target</th><th>Status</th><th>Message</th></tr></thead><tbody>
        <?php foreach($checks as $row): ?>
        <tr>
            <td><?= html_escape($row['name']); ?></td>
            <td><?= html_escape($row['target']); ?></td>
            <td><span class="badge <?= $row['status']==='OK'?'badge-success':($row['status']==='WARNING'?'badge-warning':'badge-danger'); ?>"><?= html_escape($row['status']); ?></span></td>
            <td><?= html_escape($row['message']); ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody></table>
</div>
