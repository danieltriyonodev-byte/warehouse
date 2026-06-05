<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Units extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'form_validation', 'Warehouse_acl']);
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->warehouse_acl->require_permission('master.unit.manage');
        $this->load->model('warehouse/M_unit', 'unit');
    }

    public function index()
    {
        $filters = [
            'q' => $this->input->get('q', true),
            'status' => $this->input->get('status', true),
        ];
        $this->render('warehouse/units/index', [
            'title' => 'Master Satuan Barang',
            'rows' => $this->unit->list_all($filters),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        $this->render('warehouse/units/form', [
            'title' => 'Tambah Satuan Barang',
            'mode' => 'create',
            'row' => null,
        ]);
    }

    public function store()
    {
        $this->validate_row();
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/units/create');
            return;
        }

        $result = $this->unit->create($this->payload());
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/units' : 'warehouse/units/create');
    }

    public function edit($id)
    {
        $row = $this->unit->find($id);
        if (!$row) { show_404(); return; }
        $this->render('warehouse/units/form', [
            'title' => 'Edit Satuan Barang',
            'mode' => 'edit',
            'row' => $row,
        ]);
    }

    public function update($id)
    {
        $row = $this->unit->find($id);
        if (!$row) { show_404(); return; }
        $this->validate_row($id);
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/units/edit/' . $id);
            return;
        }

        $result = $this->unit->update($id, $this->payload());
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/units' : 'warehouse/units/edit/' . $id);
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { show_error('Invalid method', 405); return; }
        $result = $this->unit->soft_delete($id);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/units');
    }

    private function validate_row($id = null)
    {
        $code_rule = 'required|trim|max_length[30]';
        if (!$id) { $code_rule .= '|is_unique[' . $this->unit->table() . '.unit_code]'; }
        $this->form_validation->set_rules('unit_code', 'Kode satuan', $code_rule);
        $this->form_validation->set_rules('unit_name', 'Nama satuan', 'required|trim|max_length[80]');
    }

    private function payload()
    {
        $payload = [
            'unit_code' => strtoupper(trim((string) $this->input->post('unit_code', true))),
            'unit_name' => trim((string) $this->input->post('unit_name', true)),
            'status' => $this->input->post('status', true) ?: 'active',
        ];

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
