<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class System_health extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url','warehouse']);
        $this->load->library(['session', 'Warehouse_acl']);
        $this->warehouse_acl->require_permission('admin.role.manage');
    }

    public function index()
    {
        $checks = [];
        $checks[] = $this->check_folder('Signature Upload', FCPATH . 'uploads/warehouse/signatures/');
        $checks[] = $this->check_folder('Attachment Upload', FCPATH . 'uploads/warehouse/attachments/');
        $checks[] = $this->check_folder('CI Logs', APPPATH . 'logs/');
        $checks[] = $this->check_database();
        $checks[] = $this->check_environment();
        $checks[] = $this->check_encryption_key();
        $checks[] = $this->check_cookie_security();
        $checks[] = $this->check_csrf();
        $checks[] = $this->check_upload_htaccess();

        $data = ['title' => 'System Health', 'checks' => $checks];
        $this->load->view('warehouse/layouts/header', $data);
        $this->load->view('warehouse/layouts/sidebar', $data);
        $this->load->view('warehouse/system_health/index', $data);
        $this->load->view('warehouse/layouts/footer', $data);
    }

    private function check_folder($name, $path)
    {
        return [
            'name' => $name,
            'target' => $path,
            'status' => is_dir($path) && is_writable($path) ? 'OK' : 'FAILED',
            'message' => is_dir($path) ? (is_writable($path) ? 'Writable' : 'Not writable') : 'Folder missing',
        ];
    }

    private function check_database()
    {
        try {
            $row = $this->db->query('SELECT 1 AS ok')->row_array();
            return ['name' => 'Database', 'target' => 'MySQL', 'status' => !empty($row['ok']) ? 'OK' : 'FAILED', 'message' => 'Connection tested'];
        } catch (Exception $e) {
            return ['name' => 'Database', 'target' => 'MySQL', 'status' => 'FAILED', 'message' => $e->getMessage()];
        }
    }

    private function check_environment()
    {
        return [
            'name' => 'Environment',
            'target' => 'CI_ENV',
            'status' => ENVIRONMENT === 'production' ? 'OK' : 'WARNING',
            'message' => 'Current: ' . ENVIRONMENT,
        ];
    }

    private function check_encryption_key()
    {
        $key = (string) $this->config->item('encryption_key');
        $placeholder = $key === 'warehouse-mini-erp-change-this-key-2026';

        return [
            'name' => 'Encryption Key',
            'target' => 'WAREHOUSE_ENCRYPTION_KEY',
            'status' => (!$placeholder && strlen($key) >= 32) ? 'OK' : 'WARNING',
            'message' => $placeholder ? 'Use a unique secret in production' : 'Configured',
        ];
    }

    private function check_cookie_security()
    {
        $secure = (bool) $this->config->item('cookie_secure');
        $httponly = (bool) $this->config->item('cookie_httponly');

        return [
            'name' => 'Cookie Security',
            'target' => 'cookie_secure / cookie_httponly',
            'status' => $httponly ? ($secure ? 'OK' : 'WARNING') : 'FAILED',
            'message' => 'HttpOnly=' . ($httponly ? 'yes' : 'no') . ', Secure=' . ($secure ? 'yes' : 'no'),
        ];
    }

    private function check_csrf()
    {
        $enabled = (bool) $this->config->item('csrf_protection');

        return [
            'name' => 'CSRF Protection',
            'target' => 'WAREHOUSE_CSRF_PROTECTION',
            'status' => $enabled ? 'OK' : 'WARNING',
            'message' => $enabled ? 'Enabled' : 'Disabled; same-origin POST guard is active',
        ];
    }

    private function check_upload_htaccess()
    {
        $paths = [
            FCPATH . 'uploads/warehouse/.htaccess',
            FCPATH . 'uploads/warehouse/attachments/.htaccess',
            FCPATH . 'uploads/warehouse/signatures/.htaccess',
        ];
        foreach ($paths as $path) {
            if (!is_file($path)) {
                return ['name' => 'Upload Execution Guard', 'target' => 'uploads/.htaccess', 'status' => 'FAILED', 'message' => 'Missing: ' . $path];
            }
        }

        return ['name' => 'Upload Execution Guard', 'target' => 'uploads/.htaccess', 'status' => 'OK', 'message' => 'Script execution denied by Apache rules'];
    }
}
