<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->load->library('session');
        $this->load->model('warehouse/M_inventory', 'inventory');
        $this->load->model('warehouse/M_customer', 'customer');
        $this->load->model('warehouse/M_item', 'item');
        $this->load->model('warehouse/M_location', 'location');
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function stock_on_hand()
    {
        $filters = $this->get_stock_filters();

        $data = [
            'title' => 'Stock On Hand',
            'filters' => $filters,
            'customers' => $this->options($this->customer),
            'items' => $this->options($this->item),
            'locations' => $this->options($this->location),
            'rows' => $this->inventory->stock_on_hand($filters),
            'summary' => $this->inventory->stock_on_hand_summary($filters),
        ];

        $this->render('warehouse/inventory/stock_on_hand', $data);
    }

    public function low_stock()
    {
        $filters = [
            'q' => $this->input->get('q', true),
            'category_id' => $this->input->get('category_id', true),
        ];

        $data = [
            'title' => 'Low Stock Warning',
            'filters' => $filters,
            'rows' => $this->inventory->low_stock_items($filters),
            'summary' => $this->inventory->low_stock_summary($filters),
        ];

        $this->render('warehouse/inventory/low_stock', $data);
    }

    public function export_stock_on_hand_csv()
    {
        $filters = $this->get_stock_filters();
        $rows = $this->inventory->stock_on_hand($filters);
        $this->audit_log->write('Inventory', 'export_stock_on_hand_csv', null, null, null, ['filters' => $filters, 'row_count' => count($rows)]);

        $this->csv_download('stock_on_hand_' . date('Ymd_His') . '.csv', [
            'Customer', 'Kode Barang', 'Nama Barang', 'Lokasi', 'Kondisi',
            'Qty Saat Ini', 'Minimum Stock', 'Status Stok', 'Last Movement'
        ], function ($output) use ($rows) {
            foreach ($rows as $row) {
                fputcsv($output, [
                    $row['customer_name'],
                    $row['item_code'],
                    $row['item_name'],
                    $row['location_name'],
                    $row['condition_status'],
                    $row['current_qty'],
                    $row['minimum_stock'],
                    $row['stock_status'],
                    $row['last_movement_at'],
                ]);
            }
        });
    }

    public function export_low_stock_csv()
    {
        $filters = [
            'q' => $this->input->get('q', true),
            'category_id' => $this->input->get('category_id', true),
        ];
        $rows = $this->inventory->low_stock_items($filters);
        $this->audit_log->write('Inventory', 'export_low_stock_csv', null, null, null, ['filters' => $filters, 'row_count' => count($rows)]);

        $this->csv_download('low_stock_warning_' . date('Ymd_His') . '.csv', [
            'Kode Barang', 'Nama Barang', 'Kategori', 'Satuan', 'Total Qty', 'Minimum Stock', 'Selisih'
        ], function ($output) use ($rows) {
            foreach ($rows as $row) {
                fputcsv($output, [
                    $row['item_code'],
                    $row['item_name'],
                    $row['category_name'],
                    $row['unit_code'],
                    $row['total_qty'],
                    $row['minimum_stock'],
                    $row['stock_gap'],
                ]);
            }
        });
    }

    private function get_stock_filters()
    {
        return [
            'customer_id' => $this->input->get('customer_id', true),
            'item_id' => $this->input->get('item_id', true),
            'location_id' => $this->input->get('location_id', true),
            'condition_status' => $this->input->get('condition_status', true),
            'low_stock_only' => $this->input->get('low_stock_only', true),
            'q' => $this->input->get('q', true),
        ];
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

    private function csv_download($filename, $headers, $callback)
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);
        $callback($output);
        fclose($output);
        exit;
    }

    private function render($view, $data = [])
    {
        $this->load->view('warehouse/layouts/header', $data);
        $this->load->view('warehouse/layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('warehouse/layouts/footer', $data);
    }
}
