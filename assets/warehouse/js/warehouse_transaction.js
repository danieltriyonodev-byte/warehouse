(function () {
    function initDynamicRows() {
        var addButton = document.getElementById('add-item-row');
        var table = document.getElementById('transaction-items-table');
        if (!addButton || !table) return;

        addButton.addEventListener('click', function () {
            var tbody = table.querySelector('tbody');
            var firstRow = tbody.querySelector('.item-row');
            var clone = firstRow.cloneNode(true);

            clone.querySelectorAll('input').forEach(function (input) {
                input.value = '';
            });
            clone.querySelectorAll('select').forEach(function (select) {
                select.selectedIndex = 0;
            });

            tbody.appendChild(clone);
        });

        table.addEventListener('click', function (event) {
            if (!event.target.classList.contains('remove-item-row')) return;

            var rows = table.querySelectorAll('tbody .item-row');
            if (rows.length <= 1) {
                rows[0].querySelectorAll('input').forEach(function (input) { input.value = ''; });
                rows[0].querySelectorAll('select').forEach(function (select) { select.selectedIndex = 0; });
                return;
            }

            event.target.closest('tr').remove();
        });
    }

    function initSignaturePad(canvasId) {
        var canvas = document.getElementById(canvasId);
        if (!canvas) return null;

        var ctx = canvas.getContext('2d');
        var drawing = false;
        var last = { x: 0, y: 0 };

        function resizeCanvasToDisplaySize() {
            var rect = canvas.getBoundingClientRect();
            var ratio = window.devicePixelRatio || 1;
            canvas.width = Math.floor(rect.width * ratio);
            canvas.height = Math.floor(rect.height * ratio);
            ctx.scale(ratio, ratio);
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.strokeStyle = '#111827';
        }

        function getPoint(event) {
            var rect = canvas.getBoundingClientRect();
            var clientX, clientY;

            if (event.touches && event.touches.length) {
                clientX = event.touches[0].clientX;
                clientY = event.touches[0].clientY;
            } else {
                clientX = event.clientX;
                clientY = event.clientY;
            }

            return {
                x: clientX - rect.left,
                y: clientY - rect.top
            };
        }

        function start(event) {
            drawing = true;
            last = getPoint(event);
            event.preventDefault();
        }

        function move(event) {
            if (!drawing) return;
            var point = getPoint(event);
            ctx.beginPath();
            ctx.moveTo(last.x, last.y);
            ctx.lineTo(point.x, point.y);
            ctx.stroke();
            last = point;
            event.preventDefault();
        }

        function end(event) {
            drawing = false;
            if (event) event.preventDefault();
        }

        resizeCanvasToDisplaySize();

        canvas.addEventListener('mousedown', start);
        canvas.addEventListener('mousemove', move);
        canvas.addEventListener('mouseup', end);
        canvas.addEventListener('mouseleave', end);
        canvas.addEventListener('touchstart', start, { passive: false });
        canvas.addEventListener('touchmove', move, { passive: false });
        canvas.addEventListener('touchend', end, { passive: false });

        return {
            canvas: canvas,
            clear: function () {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            },
            toDataURL: function () {
                return canvas.toDataURL('image/png');
            }
        };
    }

    function initSignatures() {
        var giverPad = initSignaturePad('giver-signature-pad');
        var receiverPad = initSignaturePad('receiver-signature-pad');
        var form = document.querySelector('.warehouse-transaction-form');

        document.querySelectorAll('.clear-signature').forEach(function (button) {
            button.addEventListener('click', function () {
                var target = button.getAttribute('data-target');
                if (target === 'giver-signature-pad' && giverPad) giverPad.clear();
                if (target === 'receiver-signature-pad' && receiverPad) receiverPad.clear();
            });
        });

        if (form) {
            form.addEventListener('submit', function () {
                var giverInput = document.getElementById('giver_signature_data');
                var receiverInput = document.getElementById('receiver_signature_data');

                if (giverPad && giverInput) giverInput.value = giverPad.toDataURL();
                if (receiverPad && receiverInput) receiverInput.value = receiverPad.toDataURL();
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        initDynamicRows();
        initSignatures();
    });
})();
