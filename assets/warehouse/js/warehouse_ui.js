(function () {
    'use strict';

    var DEFAULT_PAGE_SIZE = 10;
    var PAGE_SIZE_OPTIONS = [10, 25, 50, 'all'];

    function closest(element, selector) {
        while (element && element.nodeType === 1) {
            if (element.matches(selector)) {
                return element;
            }
            element = element.parentElement;
        }
        return null;
    }

    function getColumnCount(table) {
        var headerCells = table.querySelectorAll('thead th');
        if (headerCells.length) {
            return headerCells.length;
        }

        var firstRow = table.querySelector('tbody tr');
        return firstRow ? firstRow.children.length : 1;
    }

    function isEmptyRow(row) {
        return row.classList.contains('empty') || !!row.querySelector('td.empty');
    }

    function removeGeneratedEmpty(tbody) {
        var generated = tbody.querySelector('[data-table-empty]');
        if (generated) {
            generated.parentNode.removeChild(generated);
        }
    }

    function setExistingEmptyRows(tbody, visible) {
        Array.prototype.forEach.call(tbody.rows, function (row) {
            if (!row.hasAttribute('data-table-empty') && isEmptyRow(row)) {
                row.style.display = visible ? '' : 'none';
            }
        });
    }

    function createEmptyRow(table, message) {
        var row = document.createElement('tr');
        var cell = document.createElement('td');

        row.setAttribute('data-table-empty', '1');
        cell.className = 'empty';
        cell.colSpan = getColumnCount(table);
        cell.textContent = message;
        row.appendChild(cell);

        return row;
    }

    function shouldSkipTable(table) {
        if (table.dataset.liveSearch === 'off' || table.dataset.pagination === 'off') {
            return true;
        }

        if (table.classList.contains('item-table') || table.id === 'transaction-items-table') {
            return true;
        }

        return !table.tBodies.length;
    }

    function createButton(label, className) {
        var button = document.createElement('button');
        button.type = 'button';
        button.className = className || 'btn btn-sm';
        button.textContent = label;
        return button;
    }

    function createPageSizeSelect() {
        var select = document.createElement('select');
        select.setAttribute('aria-label', 'Jumlah baris per halaman');

        PAGE_SIZE_OPTIONS.forEach(function (option) {
            var item = document.createElement('option');
            item.value = String(option);
            item.textContent = option === 'all' ? 'Semua' : String(option);
            if (option === DEFAULT_PAGE_SIZE) {
                item.selected = true;
            }
            select.appendChild(item);
        });

        return select;
    }

    function installTableTools(table, index) {
        var tbody = table.tBodies[0];
        var dataRows = Array.prototype.filter.call(tbody.rows, function (row) {
            return !isEmptyRow(row);
        });

        if (!dataRows.length) {
            return;
        }

        var state = {
            query: '',
            page: 1,
            pageSize: DEFAULT_PAGE_SIZE
        };

        var card = closest(table, '.card');
        var cardHeader = card ? card.querySelector('.card-header') : null;
        var searchHolder = document.createElement('div');
        var searchInput = document.createElement('input');
        var pagination = document.createElement('div');
        var paginationInfo = document.createElement('div');
        var paginationControls = document.createElement('div');
        var pageSizeWrap = document.createElement('label');
        var pageSizeSelect = createPageSizeSelect();
        var prevButton = createButton('Prev');
        var nextButton = createButton('Next');
        var pageNumbers = document.createElement('div');

        searchHolder.className = 'table-live-search';
        searchInput.type = 'search';
        searchInput.placeholder = 'Cari data tabel...';
        searchInput.setAttribute('aria-label', 'Cari data tabel ' + (index + 1));
        searchHolder.appendChild(searchInput);

        if (cardHeader) {
            cardHeader.appendChild(searchHolder);
        } else {
            searchHolder.className = 'table-live-search table-live-search-row';
            var anchor = closest(table, '.table-responsive') || table;
            anchor.parentNode.insertBefore(searchHolder, anchor);
        }

        pagination.className = 'table-pagination';
        paginationInfo.className = 'table-pagination-info';
        paginationControls.className = 'table-pagination-controls';
        pageNumbers.className = 'table-page-numbers';
        pageSizeWrap.className = 'table-page-size';
        pageSizeWrap.appendChild(document.createTextNode('Baris'));
        pageSizeWrap.appendChild(pageSizeSelect);

        paginationControls.appendChild(prevButton);
        paginationControls.appendChild(pageNumbers);
        paginationControls.appendChild(nextButton);
        pagination.appendChild(paginationInfo);
        pagination.appendChild(paginationControls);
        pagination.appendChild(pageSizeWrap);

        var tableAnchor = closest(table, '.table-responsive') || table;
        tableAnchor.parentNode.insertBefore(pagination, tableAnchor.nextSibling);

        function getFilteredRows() {
            if (!state.query) {
                return dataRows;
            }

            return dataRows.filter(function (row) {
                return row.textContent.toLowerCase().indexOf(state.query) !== -1;
            });
        }

        function getPageCount(totalRows) {
            if (state.pageSize === 'all') {
                return 1;
            }

            return Math.max(1, Math.ceil(totalRows / state.pageSize));
        }

        function renderPageNumbers(pageCount) {
            pageNumbers.innerHTML = '';

            if (pageCount <= 1) {
                return;
            }

            var start = Math.max(1, state.page - 2);
            var end = Math.min(pageCount, start + 4);
            start = Math.max(1, end - 4);

            for (var page = start; page <= end; page += 1) {
                (function (pageNumber) {
                    var button = createButton(String(pageNumber), 'btn btn-sm table-page-button');
                    if (pageNumber === state.page) {
                        button.classList.add('is-active');
                    }
                    button.addEventListener('click', function () {
                        state.page = pageNumber;
                        render();
                    });
                    pageNumbers.appendChild(button);
                })(page);
            }
        }

        function render() {
            var filteredRows = getFilteredRows();
            var totalRows = filteredRows.length;
            var pageCount = getPageCount(totalRows);
            var startIndex = 0;
            var endIndex = totalRows;

            removeGeneratedEmpty(tbody);
            setExistingEmptyRows(tbody, !state.query && totalRows === dataRows.length);

            if (state.page > pageCount) {
                state.page = pageCount;
            }

            if (state.pageSize !== 'all') {
                startIndex = (state.page - 1) * state.pageSize;
                endIndex = startIndex + state.pageSize;
            }

            dataRows.forEach(function (row) {
                row.style.display = 'none';
            });

            filteredRows.slice(startIndex, endIndex).forEach(function (row) {
                row.style.display = '';
            });

            if (totalRows === 0) {
                tbody.appendChild(createEmptyRow(table, 'Data tidak ditemukan.'));
                paginationInfo.textContent = '0 data';
            } else {
                paginationInfo.textContent = 'Menampilkan ' + (startIndex + 1) + '-' + Math.min(endIndex, totalRows) + ' dari ' + totalRows + ' data';
            }

            prevButton.disabled = state.page <= 1 || totalRows === 0;
            nextButton.disabled = state.page >= pageCount || totalRows === 0;
            renderPageNumbers(pageCount);
        }

        searchInput.addEventListener('input', function () {
            state.query = searchInput.value.trim().toLowerCase();
            state.page = 1;
            render();
        });

        pageSizeSelect.addEventListener('change', function () {
            state.pageSize = pageSizeSelect.value === 'all' ? 'all' : parseInt(pageSizeSelect.value, 10);
            state.page = 1;
            render();
        });

        prevButton.addEventListener('click', function () {
            if (state.page > 1) {
                state.page -= 1;
                render();
            }
        });

        nextButton.addEventListener('click', function () {
            var pageCount = getPageCount(getFilteredRows().length);
            if (state.page < pageCount) {
                state.page += 1;
                render();
            }
        });

        render();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('table.table').forEach(function (table, index) {
            if (!shouldSkipTable(table)) {
                installTableTools(table, index);
            }
        });
    });
})();
