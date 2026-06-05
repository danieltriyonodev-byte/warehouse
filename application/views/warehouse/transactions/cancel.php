<div class="card">
    <div class="card-header">
        <div>
            <h2>Cancel Transaksi <?= html_escape($transaction['trx_no']); ?></h2>
            <p class="muted">Cancel akan membuat reverse ledger dan mengembalikan stok sesuai efek transaksi awal.</p>
        </div>
        <a class="btn" href="<?= site_url('warehouse/transactions/detail/' . $transaction['id']); ?>">Kembali</a>
    </div>

    <div class="alert alert-warning">
        Transaksi POSTED tidak dihapus permanen. Sistem akan mengubah status menjadi CANCELLED dan mencatat reverse movement untuk audit.
    </div>

    <form method="post" action="<?= site_url('warehouse/transactions/cancel/' . $transaction['id'] . '/store'); ?>">
        <label>Alasan Cancel <span class="required">*</span>
            <textarea name="cancel_reason" rows="4" required placeholder="Contoh: salah input qty / salah customer / transaksi duplikat"></textarea>
        </label>
        <div class="form-actions">
            <button class="btn btn-danger btn-large" type="submit" onclick="return confirm('Yakin membatalkan transaksi ini?')">Ya, Cancel Transaksi</button>
            <a class="btn btn-large" href="<?= site_url('warehouse/transactions/detail/' . $transaction['id']); ?>">Batal</a>
        </div>
    </form>
</div>
