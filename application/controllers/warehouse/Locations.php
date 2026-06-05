<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Locations extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'form_validation', 'Warehouse_acl']);
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->warehouse_acl->require_permission('master.location.manage');
        $this->load->model('warehouse/M_location', 'location');
    }

    public function index()
    {
        $filters = [
            'q' => $this->input->get('q', true),
            'status' => $this->input->get('status', true),
        ];
        $this->render('warehouse/locations/index', [
            'title' => 'Master Lokasi / Rak',
            'rows' => $this->location->list_all($filters),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        $this->render('warehouse/locations/form', [
            'title' => 'Tambah Lokasi / Rak',
            'mode' => 'create',
            'row' => null,
        ]);
    }

    public function store()
    {
        $this->validate_row();
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/locations/create');
            return;
        }

        $result = $this->location->create($this->payload());
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/locations' : 'warehouse/locations/create');
    }

    public function edit($id)
    {
        $row = $this->location->find($id);
        if (!$row) { show_404(); return; }
        $this->render('warehouse/locations/form', [
            'title' => 'Edit Lokasi / Rak',
            'mode' => 'edit',
            'row' => $row,
        ]);
    }

    public function update($id)
    {
        $row = $this->location->find($id);
        if (!$row) { show_404(); return; }
        $this->validate_row($id);
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/locations/edit/' . $id);
            return;
        }

        $result = $this->location->update($id, $this->payload());
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect($result['success'] ? 'warehouse/locations' : 'warehouse/locations/edit/' . $id);
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') { show_error('Invalid method', 405); return; }
        $result = $this->location->soft_delete($id);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/locations');
    }

    private function validate_row($id = null)
    {
        $code_rule = 'required|trim|max_length[50]';
        if (!$id) { $code_rule .= '|is_unique[' . $this->location->table() . '.location_code]'; }
        $this->form_validation->set_rules('location_code', 'Kode lokasi', $code_rule);
        $this->form_validation->set_rules('location_name', 'Nama lokasi', 'required|trim|max_length[150]');
    }

    private function payload()
    {
        $payload = [
            'location_code' => strtoupper(trim((string) $this->input->post('location_code', true))),
            'location_name' => trim((string) $this->input->post('location_name', true)),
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
