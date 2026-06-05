<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_category extends CI_Model
{
    protected $table = 'item_categories';
    public function table() { return $this->table; }

    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouse/M_audit_log', 'audit_log');
        $this->ensure_schema();
    }

    public function list_all($filters = [])
    {
        $this->ensure_schema();
        $this->db->from($this->table)->where('deleted_at IS NULL', null, false);
        if (!empty($filters['q'])) {
            $this->db->group_start()->like('category_code', $filters['q'])->or_like('category_name', $filters['q'])->group_end();
        }
        if (!empty($filters['status'])) { $this->db->where('status', $filters['status']); }
        return $this->db->order_by('category_name', 'ASC')->get()->result_array();
    }

    public function active_options()
    {
        $this->ensure_schema();
        return $this->db->where('status', 'active')->where('deleted_at IS NULL', null, false)->order_by('category_name', 'ASC')->get($this->table)->result_array();
    }

    public function find($id)
    {
        $this->ensure_schema();
        return $this->db->where('id', (int) $id)->where('deleted_at IS NULL', null, false)->get($this->table)->row_array();
    }

    public function create($data)
    {
        $data['created_at'] = warehouse_now();
        if (!$this->db->insert($this->table, $data)) { return ['success' => false, 'message' => 'Gagal membuat Kategori.']; }
        $id = $this->db->insert_id();
        $this->audit_log->write('Master Category', 'create', $this->table, $id, null, $data);
        return ['success' => true, 'message' => 'Kategori berhasil dibuat.', 'id' => $id];
    }

    public function update($id, $data)
    {
        $old = $this->find($id);
        $data['updated_at'] = warehouse_now();
        $this->db->where('id', (int) $id)->update($this->table, $data);
        $this->audit_log->write('Master Category', 'update', $this->table, (int) $id, $old, $data);
        return ['success' => true, 'message' => 'Kategori berhasil diperbarui.'];
    }

    public function soft_delete($id)
    {
        $old = $this->find($id);
        $payload = ['deleted_at' => warehouse_now(), 'status' => 'inactive'];
        $this->db->where('id', (int) $id)->update($this->table, $payload);
        $this->audit_log->write('Master Category', 'delete', $this->table, (int) $id, $old, $payload);
        return ['success' => true, 'message' => 'Kategori berhasil dihapus.'];
    }

    private function ensure_schema()
    {
        if ($this->db->table_exists($this->table) && !$this->db->field_exists('status', $this->table)) {
            $this->db->query("ALTER TABLE {$this->table} ADD status VARCHAR(20) NOT NULL DEFAULT 'active' AFTER category_name");
        }
    }
}
