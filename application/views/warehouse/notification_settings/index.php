<div class="card">
    <div class="card-header">
        <h2>Setting Email Low Stock</h2>
        <form method="post" action="<?= site_url('warehouse/notification-settings/test'); ?>">
            <button class="btn" type="submit">Test Kirim Low Stock</button>
        </form>
    </div>

    <form method="post" action="<?= site_url('warehouse/notification-settings/update'); ?>">
        <div class="form-grid">
            <label class="checkbox-row">
                <input type="checkbox" name="is_enabled" value="1" <?= (int)($settings['is_enabled'] ?? 0) === 1 ? 'checked' : ''; ?>>
                Aktifkan email notifikasi
            </label>
            <label>Protocol Email <span class="required">*</span>
                <select name="mail_protocol" required>
                    <option value="smtp" <?= set_value('mail_protocol', $settings['mail_protocol'] ?? 'smtp') === 'smtp' ? 'selected' : ''; ?>>SMTP</option>
                    <option value="mail" <?= set_value('mail_protocol', $settings['mail_protocol'] ?? 'smtp') === 'mail' ? 'selected' : ''; ?>>PHP mail()</option>
                </select>
            </label>
            <label>Email Pengirim <span class="required">*</span>
                <input type="email" name="sender_email" value="<?= html_escape(set_value('sender_email', $settings['sender_email'] ?? '')); ?>" placeholder="warehouse@company.com" required>
            </label>
            <label>Nama Pengirim
                <input type="text" name="sender_name" value="<?= html_escape(set_value('sender_name', $settings['sender_name'] ?? 'Warehouse Notification')); ?>" placeholder="Warehouse Notification">
            </label>
        </div>

        <div class="card mt-16">
            <div class="card-header">
                <h3>SMTP Server</h3>
                <span class="muted-text">Gunakan SMTP agar email bisa dikirim dari server lokal/production tanpa bergantung PHP mail().</span>
            </div>
            <div class="form-grid">
                <label>SMTP Host
                    <input type="text" name="smtp_host" value="<?= html_escape(set_value('smtp_host', $settings['smtp_host'] ?? '')); ?>" placeholder="smtp.office365.com / smtp.gmail.com">
                </label>
                <label>SMTP Port
                    <input type="number" name="smtp_port" value="<?= html_escape(set_value('smtp_port', $settings['smtp_port'] ?? '587')); ?>" placeholder="587">
                </label>
                <label>Security
                    <select name="smtp_crypto">
                        <option value="tls" <?= set_value('smtp_crypto', $settings['smtp_crypto'] ?? 'tls') === 'tls' ? 'selected' : ''; ?>>TLS</option>
                        <option value="ssl" <?= set_value('smtp_crypto', $settings['smtp_crypto'] ?? '') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                        <option value="" <?= set_value('smtp_crypto', $settings['smtp_crypto'] ?? '') === '' ? 'selected' : ''; ?>>None</option>
                    </select>
                </label>
                <label>SMTP Username
                    <input type="text" name="smtp_user" value="<?= html_escape(set_value('smtp_user', $settings['smtp_user'] ?? '')); ?>" placeholder="Biasanya sama dengan email pengirim">
                </label>
                <label>SMTP Password
                    <input type="password" name="smtp_pass" value="" placeholder="<?= !empty($settings['smtp_pass']) ? 'Password tersimpan, isi hanya jika ingin ganti' : 'Password / app password'; ?>" autocomplete="new-password">
                </label>
            </div>
        </div>

        <div class="mt-16">
            <label>Email Penerima <span class="required">*</span>
                <textarea name="recipient_emails" rows="5" placeholder="manager@company.com&#10;procurement@company.com" required><?= html_escape(set_value('recipient_emails', $settings['recipient_emails'] ?? '')); ?></textarea>
            </label>
            <div class="form-hint">Bisa lebih dari satu penerima. Pisahkan dengan baris baru, koma, spasi, atau titik koma.</div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan Setting</button>
        </div>
    </form>
</div>

<div class="card mt-16">
    <div class="card-header">
        <h2>Log Notifikasi Terbaru</h2>
        <span class="muted-text">Email dikirim sekali saat item masuk status low stock, lalu aktif lagi setelah stok normal.</span>
    </div>
    <div class="table-responsive">
        <table class="table compact">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Barang</th>
                    <th>Total</th>
                    <th>Minimum</th>
                    <th>Gap</th>
                    <th>Status</th>
                    <th>Resolved</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr class="<?= $log['status'] === 'FAILED' ? 'row-danger-soft' : ''; ?>">
                        <td><?= html_escape($log['notified_at']); ?></td>
                        <td><strong><?= html_escape($log['item_code']); ?></strong><br><?= html_escape($log['item_name']); ?></td>
                        <td><?= number_format((float)$log['total_qty'], 2); ?></td>
                        <td><?= number_format((float)$log['minimum_stock'], 2); ?></td>
                        <td><?= number_format((float)$log['stock_gap'], 2); ?></td>
                        <td><span class="badge <?= $log['status'] === 'SENT' ? 'badge-success' : 'badge-danger'; ?>"><?= html_escape($log['status']); ?></span></td>
                        <td><?= html_escape($log['resolved_at'] ?: '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($logs)): ?>
                    <tr><td colspan="7" class="empty">Belum ada log notifikasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
