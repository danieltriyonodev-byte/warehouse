<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Weekly_reports extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url','form','warehouse']);
        $this->load->library('session');
        $this->load->model('warehouse/M_weekly_report', 'weekly_report');
        $this->load->model('warehouse/M_customer', 'customer');
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function weekly()
    {
        $filters = $this->filters();
        $data = $this->build_weekly_data($filters);
        $this->render('warehouse/weekly_reports/weekly', $data);
    }

    public function weekly_print()
    {
        $filters = $this->filters();
        $data = $this->build_weekly_data($filters);
        $this->audit_log->write('Weekly Reports', 'print_weekly', null, null, null, ['filters' => $filters, 'row_count' => count($data['summary'])]);
        $this->load->view('warehouse/weekly_reports/weekly_print', $data);
    }

    public function weekly_csv()
    {
        $filters = $this->filters();
        $data = $this->build_weekly_data($filters);
        $this->audit_log->write('Weekly Reports', 'export_weekly_csv', null, null, null, ['filters' => $filters, 'row_count' => count($data['summary'])]);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="weekly_report_' . date('Ymd_His') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Item Code','Item Name','Location','Condition','Opening','IN','OUT','Closing']);
        foreach ($data['summary'] as $row) {
            fputcsv($out, [$row['item_code'],$row['item_name'],$row['location_name'],$row['condition_status'],$row['opening_qty'],$row['total_in'],$row['total_out'],$row['closing_qty']]);
        }
        fclose($out);
    }

    public function friday_pickup()
    {
        $filters = $this->filters();
        $data = $this->build_friday_data($filters);
        $this->render('warehouse/weekly_reports/friday_pickup', $data);
    }

    public function friday_pickup_csv()
    {
        $filters = $this->filters();
        $data = $this->build_friday_data($filters);
        $this->audit_log->write('Weekly Reports', 'export_friday_pickup_csv', null, null, null, ['filters' => $filters, 'row_count' => count($data['pickups'])]);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="friday_pickup_' . date('Ymd_His') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['No Transaksi','Tanggal','Customer','Pihak Serah','Pihak Terima','Referensi','Catatan']);
        foreach ($data['pickups'] as $row) {
            fputcsv($out, [$row['trx_no'],$row['trx_date'],$row['customer_name'],$row['giver_name'],$row['receiver_name'],$row['reference_no'],$row['notes']]);
        }
        fclose($out);
    }

    private function filters()
    {
        $today = date('Y-m-d');
        $monday = date('Y-m-d', strtotime('monday this week'));
        return [
            'customer_id' => $this->input->get('customer_id', true),
            'date_from' => $this->input->get('date_from', true) ?: $monday,
            'date_to' => $this->input->get('date_to', true) ?: $today,
        ];
    }

    private function build_weekly_data($filters)
    {
        $summary = [];
        $transactions = [];
        if (!empty($filters['customer_id'])) {
            $summary = $this->weekly_report->movement_summary($filters['customer_id'], $filters['date_from'], $filters['date_to']);
            $transactions = $this->weekly_report->transactions($filters['customer_id'], $filters['date_from'], $filters['date_to']);
        }
        return [
            'title' => 'Laporan Mingguan Customer',
            'filters' => $filters,
            'customers' => $this->options($this->customer),
            'summary' => $summary,
            'transactions' => $transactions,
        ];
    }

    private function build_friday_data($filters)
    {
        $pickups = [];
        if (!empty($filters['customer_id'])) {
            $pickups = $this->weekly_report->friday_pickups($filters['customer_id'], $filters['date_from'], $filters['date_to']);
        }
        return [
            'title' => 'Laporan Pengambilan Barang Bekas Jumat',
            'filters' => $filters,
            'customers' => $this->options($this->customer),
            'pickups' => $pickups,
        ];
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
