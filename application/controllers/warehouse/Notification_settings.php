<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_settings extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session', 'form_validation', 'Warehouse_acl']);
        $this->load->helper(['url', 'form', 'warehouse']);
        $this->warehouse_acl->require_permission('admin.role.manage');
        $this->load->model('warehouse/M_low_stock_notification', 'low_stock_notification');
    }

    public function index()
    {
        $this->render('warehouse/notification_settings/index', [
            'title' => 'Setting Notifikasi Low Stock',
            'settings' => $this->low_stock_notification->settings(),
            'logs' => $this->low_stock_notification->recent_logs(25),
        ]);
    }

    public function update()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Invalid method', 405);
            return;
        }

        $this->validate_settings();
        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('warehouse/notification-settings');
            return;
        }

        $invalid_recipients = $this->low_stock_notification->invalid_emails($this->input->post('recipient_emails', true));
        if (!empty($invalid_recipients)) {
            $this->session->set_flashdata('error', 'Email penerima tidak valid: ' . html_escape(implode(', ', $invalid_recipients)));
            redirect('warehouse/notification-settings');
            return;
        }

        $result = $this->low_stock_notification->save_settings([
            'is_enabled' => $this->input->post('is_enabled'),
            'sender_email' => $this->input->post('sender_email', true),
            'sender_name' => $this->input->post('sender_name', true),
            'recipient_emails' => $this->input->post('recipient_emails', true),
            'mail_protocol' => $this->input->post('mail_protocol', true),
            'smtp_host' => $this->input->post('smtp_host', true),
            'smtp_port' => $this->input->post('smtp_port', true),
            'smtp_user' => $this->input->post('smtp_user', true),
            'smtp_pass' => $this->input->post('smtp_pass'),
            'smtp_crypto' => $this->input->post('smtp_crypto', true),
        ]);

        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/notification-settings');
    }

    public function test()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Invalid method', 405);
            return;
        }

        $rows = $this->db
            ->select('id')
            ->where('minimum_stock >', 0)
            ->where('deleted_at IS NULL', null, false)
            ->where('status', 'active')
            ->get('items')
            ->result_array();
        $item_ids = array_map('intval', array_column($rows, 'id'));
        $result = $this->low_stock_notification->notify_for_items($item_ids, 'Manual test dari halaman setting notifikasi', true);

        $this->session->set_flashdata($result['success'] ? 'success' : 'error', $result['message']);
        redirect('warehouse/notification-settings');
    }

    private function validate_settings()
    {
        $this->form_validation->set_rules('sender_email', 'Email pengirim', 'required|trim|valid_email|max_length[150]');
        $this->form_validation->set_rules('sender_name', 'Nama pengirim', 'trim|max_length[150]');
        $this->form_validation->set_rules('recipient_emails', 'Email penerima', 'required|trim');
        $this->form_validation->set_rules('mail_protocol', 'Protocol email', 'required|in_list[smtp,mail]');
        if ($this->input->post('mail_protocol', true) === 'smtp') {
            $this->form_validation->set_rules('smtp_host', 'SMTP host', 'required|trim|max_length[150]');
            $this->form_validation->set_rules('smtp_port', 'SMTP port', 'required|integer|greater_than[0]');
            $this->form_validation->set_rules('smtp_user', 'SMTP username', 'trim|max_length[150]');
            $this->form_validation->set_rules('smtp_crypto', 'SMTP security', 'in_list[,tls,ssl]');
        }
    }

    private function render($view, $data)
    {
        $this->load->view('warehouse/layouts/header', $data);
        $this->load->view('warehouse/layouts/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('warehouse/layouts/footer', $data);
    }
}
