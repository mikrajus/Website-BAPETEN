/*
 * Panel input dwi-bahasa (Indonesia / English) pada form berita/artikel admin.
 */
(function () {
    'use strict';

    document.querySelectorAll('[data-bilingual-panel]').forEach(function (panel) {
        if (panel.dataset.bilingualInit) return;
        panel.dataset.bilingualInit = '1';

        var form = panel.closest('form');
        if (!form) return;

        var radios = form.querySelectorAll('input[type="radio"][name="bahasa"]');
        var panes = panel.querySelectorAll('[data-bilingual-pane]');
        var judulId = panel.querySelector('#judul');
        var judulEn = panel.querySelector('#judul_en');

        function syncRequired(activeVal) {
            var hasId = judulId && judulId.value.trim() !== '';
            var hasEn = judulEn && judulEn.value.trim() !== '';

            if (judulId) {
                judulId.required = (activeVal === '1' && !hasEn);
            }
            if (judulEn) {
                judulEn.required = (activeVal === '2' && !hasId);
            }
        }

        function activatePane(val) {
            var target = (val === '2') ? '2' : '1';
            panes.forEach(function (p) {
                var match = p.getAttribute('data-bilingual-pane') === target;
                p.classList.toggle('active', match);
                p.hidden = !match;
            });
            syncRequired(target);
        }

        function currentRadioVal() {
            var checked = form.querySelector('input[type="radio"][name="bahasa"]:checked');
            return checked ? String(checked.value) : '1';
        }

        radios.forEach(function (radio) {
            radio.addEventListener('change', function () {
                if (radio.checked) {
                    activatePane(String(radio.value));
                }
            });
        });

        if (judulId) {
            judulId.addEventListener('input', function () { syncRequired(currentRadioVal()); });
        }
        if (judulEn) {
            judulEn.addEventListener('input', function () { syncRequired(currentRadioVal()); });
        }

        form.addEventListener('invalid', function (e) {
            var hiddenPane = e.target && e.target.closest ? e.target.closest('[data-bilingual-pane]') : null;
            if (hiddenPane && hiddenPane.hidden && panel.contains(hiddenPane)) {
                activatePane(hiddenPane.getAttribute('data-bilingual-pane'));
            }
        }, true);

        form.addEventListener('reset', function () {
            window.setTimeout(function () {
                activatePane(currentRadioVal());
            }, 0);
        });

        activatePane(currentRadioVal());
    });
})();
