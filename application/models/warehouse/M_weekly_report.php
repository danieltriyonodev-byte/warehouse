<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_weekly_report extends CI_Model
{
    public function movement_summary($customer_id, $date_from, $date_to)
    {
        $sql = "
            SELECT
                i.item_code,
                i.item_name,
                l.location_name,
                sl.condition_status,
                COALESCE((
                    SELECT sl2.stock_after
                    FROM stock_ledgers sl2
                    JOIN stock_transactions t2 ON t2.id = sl2.transaction_id
                    WHERE t2.status = 'POSTED'
                      AND sl2.customer_id = sl.customer_id
                      AND sl2.item_id = sl.item_id
                      AND sl2.location_id = sl.location_id
                      AND sl2.condition_status = sl.condition_status
                      AND DATE(sl2.trx_date) < ?
                    ORDER BY sl2.trx_date DESC, sl2.id DESC
                    LIMIT 1
                ), 0) AS opening_qty,
                SUM(sl.qty_in) AS total_in,
                SUM(sl.qty_out) AS total_out,
                COALESCE((
                    SELECT sl3.stock_after
                    FROM stock_ledgers sl3
                    JOIN stock_transactions t3 ON t3.id = sl3.transaction_id
                    WHERE t3.status = 'POSTED'
                      AND sl3.customer_id = sl.customer_id
                      AND sl3.item_id = sl.item_id
                      AND sl3.location_id = sl.location_id
                      AND sl3.condition_status = sl.condition_status
                      AND DATE(sl3.trx_date) <= ?
                    ORDER BY sl3.trx_date DESC, sl3.id DESC
                    LIMIT 1
                ), 0) AS closing_qty
            FROM stock_ledgers sl
            JOIN stock_transactions t ON t.id = sl.transaction_id
            JOIN items i ON i.id = sl.item_id
            JOIN warehouse_locations l ON l.id = sl.location_id
            WHERE t.status = 'POSTED'
              AND sl.customer_id = ?
              AND DATE(sl.trx_date) BETWEEN ? AND ?
            GROUP BY sl.customer_id, sl.item_id, sl.location_id, sl.condition_status, i.item_code, i.item_name, l.location_name
            ORDER BY i.item_name ASC
        ";
        return $this->db->query($sql, [$date_from, $date_to, (int)$customer_id, $date_from, $date_to])->result_array();
    }

    public function transactions($customer_id, $date_from, $date_to, $trx_type = null)
    {
        $this->db->select('t.*, c.customer_code, c.customer_name')
            ->from('stock_transactions t')
            ->join('warehouse_customers c', 'c.id=t.customer_id', 'left')
            ->where('t.status', 'POSTED')
            ->where('t.customer_id', (int)$customer_id)
            ->where('DATE(t.trx_date) >=', $date_from)
            ->where('DATE(t.trx_date) <=', $date_to);
        if ($trx_type) { $this->db->where('t.trx_type', $trx_type); }
        return $this->db->order_by('t.trx_date', 'ASC')->get()->result_array();
    }

    public function friday_pickups($customer_id, $date_from, $date_to)
    {
        return $this->transactions($customer_id, $date_from, $date_to, 'USED_PICKUP');
    }
}
