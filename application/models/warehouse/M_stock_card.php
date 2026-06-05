<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_stock_card extends CI_Model
{
    public function list_ledgers($filters = [])
    {
        $this->db
            ->select('sl.*, c.customer_name, i.item_code, i.item_name, l.location_name')
            ->from('stock_ledgers sl')
            ->join('warehouse_customers c', 'c.id = sl.customer_id', 'left')
            ->join('items i', 'i.id = sl.item_id', 'left')
            ->join('warehouse_locations l', 'l.id = sl.location_id', 'left');

        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(sl.trx_date) >=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(sl.trx_date) <=', $filters['date_to']);
        }

        if (!empty($filters['customer_id'])) {
            $this->db->where('sl.customer_id', (int) $filters['customer_id']);
        }

        if (!empty($filters['item_id'])) {
            $this->db->where('sl.item_id', (int) $filters['item_id']);
        }

        if (!empty($filters['trx_type'])) {
            $this->db->where('sl.trx_type', $filters['trx_type']);
        }

        return $this->db
            ->order_by('sl.trx_date', 'DESC')
            ->order_by('sl.id', 'DESC')
            ->get()
            ->result_array();
    }
}
