/*
 * Admin Dual Listbox (Route & Role Assignment)
 * Menangani pencarian live, transfer item (>> / <<), tambah route baru, dan refresh daftar.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var container = document.querySelector('[data-dual-listbox]');
        if (!container) return;

        var listAvailable = document.getElementById('list-available');
        var listAssigned = document.getElementById('list-assigned');
        var searchAvailable = document.getElementById('search-available');
        var searchAssigned = document.getElementById('search-assigned');
        var btnAssign = document.getElementById('btn-assign');
        var btnRemove = document.getElementById('btn-remove') || document.getElementById('btn-revoke');
        var btnRefresh = document.getElementById('btn-refresh');
        var btnAddRoute = document.getElementById('btn-add-route');
        var routeNewInput = document.getElementById('route-new');

        var assignUrl = container.getAttribute('data-assign-url');
        var removeUrl = container.getAttribute('data-remove-url');
        var createUrl = container.getAttribute('data-create-url');
        var refreshUrl = container.getAttribute('data-refresh-url');
        var payloadKey = container.getAttribute('data-payload-key') || 'routes';
        var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function sortSelect(select) {
            var options = Array.from(select.options);
            options.sort(function (a, b) {
                return a.text.localeCompare(b.text);
            });
            select.innerHTML = '';
            options.forEach(function (opt) {
                select.appendChild(opt);
            });
        }

        function filterOptions(select, query) {
            var q = (query || '').toLowerCase().trim();
            Array.from(select.options).forEach(function (opt) {
                var match = opt.text.toLowerCase().includes(q);
                opt.style.display = match ? '' : 'none';
            });
        }

        if (searchAvailable && listAvailable) {
            searchAvailable.addEventListener('input', function () {
                filterOptions(listAvailable, this.value);
            });
        }

        if (searchAssigned && listAssigned) {
            searchAssigned.addEventListener('input', function () {
                filterOptions(listAssigned, this.value);
            });
        }

        async function transferItems(sourceSelect, targetSelect, targetSearch, button, url) {
            if (!sourceSelect || !targetSelect || !url) return;
            var selected = Array.from(sourceSelect.selectedOptions);
            if (selected.length === 0) return;

            var values = selected.map(function (o) { return o.value; });
            var body = {};
            body[payloadKey] = values;

            if (button) button.disabled = true;

            try {
                var res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(body)
                });
                var data = await res.json();
                if (data.success) {
                    selected.forEach(function (opt) {
                        opt.selected = false;
                        targetSelect.appendChild(opt);
                    });
                    sortSelect(targetSelect);
                    if (targetSearch) {
                        filterOptions(targetSelect, targetSearch.value);
                    }
                }
            } catch (e) {
                console.error('Transfer failed:', e);
                alert('Gagal memproses perubahan data.');
            } finally {
                if (button) button.disabled = false;
            }
        }

        async function addNewRoute() {
            if (!routeNewInput || !createUrl) return;
            var val = (routeNewInput.value || '').trim();
            if (!val) return;

            if (btnAddRoute) btnAddRoute.disabled = true;
            try {
                var res = await fetch(createUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ route: val })
                });
                var data = await res.json();
                if (data.success) {
                    var routes = val.split(/[,\n\r]+/).map(function (r) { return r.trim(); }).filter(Boolean);
                    routes.forEach(function (r) {
                        var formatted = '/' + r.replace(/^\/+/, '');
                        var existing = Array.from(listAssigned.options).find(function (o) { return o.value === formatted; });
                        if (!existing) {
                            var opt = document.createElement('option');
                            opt.value = formatted;
                            opt.text = formatted;
                            listAssigned.appendChild(opt);
                        }
                        var inAvailable = Array.from(listAvailable.options).find(function (o) { return o.value === formatted; });
                        if (inAvailable) {
                            inAvailable.remove();
                        }
                    });
                    sortSelect(listAssigned);
                    routeNewInput.value = '';
                }
            } catch (e) {
                console.error('Add route failed:', e);
                alert('Gagal menambahkan route baru.');
            } finally {
                if (btnAddRoute) btnAddRoute.disabled = false;
            }
        }

        async function refreshLists() {
            if (!refreshUrl) return;
            var icon = btnRefresh ? btnRefresh.querySelector('i') : null;
            if (icon) icon.classList.add('fa-spin');

            try {
                var res = await fetch(refreshUrl);
                var data = await res.json();
                if (data.success) {
                    listAvailable.innerHTML = '';
                    data.available.forEach(function (r) {
                        var opt = document.createElement('option');
                        opt.value = r;
                        opt.text = r;
                        listAvailable.appendChild(opt);
                    });

                    listAssigned.innerHTML = '';
                    data.assigned.forEach(function (r) {
                        var opt = document.createElement('option');
                        opt.value = r;
                        opt.text = r;
                        listAssigned.appendChild(opt);
                    });

                    if (searchAvailable) filterOptions(listAvailable, searchAvailable.value);
                    if (searchAssigned) filterOptions(listAssigned, searchAssigned.value);
                }
            } catch (e) {
                console.error('Refresh failed:', e);
            } finally {
                if (icon) icon.classList.remove('fa-spin');
            }
        }

        if (btnAssign) {
            btnAssign.addEventListener('click', function () {
                transferItems(listAvailable, listAssigned, searchAssigned, btnAssign, assignUrl);
            });
        }

        if (btnRemove) {
            btnRemove.addEventListener('click', function () {
                transferItems(listAssigned, listAvailable, searchAvailable, btnRemove, removeUrl);
            });
        }

        if (btnAddRoute) {
            btnAddRoute.addEventListener('click', addNewRoute);
        }

        if (btnRefresh) {
            btnRefresh.addEventListener('click', refreshLists);
        }

        if (routeNewInput) {
            routeNewInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    addNewRoute();
                }
            });
        }

        if (listAvailable) {
            listAvailable.addEventListener('dblclick', function () {
                transferItems(listAvailable, listAssigned, searchAssigned, btnAssign, assignUrl);
            });
        }

        if (listAssigned) {
            listAssigned.addEventListener('dblclick', function () {
                transferItems(listAssigned, listAvailable, searchAvailable, btnRemove, removeUrl);
            });
        }
    });
})();
