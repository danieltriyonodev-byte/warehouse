<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'form_validation', 'Warehouse_acl']);
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->warehouse_acl->require_permission('admin.user.manage');
        $this->load->model('warehouse/M_user', 'user_model');
        $this->load->model('warehouse/M_role', 'role_model');
        $this->load->model('warehouse/M_customer', 'customer_model');
    }

    public function index()
    {
        $filters = [
            'q' => $this->input->get('q', true),
            'status' => $this->input->get('status', true),
            'role_id' => $this->input->get('role_id', true),
            'company_side' => $this->input->get('company_side', true),
        ];
        $this->render('warehouse/users/index', [
            'title' => 'Manajemen User',
            'rows' => $this->user_model->list_all($filters),
            'roles' => $this->role_model->active_options(),
            'customers' => $this->customer_model->active_options(),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        $this->render('warehouse/users/form', [
            'title' => 'Tambah User',
            'mode' => 'create',
            'row' => null,
            'roles' => $this->role_model->active_options(),
            'customers' => $this->customer_model->active_options(),
        ]);
    }

    public function store()
    {
        $this->validate_user();
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/users/create');
            return;
        }
        if (!$this->validate_owner_customer('warehouse/users/create')) {
            return;
        }

        $payload = $this->payload();
        $payload['password_hash'] = password_hash((string) $this->input->post('password', false), PASSWORD_DEFAULT);
        $result = $this->user_model->create($payload);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/users' : 'warehouse/users/create');
    }

    public function edit($id)
    {
        $row = $this->user_model->find($id);
        if (!$row) { show_404(); return; }
        $this->render('warehouse/users/form', [
            'title' => 'Edit User',
            'mode' => 'edit',
            'row' => $row,
            'roles' => $this->role_model->active_options(),
            'customers' => $this->customer_model->active_options(),
        ]);
    }

    public function update($id)
    {
        $row = $this->user_model->find($id);
        if (!$row) { show_404(); return; }
        $this->validate_user($id);
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/users/edit/' . $id);
            return;
        }
        if (!$this->validate_owner_customer('warehouse/users/edit/' . $id)) {
            return;
        }

        $payload = $this->payload();
        $new_password = (string) $this->input->post('password', false);
        if ($new_password !== '') {
            $payload['password_hash'] = password_hash($new_password, PASSWORD_DEFAULT);
        }

        $result = $this->user_model->update($id, $payload);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/users' : 'warehouse/users/edit/' . $id);
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { show_error('Invalid method', 405); return; }
        if ((int) $id === (int) warehouse_user_id()) {
            $this->session->set_flashdata('error', 'User yang sedang login tidak boleh dihapus.');
            redirect('warehouse/users');
            return;
        }
        $result = $this->user_model->soft_delete($id);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/users');
    }

    private function validate_user($id = null)
    {
        $username_rule = 'required|trim|max_length[80]';
        $email_rule = 'trim|valid_email|max_length[150]';
        if (!$id) {
            $username_rule .= '|is_unique[app_users.username]';
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        } else {
            $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
        }
        $this->form_validation->set_rules('full_name', 'Nama lengkap', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('username', 'Username', $username_rule);
        $this->form_validation->set_rules('email', 'Email', $email_rule);
        $this->form_validation->set_rules('role_id', 'Role', 'required|integer');
        $this->form_validation->set_rules('company_side', 'Pihak perusahaan', 'required|in_list[MANAGER,OWNER]');
    }

    private function payload()
    {
        return [
            'role_id' => (int) $this->input->post('role_id'),
            'company_side' => $this->input->post('company_side', true) === 'OWNER' ? 'OWNER' : 'MANAGER',
            'customer_id' => $this->input->post('company_side', true) === 'OWNER' ? ((int) $this->input->post('customer_id') ?: null) : null,
            'position_title' => trim((string) $this->input->post('position_title', true)) ?: null,
            'full_name' => trim((string) $this->input->post('full_name', true)),
            'username' => trim((string) $this->input->post('username', true)),
            'email' => trim((string) $this->input->post('email', true)) ?: null,
            'phone' => trim((string) $this->input->post('phone', true)),
            'status' => $this->input->post('status', true) ?: 'active',
        ];
    }

    private function validate_owner_customer($redirect_to)
    {
        if ($this->input->post('company_side', true) === 'OWNER' && !(int) $this->input->post('customer_id')) {
            $this->session->set_flashdata('error', 'User pihak pemilik barang wajib dikaitkan ke customer.');
            redirect($redirect_to);
            return false;
        }
        return true;
    }

    private function render($view, $data)
    {
        $this->load->view('warehouse/layouts/header', $data);
        $this->load->view('warehouse/layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('warehouse/layouts/footer', $data);
    }
}
