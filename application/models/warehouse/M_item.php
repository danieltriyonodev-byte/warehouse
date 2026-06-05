<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_item extends CI_Model
{
    protected $table = 'items';
    public function table() { return $this->table; }

    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function list_all($filters = [])
    {
        $this->db->select('i.*, c.category_name, u.unit_code, u.unit_name, l.location_code, l.location_name')
            ->from($this->table . ' i')
            ->join('item_categories c', 'c.id = i.category_id', 'left')
            ->join('item_units u', 'u.id = i.unit_id', 'left')
            ->join('warehouse_locations l', 'l.id = i.default_location_id', 'left')
            ->where('i.deleted_at IS NULL', null, false);

        if (!empty($filters['q'])) {
            $this->db->group_start()
                ->like('i.item_code', $filters['q'])
                ->or_like('i.item_name', $filters['q'])
                ->group_end();
        }
        if (!empty($filters['status'])) { $this->db->where('i.status', $filters['status']); }
        if (!empty($filters['category_id'])) { $this->db->where('i.category_id', (int) $filters['category_id']); }

        return $this->db->order_by('i.item_name', 'ASC')->get()->result_array();
    }

    public function active_options()
    {
        return $this->db
            ->where('status', 'active')
            ->where('deleted_at IS NULL', null, false)
            ->order_by('item_name', 'ASC')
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
        if (!$this->db->insert($this->table, $data)) { return ['success' => false, 'message' => 'Gagal membuat barang.']; }
        $id = $this->db->insert_id();
        $this->audit_log->write('Master Item', 'create', $this->table, $id, null, $data);
        return ['success' => true, 'message' => 'Barang berhasil dibuat.', 'id' => $id];
    }

    public function update($id, $data)
    {
        $old = $this->find($id);
        $data['updated_at'] = warehouse_now();
        $this->db->where('id', (int) $id)->update($this->table, $data);
        $this->audit_log->write('Master Item', 'update', $this->table, (int) $id, $old, $data);
        return ['success' => true, 'message' => 'Barang berhasil diperbarui.'];
    }

    public function soft_delete($id)
    {
        $has_stock = $this->db->where('item_id', (int) $id)->where('current_qty !=', 0)->count_all_results('stock_balances');
        if ($has_stock > 0) { return ['success' => false, 'message' => 'Barang tidak bisa dihapus karena masih memiliki saldo stok.']; }
        $old = $this->find($id);
        $payload = ['deleted_at' => warehouse_now(), 'status' => 'inactive'];
        $this->db->where('id', (int) $id)->update($this->table, $payload);
        $this->audit_log->write('Master Item', 'delete', $this->table, (int) $id, $old, $payload);
        return ['success' => true, 'message' => 'Barang berhasil dihapus.'];
    }
}
