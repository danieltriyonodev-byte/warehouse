<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'form_validation', 'Warehouse_acl']);
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->warehouse_acl->require_permission('master.category.manage');
        $this->load->model('warehouse/M_category', 'category');
    }

    public function index()
    {
        $filters = [
            'q' => $this->input->get('q', true),
            'status' => $this->input->get('status', true),
        ];
        $this->render('warehouse/categories/index', [
            'title' => 'Master Kategori Barang',
            'rows' => $this->category->list_all($filters),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        $this->render('warehouse/categories/form', [
            'title' => 'Tambah Kategori Barang',
            'mode' => 'create',
            'row' => null,
        ]);
    }

    public function store()
    {
        $this->validate_row();
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/categories/create');
            return;
        }

        $result = $this->category->create($this->payload());
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/categories' : 'warehouse/categories/create');
    }

    public function edit($id)
    {
        $row = $this->category->find($id);
        if (!$row) { show_404(); return; }
        $this->render('warehouse/categories/form', [
            'title' => 'Edit Kategori Barang',
            'mode' => 'edit',
            'row' => $row,
        ]);
    }

    public function update($id)
    {
        $row = $this->category->find($id);
        if (!$row) { show_404(); return; }
        $this->validate_row($id);
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/categories/edit/' . $id);
            return;
        }

        $result = $this->category->update($id, $this->payload());
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/categories' : 'warehouse/categories/edit/' . $id);
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { show_error('Invalid method', 405); return; }
        $result = $this->category->soft_delete($id);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/categories');
    }

    private function validate_row($id = null)
    {
        $code_rule = 'required|trim|max_length[50]';
        if (!$id) { $code_rule .= '|is_unique[' . $this->category->table() . '.category_code]'; }
        $this->form_validation->set_rules('category_code', 'Kode kategori', $code_rule);
        $this->form_validation->set_rules('category_name', 'Nama kategori', 'required|trim|max_length[150]');
    }

    private function payload()
    {
        $payload = [
            'category_code' => strtoupper(trim((string) $this->input->post('category_code', true))),
            'category_name' => trim((string) $this->input->post('category_name', true)),
            'status' => $this->input->post('status', true) ?: 'active',
        ];
        $payload['description'] = trim((string) $this->input->post('description', true));
        return $payload;
    }

    private function render($view, $data)
    {
        $this->load->view('warehouse/layouts/header', $data);
        $this->load->view('warehouse/layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('warehouse/layouts/footer', $data);
    }
}
