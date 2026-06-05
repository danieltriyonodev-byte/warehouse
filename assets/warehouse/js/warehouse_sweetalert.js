(function () {
    'use strict';

    function iconText(icon) {
        var map = {
            success: '✓',
            error: '!',
            warning: '!',
            info: 'i',
            question: '?'
        };
        return map[icon] || map.info;
    }

    function normalizeOptions(options) {
        if (typeof options === 'string') {
            return { title: options };
        }
        return options || {};
    }

    function closeOverlay(overlay) {
        if (overlay && overlay.parentNode) {
            overlay.parentNode.removeChild(overlay);
        }
        document.documentElement.classList.remove('wh-swal-lock');
    }

    if (!window.Swal) {
        window.Swal = {
            fire: function (options) {
                options = normalizeOptions(options);

                return new Promise(function (resolve) {
                    var icon = options.icon || 'info';
                    var overlay = document.createElement('div');
                    var modal = document.createElement('div');
                    var iconBox = document.createElement('div');
                    var title = document.createElement('h2');
                    var content = document.createElement('div');
                    var actions = document.createElement('div');
                    var confirm = document.createElement('button');
                    var cancel = document.createElement('button');

                    overlay.className = 'wh-swal-overlay';
                    modal.className = 'wh-swal-modal';
                    iconBox.className = 'wh-swal-icon wh-swal-icon-' + icon;
                    title.className = 'wh-swal-title';
                    content.className = 'wh-swal-content';
                    actions.className = 'wh-swal-actions';
                    confirm.className = options.confirmButtonColor === '#b42318' || icon === 'warning'
                        ? 'wh-swal-button wh-swal-button-danger'
                        : 'wh-swal-button wh-swal-button-confirm';
                    cancel.className = 'wh-swal-button';

                    iconBox.textContent = iconText(icon);
                    title.textContent = options.title || 'Informasi';
                    if (options.html) {
                        content.innerHTML = options.html;
                    } else {
                        content.textContent = options.text || '';
                    }
                    confirm.type = 'button';
                    confirm.textContent = options.confirmButtonText || 'OK';
                    cancel.type = 'button';
                    cancel.textContent = options.cancelButtonText || 'Batal';

                    confirm.addEventListener('click', function () {
                        closeOverlay(overlay);
                        resolve({ isConfirmed: true, isDismissed: false });
                    });

                    cancel.addEventListener('click', function () {
                        closeOverlay(overlay);
                        resolve({ isConfirmed: false, isDismissed: true });
                    });

                    overlay.addEventListener('click', function (event) {
                        if (event.target === overlay && options.allowOutsideClick !== false) {
                            closeOverlay(overlay);
                            resolve({ isConfirmed: false, isDismissed: true });
                        }
                    });

                    document.addEventListener('keydown', function escHandler(event) {
                        if (event.key === 'Escape') {
                            document.removeEventListener('keydown', escHandler);
                            closeOverlay(overlay);
                            resolve({ isConfirmed: false, isDismissed: true });
                        }
                    });

                    modal.appendChild(iconBox);
                    modal.appendChild(title);
                    if (content.textContent || content.innerHTML) {
                        modal.appendChild(content);
                    }
                    if (options.showCancelButton) {
                        actions.appendChild(cancel);
                    }
                    actions.appendChild(confirm);
                    modal.appendChild(actions);
                    overlay.appendChild(modal);
                    document.documentElement.classList.add('wh-swal-lock');
                    document.body.appendChild(overlay);
                    confirm.focus();
                });
            }
        };
    }

    function titleForIcon(icon) {
        var titles = {
            success: 'Berhasil',
            error: 'Terjadi Kesalahan',
            warning: 'Perhatian',
            info: 'Informasi'
        };
        return titles[icon] || titles.info;
    }

    function showFlashMessages() {
        var flashes = Array.prototype.slice.call(document.querySelectorAll('[data-swal-flash]'));
        flashes.reduce(function (chain, alert) {
            return chain.then(function () {
                var icon = alert.getAttribute('data-swal-flash') || 'info';
                var message = alert.innerHTML.trim();
                alert.style.display = 'none';

                if (!message) {
                    return Promise.resolve();
                }

                return window.Swal.fire({
                    icon: icon,
                    title: titleForIcon(icon),
                    html: message,
                    confirmButtonText: 'OK'
                });
            });
        }, Promise.resolve());
    }

    function confirmMessageFromAttribute(value) {
        if (!value) {
            return '';
        }

        var match = value.match(/confirm\((['"])(.*?)\1\)/);
        return match ? match[2] : '';
    }

    function installConfirmHandlers() {
        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!form || form.nodeName !== 'FORM' || form.getAttribute('data-swal-submitting') === '1') {
                return;
            }

            var message = form.getAttribute('data-swal-confirm') || confirmMessageFromAttribute(form.getAttribute('onsubmit'));
            if (!message) {
                return;
            }

            event.preventDefault();
            event.stopImmediatePropagation();

            window.Swal.fire({
                icon: 'warning',
                title: 'Konfirmasi',
                text: message,
                showCancelButton: true,
                confirmButtonText: 'Ya, lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#b42318',
                allowOutsideClick: false
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.setAttribute('data-swal-submitting', '1');
                    form.removeAttribute('onsubmit');
                    form.submit();
                }
            });
        }, true);

        document.addEventListener('click', function (event) {
            var confirmButton = event.target.closest ? event.target.closest('button[onclick*="confirm"], input[onclick*="confirm"]') : null;
            if (confirmButton) {
                var form = confirmButton.form;
                var message = confirmMessageFromAttribute(confirmButton.getAttribute('onclick'));
                if (form && message && form.getAttribute('data-swal-submitting') !== '1') {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    window.Swal.fire({
                        icon: 'warning',
                        title: 'Konfirmasi',
                        text: message,
                        showCancelButton: true,
                        confirmButtonText: 'Ya, lanjutkan',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#b42318',
                        allowOutsideClick: false
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.setAttribute('data-swal-submitting', '1');
                            confirmButton.removeAttribute('onclick');
                            form.submit();
                        }
                    });
                    return;
                }
            }

            var link = event.target.closest ? event.target.closest('a[data-swal-confirm]') : null;
            if (!link) {
                return;
            }

            event.preventDefault();
            window.Swal.fire({
                icon: 'warning',
                title: 'Konfirmasi',
                text: link.getAttribute('data-swal-confirm'),
                showCancelButton: true,
                confirmButtonText: 'Ya, lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#b42318',
                allowOutsideClick: false
            }).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = link.href;
                }
            });
        }, true);
    }

    document.addEventListener('DOMContentLoaded', function () {
        showFlashMessages();
        installConfirmHandlers();
    });
})();
