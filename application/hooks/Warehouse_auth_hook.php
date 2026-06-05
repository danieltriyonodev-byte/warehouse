<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Warehouse_auth_hook
{
    public function protect()
    {
        if (is_cli()) {
            return;
        }

        $CI =& get_instance();
        $CI->load->library('session');
        $CI->load->helper('url');

        $segment1 = strtolower((string) $CI->uri->segment(1));
        $segment2 = strtolower((string) $CI->uri->segment(2));

        $this->reject_cross_origin_post();

        // Semua URL /warehouse wajib login.
        if ($segment1 === 'warehouse') {
            if (!$CI->session->userdata('is_logged_in')) {
                redirect('auth/login');
                exit;
            }
        }

        // User yang sudah login tidak perlu buka halaman login lagi.
        if ($segment1 === 'auth' && $segment2 === 'login') {
            if ($CI->session->userdata('is_logged_in')) {
                redirect('warehouse');
                exit;
            }
        }
    }

    private function reject_cross_origin_post()
    {
        if (strtoupper((string) $_SERVER['REQUEST_METHOD']) !== 'POST') {
            return;
        }

        $host = isset($_SERVER['HTTP_HOST']) ? strtolower((string) $_SERVER['HTTP_HOST']) : '';
        $source = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '');

        if ($host === '' || $source === '') {
            return;
        }

        $source_host = parse_url($source, PHP_URL_HOST);
        if ($source_host && strtolower($source_host) !== preg_replace('/:\d+$/', '', $host)) {
            show_error('Invalid request origin.', 403);
            exit;
        }
    }
}
