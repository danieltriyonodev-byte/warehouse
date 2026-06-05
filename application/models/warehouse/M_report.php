<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_report extends CI_Model
{
    public function transaction_report($filters = [])
    {
        $this->db
            ->select('t.trx_no, t.trx_type, t.trx_date, t.giver_name, t.receiver_name, t.status')
            ->select('c.customer_name')
            ->select('ti.item_name_snapshot, ti.condition_status, ti.qty_in, ti.qty_out, ti.stock_before, ti.stock_after, ti.remarks')
            ->select('l.location_name')
            ->from('stock_transaction_items ti')
            ->join('stock_transactions t', 't.id = ti.transaction_id', 'inner')
            ->join('warehouse_customers c', 'c.id = t.customer_id', 'left')
            ->join('warehouse_locations l', 'l.id = ti.location_id', 'left')
            ->where('t.deleted_at IS NULL', null, false)
            ->where('t.status', 'POSTED');

        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(t.trx_date) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(t.trx_date) <=', $filters['date_to']);
        }
        if (!empty($filters['customer_id'])) {
            $this->db->where('t.customer_id', (int) $filters['customer_id']);
        }
        if (!empty($filters['item_id'])) {
            $this->db->where('ti.item_id', (int) $filters['item_id']);
        }
        if (!empty($filters['trx_type'])) {
            $this->db->where('t.trx_type', $filters['trx_type']);
        }

        return $this->db
            ->order_by('t.trx_date', 'DESC')
            ->order_by('t.id', 'DESC')
            ->order_by('ti.id', 'ASC')
            ->get()
            ->result_array();
    }

    public function stock_report($filters = [])
    {
        $this->db
            ->select('c.customer_name, i.item_code, i.item_name, i.minimum_stock, l.location_name, sb.condition_status, sb.current_qty, sb.last_movement_at')
            ->from('stock_balances sb')
            ->join('warehouse_customers c', 'c.id = sb.customer_id', 'left')
            ->join('items i', 'i.id = sb.item_id', 'left')
            ->join('warehouse_locations l', 'l.id = sb.location_id', 'left')
            ->where('i.deleted_at IS NULL', null, false)
            ->where('c.deleted_at IS NULL', null, false);

        if (!empty($filters['customer_id'])) {
            $this->db->where('sb.customer_id', (int) $filters['customer_id']);
        }
        if (!empty($filters['item_id'])) {
            $this->db->where('sb.item_id', (int) $filters['item_id']);
        }

        return $this->db
            ->order_by('c.customer_name', 'ASC')
            ->order_by('i.item_name', 'ASC')
            ->get()
            ->result_array();
    }

    public function weekly_summary($filters = [])
    {
        $this->db
            ->select('DATE(t.trx_date) AS trx_day', false)
            ->select('COUNT(DISTINCT t.id) AS trx_count', false)
            ->select('COALESCE(SUM(ti.qty_in),0) AS total_in, COALESCE(SUM(ti.qty_out),0) AS total_out', false)
            ->from('stock_transaction_items ti')
            ->join('stock_transactions t', 't.id = ti.transaction_id', 'inner')
            ->where('t.status', 'POSTED');

        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(t.trx_date) >=', $filters['date_from']);
        } else {
            $this->db->where('t.trx_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)', null, false);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(t.trx_date) <=', $filters['date_to']);
        }
        if (!empty($filters['customer_id'])) {
            $this->db->where('t.customer_id', (int) $filters['customer_id']);
        }
        if (!empty($filters['item_id'])) {
            $this->db->where('ti.item_id', (int) $filters['item_id']);
        }
        if (!empty($filters['trx_type'])) {
            $this->db->where('t.trx_type', $filters['trx_type']);
        }

        return $this->db
            ->group_by('DATE(t.trx_date)')
            ->order_by('trx_day', 'ASC')
            ->get()
            ->result_array();
    }

    public function used_pickup_report($filters = [])
    {
        $local_filters = $filters;
        $local_filters['trx_type'] = 'USED_PICKUP';
        return $this->transaction_report($local_filters);
    }
}
