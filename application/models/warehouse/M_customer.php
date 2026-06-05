<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_customer extends CI_Model
{
    protected $table = 'warehouse_customers';
    public function table() { return $this->table; }

    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function list_all($filters = [])
    {
        $this->db->from($this->table)->where('deleted_at IS NULL', null, false);
        if (!empty($filters['q'])) {
            $this->db->group_start()
                ->like('customer_code', $filters['q'])
                ->or_like('customer_name', $filters['q'])
                ->or_like('contact_person', $filters['q'])
                ->group_end();
        }
        if (!empty($filters['status'])) { $this->db->where('status', $filters['status']); }
        return $this->db->order_by('customer_name', 'ASC')->get()->result_array();
    }

    public function active_options()
    {
        return $this->db
            ->where('status', 'active')
            ->where('deleted_at IS NULL', null, false)
            ->order_by('customer_name', 'ASC')
            ->get($this->table)
            ->result_array();
    }

    public function active_dropdown()
    {
        return $this->active_options();
    }

    public function find($id)
    {
        return $this->db->where('id', (int) $id)->where('deleted_at IS NULL', null, false)->get($this->table)->row_array();
    }

    public function create($data)
    {
        $data['created_at'] = warehouse_now();
        if (!$this->db->insert($this->table, $data)) { return ['success' => false, 'message' => 'Gagal membuat customer.']; }
        $id = $this->db->insert_id();
        $this->audit_log->write('Master Customer', 'create', $this->table, $id, null, $data);
        return ['success' => true, 'message' => 'Customer berhasil dibuat.', 'id' => $id];
    }

    public function update($id, $data)
    {
        $old = $this->find($id);
        $data['updated_at'] = warehouse_now();
        $this->db->where('id', (int) $id)->update($this->table, $data);
        $this->audit_log->write('Master Customer', 'update', $this->table, (int) $id, $old, $data);
        return ['success' => true, 'message' => 'Customer berhasil diperbarui.'];
    }

    public function soft_delete($id)
    {
        $has_stock = $this->db->where('customer_id', (int) $id)->where('current_qty !=', 0)->count_all_results('stock_balances');
        if ($has_stock > 0) { return ['success' => false, 'message' => 'Customer tidak bisa dihapus karena masih memiliki saldo stok.']; }
        $old = $this->find($id);
        $payload = ['deleted_at' => warehouse_now(), 'status' => 'inactive'];
        $this->db->where('id', (int) $id)->update($this->table, $payload);
        $this->audit_log->write('Master Customer', 'delete', $this->table, (int) $id, $old, $payload);
        return ['success' => true, 'message' => 'Customer berhasil dihapus.'];
    }
}
