<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transactions extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->load->library('session');
        $this->load->model('warehouse/M_stock_transaction', 'stock_transaction');
        $this->load->model('warehouse/M_transaction_attachment', 'transaction_attachment');
        $this->load->model('warehouse/M_customer', 'customer');
        $this->load->model('warehouse/M_item', 'item');
        $this->load->model('warehouse/M_location', 'location');
        $this->load->model('warehouse/M_low_stock_notification', 'low_stock_notification');
        $this->load->model('warehouse/M_audit_log', 'audit_log');
        $this->load->model('warehouse/M_stock_opname', 'stock_opname');
    }

    public function index()
    {
        $filters = [
            'date_from' => $this->input->get('date_from', true),
            'date_to' => $this->input->get('date_to', true),
            'trx_type' => $this->input->get('trx_type', true),
            'customer_id' => $this->input->get('customer_id', true),
            'status' => $this->input->get('status', true),
        ];

        $data = [
            'title' => 'Transaksi Warehouse',
            'filters' => $filters,
            'customers' => $this->options($this->customer),
            'transactions' => $this->stock_transaction->list_transactions($filters),
        ];

        $this->render('warehouse/transactions/index', $data);
    }

    public function create($trx_type = 'IN')
    {
        $trx_type = strtoupper($trx_type);
        if (!in_array($trx_type, ['IN', 'OUT', 'USED_PICKUP', 'RETURN'], true)) {
            show_error('Tipe transaksi tidak valid.', 400);
        }

        $data = [
            'title' => 'Buat Transaksi ' . $trx_type,
            'trx_type' => $trx_type,
            'trx_type_label' => $this->trx_type_label($trx_type),
            'trx_flow' => warehouse_trx_flow($trx_type),
            'default_condition' => $trx_type === 'USED_PICKUP' ? 'used' : 'new',
            'customers' => $this->options($this->customer),
            'items' => $this->options($this->item),
            'locations' => $this->options($this->location),
        ];

        $this->render('warehouse/transactions/create', $data);
    }

    public function store()
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
        }

        $trx_type = strtoupper((string) $this->input->post('trx_type', true));
        $header = [
            'trx_type' => $trx_type,
            'trx_date' => $this->input->post('trx_date', true),
            'customer_id' => $this->input->post('customer_id', true),
            'giver_name' => $this->input->post('giver_name', true),
            'receiver_name' => $this->input->post('receiver_name', true),
            'reference_no' => $this->input->post('reference_no', true),
            'notes' => $this->input->post('notes', true),
            'giver_signature_path' => $this->save_signature('giver_signature_data'),
            'receiver_signature_path' => $this->save_signature('receiver_signature_data'),
        ];

        $items = $this->build_items_from_post();
        $result = $this->stock_transaction->create_posted($header, $items);

        if (!$result['success']) {
            $this->session->set_flashdata('error', $result['message']);
            redirect('warehouse/transactions/create/' . $trx_type);
            return;
        }

        $upload_result = $this->transaction_attachment->save_uploads($result['transaction_id'], 'attachments');
        if (!$upload_result['success']) {
            $this->session->set_flashdata('warning', 'Transaksi berhasil, tetapi sebagian lampiran gagal: ' . $upload_result['message']);
        } else {
            $this->session->set_flashdata('success', 'Transaksi berhasil dibuat: ' . $result['trx_no']);
        }
        $this->low_stock_notification->notify_for_items($result['affected_item_ids'] ?? [], 'Transaksi ' . $result['trx_no']);

        redirect('warehouse/transactions/detail/' . $result['transaction_id']);
    }

    public function detail($id)
    {
        $transaction = $this->stock_transaction->find_with_items((int) $id);
        if (!$transaction) {
            show_404();
        }

        $data = [
            'title' => 'Detail Transaksi ' . $transaction['trx_no'],
            'transaction' => $transaction,
            'attachments' => $this->transaction_attachment->by_transaction((int) $id),
            'approval_history' => in_array($transaction['trx_type'], ['ADJUSTMENT', 'OPNAME'], true) ? $this->stock_opname->approval_history((int) $id) : [],
        ];

        $this->render('warehouse/transactions/detail', $data);
    }

    public function print_note($id)
    {
        $transaction = $this->stock_transaction->find_with_items((int) $id);
        if (!$transaction) {
            show_404();
        }

        $this->audit_log->write('Warehouse Transaction', 'print_note', 'stock_transactions', (int) $id, null, ['trx_no' => $transaction['trx_no']]);
        $this->load->view('warehouse/transactions/print_note', [
            'transaction' => $transaction,
            'attachments' => $this->transaction_attachment->by_transaction((int) $id),
        ]);
    }

    public function export_csv($id)
    {
        $transaction = $this->stock_transaction->find_with_items((int) $id);
        if (!$transaction) {
            show_404();
        }

        $filename = 'transaction_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $transaction['trx_no']) . '_' . date('Ymd_His') . '.csv';
        $this->audit_log->write('Warehouse Transaction', 'export_transaction_csv', 'stock_transactions', (int) $id, null, ['trx_no' => $transaction['trx_no']]);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        $trx_flow = warehouse_trx_flow($transaction['trx_type']);
        fputcsv($output, ['No Transaksi', $transaction['trx_no']]);
        fputcsv($output, ['Tanggal', $transaction['trx_date']]);
        fputcsv($output, ['Tipe', $transaction['trx_type']]);
        fputcsv($output, ['Status', $transaction['status']]);
        fputcsv($output, ['Alur', $trx_flow['summary']]);
        fputcsv($output, [$trx_flow['customer_label'], trim($transaction['customer_code'] . ' - ' . $transaction['customer_name'])]);
        fputcsv($output, [$trx_flow['giver_short'], $transaction['giver_name']]);
        fputcsv($output, [$trx_flow['receiver_short'], $transaction['receiver_name']]);
        fputcsv($output, ['Referensi', $transaction['reference_no']]);
        fputcsv($output, ['Catatan', $transaction['notes']]);
        fputcsv($output, []);
        fputcsv($output, ['Item Code', 'Item Name', 'Lokasi', 'Kondisi', 'Qty IN', 'Qty OUT', 'Stock Before', 'Stock After', 'Serial No', 'MAC Address', 'Keterangan']);

        foreach ($transaction['items'] as $row) {
            fputcsv($output, [
                $row['item_code_snapshot'],
                $row['item_name_snapshot'],
                $row['location_name'],
                $row['condition_status'],
                warehouse_decimal($row['qty_in']),
                warehouse_decimal($row['qty_out']),
                warehouse_decimal($row['stock_before']),
                warehouse_decimal($row['stock_after']),
                $row['serial_no'],
                $row['mac_address'],
                $row['remarks'],
            ]);
        }
        fclose($output);
        exit;
    }

    public function download_attachment($attachment_id)
    {
        $attachment = $this->transaction_attachment->find((int) $attachment_id);
        if (!$attachment) {
            show_404();
        }

        $full_path = FCPATH . $attachment['file_path'];
        if (!is_file($full_path)) {
            show_error('File lampiran tidak ditemukan.', 404);
        }

        $this->load->helper('download');
        $this->audit_log->write('Warehouse Attachment', 'download', 'transaction_attachments', (int) $attachment_id, null, [
            'transaction_id' => (int) $attachment['transaction_id'],
            'file_name' => $attachment['file_name'],
        ]);
        force_download($attachment['file_name'], file_get_contents($full_path));
    }


    public function cancel_form($id)
    {
        $transaction = $this->stock_transaction->find_with_items((int) $id);
        if (!$transaction) {
            show_404();
        }
        if ($transaction['status'] !== 'POSTED') {
            $this->session->set_flashdata('error', 'Transaksi ini tidak dapat dibatalkan.');
            redirect('warehouse/transactions/detail/' . (int) $id);
            return;
        }

        $this->render('warehouse/transactions/cancel', [
            'title' => 'Cancel Transaksi ' . $transaction['trx_no'],
            'transaction' => $transaction,
        ]);
    }

    public function cancel_store($id)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
        }

        $reason = $this->input->post('cancel_reason', true);
        $result = $this->stock_transaction->cancel_posted((int) $id, $reason);

        if (!$result['success']) {
            $this->session->set_flashdata('error', $result['message']);
            redirect('warehouse/transactions/cancel/' . (int) $id);
            return;
        }

        $this->session->set_flashdata('success', $result['message']);
        $this->low_stock_notification->notify_for_items($result['affected_item_ids'] ?? [], 'Cancel transaksi ID ' . (int) $id);
        redirect('warehouse/transactions/detail/' . (int) $id);
    }

    private function build_items_from_post()
    {
        $item_ids = $this->input->post('item_id');
        $location_ids = $this->input->post('location_id');
        $conditions = $this->input->post('condition_status');
        $qtys = $this->input->post('qty');
        $serials = $this->input->post('serial_no');
        $macs = $this->input->post('mac_address');
        $remarks = $this->input->post('remarks');

        $items = [];
        foreach ((array) $item_ids as $index => $item_id) {
            if (!$item_id) {
                continue;
            }

            $items[] = [
                'item_id' => $item_id,
                'location_id' => isset($location_ids[$index]) ? $location_ids[$index] : null,
                'condition_status' => isset($conditions[$index]) ? $conditions[$index] : 'new',
                'qty' => isset($qtys[$index]) ? $qtys[$index] : 0,
                'serial_no' => isset($serials[$index]) ? $serials[$index] : null,
                'mac_address' => isset($macs[$index]) ? $macs[$index] : null,
                'remarks' => isset($remarks[$index]) ? $remarks[$index] : null,
            ];
        }

        return $items;
    }

    private function save_signature($field)
    {
        $data = $this->input->post($field);
        if (!$data || strpos($data, 'data:image/png;base64,') !== 0) {
            return null;
        }

        $base64 = str_replace('data:image/png;base64,', '', $data);
        $binary = base64_decode($base64, true);
        if (!$binary || strlen($binary) < 500) {
            return null;
        }

        $dir = FCPATH . 'uploads/warehouse/signatures/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = $field . '_' . date('Ymd_His') . '_' . mt_rand(1000, 9999) . '.png';
        file_put_contents($dir . $filename, $binary);

        return 'uploads/warehouse/signatures/' . $filename;
    }

    private function trx_type_label($trx_type)
    {
        $labels = [
            'IN' => 'Barang Masuk',
            'OUT' => 'Barang Keluar',
            'USED_PICKUP' => 'Pengambilan Barang Bekas',
            'RETURN' => 'Return Barang',
        ];
        return isset($labels[$trx_type]) ? $labels[$trx_type] : $trx_type;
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
