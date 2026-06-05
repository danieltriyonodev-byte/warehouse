# Production Readiness

Gunakan environment variable berikut di server production:

```text
CI_ENV=production
WAREHOUSE_BASE_URL=https://domain-produksi/warehouse
WAREHOUSE_INDEX_PAGE=index.php
WAREHOUSE_ENCRYPTION_KEY=<secret-random-min-32-char>
WAREHOUSE_COOKIE_SECURE=1
WAREHOUSE_CSRF_PROTECTION=0
WAREHOUSE_DB_HOST=<db-host>
WAREHOUSE_DB_NAME=<db-name>
WAREHOUSE_DB_USER=<db-user>
WAREHOUSE_DB_PASS=<db-password>
```

Checklist deploy:

- Pakai HTTPS dan set `WAREHOUSE_COOKIE_SECURE=1`.
- Ganti `WAREHOUSE_ENCRYPTION_KEY` dengan secret unik, bukan nilai default.
- Pastikan `application/logs`, `uploads/warehouse/attachments`, dan `uploads/warehouse/signatures` writable.
- Pastikan folder `uploads/warehouse` memuat `.htaccess` untuk menolak eksekusi script.
- Konfigurasi SMTP di menu `Administrasi > Notifikasi Low Stock`.
- Ganti password default semua akun sebelum go-live.
- Batasi akses database hanya dari server aplikasi.
- Backup database harian dan uji restore.
- Cek `Administrasi > System Health` setelah deploy.

Catatan CSRF:

Saat ini aplikasi memakai same-origin POST guard yang tidak mematahkan form lama. `WAREHOUSE_CSRF_PROTECTION=1` hanya boleh diaktifkan setelah seluruh form POST memakai token CSRF CodeIgniter.
