/*
 * Admin Core Script
 * 1. Sidebar Toggle & Mobile Backdrop
 * 2. Sidebar Treeview Menu
 * 3. Virtual Login Countdown Timer
 * 4. GridView Inline Filter Form Auto-Submit
 */
(function () {
    'use strict';

    // 1. Sidebar Toggle & Mobile Backdrop
    var toggle = document.getElementById('sidebarToggle');
    if (toggle) {
        toggle.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-collapse');
        });
    }

    var backdrop = document.getElementById('sidebarBackdrop');
    if (backdrop) {
        backdrop.addEventListener('click', function () {
            document.body.classList.remove('sidebar-collapse');
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.body.classList.remove('sidebar-collapse');
        }
    });

    // 2. Sidebar Treeview Menu
    var trees = document.querySelectorAll('.sidebar-menu li.treeview');
    Array.prototype.forEach.call(trees, function (li) {
        var link = li.querySelector('a:first-child');
        if (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                li.classList.toggle('menu-open');
            });
        }
        if (li.classList.contains('active')) {
            li.classList.add('menu-open');
        }
    });

    // 3. Virtual Login Countdown Timer
    var timerChip = document.getElementById('virtual-timer-chip');
    var timerText = document.getElementById('virtual-timer-text');
    if (timerChip && timerText) {
        var sec = parseInt(timerChip.getAttribute('data-seconds'), 10) || 0;
        var interval = window.setInterval(function () {
            sec = Math.max(0, sec - 1);
            var m = String(Math.floor(sec / 60)).padStart(2, '0');
            var s = String(sec % 60).padStart(2, '0');
            timerText.textContent = m + ':' + s;
            if (sec <= 0) {
                window.clearInterval(interval);
                window.location.reload();
            }
        }, 1000);
    }

    // 4. GridView Inline Filter Form Auto-Submit
    document.addEventListener('DOMContentLoaded', function () {
        var filterForm = document.getElementById('grid-filter-form');
        if (!filterForm) return;

        filterForm.querySelectorAll('.filters input').forEach(function (input) {
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    filterForm.submit();
                }
            });
        });

        filterForm.querySelectorAll('.filters select').forEach(function (select) {
            select.addEventListener('change', function () {
                filterForm.submit();
            });
        });
    });
})();
