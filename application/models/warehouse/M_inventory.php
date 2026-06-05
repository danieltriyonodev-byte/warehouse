<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_inventory extends CI_Model
{
    public function stock_on_hand($filters = [])
    {
        $this->db
            ->select('sb.id, sb.customer_id, sb.item_id, sb.location_id, sb.condition_status, sb.current_qty, sb.last_movement_at')
            ->select('c.customer_code, c.customer_name')
            ->select('i.item_code, i.item_name, i.minimum_stock')
            ->select('u.unit_code, u.unit_name')
            ->select('l.location_code, l.location_name')
            ->select("CASE WHEN i.minimum_stock > 0 AND sb.current_qty <= i.minimum_stock THEN 'LOW' ELSE 'NORMAL' END AS stock_status", false)
            ->from('stock_balances sb')
            ->join('warehouse_customers c', 'c.id = sb.customer_id', 'left')
            ->join('items i', 'i.id = sb.item_id', 'left')
            ->join('item_units u', 'u.id = i.unit_id', 'left')
            ->join('warehouse_locations l', 'l.id = sb.location_id', 'left')
            ->where('i.deleted_at IS NULL', null, false)
            ->where('c.deleted_at IS NULL', null, false);

        if (!empty($filters['customer_id'])) {
            $this->db->where('sb.customer_id', (int) $filters['customer_id']);
        }
        if (!empty($filters['item_id'])) {
            $this->db->where('sb.item_id', (int) $filters['item_id']);
        }
        if (!empty($filters['location_id'])) {
            $this->db->where('sb.location_id', (int) $filters['location_id']);
        }
        if (!empty($filters['condition_status'])) {
            $this->db->where('sb.condition_status', $filters['condition_status']);
        }
        if (!empty($filters['q'])) {
            $this->db->group_start()
                ->like('i.item_code', $filters['q'])
                ->or_like('i.item_name', $filters['q'])
                ->or_like('c.customer_name', $filters['q'])
                ->group_end();
        }
        if (!empty($filters['low_stock_only'])) {
            $this->db->where('i.minimum_stock >', 0)
                ->where('sb.current_qty <= i.minimum_stock', null, false);
        }

        return $this->db
            ->order_by('c.customer_name', 'ASC')
            ->order_by('i.item_name', 'ASC')
            ->order_by('l.location_name', 'ASC')
            ->get()
            ->result_array();
    }

    public function stock_on_hand_summary($filters = [])
    {
        $rows = $this->stock_on_hand($filters);
        $total_qty = 0;
        $low_count = 0;
        $sku_scope_count = count($rows);

        foreach ($rows as $row) {
            $total_qty += (float) $row['current_qty'];
            if ($row['stock_status'] === 'LOW') {
                $low_count++;
            }
        }

        return [
            'total_qty' => $total_qty,
            'low_count' => $low_count,
            'sku_scope_count' => $sku_scope_count,
        ];
    }

    public function low_stock_items($filters = [])
    {
        $this->db
            ->select('i.id, i.item_code, i.item_name, i.minimum_stock, c.category_name, u.unit_code')
            ->select('COALESCE(SUM(sb.current_qty),0) AS total_qty', false)
            ->select('(i.minimum_stock - COALESCE(SUM(sb.current_qty),0)) AS stock_gap', false)
            ->from('items i')
            ->join('item_categories c', 'c.id = i.category_id', 'left')
            ->join('item_units u', 'u.id = i.unit_id', 'left')
            ->join('stock_balances sb', 'sb.item_id = i.id', 'left')
            ->where('i.deleted_at IS NULL', null, false)
            ->where('i.status', 'active')
            ->where('i.minimum_stock >', 0);

        if (!empty($filters['q'])) {
            $this->db->group_start()
                ->like('i.item_code', $filters['q'])
                ->or_like('i.item_name', $filters['q'])
                ->group_end();
        }

        if (!empty($filters['category_id'])) {
            $this->db->where('i.category_id', (int) $filters['category_id']);
        }

        return $this->db
            ->group_by('i.id')
            ->having('total_qty <= i.minimum_stock', null, false)
            ->order_by('stock_gap', 'DESC')
            ->order_by('i.item_name', 'ASC')
            ->get()
            ->result_array();
    }

    public function low_stock_summary($filters = [])
    {
        $rows = $this->low_stock_items($filters);
        $total_gap = 0;
        foreach ($rows as $row) {
            $total_gap += (float) $row['stock_gap'];
        }

        return [
            'item_count' => count($rows),
            'total_gap' => $total_gap,
        ];
    }
}
