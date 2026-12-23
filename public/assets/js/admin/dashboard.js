(function () {
    'use strict';

    var payloadEl = document.getElementById('dashboard-chart-data');
    if (!payloadEl || !payloadEl.textContent) return;

    var payload = {};
    try {
        payload = JSON.parse(payloadEl.textContent);
    } catch (e) {
        return;
    }

    var months = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    var palette = ['#008fd5', '#50b432', '#ed561b', '#dddf00', '#24cbe5', '#64e572', '#ff9655', '#6af9c4'];
    var selectedYear = payload.selectedYear || '';
    var categorySeries = Array.isArray(payload.categories) ? payload.categories : [];
    var unitSeries = Array.isArray(payload.units) ? payload.units : [];

    function renderMonthlyChart(containerId, titleText, series) {
        if (typeof Highcharts === 'undefined') return;

        Highcharts.chart(containerId, {
            chart: {
                type: 'column',
                backgroundColor: '#ffffff'
            },
            colors: palette,
            title: {
                text: titleText,
                style: { fontSize: '13.5px', fontWeight: 'bold', color: '#333333' }
            },
            xAxis: {
                categories: months,
                gridLineWidth: 1,
                gridLineColor: '#e6e6e6',
                labels: { style: { fontSize: '10.5px', color: '#444444' } }
            },
            yAxis: {
                min: 0,
                allowDecimals: false,
                title: {
                    text: 'Nilai',
                    style: { fontSize: '11px', color: '#444444' }
                },
                gridLineColor: '#e6e6e6'
            },
            legend: {
                align: 'center',
                verticalAlign: 'bottom',
                itemStyle: { fontSize: '11px', fontWeight: 'bold', color: '#333333' }
            },
            tooltip: {
                shared: true
            },
            plotOptions: {
                column: {
                    borderWidth: 0,
                    pointPadding: 0.12,
                    groupPadding: 0.18
                }
            },
            credits: { enabled: false },
            exporting: { enabled: true },
            series: series.length ? series : [{ name: 'Tidak ada data', data: new Array(12).fill(0) }]
        });
    }

    renderMonthlyChart('chartLogReport', 'Log Report Berita Tahun ' + selectedYear, categorySeries);
    renderMonthlyChart('chartUnitKerja', 'Presentase Berita Unit Kerja Tahun ' + selectedYear, unitSeries);
})();
