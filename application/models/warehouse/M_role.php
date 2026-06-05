<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_role extends CI_Model
{
    protected $table = 'app_roles';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function list_all()
    {
        return $this->db->order_by('role_name', 'ASC')->get($this->table)->result_array();
    }

    public function active_options()
    {
        return $this->db->where('is_active', 1)->order_by('role_name', 'ASC')->get($this->table)->result_array();
    }

    public function find($id)
    {
        return $this->db->where('id', (int) $id)->get($this->table)->row_array();
    }

    public function create($data)
    {
        $data['created_at'] = warehouse_now();
        if (!$this->db->insert($this->table, $data)) { return ['success' => false, 'message' => 'Gagal membuat role.']; }
        $id = $this->db->insert_id();
        $this->audit_log->write('Role Management', 'create', $this->table, $id, null, $data);
        return ['success' => true, 'message' => 'Role berhasil dibuat.', 'id' => $id];
    }

    public function update($id, $data)
    {
        $old = $this->find($id);
        $data['updated_at'] = warehouse_now();
        $this->db->where('id', (int) $id)->update($this->table, $data);
        $this->audit_log->write('Role Management', 'update', $this->table, (int) $id, $old, $data);
        return ['success' => true, 'message' => 'Role berhasil diperbarui.'];
    }

    public function permissions_grouped()
    {
        $rows = $this->db->order_by('module_name', 'ASC')->order_by('permission_code', 'ASC')->get('app_permissions')->result_array();
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[$row['module_name']][] = $row;
        }
        return $grouped;
    }

    public function role_permission_ids($role_id)
    {
        $rows = $this->db->select('permission_id')->where('role_id', (int) $role_id)->get('app_role_permissions')->result_array();
        return array_map('intval', array_column($rows, 'permission_id'));
    }

    public function sync_permissions($role_id, $permission_ids)
    {
        $old = $this->role_permission_ids($role_id);
        $this->db->trans_begin();
        $this->db->where('role_id', (int) $role_id)->delete('app_role_permissions');
        foreach ($permission_ids as $permission_id) {
            $permission_id = (int) $permission_id;
            if ($permission_id <= 0) { continue; }
            $this->db->insert('app_role_permissions', [
                'role_id' => (int) $role_id,
                'permission_id' => $permission_id,
                'created_at' => warehouse_now(),
            ]);
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['success' => false, 'message' => 'Gagal menyimpan permission.'];
        }
        $this->db->trans_commit();
        $this->audit_log->write('Role Management', 'sync_permissions', 'app_role_permissions', (int) $role_id, ['permission_ids' => $old], ['permission_ids' => array_values(array_map('intval', $permission_ids))]);
        return ['success' => true, 'message' => 'Permission role berhasil disimpan. Login ulang agar session permission terbaru terbaca.'];
    }
}
