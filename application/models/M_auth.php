<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_auth extends CI_Model
{
    public function attempt_login($username, $password)
    {
        $user = $this->db
            ->select('u.*, r.role_code, r.role_name')
            ->from('app_users u')
            ->join('app_roles r', 'r.id = u.role_id', 'left')
            ->group_start()
                ->where('u.username', $username)
                ->or_where('u.email', $username)
            ->group_end()
            ->where('u.deleted_at IS NULL', null, false)
            ->limit(1)
            ->get()
            ->row_array();

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Username atau password tidak sesuai.',
            ];
        }

        if ($user['status'] !== 'active') {
            return [
                'success' => false,
                'message' => 'Akun tidak aktif atau terkunci.',
            ];
        }

        if (!password_verify($password, $user['password_hash'])) {
            return [
                'success' => false,
                'message' => 'Username atau password tidak sesuai.',
            ];
        }

        $permissions = $this->get_permissions((int) $user['role_id']);

        $this->db
            ->where('id', (int) $user['id'])
            ->update('app_users', [
                'last_login_at' => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);

        return [
            'success' => true,
            'session' => [
                'user_id'      => (int) $user['id'],
                'role_id'      => (int) $user['role_id'],
                'role_code'    => $user['role_code'],
                'role_name'    => $user['role_name'],
                'company_side' => isset($user['company_side']) ? $user['company_side'] : 'MANAGER',
                'customer_id'  => isset($user['customer_id']) ? (int) $user['customer_id'] : null,
                'position_title' => isset($user['position_title']) ? $user['position_title'] : null,
                'full_name'    => $user['full_name'],
                'username'     => $user['username'],
                'email'        => $user['email'],
                'permissions'  => $permissions,
                'is_logged_in' => true,
            ],
        ];
    }

    public function get_permissions($role_id)
    {
        $rows = $this->db
            ->select('p.permission_code')
            ->from('app_role_permissions rp')
            ->join('app_permissions p', 'p.id = rp.permission_id')
            ->where('rp.role_id', $role_id)
            ->get()
            ->result_array();

        $permissions = [];
        foreach ($rows as $row) {
            $permissions[] = $row['permission_code'];
        }

        return $permissions;
    }
}
