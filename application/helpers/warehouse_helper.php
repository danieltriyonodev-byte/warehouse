<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('warehouse_now')) {
    function warehouse_now()
    {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('warehouse_date_only')) {
    function warehouse_date_only($datetime = null)
    {
        if (!$datetime) {
            return date('Y-m-d');
        }

        return date('Y-m-d', strtotime($datetime));
    }
}

if (!function_exists('warehouse_decimal')) {
    function warehouse_decimal($value)
    {
        return number_format((float) $value, 2, '.', '');
    }
}

if (!function_exists('warehouse_user_id')) {
    function warehouse_user_id()
    {
        $CI =& get_instance();
        return $CI->session->userdata('user_id') ?: null;
    }
}

if (!function_exists('warehouse_clean_text')) {
    function warehouse_clean_text($value)
    {
        return trim(strip_tags((string) $value));
    }
}

if (!function_exists('warehouse_trx_prefix')) {
    function warehouse_trx_prefix($trx_type)
    {
        $map = [
            'IN'          => 'IN',
            'OUT'         => 'OUT',
            'USED_PICKUP' => 'USED',
            'ADJUSTMENT'  => 'ADJ',
            'OPNAME'      => 'OPN',
            'RETURN'      => 'RET',
        ];

        return isset($map[$trx_type]) ? $map[$trx_type] : 'TRX';
    }
}

if (!function_exists('warehouse_trx_flow')) {
    function warehouse_trx_flow($trx_type)
    {
        $flows = [
            'IN' => [
                'summary' => 'Serah terima dari perusahaan pemilik barang (A) ke pengelola warehouse (B).',
                'customer_label' => 'Perusahaan Pemilik Barang (A)',
                'giver_label' => 'SPV/Superintendent Pemilik Barang (A) yang Menyerahkan',
                'receiver_label' => 'SPV/Admin/Operator Pengelola (B) yang Menerima',
                'giver_signature_label' => 'Tanda Tangan Pihak A',
                'receiver_signature_label' => 'Tanda Tangan Pihak B',
                'giver_short' => 'Pihak A / Pemilik',
                'receiver_short' => 'Pihak B / Pengelola',
            ],
            'OUT' => [
                'summary' => 'Barang keluar internal di perusahaan pengelola (B), dari gudang ke teknisi/user.',
                'customer_label' => 'Pemilik Stok / Customer (A)',
                'giver_label' => 'SPV/Admin/Operator Gudang (B) yang Menyerahkan',
                'receiver_label' => 'Teknisi/User Pengelola (B) yang Menerima',
                'giver_signature_label' => 'Tanda Tangan Gudang B',
                'receiver_signature_label' => 'Tanda Tangan User/Teknisi B',
                'giver_short' => 'Gudang B',
                'receiver_short' => 'User/Teknisi B',
            ],
            'USED_PICKUP' => [
                'summary' => 'Pengembalian/pengambilan barang bekas dari pengelola warehouse (B) ke pemilik barang (A).',
                'customer_label' => 'Perusahaan Pemilik Barang (A)',
                'giver_label' => 'SPV/Admin/Operator Pengelola (B) yang Menyerahkan',
                'receiver_label' => 'SPV/Superintendent Pemilik Barang (A) yang Menerima',
                'giver_signature_label' => 'Tanda Tangan Pihak B',
                'receiver_signature_label' => 'Tanda Tangan Pihak A',
                'giver_short' => 'Pihak B / Pengelola',
                'receiver_short' => 'Pihak A / Pemilik',
            ],
            'RETURN' => [
                'summary' => 'Return barang ke stok customer setelah proses operasional.',
                'customer_label' => 'Pemilik Stok / Customer (A)',
                'giver_label' => 'Pihak yang Menyerahkan',
                'receiver_label' => 'Gudang Pengelola (B) yang Menerima',
                'giver_signature_label' => 'Tanda Tangan Penyerah',
                'receiver_signature_label' => 'Tanda Tangan Penerima',
                'giver_short' => 'Penyerah',
                'receiver_short' => 'Penerima',
            ],
        ];

        $trx_type = strtoupper((string) $trx_type);
        if (isset($flows[$trx_type])) {
            return $flows[$trx_type];
        }

        return [
            'summary' => 'Transaksi warehouse.',
            'customer_label' => 'Customer',
            'giver_label' => 'Nama Penyerah',
            'receiver_label' => 'Nama Penerima',
            'giver_signature_label' => 'Tanda Tangan Penyerah',
            'receiver_signature_label' => 'Tanda Tangan Penerima',
            'giver_short' => 'Penyerah',
            'receiver_short' => 'Penerima',
        ];
    }
}
