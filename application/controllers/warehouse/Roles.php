<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Roles extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'form_validation', 'Warehouse_acl']);
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->warehouse_acl->require_permission('admin.role.manage');
        $this->load->model('warehouse/M_role', 'role_model');
    }

    public function index()
    {
        $this->render('warehouse/roles/index', [
            'title' => 'Role & Permission',
            'rows' => $this->role_model->list_all(),
        ]);
    }

    public function create()
    {
        $this->render('warehouse/roles/form', [
            'title' => 'Tambah Role',
            'mode' => 'create',
            'row' => null,
        ]);
    }

    public function store()
    {
        $this->validate_role();
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/roles/create');
            return;
        }

        $result = $this->role_model->create($this->payload());
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/roles' : 'warehouse/roles/create');
    }

    public function edit($id)
    {
        $row = $this->role_model->find($id);
        if (!$row) { show_404(); return; }
        $this->render('warehouse/roles/form', [
            'title' => 'Edit Role',
            'mode' => 'edit',
            'row' => $row,
        ]);
    }

    public function update($id)
    {
        $row = $this->role_model->find($id);
        if (!$row) { show_404(); return; }
        $this->validate_role($id);
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/roles/edit/' . $id);
            return;
        }

        $result = $this->role_model->update($id, $this->payload());
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/roles' : 'warehouse/roles/edit/' . $id);
    }

    public function permissions($id)
    {
        $row = $this->role_model->find($id);
        if (!$row) { show_404(); return; }
        $this->render('warehouse/roles/permissions', [
            'title' => 'Permission Role: ' . $row['role_name'],
            'row' => $row,
            'modules' => $this->role_model->permissions_grouped(),
            'selected' => $this->role_model->role_permission_ids($id),
        ]);
    }

    public function update_permissions($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { show_error('Invalid method', 405); return; }
        $row = $this->role_model->find($id);
        if (!$row) { show_404(); return; }
        $permission_ids = $this->input->post('permission_ids');
        $permission_ids = is_array($permission_ids) ? $permission_ids : [];
        $result = $this->role_model->sync_permissions($id, $permission_ids);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/roles/permissions/' . $id);
    }

    private function validate_role($id = null)
    {
        $code_rule = 'required|trim|max_length[50]';
        if (!$id) { $code_rule .= '|is_unique[app_roles.role_code]'; }
        $this->form_validation->set_rules('role_code', 'Kode role', $code_rule);
        $this->form_validation->set_rules('role_name', 'Nama role', 'required|trim|max_length[100]');
    }

    private function payload()
    {
        return [
            'role_code' => strtoupper(trim((string) $this->input->post('role_code', true))),
            'role_name' => trim((string) $this->input->post('role_name', true)),
            'description' => trim((string) $this->input->post('description', true)),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        ];
    }

    private function render($view, $data)
    {
        $this->load->view('warehouse/layouts/header', $data);
        $this->load->view('warehouse/layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('warehouse/layouts/footer', $data);
    }
}
