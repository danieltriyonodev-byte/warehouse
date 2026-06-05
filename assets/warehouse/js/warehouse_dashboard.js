(function () {
    function formatNumber(value) {
        var number = Number(value || 0);
        return number.toLocaleString('id-ID', { maximumFractionDigits: 2 });
    }

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    function refreshClock() {
        var clock = document.getElementById('dashboard-live-clock');
        if (!clock) return;
        var now = new Date();
        clock.textContent = now.toLocaleTimeString('id-ID');
    }

    function renderRecent(rows) {
        var body = document.getElementById('recent-transactions-body');
        if (!body) return;
        if (!rows || rows.length === 0) {
            body.innerHTML = '<tr><td colspan="5" class="empty">Belum ada transaksi.</td></tr>';
            return;
        }

        body.innerHTML = rows.map(function (trx) {
            var type = escapeHtml(trx.trx_type || '');
            var id = encodeURIComponent(trx.id);
            return '<tr>' +
                '<td>' + escapeHtml(trx.trx_date) + '</td>' +
                '<td><a href="' + window.WAREHOUSE_BASE_URL + 'warehouse/transactions/detail/' + id + '">' + escapeHtml(trx.trx_no) + '</a></td>' +
                '<td><span class="badge badge-' + type.toLowerCase() + '">' + type + '</span></td>' +
                '<td>' + escapeHtml(trx.customer_name) + '</td>' +
                '<td>' + formatNumber(trx.item_count) + '</td>' +
                '</tr>';
        }).join('');
    }

    function renderLowStock(rows) {
        var body = document.getElementById('low-stock-body');
        if (!body) return;
        if (!rows || rows.length === 0) {
            body.innerHTML = '<tr><td colspan="5" class="empty">Tidak ada low stock.</td></tr>';
            return;
        }

        body.innerHTML = rows.map(function (item) {
            return '<tr>' +
                '<td>' + escapeHtml(item.item_code) + '</td>' +
                '<td>' + escapeHtml(item.item_name) + '</td>' +
                '<td>' + formatNumber(item.total_qty) + ' ' + escapeHtml(item.unit_code) + '</td>' +
                '<td>' + formatNumber(item.minimum_stock) + '</td>' +
                '<td><span class="badge badge-out">' + formatNumber(item.stock_gap) + '</span></td>' +
                '</tr>';
        }).join('');
    }

    function renderMovement(rows) {
        var body = document.getElementById('movement-by-day-body');
        if (!body) return;
        if (!rows || rows.length === 0) {
            body.innerHTML = '<tr><td colspan="3" class="empty">Belum ada perputaran 7 hari terakhir.</td></tr>';
            return;
        }

        body.innerHTML = rows.map(function (row) {
            return '<tr>' +
                '<td>' + escapeHtml(row.movement_date) + '</td>' +
                '<td>' + formatNumber(row.qty_in) + '</td>' +
                '<td>' + formatNumber(row.qty_out) + '</td>' +
                '</tr>';
        }).join('');
    }

    function refreshDashboard() {
        if (!window.WAREHOUSE_DASHBOARD_SUMMARY_URL) return;

        fetch(window.WAREHOUSE_DASHBOARD_SUMMARY_URL, { credentials: 'same-origin' })
            .then(function (response) { return response.json(); })
            .then(function (payload) {
                if (!payload || !payload.success) return;

                Object.keys(payload.summary || {}).forEach(function (key) {
                    document.querySelectorAll('[data-metric="' + key + '"]').forEach(function (el) {
                        el.textContent = formatNumber(payload.summary[key]);
                    });
                });

                renderRecent(payload.recent_transactions || []);
                renderLowStock(payload.low_stock_items || []);
                renderMovement(payload.movement_by_day || []);
            })
            .catch(function () {});
    }

    refreshClock();
    setInterval(refreshClock, 1000);
    setInterval(refreshDashboard, 15000);
})();
