<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Warehouse Mini ERP</title>
    <link rel="stylesheet" href="<?= base_url('assets/warehouse/css/auth.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/warehouse/css/warehouse_sweetalert.css'); ?>">
</head>
<body>
<div class="login-shell">
    <div class="login-card">
        <div class="brand-box">
            <div class="brand-logo">WH</div>
            <div>
                <h1>Warehouse Mini ERP</h1>
                <p>Inventory custody, stock card, dan laporan transaksi.</p>
            </div>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger" data-swal-flash="error">
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>
        <?php endif; ?>

        <?php if (validation_errors()): ?>
            <div class="alert alert-danger" data-swal-flash="error">
                <?= nl2br(html_escape(strip_tags(validation_errors()))); ?>
            </div>
        <?php endif; ?>

        <?= form_open('auth/login', ['class' => 'login-form']); ?>
            <label>Username / Email</label>
            <input type="text" name="username" value="<?= set_value('username'); ?>" placeholder="admin" autocomplete="username" autofocus required>

            <label>Password</label>
            <input type="password" name="password" placeholder="admin123" autocomplete="current-password" required>

            <button type="submit">Masuk Sistem</button>
        <?= form_close(); ?>

        <div class="login-note">Gunakan akun yang sudah diberikan administrator sistem.</div>
    </div>
</div>
<script src="<?= base_url('assets/warehouse/js/warehouse_sweetalert.js'); ?>"></script>
</body>
</html>
