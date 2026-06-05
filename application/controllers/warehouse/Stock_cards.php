<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock_cards extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->load->library('session');
        $this->load->model('warehouse/M_stock_card', 'stock_card');
        $this->load->model('warehouse/M_customer', 'customer');
        $this->load->model('warehouse/M_item', 'item');
    }

    public function index()
    {
        $filters = [
            'date_from' => $this->input->get('date_from', true),
            'date_to' => $this->input->get('date_to', true),
            'customer_id' => $this->input->get('customer_id', true),
            'item_id' => $this->input->get('item_id', true),
            'trx_type' => $this->input->get('trx_type', true),
        ];

        $data = [
            'title' => 'Stock Card',
            'filters' => $filters,
            'customers' => $this->options($this->customer),
            'items' => $this->options($this->item),
            'ledgers' => $this->stock_card->list_ledgers($filters),
        ];

        $this->render('warehouse/stock_cards/index', $data);
    }

    private function options($model)
    {
        if (method_exists($model, 'active_options')) {
            return $model->active_options();
        }
        if (method_exists($model, 'active_dropdown')) {
            return $model->active_dropdown();
        }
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
