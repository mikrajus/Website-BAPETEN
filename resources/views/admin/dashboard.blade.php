@extends('admin.layout')

@section('title', 'Administrator BAPETEN.GO.ID')

@section('head')
    <style>
        .dash-header-title {
            font-size: 22px;
            font-weight: 500;
            color: #222d32;
            margin: 0 0 12px;
        }
        .dash-welcome {
            font-size: 13.5px;
            color: #333333;
            margin: 0 0 8px;
        }
        .dash-filter-form {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 10px;
        }
        .dash-year-select {
            height: 26px;
            padding: 2px 6px;
            font-size: 12.5px;
            border: 1px solid #9ca3af;
            border-radius: 2px;
            background: #ffffff;
            color: #111827;
        }
        .dash-search-btn {
            height: 26px;
            padding: 0 10px;
            font-size: 12.5px;
            border: 1px solid #9ca3af;
            border-radius: 2px;
            background: #f3f4f6;
            color: #111827;
            cursor: pointer;
        }
        .dash-search-btn:hover {
            background: #e5e7eb;
        }
        .dash-chart-box {
            background: #ffffff;
            border: 1px solid #3c8dbc;
            border-radius: 3px;
            padding: 8px 12px;
            margin-bottom: 16px;
        }
        .dash-chart-canvas {
            width: 100%;
            height: 360px;
        }
    </style>
@endsection

@section('content')
    <section class="content-header">
        <h1 class="dash-header-title">Administrator BAPETEN.GO.ID</h1>
    </section>

    <section class="content">
        <p class="dash-welcome">Selamat datang di Halaman Administrator</p>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="dash-filter-form">
            <select name="tahun" class="dash-year-select" aria-label="Pilih Tahun">
                <option value="">--Pilih Tahun--</option>
                @foreach ($availableYears as $year)
                    <option value="{{ $year }}" {{ (int) $selectedYear === (int) $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="dash-search-btn">cari</button>
        </form>

        <div class="dash-chart-box">
            <div id="chartLogReport" class="dash-chart-canvas"></div>
        </div>

        <div class="dash-chart-box">
            <div id="chartUnitKerja" class="dash-chart-canvas"></div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/exporting.js"></script>
    <script>
        (function () {
            const months = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            const palette = ['#008fd5', '#50b432', '#ed561b', '#dddf00', '#24cbe5', '#64e572', '#ff9655', '#6af9c4'];
            const selectedYear = @json($selectedYear);
            const categorySeries = @json($chartData['categories']);
            const unitSeries = @json($chartData['units']);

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
    </script>
@endsection
