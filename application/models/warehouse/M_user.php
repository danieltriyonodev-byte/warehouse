<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model
{
    protected $table = 'app_users';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouse/M_audit_log', 'audit_log');
        $this->ensure_schema();
    }

    public function list_all($filters = [])
    {
        $this->db->select('u.*, r.role_code, r.role_name, c.customer_name')
            ->from($this->table . ' u')
            ->join('app_roles r', 'r.id = u.role_id', 'left')
            ->join('warehouse_customers c', 'c.id = u.customer_id', 'left')
            ->where('u.deleted_at IS NULL', null, false);
        if (!empty($filters['q'])) {
            $this->db->group_start()
                ->like('u.full_name', $filters['q'])
                ->or_like('u.username', $filters['q'])
                ->or_like('u.email', $filters['q'])
                ->group_end();
        }
        if (!empty($filters['status'])) { $this->db->where('u.status', $filters['status']); }
        if (!empty($filters['role_id'])) { $this->db->where('u.role_id', (int) $filters['role_id']); }
        if (!empty($filters['company_side'])) { $this->db->where('u.company_side', $filters['company_side']); }
        return $this->db->order_by('u.full_name', 'ASC')->get()->result_array();
    }

    public function find($id)
    {
        return $this->db->where('id', (int) $id)->where('deleted_at IS NULL', null, false)->get($this->table)->row_array();
    }

    public function create($data)
    {
        $data['created_at'] = warehouse_now();
        if (!$this->db->insert($this->table, $data)) { return ['success' => false, 'message' => 'Gagal membuat user.']; }
        $id = $this->db->insert_id();
        $this->audit_log->write('User Management', 'create', $this->table, $id, null, $data);
        return ['success' => true, 'message' => 'User berhasil dibuat.', 'id' => $id];
    }

    public function update($id, $data)
    {
        $old = $this->find($id);
        $data['updated_at'] = warehouse_now();
        $this->db->where('id', (int) $id)->update($this->table, $data);
        $this->audit_log->write('User Management', 'update', $this->table, (int) $id, $old, $data);
        return ['success' => true, 'message' => 'User berhasil diperbarui.'];
    }

    public function soft_delete($id)
    {
        $old = $this->find($id);
        $payload = ['deleted_at' => warehouse_now(), 'status' => 'inactive'];
        $this->db->where('id', (int) $id)->update($this->table, $payload);
        $this->audit_log->write('User Management', 'delete', $this->table, (int) $id, $old, $payload);
        return ['success' => true, 'message' => 'User berhasil dihapus.'];
    }

    private function ensure_schema()
    {
        if (!$this->db->field_exists('company_side', $this->table)) {
            $this->db->query("ALTER TABLE {$this->table} ADD company_side ENUM('MANAGER','OWNER') NOT NULL DEFAULT 'MANAGER' AFTER role_id");
        }
        if (!$this->db->field_exists('customer_id', $this->table)) {
            $this->db->query("ALTER TABLE {$this->table} ADD customer_id BIGINT(20) UNSIGNED NULL AFTER company_side");
        }
        if (!$this->db->field_exists('position_title', $this->table)) {
            $this->db->query("ALTER TABLE {$this->table} ADD position_title VARCHAR(100) NULL AFTER customer_id");
        }
    }
}
