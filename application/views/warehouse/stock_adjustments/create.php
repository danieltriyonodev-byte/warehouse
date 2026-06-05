<?php $form_action='warehouse/stock-adjustments/store'; $back_url='warehouse/stock-adjustments'; $qty_label='Qty Adjustment (+ tambah / - kurang)'; $qty_field='qty_change'; ?>

<form method="post" action="<?= site_url($form_action); ?>" class="warehouse-transaction-form">
    <div class="card">
        <div class="card-header"><h2><?= html_escape($title); ?></h2><a class="btn" href="<?= site_url($back_url); ?>">Kembali</a></div>
        <div class="form-grid">
            <label>Customer <span class="required">*</span><select name="customer_id" required><option value="">Pilih</option><?php foreach($customers as $c): ?><option value="<?= $c['id']; ?>"><?= html_escape($c['customer_code'].' - '.$c['customer_name']); ?></option><?php endforeach; ?></select></label>
            <label>Tanggal <span class="required">*</span><input type="datetime-local" name="trx_date" value="<?= date('Y-m-d\TH:i'); ?>" required></label>
            <label>No Referensi<input type="text" name="reference_no"></label>
            <label>Catatan<textarea name="notes" rows="2"></textarea></label>
        </div>
    </div>
    <div class="card mt-16">
        <div class="card-header"><h2>Detail Item</h2><button type="button" class="btn btn-primary" id="add-item-row">+ Tambah Baris</button></div>
        <div class="table-responsive"><table class="table" id="transaction-items-table"><thead><tr><th>Barang</th><th>Lokasi</th><th>Kondisi</th><th><?= html_escape($qty_label); ?></th><th>Keterangan</th><th>Aksi</th></tr></thead><tbody>
            <tr class="item-row">
                <td><select name="item_id[]" required><option value="">Pilih Barang</option><?php foreach($items as $i): ?><option value="<?= $i['id']; ?>"><?= html_escape($i['item_code'].' - '.$i['item_name']); ?></option><?php endforeach; ?></select></td>
                <td><select name="location_id[]" required><option value="">Pilih Lokasi</option><?php foreach($locations as $l): ?><option value="<?= $l['id']; ?>"><?= html_escape($l['location_name']); ?></option><?php endforeach; ?></select></td>
                <td><select name="condition_status[]"><?php foreach(['new'=>'New','used'=>'Used','damaged'=>'Damaged','scrap'=>'Scrap','return'=>'Return'] as $k=>$v): ?><option value="<?= $k; ?>"><?= $v; ?></option><?php endforeach; ?></select></td>
                <td><input type="number" name="<?= $qty_field; ?>[]" step="0.01" <?= $qty_field==='physical_qty'?'min="0"':''; ?> required></td>
                <td><input type="text" name="remarks[]"></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-item-row">Hapus</button></td>
            </tr>
        </tbody></table></div>
    </div>
    <div class="form-actions"><button class="btn btn-primary btn-large">Submit untuk Approval</button></div>
</form>
