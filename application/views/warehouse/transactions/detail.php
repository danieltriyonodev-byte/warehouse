<div class="card">
    <?php $trx_flow = warehouse_trx_flow($transaction['trx_type']); ?>
    <div class="card-header">
        <div>
            <h2><?= html_escape($transaction['trx_no']); ?></h2>
            <p class="muted">Status: <strong><?= html_escape($transaction['status']); ?></strong> | Tipe: <?= html_escape($transaction['trx_type']); ?> | <?= html_escape($trx_flow['summary']); ?></p>
        </div>
        <div>
            <a class="btn" href="<?= site_url('warehouse/transactions'); ?>">Kembali</a>
            <a class="btn btn-primary" target="_blank" href="<?= site_url('warehouse/transactions/print/' . $transaction['id']); ?>">Print Nota</a>
            <a class="btn" href="<?= site_url('warehouse/transactions/export-csv/' . $transaction['id']); ?>">Export CSV</a>
            <?php if ($transaction['status'] === 'POSTED'): ?>
                <a class="btn btn-danger" href="<?= site_url('warehouse/transactions/cancel/' . $transaction['id']); ?>">Cancel</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-grid">
        <div><strong>Tanggal</strong><br><?= html_escape($transaction['trx_date']); ?></div>
        <div><strong><?= html_escape($trx_flow['customer_label']); ?></strong><br><?= html_escape($transaction['customer_code'] . ' - ' . $transaction['customer_name']); ?></div>
        <div><strong><?= html_escape($trx_flow['giver_short']); ?></strong><br><?= html_escape($transaction['giver_name']); ?></div>
        <div><strong><?= html_escape($trx_flow['receiver_short']); ?></strong><br><?= html_escape($transaction['receiver_name']); ?></div>
        <div><strong>No Referensi</strong><br><?= html_escape($transaction['reference_no']); ?></div>
        <div><strong>Catatan</strong><br><?= nl2br(html_escape($transaction['notes'])); ?></div>
    </div>
</div>

<div class="card mt-16">
    <div class="card-header"><h2>Detail Item</h2></div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Barang</th><th>Lokasi</th><th>Kondisi</th><th>IN</th><th>OUT</th><th>Before</th><th>After</th><th>SN/MAC</th><th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transaction['items'] as $row): ?>
                    <tr>
                        <td><?= html_escape($row['item_code_snapshot'] . ' - ' . $row['item_name_snapshot']); ?></td>
                        <td><?= html_escape($row['location_name']); ?></td>
                        <td><?= html_escape($row['condition_status']); ?></td>
                        <td><?= number_format($row['qty_in'], 2); ?></td>
                        <td><?= number_format($row['qty_out'], 2); ?></td>
                        <td><?= number_format($row['stock_before'], 2); ?></td>
                        <td><?= number_format($row['stock_after'], 2); ?></td>
                        <td><?= html_escape(trim(($row['serial_no'] ?: '-') . ' / ' . ($row['mac_address'] ?: '-'))); ?></td>
                        <td><?= html_escape($row['remarks']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (in_array($transaction['trx_type'], ['ADJUSTMENT', 'OPNAME'], true)): ?>
<?php
$permissions = $this->session->userdata('permissions');
$permissions = is_array($permissions) ? $permissions : [];
$role_code = $this->session->userdata('role_code');
$company_side = $this->session->userdata('company_side') ?: 'MANAGER';
$session_customer_id = (int) $this->session->userdata('customer_id');
$has_permission = static function ($permission) use ($permissions, $role_code) {
    return $role_code === 'SUPERADMIN' || in_array($permission, $permissions, true);
};
$approval_base = $transaction['trx_type'] === 'OPNAME' ? 'warehouse/stock-opname' : 'warehouse/stock-adjustments';
$internal_permission = $transaction['trx_type'] === 'OPNAME' ? 'stock.opname.approve_internal' : 'stock.adjustment.approve_internal';
$owner_permission = $transaction['trx_type'] === 'OPNAME' ? 'stock.opname.approve_owner' : 'stock.adjustment.approve_owner';
$can_internal = $company_side === 'MANAGER' && $has_permission($internal_permission) && (int)$transaction['created_by'] !== (int)warehouse_user_id();
$can_owner = $company_side === 'OWNER' && $session_customer_id === (int)$transaction['customer_id'] && $has_permission($owner_permission) && (int)$transaction['created_by'] !== (int)warehouse_user_id();
?>
<div class="card mt-16">
    <div class="card-header">
        <div>
            <h2>Approval Elektronik</h2>
            <p class="muted">Approval dicatat dengan akun, role, waktu, IP/device, catatan, dan hash audit. Stok hanya berubah setelah approval pemilik barang.</p>
        </div>
        <span class="badge"><?= html_escape($transaction['status']); ?></span>
    </div>

    <div class="grid grid-2">
        <div class="approval-stage <?= in_array($transaction['status'], ['INTERNAL_APPROVED', 'POSTED'], true) ? 'is-complete' : ''; ?>">
            <h3>1. Approval Pengelola</h3>
            <p class="muted">Warehouse Supervisor memvalidasi alasan, qty, lokasi, dan bukti koreksi.</p>
            <?php if ($transaction['status'] === 'SUBMITTED' && $can_internal): ?>
                <form method="post" action="<?= site_url($approval_base . '/approve/' . $transaction['id'] . '/INTERNAL'); ?>" class="approval-form">
                    <textarea name="approval_note" rows="2" placeholder="Catatan approval internal"></textarea>
                    <button class="btn btn-primary btn-sm" data-swal-confirm="Approve internal dokumen ini?">Approve Internal</button>
                </form>
                <form method="post" action="<?= site_url($approval_base . '/reject/' . $transaction['id'] . '/INTERNAL'); ?>" class="approval-form">
                    <textarea name="approval_note" rows="2" placeholder="Alasan reject" required></textarea>
                    <button class="btn btn-danger btn-sm" data-swal-confirm="Reject dokumen ini?">Reject</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="approval-stage <?= $transaction['status'] === 'POSTED' ? 'is-complete' : ''; ?>">
            <h3>2. Approval Pemilik Barang</h3>
            <p class="muted">Customer Supervisor/Superintendent menyetujui koreksi sebelum stok final berubah.</p>
            <?php if ($transaction['status'] === 'INTERNAL_APPROVED' && $can_owner): ?>
                <form method="post" action="<?= site_url($approval_base . '/approve/' . $transaction['id'] . '/OWNER'); ?>" class="approval-form">
                    <textarea name="approval_note" rows="2" placeholder="Catatan approval pemilik barang"></textarea>
                    <button class="btn btn-primary btn-sm" data-swal-confirm="Approve pemilik barang dan posting stok?">Approve & Posting</button>
                </form>
                <form method="post" action="<?= site_url($approval_base . '/reject/' . $transaction['id'] . '/OWNER'); ?>" class="approval-form">
                    <textarea name="approval_note" rows="2" placeholder="Alasan reject" required></textarea>
                    <button class="btn btn-danger btn-sm" data-swal-confirm="Reject dokumen ini?">Reject</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-responsive mt-16">
        <table class="table compact">
            <thead><tr><th>Stage</th><th>Aksi</th><th>Approver</th><th>Role</th><th>Catatan</th><th>Waktu</th><th>Audit Hash</th></tr></thead>
            <tbody>
            <?php if (empty($approval_history)): ?><tr><td colspan="7" class="empty">Belum ada approval.</td></tr><?php endif; ?>
            <?php foreach ($approval_history as $approval): ?>
                <tr>
                    <td><?= html_escape($approval['approval_stage']); ?></td>
                    <td><span class="badge"><?= html_escape($approval['action']); ?></span></td>
                    <td><?= html_escape($approval['full_name'] ?: $approval['username']); ?></td>
                    <td><?= html_escape($approval['role_name']); ?></td>
                    <td><?= html_escape($approval['approval_note']); ?></td>
                    <td><?= html_escape($approval['created_at']); ?></td>
                    <td><code><?= html_escape(substr($approval['approval_hash'], 0, 12)); ?></code></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="grid grid-2 mt-16">
    <div class="card">
        <h3><?= html_escape($trx_flow['giver_signature_label']); ?></h3>
        <?php if (!empty($transaction['giver_signature_path'])): ?>
            <img class="signature-preview" src="<?= base_url($transaction['giver_signature_path']); ?>" alt="Tanda tangan penyerah">
        <?php else: ?>
            <p class="muted">Tidak ada tanda tangan.</p>
        <?php endif; ?>
        <p><?= html_escape($transaction['giver_name']); ?></p>
    </div>
    <div class="card">
        <h3><?= html_escape($trx_flow['receiver_signature_label']); ?></h3>
        <?php if (!empty($transaction['receiver_signature_path'])): ?>
            <img class="signature-preview" src="<?= base_url($transaction['receiver_signature_path']); ?>" alt="Tanda tangan penerima">
        <?php else: ?>
            <p class="muted">Tidak ada tanda tangan.</p>
        <?php endif; ?>
        <p><?= html_escape($transaction['receiver_name']); ?></p>
    </div>
</div>

<div class="card mt-16">
    <div class="card-header"><h2>Lampiran Bukti</h2></div>
    <?php if (empty($attachments)): ?>
        <p class="muted">Belum ada lampiran.</p>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>Nama File</th><th>Tipe</th><th>Ukuran</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($attachments as $file): ?>
                    <tr>
                        <td><?= html_escape($file['file_name']); ?></td>
                        <td><?= html_escape($file['file_type']); ?></td>
                        <td><?= number_format((float)$file['file_size'] / 1024, 1); ?> KB</td>
                        <td><a class="btn btn-sm" href="<?= site_url('warehouse/transactions/attachment/' . $file['id']); ?>">Download</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php if ($transaction['status'] === 'CANCELLED'): ?>
<div class="card mt-16">
    <div class="alert alert-danger">
        <strong>Transaksi dibatalkan.</strong><br>
        Alasan: <?= nl2br(html_escape($transaction['cancel_reason'])); ?><br>
        Tanggal cancel: <?= html_escape($transaction['cancelled_at']); ?>
    </div>
</div>
<?php endif; ?>
