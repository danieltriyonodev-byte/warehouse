<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_trails extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->load->library(['session', 'Warehouse_acl']);
        $this->warehouse_acl->require_permission('admin.role.manage');
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function index()
    {
        $filters = [
            'date_from' => $this->input->get('date_from', true),
            'date_to' => $this->input->get('date_to', true),
            'module_name' => $this->input->get('module_name', true),
            'action_name' => $this->input->get('action_name', true),
            'q' => $this->input->get('q', true),
        ];

        $this->render('warehouse/audit_trails/index', [
            'title' => 'Audit Trail',
            'filters' => $filters,
            'rows' => $this->audit_log->list_all($filters, 300),
        ]);
    }

    private function render($view, $data)
    {
        $this->load->view('warehouse/layouts/header', $data);
        $this->load->view('warehouse/layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('warehouse/layouts/footer', $data);
    }
}
