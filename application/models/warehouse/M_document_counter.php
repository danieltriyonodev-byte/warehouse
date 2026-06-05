<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_document_counter extends CI_Model
{
    protected $table = 'document_counters';

    /**
     * Generate nomor transaksi aman dari risiko dobel.
     * Wajib dipanggil di dalam database transaction.
     */
    public function next_number($doc_type, $trx_date)
    {
        $doc_date = date('Y-m-d', strtotime($trx_date));

        $row = $this->db->query(
            "SELECT * FROM {$this->table}
             WHERE doc_type = ? AND doc_date = ?
             FOR UPDATE",
            [$doc_type, $doc_date]
        )->row_array();

        if (!$row) {
            $this->db->insert($this->table, [
                'doc_type'       => $doc_type,
                'doc_date'       => $doc_date,
                'running_number' => 1,
                'created_at'     => warehouse_now(),
            ]);

            $running = 1;
        } else {
            $running = (int) $row['running_number'] + 1;

            $this->db->where('id', $row['id']);
            $this->db->update($this->table, [
                'running_number' => $running,
                'updated_at'     => warehouse_now(),
            ]);
        }

        $prefix = warehouse_trx_prefix($doc_type);

        return sprintf('%s-%s-%04d', $prefix, date('Ymd', strtotime($trx_date)), $running);
    }
}
