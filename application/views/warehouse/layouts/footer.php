</main>
</div>
<script>
    window.WAREHOUSE_BASE_URL = "<?= site_url(); ?>";
    (function () {
        var toggle = document.querySelector('[data-sidebar-toggle]');
        var close = document.querySelector('[data-sidebar-close]');
        var desktopQuery = window.matchMedia('(min-width: 1101px)');

        function syncToggleState() {
            if (!toggle) {
                return;
            }

            if (desktopQuery.matches) {
                toggle.setAttribute('aria-expanded', document.body.classList.contains('sidebar-collapsed') ? 'false' : 'true');
                return;
            }

            toggle.setAttribute('aria-expanded', document.body.classList.contains('sidebar-open') ? 'true' : 'false');
        }

        function setMobileSidebar(open) {
            document.body.classList.toggle('sidebar-open', open);
            syncToggleState();
        }

        function setDesktopSidebar(collapsed) {
            document.body.classList.toggle('sidebar-collapsed', collapsed);
            try {
                window.localStorage.setItem('warehouse.sidebarCollapsed', collapsed ? '1' : '0');
            } catch (error) {}
            syncToggleState();
        }

        if (toggle) {
            toggle.addEventListener('click', function () {
                if (desktopQuery.matches) {
                    setDesktopSidebar(!document.body.classList.contains('sidebar-collapsed'));
                    return;
                }

                setMobileSidebar(!document.body.classList.contains('sidebar-open'));
            });
        }

        if (close) {
            close.addEventListener('click', function () {
                setMobileSidebar(false);
            });
        }

        document.querySelectorAll('[data-menu-trigger]').forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                var group = trigger.closest('[data-menu-group]');
                var expanded = group.classList.toggle('is-open');
                trigger.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1100) {
                document.body.classList.remove('sidebar-open');
            }
            syncToggleState();
        });

        try {
            if (desktopQuery.matches && window.localStorage.getItem('warehouse.sidebarCollapsed') === '1') {
                document.body.classList.add('sidebar-collapsed');
            }
        } catch (error) {}

        syncToggleState();
    })();
</script>
<script src="<?= base_url('assets/warehouse/js/warehouse_sweetalert.js'); ?>"></script>
<script src="<?= base_url('assets/warehouse/js/warehouse_ui.js'); ?>"></script>
<script src="<?= base_url('assets/warehouse/js/warehouse_transaction.js'); ?>"></script>
</body>
</html>
