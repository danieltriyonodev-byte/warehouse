<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_low_stock_notification extends CI_Model
{
    protected $settings_table = 'warehouse_notification_settings';
    protected $log_table = 'low_stock_notification_logs';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouse/M_audit_log', 'audit_log');
        $this->ensure_schema();
    }

    public function settings()
    {
        $this->ensure_schema();
        $row = $this->db->where('id', 1)->get($this->settings_table)->row_array();

        if ($row) {
            return $row;
        }

        $now = warehouse_now();
        $default = [
            'id' => 1,
            'is_enabled' => 0,
            'sender_email' => '',
            'sender_name' => 'Warehouse Notification',
            'recipient_emails' => '',
            'mail_protocol' => 'smtp',
            'smtp_host' => '',
            'smtp_port' => 587,
            'smtp_user' => '',
            'smtp_pass' => '',
            'smtp_crypto' => 'tls',
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $this->db->insert($this->settings_table, $default);

        return $default;
    }

    public function save_settings($data)
    {
        $this->ensure_schema();
        $current = $this->settings();
        $payload = [
            'is_enabled' => !empty($data['is_enabled']) ? 1 : 0,
            'sender_email' => trim((string) $data['sender_email']),
            'sender_name' => trim((string) $data['sender_name']) ?: 'Warehouse Notification',
            'recipient_emails' => implode("\n", $this->parse_emails($data['recipient_emails'])),
            'mail_protocol' => in_array($data['mail_protocol'], ['smtp', 'mail'], true) ? $data['mail_protocol'] : 'smtp',
            'smtp_host' => trim((string) $data['smtp_host']),
            'smtp_port' => (int) $data['smtp_port'] ?: 587,
            'smtp_user' => trim((string) $data['smtp_user']),
            'smtp_crypto' => in_array($data['smtp_crypto'], ['', 'tls', 'ssl'], true) ? $data['smtp_crypto'] : 'tls',
            'updated_by' => warehouse_user_id(),
            'updated_at' => warehouse_now(),
        ];
        $smtp_pass = (string) $data['smtp_pass'];
        $payload['smtp_pass'] = $smtp_pass !== '' ? $smtp_pass : (isset($current['smtp_pass']) ? $current['smtp_pass'] : '');

        $exists = $this->db->where('id', 1)->count_all_results($this->settings_table) > 0;
        if ($exists) {
            $this->db->where('id', 1)->update($this->settings_table, $payload);
        } else {
            $payload['id'] = 1;
            $payload['created_at'] = warehouse_now();
            $this->db->insert($this->settings_table, $payload);
        }
        $this->audit_log->write('Notification Settings', 'update_low_stock_email', $this->settings_table, 1, $current, $payload);

        return ['success' => true, 'message' => 'Setting notifikasi low stock berhasil disimpan.'];
    }

    public function parse_emails($value)
    {
        $parts = preg_split('/[\s,;]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY);
        $emails = [];
        foreach ($parts as $email) {
            $email = trim($email);
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && !in_array($email, $emails, true)) {
                $emails[] = $email;
            }
        }

        return $emails;
    }

    public function invalid_emails($value)
    {
        $parts = preg_split('/[\s,;]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY);
        $invalid = [];
        foreach ($parts as $email) {
            $email = trim($email);
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $invalid[] = $email;
            }
        }

        return array_values(array_unique($invalid));
    }

    public function notify_for_items($item_ids, $context = '', $force = false)
    {
        $item_ids = array_values(array_unique(array_filter(array_map('intval', (array) $item_ids))));
        if (empty($item_ids)) {
            return ['success' => true, 'sent' => 0, 'message' => 'Tidak ada item untuk dicek.'];
        }

        $settings = $this->settings();
        $rows = $this->stock_rows($item_ids);
        $low_rows = [];
        $normal_item_ids = [];

        foreach ($rows as $row) {
            $minimum = (float) $row['minimum_stock'];
            $total = (float) $row['total_qty'];
            if ($minimum > 0 && $total <= $minimum) {
                $low_rows[] = $row;
            } else {
                $normal_item_ids[] = (int) $row['id'];
            }
        }

        $this->resolve_normal_items($normal_item_ids);

        if ((int) $settings['is_enabled'] !== 1) {
            return ['success' => true, 'sent' => 0, 'message' => 'Notifikasi email low stock belum aktif.'];
        }

        $sender = trim((string) $settings['sender_email']);
        $recipients = $this->parse_emails($settings['recipient_emails']);
        if (!$sender || !filter_var($sender, FILTER_VALIDATE_EMAIL) || empty($recipients)) {
            return ['success' => false, 'sent' => 0, 'message' => 'Setting email low stock belum lengkap.'];
        }

        $pending = [];
        foreach ($low_rows as $row) {
            if ($force || !$this->has_active_sent_log((int) $row['id'])) {
                $pending[] = $row;
            }
        }

        if (empty($pending)) {
            return ['success' => true, 'sent' => 0, 'message' => 'Tidak ada low stock baru untuk dikirim.'];
        }

        $subject = '[Warehouse] Low Stock Warning - ' . count($pending) . ' Barang';
        $message = $this->email_message($pending, $context);
        $send_result = $this->send_email($settings, $recipients, $subject, $message);
        $status = $send_result['success'] ? 'SENT' : 'FAILED';

        foreach ($pending as $row) {
            $this->db->insert($this->log_table, [
                'item_id' => (int) $row['id'],
                'total_qty' => warehouse_decimal($row['total_qty']),
                'minimum_stock' => warehouse_decimal($row['minimum_stock']),
                'stock_gap' => warehouse_decimal((float) $row['minimum_stock'] - (float) $row['total_qty']),
                'status' => $status,
                'recipient_emails' => implode(', ', $recipients),
                'subject' => $subject,
                'message' => $message,
                'error_message' => $send_result['success'] ? null : $send_result['message'],
                'context' => $context,
                'notified_at' => warehouse_now(),
                'created_at' => warehouse_now(),
            ]);
        }

        return [
            'success' => $send_result['success'],
            'sent' => $send_result['success'] ? count($pending) : 0,
            'message' => $send_result['message'],
        ];
    }

    public function recent_logs($limit = 25)
    {
        $this->ensure_schema();
        return $this->db
            ->select('l.*, i.item_code, i.item_name')
            ->from($this->log_table . ' l')
            ->join('items i', 'i.id = l.item_id', 'left')
            ->order_by('l.id', 'DESC')
            ->limit((int) $limit)
            ->get()
            ->result_array();
    }

    private function stock_rows($item_ids)
    {
        if (empty($item_ids)) {
            return [];
        }

        return $this->db
            ->select('i.id, i.item_code, i.item_name, i.minimum_stock, c.category_name, u.unit_code')
            ->select('COALESCE(SUM(sb.current_qty),0) AS total_qty', false)
            ->from('items i')
            ->join('item_categories c', 'c.id = i.category_id', 'left')
            ->join('item_units u', 'u.id = i.unit_id', 'left')
            ->join('stock_balances sb', 'sb.item_id = i.id', 'left')
            ->where_in('i.id', $item_ids)
            ->where('i.deleted_at IS NULL', null, false)
            ->where('i.status', 'active')
            ->group_by('i.id')
            ->get()
            ->result_array();
    }

    private function has_active_sent_log($item_id)
    {
        return $this->db
            ->where('item_id', (int) $item_id)
            ->where('status', 'SENT')
            ->where('resolved_at IS NULL', null, false)
            ->count_all_results($this->log_table) > 0;
    }

    private function resolve_normal_items($item_ids)
    {
        $item_ids = array_values(array_unique(array_filter(array_map('intval', (array) $item_ids))));
        if (empty($item_ids)) {
            return;
        }

        $this->db
            ->where_in('item_id', $item_ids)
            ->where('resolved_at IS NULL', null, false)
            ->update($this->log_table, [
                'resolved_at' => warehouse_now(),
                'updated_at' => warehouse_now(),
            ]);
    }

    private function send_email($settings, $recipients, $subject, $message)
    {
        $this->load->library('email');
        $this->email->clear(true);
        $config = [
            'protocol' => $settings['mail_protocol'] ?: 'smtp',
            'mailtype' => 'html',
            'charset' => 'utf-8',
            'newline' => "\r\n",
            'crlf' => "\r\n",
        ];

        if ($config['protocol'] === 'smtp') {
            $config['smtp_host'] = $settings['smtp_host'];
            $config['smtp_port'] = (int) $settings['smtp_port'];
            $config['smtp_user'] = $settings['smtp_user'];
            $config['smtp_pass'] = $settings['smtp_pass'];
            if (!empty($settings['smtp_crypto'])) {
                $config['smtp_crypto'] = $settings['smtp_crypto'];
            }
        }

        $this->email->initialize($config);
        $this->email->from($settings['sender_email'], $settings['sender_name']);
        $this->email->to($recipients);
        $this->email->subject($subject);
        $this->email->message($message);

        if ($this->email->send(false)) {
            return ['success' => true, 'message' => 'Email low stock berhasil dikirim.'];
        }

        $debug = strip_tags($this->email->print_debugger(['headers']));
        log_message('error', 'Low stock email failed: ' . $debug);

        return ['success' => false, 'message' => 'Email low stock gagal dikirim. Periksa konfigurasi SMTP/server mail dan log aplikasi.'];
    }

    private function email_message($rows, $context)
    {
        $body = '<h2>Low Stock Warning</h2>';
        $body .= '<p>Beberapa barang sudah berada pada atau di bawah minimum stock.</p>';
        if ($context !== '') {
            $body .= '<p><strong>Konteks:</strong> ' . htmlspecialchars($context, ENT_QUOTES, 'UTF-8') . '</p>';
        }
        $body .= '<table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;width:100%;font-family:Arial,sans-serif;font-size:13px">';
        $body .= '<thead><tr><th>Kode</th><th>Barang</th><th>Kategori</th><th>Total Qty</th><th>Minimum</th><th>Gap</th></tr></thead><tbody>';

        foreach ($rows as $row) {
            $gap = (float) $row['minimum_stock'] - (float) $row['total_qty'];
            $body .= '<tr>';
            $body .= '<td>' . htmlspecialchars($row['item_code'], ENT_QUOTES, 'UTF-8') . '</td>';
            $body .= '<td>' . htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8') . '</td>';
            $body .= '<td>' . htmlspecialchars($row['category_name'] ?: '-', ENT_QUOTES, 'UTF-8') . '</td>';
            $body .= '<td>' . number_format((float) $row['total_qty'], 2) . ' ' . htmlspecialchars($row['unit_code'] ?: '', ENT_QUOTES, 'UTF-8') . '</td>';
            $body .= '<td>' . number_format((float) $row['minimum_stock'], 2) . '</td>';
            $body .= '<td>' . number_format($gap, 2) . '</td>';
            $body .= '</tr>';
        }

        $body .= '</tbody></table>';
        $body .= '<p>Silakan cek menu Inventory &gt; Low Stock Warning untuk detail terbaru.</p>';

        return $body;
    }

    private function ensure_schema()
    {
        if (!$this->db->table_exists($this->settings_table)) {
            $this->db->query(
                "CREATE TABLE {$this->settings_table} (
                    id INT UNSIGNED NOT NULL PRIMARY KEY,
                    is_enabled TINYINT(1) NOT NULL DEFAULT 0,
                    sender_email VARCHAR(150) NOT NULL DEFAULT '',
                    sender_name VARCHAR(150) NOT NULL DEFAULT 'Warehouse Notification',
                    recipient_emails TEXT NULL,
                    mail_protocol VARCHAR(20) NOT NULL DEFAULT 'smtp',
                    smtp_host VARCHAR(150) NOT NULL DEFAULT '',
                    smtp_port INT NOT NULL DEFAULT 587,
                    smtp_user VARCHAR(150) NOT NULL DEFAULT '',
                    smtp_pass VARCHAR(255) NOT NULL DEFAULT '',
                    smtp_crypto VARCHAR(10) NOT NULL DEFAULT 'tls',
                    created_by INT NULL,
                    updated_by INT NULL,
                    created_at DATETIME NULL,
                    updated_at DATETIME NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8"
            );
        }
        $this->ensure_settings_columns();

        if (!$this->db->table_exists($this->log_table)) {
            $this->db->query(
                "CREATE TABLE {$this->log_table} (
                    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                    item_id INT UNSIGNED NOT NULL,
                    total_qty DECIMAL(18,2) NOT NULL DEFAULT 0,
                    minimum_stock DECIMAL(18,2) NOT NULL DEFAULT 0,
                    stock_gap DECIMAL(18,2) NOT NULL DEFAULT 0,
                    status VARCHAR(20) NOT NULL DEFAULT 'SENT',
                    recipient_emails TEXT NULL,
                    subject VARCHAR(255) NULL,
                    message TEXT NULL,
                    error_message TEXT NULL,
                    context VARCHAR(255) NULL,
                    notified_at DATETIME NULL,
                    resolved_at DATETIME NULL,
                    created_at DATETIME NULL,
                    updated_at DATETIME NULL,
                    KEY idx_low_stock_item_status (item_id, status, resolved_at)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8"
            );
        }
    }

    private function ensure_settings_columns()
    {
        $columns = [
            'mail_protocol' => "ALTER TABLE {$this->settings_table} ADD mail_protocol VARCHAR(20) NOT NULL DEFAULT 'smtp' AFTER recipient_emails",
            'smtp_host' => "ALTER TABLE {$this->settings_table} ADD smtp_host VARCHAR(150) NOT NULL DEFAULT '' AFTER mail_protocol",
            'smtp_port' => "ALTER TABLE {$this->settings_table} ADD smtp_port INT NOT NULL DEFAULT 587 AFTER smtp_host",
            'smtp_user' => "ALTER TABLE {$this->settings_table} ADD smtp_user VARCHAR(150) NOT NULL DEFAULT '' AFTER smtp_port",
            'smtp_pass' => "ALTER TABLE {$this->settings_table} ADD smtp_pass VARCHAR(255) NOT NULL DEFAULT '' AFTER smtp_user",
            'smtp_crypto' => "ALTER TABLE {$this->settings_table} ADD smtp_crypto VARCHAR(10) NOT NULL DEFAULT 'tls' AFTER smtp_pass",
        ];

        foreach ($columns as $field => $sql) {
            if (!$this->db->field_exists($field, $this->settings_table)) {
                $this->db->query($sql);
            }
        }
    }
}
