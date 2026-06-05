<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->load->library('session');
        $this->load->model('warehouse/M_report', 'report');
        $this->load->model('warehouse/M_customer', 'customer');
        $this->load->model('warehouse/M_item', 'item');
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function index()
    {
        $filters = $this->get_filters();

        $data = [
            'title' => 'Laporan Warehouse',
            'filters' => $filters,
            'customers' => $this->options($this->customer),
            'items' => $this->options($this->item),
            'transactions' => $this->report->transaction_report($filters),
            'stock_rows' => $this->report->stock_report($filters),
            'weekly_summary' => $this->report->weekly_summary($filters),
            'used_pickup_rows' => $this->report->used_pickup_report($filters),
        ];

        $this->render('warehouse/reports/index', $data);
    }

    public function export_csv()
    {
        $this->export_transactions_csv();
    }

    public function export_transactions_csv()
    {
        $filters = $this->get_filters();
        $rows = $this->report->transaction_report($filters);
        $this->audit_log->write('Reports', 'export_transactions_csv', null, null, null, ['filters' => $filters, 'row_count' => count($rows)]);

        $this->csv_download('warehouse_transaction_report_' . date('Ymd_His') . '.csv', [
            'Tanggal', 'No Transaksi', 'Tipe', 'Customer', 'Barang', 'Lokasi',
            'Kondisi', 'IN', 'OUT', 'Stok Before', 'Stok After', 'Pihak Serah', 'Pihak Terima', 'Keterangan'
        ], function ($output) use ($rows) {
            foreach ($rows as $row) {
                fputcsv($output, [
                    $row['trx_date'],
                    $row['trx_no'],
                    $row['trx_type'],
                    $row['customer_name'],
                    $row['item_name_snapshot'],
                    $row['location_name'],
                    $row['condition_status'],
                    $row['qty_in'],
                    $row['qty_out'],
                    $row['stock_before'],
                    $row['stock_after'],
                    $row['giver_name'],
                    $row['receiver_name'],
                    $row['remarks'],
                ]);
            }
        });
    }

    public function export_stock_csv()
    {
        $filters = $this->get_filters();
        $rows = $this->report->stock_report($filters);
        $this->audit_log->write('Reports', 'export_stock_csv', null, null, null, ['filters' => $filters, 'row_count' => count($rows)]);

        $this->csv_download('warehouse_stock_report_' . date('Ymd_His') . '.csv', [
            'Customer', 'Kode Barang', 'Nama Barang', 'Lokasi', 'Kondisi', 'Qty Saat Ini', 'Minimum Stock', 'Last Movement'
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
                    $row['last_movement_at'],
                ]);
            }
        });
    }

    private function get_filters()
    {
        return [
            'date_from' => $this->input->get('date_from', true),
            'date_to' => $this->input->get('date_to', true),
            'customer_id' => $this->input->get('customer_id', true),
            'item_id' => $this->input->get('item_id', true),
            'trx_type' => $this->input->get('trx_type', true),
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
