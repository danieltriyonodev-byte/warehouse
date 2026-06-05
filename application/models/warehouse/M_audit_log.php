<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_audit_log extends CI_Model
{
    protected $table = 'audit_logs';
    protected $sensitive_fields = ['password', 'password_hash', 'smtp_pass', 'token', 'secret'];

    public function __construct()
    {
        parent::__construct();
        $this->ensure_schema();
    }

    public function write($module_name, $action_name, $reference_table = null, $reference_id = null, $old_data = null, $new_data = null)
    {
        $this->ensure_schema();
        $this->db->insert($this->table, [
            'user_id'         => warehouse_user_id(),
            'module_name'     => $module_name,
            'action_name'     => $action_name,
            'reference_table' => $reference_table,
            'reference_id'    => $reference_id,
            'ip_address'      => $this->input->ip_address(),
            'user_agent'      => $this->input->user_agent(),
            'old_data'        => $old_data ? json_encode($this->mask_sensitive($old_data)) : null,
            'new_data'        => $new_data ? json_encode($this->mask_sensitive($new_data)) : null,
            'created_at'      => warehouse_now(),
        ]);
    }

    public function list_all($filters = [], $limit = 200)
    {
        $this->ensure_schema();
        $this->db
            ->select('a.*, u.full_name, u.username')
            ->from($this->table . ' a')
            ->join('app_users u', 'u.id = a.user_id', 'left');

        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(a.created_at) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(a.created_at) <=', $filters['date_to']);
        }
        if (!empty($filters['module_name'])) {
            $this->db->like('a.module_name', $filters['module_name']);
        }
        if (!empty($filters['action_name'])) {
            $this->db->like('a.action_name', $filters['action_name']);
        }
        if (!empty($filters['q'])) {
            $this->db->group_start()
                ->like('a.reference_table', $filters['q'])
                ->or_like('a.reference_id', $filters['q'])
                ->or_like('a.ip_address', $filters['q'])
                ->or_like('u.full_name', $filters['q'])
                ->or_like('u.username', $filters['q'])
                ->group_end();
        }

        return $this->db
            ->order_by('a.id', 'DESC')
            ->limit((int) $limit)
            ->get()
            ->result_array();
    }

    private function mask_sensitive($data)
    {
        if (!is_array($data)) {
            return $data;
        }

        $masked = [];
        foreach ($data as $key => $value) {
            if (in_array(strtolower((string) $key), $this->sensitive_fields, true)) {
                $masked[$key] = '[MASKED]';
                continue;
            }
            $masked[$key] = is_array($value) ? $this->mask_sensitive($value) : $value;
        }

        return $masked;
    }

    private function ensure_schema()
    {
        if ($this->db->table_exists($this->table)) {
            $this->ensure_columns();
            return;
        }

        $this->db->query(
            "CREATE TABLE {$this->table} (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id INT NULL,
                module_name VARCHAR(100) NOT NULL,
                action_name VARCHAR(100) NOT NULL,
                reference_table VARCHAR(100) NULL,
                reference_id VARCHAR(50) NULL,
                ip_address VARCHAR(45) NULL,
                user_agent VARCHAR(255) NULL,
                old_data MEDIUMTEXT NULL,
                new_data MEDIUMTEXT NULL,
                created_at DATETIME NULL,
                KEY idx_audit_created_at (created_at),
                KEY idx_audit_module_action (module_name, action_name),
                KEY idx_audit_reference (reference_table, reference_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8"
        );
    }

    private function ensure_columns()
    {
        $columns = [
            'user_id' => "ALTER TABLE {$this->table} ADD user_id INT NULL AFTER id",
            'module_name' => "ALTER TABLE {$this->table} ADD module_name VARCHAR(100) NOT NULL DEFAULT '' AFTER user_id",
            'action_name' => "ALTER TABLE {$this->table} ADD action_name VARCHAR(100) NOT NULL DEFAULT '' AFTER module_name",
            'reference_table' => "ALTER TABLE {$this->table} ADD reference_table VARCHAR(100) NULL AFTER action_name",
            'reference_id' => "ALTER TABLE {$this->table} ADD reference_id VARCHAR(50) NULL AFTER reference_table",
            'ip_address' => "ALTER TABLE {$this->table} ADD ip_address VARCHAR(45) NULL AFTER reference_id",
            'user_agent' => "ALTER TABLE {$this->table} ADD user_agent VARCHAR(255) NULL AFTER ip_address",
            'old_data' => "ALTER TABLE {$this->table} ADD old_data MEDIUMTEXT NULL AFTER user_agent",
            'new_data' => "ALTER TABLE {$this->table} ADD new_data MEDIUMTEXT NULL AFTER old_data",
            'created_at' => "ALTER TABLE {$this->table} ADD created_at DATETIME NULL AFTER new_data",
        ];

        foreach ($columns as $field => $sql) {
            if (!$this->db->field_exists($field, $this->table)) {
                $this->db->query($sql);
            }
        }
    }
}
