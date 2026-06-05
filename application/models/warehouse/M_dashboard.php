<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dashboard extends CI_Model
{
    public function summary()
    {
        $total_items = (int) $this->db
            ->where('deleted_at IS NULL', null, false)
            ->count_all_results('items');

        $total_customers = (int) $this->db
            ->where('deleted_at IS NULL', null, false)
            ->count_all_results('warehouse_customers');

        $stock_qty_row = $this->db
            ->select('COALESCE(SUM(current_qty), 0) AS total_qty', false)
            ->get('stock_balances')
            ->row_array();

        $today_trx = (int) $this->db
            ->where('DATE(trx_date) = CURDATE()', null, false)
            ->where('status', 'POSTED')
            ->count_all_results('stock_transactions');

        $week_trx = (int) $this->db
            ->where('trx_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)', null, false)
            ->where('status', 'POSTED')
            ->count_all_results('stock_transactions');

        $today_qty = $this->db
            ->select('COALESCE(SUM(ti.qty_in),0) AS qty_in, COALESCE(SUM(ti.qty_out),0) AS qty_out', false)
            ->from('stock_transaction_items ti')
            ->join('stock_transactions t', 't.id = ti.transaction_id', 'inner')
            ->where('DATE(t.trx_date) = CURDATE()', null, false)
            ->where('t.status', 'POSTED')
            ->get()
            ->row_array();

        $used_week = $this->db
            ->select('COALESCE(SUM(ti.qty_out),0) AS used_qty', false)
            ->from('stock_transaction_items ti')
            ->join('stock_transactions t', 't.id = ti.transaction_id', 'inner')
            ->where('t.trx_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)', null, false)
            ->where('t.status', 'POSTED')
            ->where('t.trx_type', 'USED_PICKUP')
            ->get()
            ->row_array();

        return [
            'total_items' => $total_items,
            'total_customers' => $total_customers,
            'total_stock_qty' => (float) $stock_qty_row['total_qty'],
            'today_transactions' => $today_trx,
            'week_transactions' => $week_trx,
            'today_qty_in' => (float) $today_qty['qty_in'],
            'today_qty_out' => (float) $today_qty['qty_out'],
            'used_pickup_week_qty' => (float) $used_week['used_qty'],
            'low_stock_count' => $this->low_stock_count(),
        ];
    }

    public function recent_transactions($limit = 10)
    {
        return $this->db
            ->select('t.id, t.trx_no, t.trx_type, t.trx_date, t.status, c.customer_name')
            ->select('(SELECT COUNT(*) FROM stock_transaction_items ti WHERE ti.transaction_id = t.id) AS item_count', false)
            ->from('stock_transactions t')
            ->join('warehouse_customers c', 'c.id = t.customer_id', 'left')
            ->where('t.deleted_at IS NULL', null, false)
            ->order_by('t.trx_date', 'DESC')
            ->order_by('t.id', 'DESC')
            ->limit((int) $limit)
            ->get()
            ->result_array();
    }

    public function low_stock_items($limit = 10)
    {
        return $this->db
            ->select('i.item_code, i.item_name, i.minimum_stock, u.unit_code, COALESCE(SUM(sb.current_qty),0) AS total_qty', false)
            ->select('(i.minimum_stock - COALESCE(SUM(sb.current_qty),0)) AS stock_gap', false)
            ->from('items i')
            ->join('item_units u', 'u.id = i.unit_id', 'left')
            ->join('stock_balances sb', 'sb.item_id = i.id', 'left')
            ->where('i.deleted_at IS NULL', null, false)
            ->where('i.minimum_stock >', 0)
            ->group_by('i.id')
            ->having('total_qty <= i.minimum_stock', null, false)
            ->order_by('stock_gap', 'DESC')
            ->limit((int) $limit)
            ->get()
            ->result_array();
    }

    public function movement_by_day($days = 7)
    {
        return $this->db
            ->select('DATE(t.trx_date) AS movement_date', false)
            ->select('COALESCE(SUM(ti.qty_in),0) AS qty_in, COALESCE(SUM(ti.qty_out),0) AS qty_out', false)
            ->from('stock_transaction_items ti')
            ->join('stock_transactions t', 't.id = ti.transaction_id', 'inner')
            ->where('t.status', 'POSTED')
            ->where('t.trx_date >= DATE_SUB(CURDATE(), INTERVAL ' . ((int) $days - 1) . ' DAY)', null, false)
            ->group_by('DATE(t.trx_date)')
            ->order_by('movement_date', 'ASC')
            ->get()
            ->result_array();
    }

    public function top_moving_items($limit = 8)
    {
        return $this->db
            ->select('i.item_code, i.item_name, u.unit_code')
            ->select('COALESCE(SUM(ti.qty_in + ti.qty_out),0) AS movement_qty', false)
            ->from('stock_transaction_items ti')
            ->join('stock_transactions t', 't.id = ti.transaction_id', 'inner')
            ->join('items i', 'i.id = ti.item_id', 'left')
            ->join('item_units u', 'u.id = i.unit_id', 'left')
            ->where('t.status', 'POSTED')
            ->where('t.trx_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)', null, false)
            ->group_by('ti.item_id')
            ->order_by('movement_qty', 'DESC')
            ->limit((int) $limit)
            ->get()
            ->result_array();
    }

    private function low_stock_count()
    {
        $rows = $this->db
            ->select('i.id, COALESCE(SUM(sb.current_qty),0) AS total_qty, i.minimum_stock', false)
            ->from('items i')
            ->join('stock_balances sb', 'sb.item_id = i.id', 'left')
            ->where('i.deleted_at IS NULL', null, false)
            ->where('i.minimum_stock >', 0)
            ->group_by('i.id')
            ->having('total_qty <= i.minimum_stock', null, false)
            ->get()
            ->result_array();

        return count($rows);
    }
}
