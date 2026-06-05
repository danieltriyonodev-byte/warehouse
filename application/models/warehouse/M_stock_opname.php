<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_stock_opname extends CI_Model
{
    protected $trx_table = 'stock_transactions';
    protected $trx_item_table = 'stock_transaction_items';
    protected $balance_table = 'stock_balances';
    protected $ledger_table = 'stock_ledgers';
    protected $approval_table = 'stock_transaction_approvals';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouse/M_document_counter', 'document_counter');
        $this->load->model('warehouse/M_audit_log', 'audit_log');
        $this->ensure_schema();
        $this->ensure_permissions();
    }

    public function list_documents($trx_type, $filters = [])
    {
        $this->db->select('t.*, c.customer_code, c.customer_name, iu.full_name AS internal_approver, ou.full_name AS owner_approver')
            ->from($this->trx_table . ' t')
            ->join('warehouse_customers c', 'c.id = t.customer_id', 'left')
            ->join($this->approval_table . " ia", "ia.transaction_id = t.id AND ia.approval_stage = 'INTERNAL' AND ia.action = 'APPROVED'", 'left')
            ->join('app_users iu', 'iu.id = ia.approved_by', 'left')
            ->join($this->approval_table . " oa", "oa.transaction_id = t.id AND oa.approval_stage = 'OWNER' AND oa.action = 'APPROVED'", 'left')
            ->join('app_users ou', 'ou.id = oa.approved_by', 'left')
            ->where('t.trx_type', $trx_type)
            ->where('t.deleted_at IS NULL', null, false);

        if (!empty($filters['date_from'])) { $this->db->where('DATE(t.trx_date) >=', $filters['date_from']); }
        if (!empty($filters['date_to'])) { $this->db->where('DATE(t.trx_date) <=', $filters['date_to']); }
        if (!empty($filters['customer_id'])) { $this->db->where('t.customer_id', (int)$filters['customer_id']); }
        if (!empty($filters['status'])) { $this->db->where('t.status', $filters['status']); }

        return $this->db->order_by('t.trx_date', 'DESC')->order_by('t.id', 'DESC')->get()->result_array();
    }

    public function create_opname($header, $items)
    {
        return $this->create_approval_request('OPNAME', $header, $items, 'physical_qty');
    }

    public function create_adjustment($header, $items)
    {
        return $this->create_approval_request('ADJUSTMENT', $header, $items, 'qty_change');
    }

    public function approval_history($transaction_id)
    {
        return $this->db
            ->select('a.*, u.full_name, u.username, r.role_name')
            ->from($this->approval_table . ' a')
            ->join('app_users u', 'u.id = a.approved_by', 'left')
            ->join('app_roles r', 'r.id = u.role_id', 'left')
            ->where('a.transaction_id', (int) $transaction_id)
            ->order_by('a.created_at', 'ASC')
            ->get()
            ->result_array();
    }

    public function approve($transaction_id, $stage, $note = '')
    {
        $stage = strtoupper((string) $stage);
        if (!in_array($stage, ['INTERNAL', 'OWNER'], true)) {
            return ['success' => false, 'message' => 'Stage approval tidak valid.'];
        }

        $this->db->trans_begin();
        try {
            $transaction = $this->lock_transaction($transaction_id);
            $this->assert_correction_transaction($transaction);
            $this->assert_not_self_approval($transaction);
            $this->assert_stage_party_allowed($transaction, $stage);

            if ($stage === 'INTERNAL') {
                if ($transaction['status'] !== 'SUBMITTED') {
                    throw new Exception('Approval internal hanya bisa dilakukan untuk status SUBMITTED.');
                }
                $this->record_approval($transaction, 'INTERNAL', 'APPROVED', $note);
                $this->db->where('id', (int) $transaction_id)->update($this->trx_table, [
                    'status' => 'INTERNAL_APPROVED',
                    'updated_by' => warehouse_user_id(),
                    'updated_at' => warehouse_now(),
                ]);
                $message = 'Approval internal berhasil. Menunggu approval pemilik barang.';
                $affected_item_ids = [];
            } else {
                if ($transaction['status'] !== 'INTERNAL_APPROVED') {
                    throw new Exception('Approval pemilik barang hanya bisa dilakukan setelah approval internal.');
                }
                $this->record_approval($transaction, 'OWNER', 'APPROVED', $note);
                $affected_item_ids = $this->post_approved_transaction($transaction);
                $message = 'Approval pemilik barang berhasil. Dokumen sudah diposting ke stok.';
            }

            if ($this->db->trans_status() === false) {
                throw new Exception('Database transaction failed.');
            }
            $this->db->trans_commit();
            return ['success' => true, 'message' => $message, 'affected_item_ids' => $affected_item_ids];
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function reject($transaction_id, $stage, $note = '')
    {
        $stage = strtoupper((string) $stage);
        if (!in_array($stage, ['INTERNAL', 'OWNER'], true)) {
            return ['success' => false, 'message' => 'Stage approval tidak valid.'];
        }

        $this->db->trans_begin();
        try {
            $transaction = $this->lock_transaction($transaction_id);
            $this->assert_correction_transaction($transaction);
            $this->assert_not_self_approval($transaction);
            $this->assert_stage_party_allowed($transaction, $stage);

            if ($stage === 'INTERNAL' && $transaction['status'] !== 'SUBMITTED') {
                throw new Exception('Reject internal hanya bisa dilakukan untuk status SUBMITTED.');
            }
            if ($stage === 'OWNER' && $transaction['status'] !== 'INTERNAL_APPROVED') {
                throw new Exception('Reject pemilik hanya bisa dilakukan setelah approval internal.');
            }

            $this->record_approval($transaction, $stage, 'REJECTED', $note);
            $this->db->where('id', (int) $transaction_id)->update($this->trx_table, [
                'status' => 'REJECTED',
                'cancel_reason' => warehouse_clean_text($note),
                'updated_by' => warehouse_user_id(),
                'updated_at' => warehouse_now(),
            ]);

            if ($this->db->trans_status() === false) {
                throw new Exception('Database transaction failed.');
            }
            $this->db->trans_commit();
            return ['success' => true, 'message' => 'Dokumen berhasil direject. Stok tidak berubah.'];
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function create_approval_request($trx_type, $header, $items, $qty_field)
    {
        $this->validate_header($header);
        if (!is_array($items) || count($items) === 0) {
            return ['success' => false, 'message' => 'Detail item wajib diisi.'];
        }

        $this->db->trans_begin();
        try {
            $trx_date = !empty($header['trx_date']) ? date('Y-m-d H:i:s', strtotime($header['trx_date'])) : warehouse_now();
            $trx_no = $this->document_counter->next_number($trx_type, $trx_date);

            $trx_data = [
                'trx_no' => $trx_no,
                'trx_type' => $trx_type,
                'trx_date' => $trx_date,
                'customer_id' => (int)$header['customer_id'],
                'status' => 'SUBMITTED',
                'giver_name' => isset($header['giver_name']) ? warehouse_clean_text($header['giver_name']) : 'System',
                'receiver_name' => isset($header['receiver_name']) ? warehouse_clean_text($header['receiver_name']) : 'Warehouse',
                'reference_no' => isset($header['reference_no']) ? warehouse_clean_text($header['reference_no']) : null,
                'notes' => isset($header['notes']) ? warehouse_clean_text($header['notes']) : null,
                'created_by' => warehouse_user_id(),
                'created_at' => warehouse_now(),
            ];
            $this->db->insert($this->trx_table, $trx_data);
            $transaction_id = $this->db->insert_id();

            foreach ($items as $item) {
                $this->save_requested_item($transaction_id, $trx_type, (int)$header['customer_id'], $item, $qty_field);
            }

            $this->audit_log->write('Warehouse ' . $trx_type, 'submit_for_approval', $this->trx_table, $transaction_id, null, ['header' => $trx_data, 'items' => $items]);

            if ($this->db->trans_status() === false) {
                throw new Exception('Database transaction failed.');
            }
            $this->db->trans_commit();
            return ['success' => true, 'transaction_id' => $transaction_id, 'trx_no' => $trx_no];
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function save_requested_item($transaction_id, $trx_type, $customer_id, $item, $qty_field)
    {
        foreach (['item_id','location_id'] as $field) {
            if (empty($item[$field])) {
                throw new Exception('Field ' . $field . ' wajib diisi.');
            }
        }

        $item_id = (int)$item['item_id'];
        $location_id = (int)$item['location_id'];
        $condition_status = !empty($item['condition_status']) ? $item['condition_status'] : 'new';
        $item_master = $this->db->where('id', $item_id)->where('deleted_at IS NULL', null, false)->get('items')->row_array();
        if (!$item_master) {
            throw new Exception('Barang tidak ditemukan.');
        }

        $balance = $this->find_balance($customer_id, $item_id, $location_id, $condition_status);
        $stock_before = (float)($balance['current_qty'] ?? 0);
        $diff = $this->resolve_requested_diff($trx_type, $item, $qty_field, $stock_before, $item_master['item_name']);
        $qty_in = $diff > 0 ? $diff : 0;
        $qty_out = $diff < 0 ? abs($diff) : 0;
        $stock_after = $stock_before + $qty_in - $qty_out;

        if ($stock_after < 0) {
            throw new Exception('Request membuat stok minus untuk ' . $item_master['item_name']);
        }

        $this->db->insert($this->trx_item_table, [
            'transaction_id' => $transaction_id,
            'item_id' => $item_id,
            'item_code_snapshot' => $item_master['item_code'],
            'item_name_snapshot' => $item_master['item_name'],
            'location_id' => $location_id,
            'condition_status' => $condition_status,
            'qty_in' => warehouse_decimal($qty_in),
            'qty_out' => warehouse_decimal($qty_out),
            'stock_before' => warehouse_decimal($stock_before),
            'stock_after' => $trx_type === 'OPNAME' ? warehouse_decimal((float)$item[$qty_field]) : warehouse_decimal($stock_after),
            'remarks' => isset($item['remarks']) ? warehouse_clean_text($item['remarks']) : null,
            'created_at' => warehouse_now(),
        ]);
    }

    private function post_approved_transaction($transaction)
    {
        $transaction_id = (int) $transaction['id'];
        $items = $this->db->where('transaction_id', $transaction_id)->order_by('id', 'ASC')->get($this->trx_item_table)->result_array();
        $affected_item_ids = [];

        foreach ($items as $item) {
            $this->post_requested_item($transaction, $item);
            $affected_item_ids[] = (int) $item['item_id'];
        }

        $this->db->where('id', $transaction_id)->update($this->trx_table, [
            'status' => 'POSTED',
            'posted_at' => warehouse_now(),
            'posted_by' => warehouse_user_id(),
            'updated_by' => warehouse_user_id(),
            'updated_at' => warehouse_now(),
        ]);

        $this->audit_log->write('Warehouse ' . $transaction['trx_type'], 'post_after_owner_approval', $this->trx_table, $transaction_id, ['status' => $transaction['status']], ['status' => 'POSTED']);
        return array_values(array_unique($affected_item_ids));
    }

    private function post_requested_item($transaction, $item)
    {
        $customer_id = (int) $transaction['customer_id'];
        $item_id = (int) $item['item_id'];
        $location_id = (int) $item['location_id'];
        $condition_status = $item['condition_status'];

        $balance = $this->lock_or_create_balance($customer_id, $item_id, $location_id, $condition_status);
        $stock_before = (float) $balance['current_qty'];

        if ($transaction['trx_type'] === 'OPNAME') {
            $physical_qty = (float) $item['stock_after'];
            $diff = $physical_qty - $stock_before;
            $note = 'OPNAME physical=' . warehouse_decimal($physical_qty);
        } else {
            $diff = (float)$item['qty_in'] - (float)$item['qty_out'];
            $note = 'ADJUSTMENT diff=' . warehouse_decimal($diff);
        }

        $qty_in = $diff > 0 ? $diff : 0;
        $qty_out = $diff < 0 ? abs($diff) : 0;
        $stock_after = $stock_before + $qty_in - $qty_out;
        if ($stock_after < 0) {
            throw new Exception('Posting membuat stok minus untuk ' . $item['item_name_snapshot']);
        }

        if (!empty($item['remarks'])) { $note .= ' | ' . warehouse_clean_text($item['remarks']); }

        $this->db->where('id', (int) $item['id'])->update($this->trx_item_table, [
            'qty_in' => warehouse_decimal($qty_in),
            'qty_out' => warehouse_decimal($qty_out),
            'stock_before' => warehouse_decimal($stock_before),
            'stock_after' => warehouse_decimal($stock_after),
        ]);

        $this->db->where('id', $balance['id'])->update($this->balance_table, [
            'current_qty' => warehouse_decimal($stock_after),
            'last_transaction_id' => (int) $transaction['id'],
            'last_movement_at' => $transaction['trx_date'],
            'updated_at' => warehouse_now(),
        ]);

        $this->db->insert($this->ledger_table, [
            'transaction_id' => (int) $transaction['id'],
            'transaction_item_id' => (int) $item['id'],
            'trx_no' => $transaction['trx_no'],
            'trx_type' => $transaction['trx_type'],
            'trx_date' => $transaction['trx_date'],
            'customer_id' => $customer_id,
            'item_id' => $item_id,
            'location_id' => $location_id,
            'condition_status' => $condition_status,
            'qty_in' => warehouse_decimal($qty_in),
            'qty_out' => warehouse_decimal($qty_out),
            'stock_before' => warehouse_decimal($stock_before),
            'stock_after' => warehouse_decimal($stock_after),
            'movement_note' => $note,
            'created_by' => warehouse_user_id(),
            'created_at' => warehouse_now(),
        ]);
    }

    private function record_approval($transaction, $stage, $action, $note)
    {
        $payload = [
            'transaction_id' => (int) $transaction['id'],
            'trx_no' => $transaction['trx_no'],
            'stage' => $stage,
            'action' => $action,
            'approved_by' => warehouse_user_id(),
            'note' => warehouse_clean_text($note),
            'created_at' => warehouse_now(),
        ];
        $payload['approval_hash'] = hash('sha256', json_encode($payload));

        $this->db->insert($this->approval_table, [
            'transaction_id' => (int) $transaction['id'],
            'approval_stage' => $stage,
            'action' => $action,
            'approved_by' => warehouse_user_id(),
            'approval_note' => warehouse_clean_text($note),
            'ip_address' => $this->input->ip_address(),
            'user_agent' => substr((string)$this->input->user_agent(), 0, 255),
            'approval_hash' => $payload['approval_hash'],
            'created_at' => warehouse_now(),
        ]);

        $this->audit_log->write('Warehouse Approval', strtolower($stage . '_' . $action), $this->approval_table, (int) $transaction['id'], null, $payload);
    }

    private function resolve_requested_diff($trx_type, $item, $qty_field, $stock_before, $item_name)
    {
        if (!isset($item[$qty_field]) || $item[$qty_field] === '') {
            throw new Exception(($trx_type === 'OPNAME' ? 'Qty fisik' : 'Qty adjustment') . ' wajib diisi untuk ' . $item_name);
        }

        if ($trx_type === 'OPNAME') {
            $physical_qty = (float)$item[$qty_field];
            if ($physical_qty < 0) { throw new Exception('Qty fisik tidak boleh minus.'); }
            return $physical_qty - $stock_before;
        }

        return (float)$item[$qty_field];
    }

    private function lock_transaction($transaction_id)
    {
        $transaction = $this->db->query("SELECT * FROM {$this->trx_table} WHERE id = ? FOR UPDATE", [(int) $transaction_id])->row_array();
        if (!$transaction) {
            throw new Exception('Dokumen tidak ditemukan.');
        }
        return $transaction;
    }

    private function assert_correction_transaction($transaction)
    {
        if (!in_array($transaction['trx_type'], ['ADJUSTMENT', 'OPNAME'], true)) {
            throw new Exception('Dokumen bukan adjustment/opname.');
        }
    }

    private function assert_not_self_approval($transaction)
    {
        if ((int)$transaction['created_by'] === (int)warehouse_user_id()) {
            throw new Exception('Pembuat dokumen tidak boleh approve dokumennya sendiri.');
        }
    }

    private function assert_stage_party_allowed($transaction, $stage)
    {
        $company_side = $this->session->userdata('company_side') ?: 'MANAGER';
        if ($stage === 'INTERNAL' && $company_side !== 'MANAGER') {
            throw new Exception('Approval internal hanya untuk pihak pengelola warehouse.');
        }

        if ($stage === 'OWNER') {
            if ($company_side !== 'OWNER') {
                throw new Exception('Approval pemilik barang hanya untuk pihak owner/customer.');
            }
            $customer_id = (int) $this->session->userdata('customer_id');
            if ($customer_id <= 0 || $customer_id !== (int)$transaction['customer_id']) {
                throw new Exception('User owner hanya bisa approve dokumen customer yang terkait dengan akunnya.');
            }
        }
    }

    private function validate_header($header)
    {
        foreach (['customer_id'] as $field) {
            if (empty($header[$field])) { throw new Exception('Field header wajib diisi: ' . $field); }
        }
    }

    private function find_balance($customer_id, $item_id, $location_id, $condition_status)
    {
        return $this->db
            ->where('customer_id', $customer_id)
            ->where('item_id', $item_id)
            ->where('location_id', $location_id)
            ->where('condition_status', $condition_status)
            ->get($this->balance_table)
            ->row_array();
    }

    private function lock_or_create_balance($customer_id, $item_id, $location_id, $condition_status)
    {
        $balance = $this->db->query(
            "SELECT * FROM {$this->balance_table} WHERE customer_id=? AND item_id=? AND location_id=? AND condition_status=? FOR UPDATE",
            [$customer_id, $item_id, $location_id, $condition_status]
        )->row_array();
        if ($balance) { return $balance; }
        $this->db->insert($this->balance_table, [
            'customer_id' => $customer_id,
            'item_id' => $item_id,
            'location_id' => $location_id,
            'condition_status' => $condition_status,
            'current_qty' => 0,
            'created_at' => warehouse_now(),
        ]);
        $id = $this->db->insert_id();
        return $this->db->query("SELECT * FROM {$this->balance_table} WHERE id=? FOR UPDATE", [$id])->row_array();
    }

    private function ensure_schema()
    {
        $status_column = $this->db->query("SHOW COLUMNS FROM {$this->trx_table} LIKE 'status'")->row_array();
        $status_ready = $status_column && strpos($status_column['Type'], 'INTERNAL_APPROVED') !== false;
        if (!$status_ready) {
            $this->db->query("ALTER TABLE {$this->trx_table} MODIFY status ENUM('DRAFT','SUBMITTED','INTERNAL_APPROVED','OWNER_APPROVED','REJECTED','POSTED','CANCELLED') NOT NULL DEFAULT 'DRAFT'");
        }

        if (!$this->db->table_exists($this->approval_table)) {
            $this->db->query("CREATE TABLE {$this->approval_table} (
                id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
                transaction_id BIGINT(20) UNSIGNED NOT NULL,
                approval_stage ENUM('INTERNAL','OWNER') NOT NULL,
                action ENUM('APPROVED','REJECTED') NOT NULL,
                approved_by BIGINT(20) UNSIGNED DEFAULT NULL,
                approval_note TEXT DEFAULT NULL,
                ip_address VARCHAR(64) DEFAULT NULL,
                user_agent VARCHAR(255) DEFAULT NULL,
                approval_hash CHAR(64) NOT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY idx_stock_approval_transaction (transaction_id),
                KEY idx_stock_approval_user (approved_by)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        }
    }

    private function ensure_permissions()
    {
        $permissions = [
            ['stock.adjustment.approve_internal', 'Approve Adjustment Internal', 'Inventory'],
            ['stock.adjustment.approve_owner', 'Approve Adjustment Owner', 'Inventory'],
            ['stock.opname.approve_internal', 'Approve Opname Internal', 'Inventory'],
            ['stock.opname.approve_owner', 'Approve Opname Owner', 'Inventory'],
        ];

        foreach ($permissions as $permission) {
            $exists = $this->db->where('permission_code', $permission[0])->get('app_permissions')->row_array();
            if ($exists) { continue; }
            $this->db->insert('app_permissions', [
                'permission_code' => $permission[0],
                'permission_name' => $permission[1],
                'module_name' => $permission[2],
                'created_at' => warehouse_now(),
            ]);
        }
    }
}
