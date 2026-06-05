<?php
$current_uri = trim(uri_string(), '/');
$is_active_nav = static function ($target) use ($current_uri) {
    $target = trim($target, '/');

    if ($target === 'warehouse') {
        return $current_uri === 'warehouse' || $current_uri === 'warehouse/dashboard' || $current_uri === '';
    }

    return strpos($current_uri, $target) === 0;
};

$is_exact_nav = static function ($target) use ($current_uri) {
    return $current_uri === trim($target, '/');
};

$transaction_list_active = $current_uri === 'warehouse/transactions'
    || strpos($current_uri, 'warehouse/transactions/detail/') === 0
    || strpos($current_uri, 'warehouse/transactions/print/') === 0
    || strpos($current_uri, 'warehouse/transactions/cancel/') === 0;
$is_super_admin = $this->session->userdata('role_code') === 'SUPERADMIN';

$nav_groups = [
    [
        'label' => 'Master Data',
        'items' => [
            ['label' => 'Customer / User Barang', 'route' => 'warehouse/customers', 'active' => $is_active_nav('warehouse/customers')],
            ['label' => 'Barang', 'route' => 'warehouse/items', 'active' => $is_active_nav('warehouse/items')],
            ['label' => 'Kategori', 'route' => 'warehouse/categories', 'active' => $is_active_nav('warehouse/categories')],
            ['label' => 'Satuan', 'route' => 'warehouse/units', 'active' => $is_active_nav('warehouse/units')],
            ['label' => 'Lokasi / Rak', 'route' => 'warehouse/locations', 'active' => $is_active_nav('warehouse/locations')],
        ],
    ],
    [
        'label' => 'Transaksi',
        'items' => [
            ['label' => 'List Transaksi', 'route' => 'warehouse/transactions', 'active' => $transaction_list_active],
            ['label' => 'Barang Masuk', 'route' => 'warehouse/transactions/create/IN', 'active' => $is_exact_nav('warehouse/transactions/create/IN')],
            ['label' => 'Barang Keluar', 'route' => 'warehouse/transactions/create/OUT', 'active' => $is_exact_nav('warehouse/transactions/create/OUT')],
            ['label' => 'Pengambilan Bekas', 'route' => 'warehouse/transactions/create/USED_PICKUP', 'active' => $is_exact_nav('warehouse/transactions/create/USED_PICKUP')],
        ],
    ],
    [
        'label' => 'Inventory',
        'items' => [
            ['label' => 'Stock On Hand', 'route' => 'warehouse/inventory/stock-on-hand', 'active' => $is_active_nav('warehouse/inventory/stock-on-hand')],
            ['label' => 'Low Stock Warning', 'route' => 'warehouse/inventory/low-stock', 'active' => $is_active_nav('warehouse/inventory/low-stock')],
            ['label' => 'Stock Card', 'route' => 'warehouse/stock-cards', 'active' => $is_active_nav('warehouse/stock-cards')],
            ['label' => 'Stock Adjustment', 'route' => 'warehouse/stock-adjustments', 'active' => $is_active_nav('warehouse/stock-adjustments')],
            ['label' => 'Stock Opname', 'route' => 'warehouse/stock-opname', 'active' => $is_active_nav('warehouse/stock-opname')],
        ],
    ],
    [
        'label' => 'Laporan',
        'items' => [
            ['label' => 'Laporan Warehouse', 'route' => 'warehouse/reports', 'active' => $is_exact_nav('warehouse/reports')],
            ['label' => 'Weekly Reports', 'route' => 'warehouse/reports/weekly', 'active' => $is_active_nav('warehouse/reports/weekly')],
        ],
    ],
];

if ($is_super_admin) {
    $nav_groups[] = [
        'label' => 'Setting',
        'items' => [
            ['label' => 'User', 'route' => 'warehouse/users', 'active' => $is_active_nav('warehouse/users')],
            ['label' => 'Role & Permission', 'route' => 'warehouse/roles', 'active' => $is_active_nav('warehouse/roles')],
            ['label' => 'Notifikasi Low Stock', 'route' => 'warehouse/notification-settings', 'active' => $is_active_nav('warehouse/notification-settings')],
            ['label' => 'Audit Trail', 'route' => 'warehouse/audit-trails', 'active' => $is_active_nav('warehouse/audit-trails')],
            ['label' => 'System Health', 'route' => 'warehouse/system-health', 'active' => $is_active_nav('warehouse/system-health')],
        ],
    ];
}
?>
<aside class="erp-sidebar">
    <div class="erp-brand">
        <div class="erp-brand-mark">WH</div>
        <div>
            <div class="erp-brand-title">Warehouse</div>
            <div class="erp-brand-subtitle">Enterprise Operations</div>
        </div>
    </div>

    <nav class="erp-menu">
        <a class="<?= $is_active_nav('warehouse') ? 'is-active' : ''; ?>" href="<?= site_url('warehouse'); ?>">Dashboard</a>

        <?php foreach ($nav_groups as $index => $group): ?>
            <?php
            $group_open = false;
            foreach ($group['items'] as $item) {
                if ($item['active']) {
                    $group_open = true;
                    break;
                }
            }
            ?>
            <div class="erp-menu-group <?= $group_open ? 'is-open' : ''; ?>" data-menu-group>
                <button class="erp-menu-section" type="button" aria-expanded="<?= $group_open ? 'true' : 'false'; ?>" data-menu-trigger>
                    <span><?= html_escape($group['label']); ?></span>
                    <span class="erp-menu-caret"></span>
                </button>
                <div class="erp-submenu" data-menu-panel>
                    <?php foreach ($group['items'] as $item): ?>
                        <a class="<?= $item['active'] ? 'is-active' : ''; ?>" href="<?= site_url($item['route']); ?>"><?= html_escape($item['label']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <a class="erp-menu-logout" href="<?= site_url('auth/logout'); ?>" data-swal-confirm="Keluar dari sistem?">Logout</a>
    </nav>
</aside>
<div class="erp-sidebar-backdrop" data-sidebar-close></div>

<main class="erp-main">
    <header class="erp-topbar">
        <button class="erp-nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-sidebar-toggle>
            <span></span><span></span><span></span>
        </button>
        <div>
            <h1><?= isset($title) ? html_escape($title) : 'Warehouse Mini ERP'; ?></h1>
            <p>Inter-company warehouse custody, stock movement, realtime control, and audit-ready reporting.</p>
        </div>
        <div class="erp-topbar-right">
            <?php if ($this->session->userdata('full_name')): ?>
                <span class="user-kicker">Signed in</span>
                <strong><?= html_escape($this->session->userdata('full_name')); ?></strong>
                <span><?= html_escape($this->session->userdata('role_name')); ?></span>
            <?php else: ?>
                <span><?= date('d M Y H:i'); ?></span>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success" data-swal-flash="success"><?= html_escape($this->session->flashdata('success')); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger" data-swal-flash="error"><?= nl2br(html_escape(strip_tags($this->session->flashdata('error')))); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('warning')): ?>
        <div class="alert alert-warning" data-swal-flash="warning"><?= nl2br(html_escape(strip_tags($this->session->flashdata('warning')))); ?></div>
    <?php endif; ?>
