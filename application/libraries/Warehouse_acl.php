<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warehouse_acl
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->library('session');
        $this->CI->load->helper('url');
    }

    public function user()
    {
        if (!$this->is_logged_in()) {
            return null;
        }

        return [
            'id'          => (int) $this->CI->session->userdata('user_id'),
            'full_name'   => $this->CI->session->userdata('full_name'),
            'username'    => $this->CI->session->userdata('username'),
            'email'       => $this->CI->session->userdata('email'),
            'role_id'     => (int) $this->CI->session->userdata('role_id'),
            'role_code'   => $this->CI->session->userdata('role_code'),
            'role_name'   => $this->CI->session->userdata('role_name'),
            'company_side' => $this->CI->session->userdata('company_side') ?: 'MANAGER',
            'customer_id' => $this->CI->session->userdata('customer_id'),
            'position_title' => $this->CI->session->userdata('position_title'),
            'permissions' => $this->permissions(),
        ];
    }

    public function is_logged_in()
    {
        return (bool) $this->CI->session->userdata('is_logged_in');
    }

    public function require_login()
    {
        if (!$this->is_logged_in()) {
            redirect('auth/login');
            exit;
        }
    }

    public function permissions()
    {
        $permissions = $this->CI->session->userdata('permissions');
        return is_array($permissions) ? $permissions : [];
    }

    public function can($permission_code)
    {
        if ($this->CI->session->userdata('role_code') === 'SUPERADMIN') {
            return true;
        }

        return in_array($permission_code, $this->permissions(), true);
    }

    public function require_permission($permission_code)
    {
        $this->require_login();

        if (!$this->can($permission_code)) {
            redirect('auth/denied');
            exit;
        }
    }
}
