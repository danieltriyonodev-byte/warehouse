<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Items extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'form_validation', 'Warehouse_acl']);
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->warehouse_acl->require_permission('master.item.manage');
        $this->load->model('warehouse/M_item', 'item');
        $this->load->model('warehouse/M_category', 'category');
        $this->load->model('warehouse/M_unit', 'unit');
        $this->load->model('warehouse/M_location', 'location');
        $this->load->model('warehouse/M_low_stock_notification', 'low_stock_notification');
    }

    public function index()
    {
        $filters = [
            'q' => $this->input->get('q', true),
            'status' => $this->input->get('status', true),
            'category_id' => $this->input->get('category_id', true),
        ];

        $data = [
            'title' => 'Master Barang',
            'items' => $this->item->list_all($filters),
            'categories' => $this->category->active_options(),
            'filters' => $filters,
        ];
        $this->render('warehouse/items/index', $data);
    }

    public function create()
    {
        $data = $this->form_data('Tambah Barang');
        $data['mode'] = 'create';
        $data['row'] = null;
        $this->render('warehouse/items/form', $data);
    }

    public function store()
    {
        $this->validate_item();
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/items/create');
            return;
        }

        $payload = $this->payload();
        $payload['created_by'] = warehouse_user_id();
        $result = $this->item->create($payload);

        if (!$result['success']) {
            $this->session->set_flashdata('error', $result['message']);
            redirect('warehouse/items/create');
            return;
        }

        $this->session->set_flashdata('success', 'Barang berhasil dibuat.');
        $this->low_stock_notification->notify_for_items([$result['id']], 'Minimum stock barang dibuat: ' . $payload['item_code']);
        redirect('warehouse/items');
    }

    public function edit($id)
    {
        $row = $this->item->find($id);
        if (!$row) {
            show_404();
            return;
        }

        $data = $this->form_data('Edit Barang');
        $data['mode'] = 'edit';
        $data['row'] = $row;
        $this->render('warehouse/items/form', $data);
    }

    public function update($id)
    {
        $row = $this->item->find($id);
        if (!$row) {
            show_404();
            return;
        }

        $this->validate_item($id);
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/items/edit/' . $id);
            return;
        }

        $payload = $this->payload();
        $payload['updated_by'] = warehouse_user_id();
        $result = $this->item->update($id, $payload);

        if (!$result['success']) {
            $this->session->set_flashdata('error', $result['message']);
            redirect('warehouse/items/edit/' . $id);
            return;
        }

        $this->session->set_flashdata('success', 'Barang berhasil diperbarui.');
        $this->low_stock_notification->notify_for_items([(int) $id], 'Minimum stock barang diperbarui: ' . $payload['item_code']);
        redirect('warehouse/items');
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Invalid method', 405);
            return;
        }

        $result = $this->item->soft_delete($id);
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/items');
    }

    private function form_data($title)
    {
        return [
            'title' => $title,
            'categories' => $this->category->active_options(),
            'units' => $this->unit->active_options(),
            'locations' => $this->location->active_options(),
        ];
    }

    private function validate_item($id = null)
    {
        $unique_rule = 'required|trim|max_length[80]';
        if (!$id) {
            $unique_rule .= '|is_unique[items.item_code]';
        }

        $this->form_validation->set_rules('item_code', 'Kode barang', $unique_rule);
        $this->form_validation->set_rules('item_name', 'Nama barang', 'required|trim|max_length[200]');
        $this->form_validation->set_rules('unit_id', 'Satuan', 'required|integer');
        $this->form_validation->set_rules('minimum_stock', 'Minimum stock', 'numeric');
    }

    private function payload()
    {
        return [
            'item_code' => strtoupper(trim((string) $this->input->post('item_code', true))),
            'item_name' => trim((string) $this->input->post('item_name', true)),
            'category_id' => $this->input->post('category_id') ?: null,
            'unit_id' => (int) $this->input->post('unit_id'),
            'default_location_id' => $this->input->post('default_location_id') ?: null,
            'is_serialized' => $this->input->post('is_serialized') ? 1 : 0,
            'allow_mac_address' => $this->input->post('allow_mac_address') ? 1 : 0,
            'minimum_stock' => warehouse_decimal($this->input->post('minimum_stock') ?: 0),
            'description' => trim((string) $this->input->post('description', true)),
            'status' => $this->input->post('status', true) ?: 'active',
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
