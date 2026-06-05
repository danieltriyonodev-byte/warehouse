<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock_opname extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url','form','warehouse']);
        $this->load->library(['session', 'Warehouse_acl']);
        $this->load->model('warehouse/M_stock_opname', 'stock_opname');
        $this->load->model('warehouse/M_stock_transaction', 'stock_transaction');
        $this->load->model('warehouse/M_customer', 'customer');
        $this->load->model('warehouse/M_item', 'item');
        $this->load->model('warehouse/M_location', 'location');
        $this->load->model('warehouse/M_low_stock_notification', 'low_stock_notification');
    }

    public function index()
    {
        $this->warehouse_acl->require_permission('stock.opname.view');
        $filters = [
            'date_from' => $this->input->get('date_from', true),
            'date_to' => $this->input->get('date_to', true),
            'customer_id' => $this->input->get('customer_id', true),
            'status' => $this->input->get('status', true),
        ];
        $this->render('warehouse/stock_opname/index', [
            'title' => 'Stock Opname',
            'filters' => $filters,
            'customers' => $this->options($this->customer),
            'documents' => $this->stock_opname->list_documents('OPNAME', $filters),
        ]);
    }

    public function create()
    {
        $this->warehouse_acl->require_permission('stock.opname.create');
        $this->render('warehouse/stock_opname/create', [
            'title' => 'Buat Stock Opname',
            'customers' => $this->options($this->customer),
            'items' => $this->options($this->item),
            'locations' => $this->options($this->location),
        ]);
    }

    public function store()
    {
        $this->warehouse_acl->require_permission('stock.opname.create');
        if (strtoupper($this->input->method()) !== 'POST') { show_404(); }
        $header = [
            'trx_date' => $this->input->post('trx_date', true),
            'customer_id' => $this->input->post('customer_id', true),
            'giver_name' => $this->session->userdata('full_name') ?: 'Stock Opname',
            'receiver_name' => 'Warehouse',
            'reference_no' => $this->input->post('reference_no', true),
            'notes' => $this->input->post('notes', true),
        ];
        $result = $this->stock_opname->create_opname($header, $this->build_items('physical_qty'));
        if (!$result['success']) {
            $this->session->set_flashdata('error', $result['message']);
            redirect('warehouse/stock-opname/create');
            return;
        }
        $this->session->set_flashdata('success', 'Stock opname berhasil disubmit untuk approval: ' . $result['trx_no']);
        redirect('warehouse/transactions/detail/' . $result['transaction_id']);
    }

    public function approve($id, $stage)
    {
        if (strtoupper($this->input->method()) !== 'POST') { show_404(); }
        $stage = strtoupper((string)$stage);
        $this->warehouse_acl->require_permission($stage === 'OWNER' ? 'stock.opname.approve_owner' : 'stock.opname.approve_internal');
        $result = $this->stock_opname->approve((int)$id, $stage, $this->input->post('approval_note', true));
        if ($result['success'] && $stage === 'OWNER') {
            $this->low_stock_notification->notify_for_items($result['affected_item_ids'] ?? [], 'Stock opname approved ID ' . (int)$id);
        }
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/transactions/detail/' . (int)$id);
    }

    public function reject($id, $stage)
    {
        if (strtoupper($this->input->method()) !== 'POST') { show_404(); }
        $stage = strtoupper((string)$stage);
        $this->warehouse_acl->require_permission($stage === 'OWNER' ? 'stock.opname.approve_owner' : 'stock.opname.approve_internal');
        $result = $this->stock_opname->reject((int)$id, $stage, $this->input->post('approval_note', true));
        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/transactions/detail/' . (int)$id);
    }

    private function build_items($qty_field)
    {
        $item_ids = $this->input->post('item_id');
        $location_ids = $this->input->post('location_id');
        $conditions = $this->input->post('condition_status');
        $qtys = $this->input->post($qty_field);
        $remarks = $this->input->post('remarks');
        $items = [];
        foreach ((array)$item_ids as $i => $item_id) {
            if (!$item_id) { continue; }
            $items[] = [
                'item_id' => $item_id,
                'location_id' => isset($location_ids[$i]) ? $location_ids[$i] : null,
                'condition_status' => isset($conditions[$i]) ? $conditions[$i] : 'new',
                $qty_field => isset($qtys[$i]) ? $qtys[$i] : null,
                'remarks' => isset($remarks[$i]) ? $remarks[$i] : null,
            ];
        }
        return $items;
    }

    private function options($model)
    {
        if (method_exists($model, 'active_options')) { return $model->active_options(); }
        if (method_exists($model, 'active_dropdown')) { return $model->active_dropdown(); }
        return [];
    }
    private function render($view, $data = [])
    {
        $this->load->view('warehouse/layouts/header', $data);
        $this->load->view('warehouse/layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('warehouse/layouts/footer', $data);
    }
}
