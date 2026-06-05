<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_transaction_attachment extends CI_Model
{
    protected $table = 'transaction_attachments';
    protected $upload_dir = 'uploads/warehouse/attachments/';
    protected $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
    protected $allowed_mimes = [
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'pdf'  => ['application/pdf'],
        'doc'  => ['application/msword', 'application/octet-stream'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
        'xls'  => ['application/vnd.ms-excel', 'application/octet-stream'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
    ];
    protected $max_size = 5242880; // 5 MB per file

    public function __construct()
    {
        parent::__construct();
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function by_transaction($transaction_id)
    {
        return $this->db
            ->where('transaction_id', (int) $transaction_id)
            ->order_by('id', 'ASC')
            ->get($this->table)
            ->result_array();
    }

    public function find($id)
    {
        return $this->db->where('id', (int) $id)->get($this->table)->row_array();
    }

    public function save_uploads($transaction_id, $field_name = 'attachments')
    {
        if (empty($_FILES[$field_name]) || empty($_FILES[$field_name]['name'])) {
            return ['success' => true, 'saved' => 0, 'message' => 'Tidak ada lampiran.'];
        }

        $dir = FCPATH . $this->upload_dir;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $files = $this->normalize_files($_FILES[$field_name]);
        $saved = 0;
        $errors = [];

        foreach ($files as $file) {
            if ($file['error'] === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = $file['name'] . ' gagal upload.';
                continue;
            }

            if ($file['size'] > $this->max_size) {
                $errors[] = $file['name'] . ' melebihi 5MB.';
                continue;
            }

            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $this->allowed_ext, true)) {
                $errors[] = $file['name'] . ' memiliki ekstensi tidak diizinkan.';
                continue;
            }

            if (!$this->is_allowed_mime($file['tmp_name'], $ext)) {
                $errors[] = $file['name'] . ' memiliki tipe file tidak valid.';
                continue;
            }

            $safe_original = $this->safe_filename($file['name']);
            $stored_name = date('Ymd_His') . '_' . mt_rand(1000, 9999) . '_' . $safe_original;
            $target = $dir . $stored_name;

            if (!move_uploaded_file($file['tmp_name'], $target)) {
                $errors[] = $file['name'] . ' gagal disimpan.';
                continue;
            }

            $this->db->insert($this->table, [
                'transaction_id' => (int) $transaction_id,
                'file_type' => $this->guess_file_type($ext),
                'file_name' => $file['name'],
                'file_path' => $this->upload_dir . $stored_name,
                'mime_type' => $this->detect_mime($file['tmp_name']) ?: (isset($file['type']) ? $file['type'] : null),
                'file_size' => $file['size'],
                'uploaded_by' => warehouse_user_id(),
                'created_at' => warehouse_now(),
            ]);
            $attachment_id = $this->db->insert_id();
            $this->audit_log->write('Warehouse Attachment', 'upload', $this->table, $attachment_id, null, [
                'transaction_id' => (int) $transaction_id,
                'file_name' => $file['name'],
                'file_path' => $this->upload_dir . $stored_name,
                'file_size' => $file['size'],
            ]);
            $saved++;
        }

        return [
            'success' => count($errors) === 0,
            'saved' => $saved,
            'message' => implode(' ', $errors),
        ];
    }

    private function normalize_files($file_field)
    {
        if (!is_array($file_field['name'])) {
            return [$file_field];
        }

        $files = [];
        foreach ($file_field['name'] as $i => $name) {
            $files[] = [
                'name' => $name,
                'type' => $file_field['type'][$i],
                'tmp_name' => $file_field['tmp_name'][$i],
                'error' => $file_field['error'][$i],
                'size' => $file_field['size'][$i],
            ];
        }

        return $files;
    }

    private function safe_filename($filename)
    {
        $filename = preg_replace('/[^A-Za-z0-9_\.\-]/', '_', $filename);
        return substr($filename, 0, 120);
    }

    private function detect_mime($path)
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = finfo_file($finfo, $path);
                finfo_close($finfo);
                return $mime ?: null;
            }
        }

        return null;
    }

    private function is_allowed_mime($path, $ext)
    {
        $mime = $this->detect_mime($path);
        if (!$mime) {
            return true;
        }

        return isset($this->allowed_mimes[$ext]) && in_array($mime, $this->allowed_mimes[$ext], true);
    }

    private function guess_file_type($ext)
    {
        if (in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            return 'photo';
        }
        if (in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx'], true)) {
            return 'document';
        }
        return 'other';
    }
}
