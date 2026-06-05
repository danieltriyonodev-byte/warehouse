<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_stock_transaction extends CI_Model
{
    protected $trx_table = 'stock_transactions';
    protected $trx_item_table = 'stock_transaction_items';
    protected $balance_table = 'stock_balances';
    protected $ledger_table = 'stock_ledgers';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouse/M_document_counter', 'document_counter');
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function create_posted($header, $items)
    {
        $this->validate_header($header);
        $this->validate_items($items);
        $this->db->trans_begin();

        try {
            $trx_type = strtoupper($header['trx_type']);
            $trx_date = !empty($header['trx_date']) ? date('Y-m-d H:i:s', strtotime($header['trx_date'])) : warehouse_now();
            $trx_no = $this->document_counter->next_number($trx_type, $trx_date);

            $transaction_data = [
                'trx_no' => $trx_no,
                'trx_type' => $trx_type,
                'trx_date' => $trx_date,
                'customer_id' => (int) $header['customer_id'],
                'status' => 'POSTED',
                'giver_name' => warehouse_clean_text($header['giver_name']),
                'receiver_name' => warehouse_clean_text($header['receiver_name']),
                'giver_signature_path' => isset($header['giver_signature_path']) ? $header['giver_signature_path'] : null,
                'receiver_signature_path' => isset($header['receiver_signature_path']) ? $header['receiver_signature_path'] : null,
                'reference_no' => isset($header['reference_no']) ? warehouse_clean_text($header['reference_no']) : null,
                'notes' => isset($header['notes']) ? warehouse_clean_text($header['notes']) : null,
                'posted_at' => warehouse_now(),
                'posted_by' => warehouse_user_id(),
                'created_by' => warehouse_user_id(),
                'created_at' => warehouse_now(),
            ];

            $this->db->insert($this->trx_table, $transaction_data);
            $transaction_id = $this->db->insert_id();
            $affected_item_ids = [];

            foreach ($items as $item) {
                $this->post_transaction_item($transaction_id, $trx_no, $trx_type, $trx_date, (int) $header['customer_id'], $item);
                if (!empty($item['item_id'])) {
                    $affected_item_ids[] = (int) $item['item_id'];
                }
            }

            $this->audit_log->write('Warehouse Transaction', 'create_posted', $this->trx_table, $transaction_id, null, ['header' => $transaction_data, 'items' => $items]);

            if ($this->db->trans_status() === false) {
                throw new Exception('Database transaction failed.');
            }

            $this->db->trans_commit();
            return ['success' => true, 'transaction_id' => $transaction_id, 'trx_no' => $trx_no, 'affected_item_ids' => array_values(array_unique($affected_item_ids))];
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function cancel_posted($transaction_id, $reason)
    {
        $reason = warehouse_clean_text($reason);
        if ($reason === '') {
            return ['success' => false, 'message' => 'Alasan cancel wajib diisi.'];
        }

        $this->db->trans_begin();
        try {
            $transaction = $this->db->query(
                "SELECT * FROM {$this->trx_table} WHERE id = ? FOR UPDATE",
                [(int) $transaction_id]
            )->row_array();

            if (!$transaction) {
                throw new Exception('Transaksi tidak ditemukan.');
            }
            if ($transaction['status'] !== 'POSTED') {
                throw new Exception('Hanya transaksi POSTED yang dapat dibatalkan.');
            }

            $items = $this->db
                ->where('transaction_id', (int) $transaction_id)
                ->order_by('id', 'ASC')
                ->get($this->trx_item_table)
                ->result_array();
            $affected_item_ids = [];

            foreach ($items as $item) {
                $this->reverse_item_movement($transaction, $item, $reason);
                $affected_item_ids[] = (int) $item['item_id'];
            }

            $this->db->where('id', (int) $transaction_id)->update($this->trx_table, [
                'status' => 'CANCELLED',
                'cancelled_at' => warehouse_now(),
                'cancelled_by' => warehouse_user_id(),
                'cancel_reason' => $reason,
                'updated_by' => warehouse_user_id(),
                'updated_at' => warehouse_now(),
            ]);

            $this->audit_log->write('Warehouse Transaction', 'cancel_posted', $this->trx_table, (int) $transaction_id, $transaction, ['reason' => $reason]);

            if ($this->db->trans_status() === false) {
                throw new Exception('Database transaction failed.');
            }
            $this->db->trans_commit();
            return ['success' => true, 'message' => 'Transaksi berhasil dibatalkan.', 'affected_item_ids' => array_values(array_unique($affected_item_ids))];
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function reverse_item_movement($transaction, $item, $reason)
    {
        $balance = $this->lock_or_create_balance(
            (int) $transaction['customer_id'],
            (int) $item['item_id'],
            (int) $item['location_id'],
            $item['condition_status']
        );

        $stock_before = (float) $balance['current_qty'];
        $reverse_in = (float) $item['qty_out'];
        $reverse_out = (float) $item['qty_in'];
        $stock_after = $stock_before + $reverse_in - $reverse_out;

        if ($stock_after < 0) {
            throw new Exception('Cancel gagal. Stok tidak cukup untuk reverse item ' . $item['item_name_snapshot'] . '.');
        }

        $this->db->where('id', $balance['id'])->update($this->balance_table, [
            'current_qty' => warehouse_decimal($stock_after),
            'last_transaction_id' => (int) $transaction['id'],
            'last_movement_at' => warehouse_now(),
            'updated_at' => warehouse_now(),
        ]);

        $this->db->insert($this->ledger_table, [
            'transaction_id' => (int) $transaction['id'],
            'transaction_item_id' => (int) $item['id'],
            'trx_no' => $transaction['trx_no'],
            'trx_type' => $transaction['trx_type'],
            'trx_date' => warehouse_now(),
            'customer_id' => (int) $transaction['customer_id'],
            'item_id' => (int) $item['item_id'],
            'location_id' => (int) $item['location_id'],
            'condition_status' => $item['condition_status'],
            'qty_in' => warehouse_decimal($reverse_in),
            'qty_out' => warehouse_decimal($reverse_out),
            'stock_before' => warehouse_decimal($stock_before),
            'stock_after' => warehouse_decimal($stock_after),
            'movement_note' => 'CANCEL REVERSAL: ' . $reason,
            'created_by' => warehouse_user_id(),
            'created_at' => warehouse_now(),
        ]);
    }

    private function post_transaction_item($transaction_id, $trx_no, $trx_type, $trx_date, $customer_id, $item)
    {
        $item_id = (int) $item['item_id'];
        $location_id = (int) $item['location_id'];
        $condition_status = !empty($item['condition_status']) ? $item['condition_status'] : 'new';
        $qty = (float) $item['qty'];

        if ($qty <= 0) {
            throw new Exception('Qty harus lebih besar dari 0.');
        }

        $item_master = $this->db->where('id', $item_id)->where('deleted_at IS NULL', null, false)->get('items')->row_array();
        if (!$item_master) {
            throw new Exception('Barang tidak ditemukan.');
        }

        $balance = $this->lock_or_create_balance($customer_id, $item_id, $location_id, $condition_status);
        $stock_before = (float) $balance['current_qty'];
        $movement = $this->resolve_movement_qty($trx_type, $qty);
        $qty_in = $movement['qty_in'];
        $qty_out = $movement['qty_out'];
        $stock_after = $stock_before + $qty_in - $qty_out;

        if ($stock_after < 0) {
            throw new Exception('Stok tidak cukup untuk barang: ' . $item_master['item_name'] . '. Stok tersedia: ' . $stock_before . ', qty keluar: ' . $qty_out);
        }

        $transaction_item_data = [
            'transaction_id' => $transaction_id,
            'item_id' => $item_id,
            'item_code_snapshot' => $item_master['item_code'],
            'item_name_snapshot' => $item_master['item_name'],
            'location_id' => $location_id,
            'condition_status' => $condition_status,
            'qty_in' => warehouse_decimal($qty_in),
            'qty_out' => warehouse_decimal($qty_out),
            'stock_before' => warehouse_decimal($stock_before),
            'stock_after' => warehouse_decimal($stock_after),
            'serial_no' => isset($item['serial_no']) ? warehouse_clean_text($item['serial_no']) : null,
            'mac_address' => isset($item['mac_address']) ? warehouse_clean_text($item['mac_address']) : null,
            'remarks' => isset($item['remarks']) ? warehouse_clean_text($item['remarks']) : null,
            'created_at' => warehouse_now(),
        ];

        $this->db->insert($this->trx_item_table, $transaction_item_data);
        $transaction_item_id = $this->db->insert_id();

        $this->db->where('id', $balance['id'])->update($this->balance_table, [
            'current_qty' => warehouse_decimal($stock_after),
            'last_transaction_id' => $transaction_id,
            'last_movement_at' => $trx_date,
            'updated_at' => warehouse_now(),
        ]);

        $this->db->insert($this->ledger_table, [
            'transaction_id' => $transaction_id,
            'transaction_item_id' => $transaction_item_id,
            'trx_no' => $trx_no,
            'trx_type' => $trx_type,
            'trx_date' => $trx_date,
            'customer_id' => $customer_id,
            'item_id' => $item_id,
            'location_id' => $location_id,
            'condition_status' => $condition_status,
            'qty_in' => warehouse_decimal($qty_in),
            'qty_out' => warehouse_decimal($qty_out),
            'stock_before' => warehouse_decimal($stock_before),
            'stock_after' => warehouse_decimal($stock_after),
            'movement_note' => isset($item['remarks']) ? warehouse_clean_text($item['remarks']) : null,
            'created_by' => warehouse_user_id(),
            'created_at' => warehouse_now(),
        ]);
    }

    private function lock_or_create_balance($customer_id, $item_id, $location_id, $condition_status)
    {
        $balance = $this->db->query(
            "SELECT * FROM {$this->balance_table} WHERE customer_id = ? AND item_id = ? AND location_id = ? AND condition_status = ? FOR UPDATE",
            [$customer_id, $item_id, $location_id, $condition_status]
        )->row_array();

        if ($balance) {
            return $balance;
        }

        $this->db->insert($this->balance_table, [
            'customer_id' => $customer_id,
            'item_id' => $item_id,
            'location_id' => $location_id,
            'condition_status' => $condition_status,
            'current_qty' => 0,
            'created_at' => warehouse_now(),
        ]);

        $balance_id = $this->db->insert_id();
        return $this->db->query("SELECT * FROM {$this->balance_table} WHERE id = ? FOR UPDATE", [$balance_id])->row_array();
    }

    private function resolve_movement_qty($trx_type, $qty)
    {
        switch ($trx_type) {
            case 'IN':
            case 'RETURN':
                return ['qty_in' => (float) $qty, 'qty_out' => 0];
            case 'OUT':
            case 'USED_PICKUP':
                return ['qty_in' => 0, 'qty_out' => (float) $qty];
            default:
                throw new Exception('Tipe transaksi tidak valid: ' . $trx_type);
        }
    }

    private function validate_header($header)
    {
        foreach (['trx_type', 'customer_id', 'giver_name', 'receiver_name'] as $field) {
            if (!isset($header[$field]) || $header[$field] === '') {
                throw new Exception('Field header wajib diisi: ' . $field);
            }
        }

        $allowed_types = ['IN', 'OUT', 'USED_PICKUP', 'RETURN'];
        if (!in_array(strtoupper($header['trx_type']), $allowed_types, true)) {
            throw new Exception('Tipe transaksi tidak dikenal.');
        }
    }

    private function validate_items($items)
    {
        if (!is_array($items) || count($items) === 0) {
            throw new Exception('Detail barang wajib diisi minimal 1 item.');
        }
        foreach ($items as $index => $item) {
            foreach (['item_id', 'location_id', 'qty'] as $field) {
                if (!isset($item[$field]) || $item[$field] === '') {
                    throw new Exception('Field item baris ' . ($index + 1) . ' wajib diisi: ' . $field);
                }
            }
            if ((float) $item['qty'] <= 0) {
                throw new Exception('Qty item baris ' . ($index + 1) . ' harus lebih besar dari 0.');
            }
        }
    }

    public function find_with_items($transaction_id)
    {
        $header = $this->db
            ->select('t.*, c.customer_code, c.customer_name')
            ->from($this->trx_table . ' t')
            ->join('warehouse_customers c', 'c.id = t.customer_id', 'left')
            ->where('t.id', (int) $transaction_id)
            ->where('t.deleted_at IS NULL', null, false)
            ->get()
            ->row_array();

        if (!$header) {
            return null;
        }

        $header['items'] = $this->db
            ->select('ti.*, l.location_code, l.location_name')
            ->from($this->trx_item_table . ' ti')
            ->join('warehouse_locations l', 'l.id = ti.location_id', 'left')
            ->where('ti.transaction_id', (int) $transaction_id)
            ->order_by('ti.id', 'ASC')
            ->get()
            ->result_array();

        return $header;
    }

    public function list_transactions($filters = [])
    {
        $this->db
            ->select('t.*, c.customer_code, c.customer_name')
            ->from($this->trx_table . ' t')
            ->join('warehouse_customers c', 'c.id = t.customer_id', 'left')
            ->where('t.deleted_at IS NULL', null, false);

        if (!empty($filters['date_from'])) { $this->db->where('DATE(t.trx_date) >=', $filters['date_from']); }
        if (!empty($filters['date_to'])) { $this->db->where('DATE(t.trx_date) <=', $filters['date_to']); }
        if (!empty($filters['trx_type'])) { $this->db->where('t.trx_type', $filters['trx_type']); }
        if (!empty($filters['customer_id'])) { $this->db->where('t.customer_id', (int) $filters['customer_id']); }
        if (!empty($filters['status'])) { $this->db->where('t.status', $filters['status']); }

        return $this->db->order_by('t.trx_date', 'DESC')->order_by('t.id', 'DESC')->get()->result_array();
    }
}
