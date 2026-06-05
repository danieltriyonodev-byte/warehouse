<form method="post" action="<?= site_url('warehouse/transactions/store'); ?>" class="warehouse-transaction-form" enctype="multipart/form-data">
    <?php $trx_flow = isset($trx_flow) ? $trx_flow : warehouse_trx_flow($trx_type); ?>
    <input type="hidden" name="trx_type" value="<?= html_escape($trx_type); ?>">
    <input type="hidden" name="giver_signature_data" id="giver_signature_data">
    <input type="hidden" name="receiver_signature_data" id="receiver_signature_data">

    <div class="card">
        <div class="card-header">
            <div>
                <h2><?= html_escape(isset($trx_type_label) ? $trx_type_label : $trx_type); ?></h2>
                <p class="muted"><?= html_escape($trx_flow['summary']); ?></p>
            </div>
            <a class="btn" href="<?= site_url('warehouse/transactions'); ?>">Kembali</a>
        </div>

        <div class="form-grid">
            <label><?= html_escape($trx_flow['customer_label']); ?> <span class="required">*</span>
                <select name="customer_id" required>
                    <option value="">Pilih Customer</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= $customer['id']; ?>"><?= html_escape($customer['customer_code'] . ' - ' . $customer['customer_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Tanggal Transaksi <span class="required">*</span>
                <input type="datetime-local" name="trx_date" value="<?= date('Y-m-d\TH:i'); ?>" required>
            </label>

            <label>No Referensi
                <input type="text" name="reference_no" placeholder="Surat jalan / nota manual / referensi lain">
            </label>

            <label><?= html_escape($trx_flow['giver_label']); ?> <span class="required">*</span>
                <input type="text" name="giver_name" required>
            </label>

            <label><?= html_escape($trx_flow['receiver_label']); ?> <span class="required">*</span>
                <input type="text" name="receiver_name" required>
            </label>

            <label>Catatan
                <textarea name="notes" rows="2" placeholder="Catatan transaksi"></textarea>
            </label>
        </div>
    </div>

    <div class="card mt-16">
        <div class="card-header">
            <h2>Detail Barang</h2>
            <button type="button" class="btn btn-primary" id="add-item-row">+ Tambah Baris</button>
        </div>

        <div class="table-responsive">
            <table class="table item-table" id="transaction-items-table">
                <thead>
                    <tr>
                        <th style="min-width:220px">Barang</th>
                        <th style="min-width:150px">Lokasi</th>
                        <th style="min-width:120px">Kondisi</th>
                        <th style="min-width:100px">Qty</th>
                        <th style="min-width:130px">SN</th>
                        <th style="min-width:130px">MAC Address</th>
                        <th style="min-width:160px">Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="item-row">
                        <td>
                            <select name="item_id[]" required>
                                <option value="">Pilih Barang</option>
                                <?php foreach ($items as $item): ?>
                                    <option value="<?= $item['id']; ?>">
                                        <?= html_escape($item['item_code'] . ' - ' . $item['item_name'] . (isset($item['unit_code']) ? ' (' . $item['unit_code'] . ')' : '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="location_id[]" required>
                                <option value="">Lokasi</option>
                                <?php foreach ($locations as $location): ?>
                                    <option value="<?= $location['id']; ?>"><?= html_escape($location['location_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="condition_status[]">
                                <?php foreach (['new'=>'New', 'used'=>'Used', 'damaged'=>'Damaged', 'scrap'=>'Scrap', 'return'=>'Return'] as $key=>$label): ?>
                                    <option value="<?= $key; ?>" <?= (isset($default_condition) && $default_condition === $key) ? 'selected' : ''; ?>><?= $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><input type="number" name="qty[]" min="0.01" step="0.01" required></td>
                        <td><input type="text" name="serial_no[]" placeholder="Opsional"></td>
                        <td><input type="text" name="mac_address[]" placeholder="Opsional"></td>
                        <td><input type="text" name="remarks[]" placeholder="Keterangan"></td>
                        <td><button type="button" class="btn btn-danger btn-sm remove-item-row">Hapus</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-2 mt-16">
        <div class="card">
            <div class="card-header">
                <h2><?= html_escape($trx_flow['giver_signature_label']); ?></h2>
                <button type="button" class="btn btn-sm clear-signature" data-target="giver-signature-pad">Clear</button>
            </div>
            <canvas class="signature-pad" id="giver-signature-pad" width="520" height="180"></canvas>
        </div>

        <div class="card">
            <div class="card-header">
                <h2><?= html_escape($trx_flow['receiver_signature_label']); ?></h2>
                <button type="button" class="btn btn-sm clear-signature" data-target="receiver-signature-pad">Clear</button>
            </div>
            <canvas class="signature-pad" id="receiver-signature-pad" width="520" height="180"></canvas>
        </div>
    </div>

    <div class="card mt-16">
        <div class="card-header"><h2>Lampiran Bukti</h2></div>
        <p class="muted">Opsional. Format: JPG, PNG, PDF, DOCX, XLSX. Maksimal 5MB per file.</p>
        <input type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-large">Simpan dan Posting Transaksi</button>
        <a href="<?= site_url('warehouse/transactions'); ?>" class="btn btn-large">Batal</a>
    </div>
</form>
