<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'form_validation', 'Warehouse_acl']);
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->warehouse_acl->require_permission('master.customer.manage');
        $this->load->model('warehouse/M_customer', 'customer');
    }

    public function index()
    {
        $filters = [
            'q' => $this->input->get('q', true),
            'status' => $this->input->get('status', true),
        ];

        $data = [
            'title' => 'Master Customer / User Barang',
            'rows' => $this->customer->list_all($filters),
            'filters' => $filters,
        ];
        $this->render('warehouse/customers/index', $data);
    }

    public function create()
    {
        $this->render('warehouse/customers/form', [
            'title' => 'Tambah Customer',
            'mode' => 'create',
            'row' => null,
        ]);
    }

    public function store()
    {
        $this->validate_customer();
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/customers/create');
            return;
        }

        $payload = $this->payload();
        $payload['created_by'] = warehouse_user_id();
        $result = $this->customer->create($payload);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/customers' : 'warehouse/customers/create');
    }

    public function edit($id)
    {
        $row = $this->customer->find($id);
        if (!$row) { show_404(); return; }
        $this->render('warehouse/customers/form', [
            'title' => 'Edit Customer',
            'mode' => 'edit',
            'row' => $row,
        ]);
    }

    public function update($id)
    {
        $row = $this->customer->find($id);
        if (!$row) { show_404(); return; }
        $this->validate_customer($id);
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/customers/edit/' . $id);
            return;
        }

        $payload = $this->payload();
        $payload['updated_by'] = warehouse_user_id();
        $result = $this->customer->update($id, $payload);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/customers' : 'warehouse/customers/edit/' . $id);
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { show_error('Invalid method', 405); return; }
        $result = $this->customer->soft_delete($id);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/customers');
    }

    private function validate_customer($id = null)
    {
        $code_rule = 'required|trim|max_length[50]';
        if (!$id) { $code_rule .= '|is_unique[warehouse_customers.customer_code]'; }
        $this->form_validation->set_rules('customer_code', 'Kode customer', $code_rule);
        $this->form_validation->set_rules('customer_name', 'Nama customer', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[150]');
    }

    private function payload()
    {
        return [
            'customer_code' => strtoupper(trim((string) $this->input->post('customer_code', true))),
            'customer_name' => trim((string) $this->input->post('customer_name', true)),
            'contact_person' => trim((string) $this->input->post('contact_person', true)),
            'phone' => trim((string) $this->input->post('phone', true)),
            'email' => trim((string) $this->input->post('email', true)),
            'address' => trim((string) $this->input->post('address', true)),
            'status' => $this->input->post('status', true) ?: 'active',
            'notes' => trim((string) $this->input->post('notes', true)),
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
