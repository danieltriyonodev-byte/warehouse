<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->load->library('session');
        $this->load->model('warehouse/M_dashboard', 'dashboard');
    }

    public function index()
    {
        $data = [
            'title' => 'Warehouse Dashboard',
            'summary' => $this->dashboard->summary(),
            'recent_transactions' => $this->dashboard->recent_transactions(10),
            'low_stock_items' => $this->dashboard->low_stock_items(10),
            'movement_by_day' => $this->dashboard->movement_by_day(7),
            'top_moving_items' => $this->dashboard->top_moving_items(8),
        ];

        $this->render('warehouse/dashboard/index', $data);
    }

    public function summary_json()
    {
        $payload = [
            'success' => true,
            'server_time' => warehouse_now(),
            'summary' => $this->dashboard->summary(),
            'recent_transactions' => $this->dashboard->recent_transactions(8),
            'low_stock_items' => $this->dashboard->low_stock_items(8),
            'movement_by_day' => $this->dashboard->movement_by_day(7),
        ];

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }

    private function render($view, $data = [])
    {
        $this->load->view('warehouse/layouts/header', $data);
        $this->load->view('warehouse/layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('warehouse/layouts/footer', $data);
    }
}
