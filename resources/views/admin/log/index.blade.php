@extends('admin.layout')

@section('title', 'Log & Statistik')

@section('head')
    <style>
        .log-stat-box {
            background: #fff;
            border-top: 3px solid #00c0ef;
            border-radius: 3px;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
            padding: 18px 20px 24px;
            margin-bottom: 20px;
        }
        .log-stat-heading {
            font-size: 18px;
            font-weight: 400;
            color: #444;
            margin: 0 0 14px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .log-tabs {
            list-style: none;
            padding: 0;
            margin: 0 0 16px 0;
            border-bottom: 1px solid #f4f4f4;
            display: flex;
            align-items: center;
            gap: 2px;
        }
        .log-tabs li {
            margin-bottom: -1px;
        }
        .log-tabs li a {
            display: block;
            padding: 10px 16px;
            color: #444;
            font-size: 13.5px;
            border: 1px solid transparent;
            border-top-width: 3px;
            border-radius: 3px 3px 0 0;
            background: transparent;
        }
        .log-tabs li a:hover {
            color: #222;
            background: #f9fafb;
        }
        .log-tabs li.active a {
            color: #555;
            background-color: #fff;
            border-color: #3c8dbc #f4f4f4 transparent #f4f4f4;
            border-top: 3px solid #3c8dbc;
            font-weight: 500;
        }

        .log-toolbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .btn-print-log {
            height: 34px;
            padding: 6px 14px;
            background: #f4f4f4;
            color: #444;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-print-log:hover {
            background: #e7e7e7;
        }
        .log-date-form {
            display: inline-flex;
            align-items: center;
            margin: 0;
        }
        .log-date-input {
            height: 34px;
            width: 170px;
            padding: 6px 12px;
            font-size: 13px;
            color: #555;
            background: #fff;
            border: 1px solid #d2d6de;
            border-right: 0;
            outline: none;
        }
        .log-date-input:first-of-type {
            border-radius: 3px 0 0 3px;
        }
        .log-date-input:focus {
            border-color: #3c8dbc;
        }
        .btn-date-search {
            height: 34px;
            padding: 0 13px;
            background: #2574a9;
            color: #fff;
            border: 1px solid #20638f;
            border-radius: 0 3px 3px 0;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-date-search:hover {
            background: #1f618d;
        }

        /* Chart Area */
        .chart-wrap {
            position: relative;
            padding: 12px 4px 18px;
            margin-bottom: 18px;
        }
        .chart-header {
            position: relative;
            text-align: center;
            margin-bottom: 12px;
        }
        .chart-title {
            font-size: 20px;
            font-weight: 500;
            color: #333;
            margin: 0;
        }
        .chart-menu-btn {
            position: absolute;
            right: 8px;
            top: -2px;
            background: transparent;
            border: none;
            color: #666;
            font-size: 16px;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 3px;
        }
        .chart-menu-btn:hover {
            background: #f0f0f0;
            color: #222;
        }
        .chart-svg-container {
            width: 100%;
            overflow-x: auto;
            position: relative;
        }
        .chart-tooltip {
            position: absolute;
            pointer-events: none;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #7cb5ec;
            border-radius: 4px;
            padding: 6px 10px;
            font-size: 12px;
            color: #333;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            display: none;
            z-index: 20;
            white-space: nowrap;
        }
        .chart-legend {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #333;
        }
        .chart-legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #7cb5ec;
            display: inline-block;
        }

        /* Summary & Table */
        .log-summary {
            font-size: 13px;
            color: #333;
            margin: 14px 0 12px;
        }
        .table-log-stat {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #f4f4f4;
        }
        .table-log-stat thead th {
            color: #3c8dbc;
            font-weight: 700;
            font-size: 13px;
            padding: 10px 10px;
            border: 1px solid #f4f4f4;
            border-bottom: 2px solid #f4f4f4;
            background: #fff;
            text-align: left;
        }
        .table-log-stat tbody td {
            padding: 12px 10px;
            font-size: 13px;
            color: #333;
            border: 1px solid #f4f4f4;
            vertical-align: middle;
        }
        .table-log-stat tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }
        .table-log-stat tbody tr:hover {
            background-color: #f1f5f9;
        }
        .td-emoticon {
            text-align: center;
            font-weight: 700;
            font-size: 15px;
        }

        @media print {
            .main-sidebar, .main-header, .log-toolbar, .box-footer {
                display: none !important;
            }
            .content-wrapper {
                margin-left: 0 !important;
            }
        }
    </style>
@endsection

@section('content')
    <x-admin.page-header title="Log & Statistik" subtitle="" />

    <section class="content">
        <div class="log-stat-box">
            <h3 class="log-stat-heading">
                <i class="fa fa-inbox"></i> Log &amp; Statistik
            </h3>

            {{-- 1. Tab Backend & Frontend --}}
            <ul class="log-tabs">
                <li class="{{ $tab === 'backend' ? 'active' : '' }}">
                    <a href="{{ route('admin.log.index', array_filter(['tab' => 'backend', 'from_date' => $fromDate, 'to_date' => $toDate])) }}">
                        Backend
                    </a>
                </li>
                <li class="{{ $tab === 'frontend' ? 'active' : '' }}">
                    <a href="{{ route('admin.log.index', array_filter(['tab' => 'frontend', 'from_date' => $fromDate, 'to_date' => $toDate])) }}">
                        Frontend
                    </a>
                </li>
            </ul>

            {{-- 5. Fitur Print & Pencarian "From Date..." dan "To..." --}}
            <div class="log-toolbar">
                <button type="button" class="btn-print-log" onclick="window.print()">
                    Print <i class="fa fa-print"></i>
                </button>

                <form method="GET" action="{{ route('admin.log.index') }}" class="log-date-form">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <input type="{{ $fromDate ? 'date' : 'text' }}"
                           name="from_date"
                           value="{{ $fromDate }}"
                           class="log-date-input"
                           placeholder="From Date..."
                           onfocus="this.type='date'"
                           onblur="if(!this.value)this.type='text'">
                    <input type="{{ $toDate ? 'date' : 'text' }}"
                           name="to_date"
                           value="{{ $toDate }}"
                           class="log-date-input"
                           placeholder="To..."
                           onfocus="this.type='date'"
                           onblur="if(!this.value)this.type='text'">
                    <button type="submit" class="btn-date-search" title="Cari berdasarkan rentang tanggal">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>

            {{-- 2. Grafik Statistik Pengunjung (Y = Jumlah, X = Bulan 'Tahun) --}}
            <div class="chart-wrap">
                <div class="chart-header">
                    <h4 class="chart-title">Statistik Pengunjung</h4>
                    <button type="button" class="chart-menu-btn" onclick="window.print()" title="Cetak grafik">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>

                <div class="chart-svg-container" id="visitorChartContainer">
                    <div class="chart-tooltip" id="visitorChartTooltip"></div>
                    <svg id="visitorChartSvg" width="100%" height="460" style="width: 100%; height: 460px; display: block;"></svg>
                </div>

                <div class="chart-legend">
                    <span class="chart-legend-dot"></span>
                    <span>Pengunjung</span>
                </div>
            </div>

            {{-- 4. Keterangan Menampilkan .... dari .... data di atas header tabel --}}
            <div class="log-summary">
                Menampilkan <b>{{ $logs->firstItem() ?? 0 }}-{{ $logs->lastItem() ?? 0 }}</b> dari <b>{{ number_format($logs->total(), 0, ',', '.') }}</b> data.
            </div>

            {{-- 3 & 6. Tabel Backend (6 kolom) vs Frontend (5 kolom) --}}
            <div class="table-responsive">
                <table class="table-log-stat">
                    <thead>
                        <tr>
                            <th style="width: 55px;">No.</th>
                            <th style="width: 175px;">Created At</th>
                            <th style="width: 145px;">Ip Address</th>
                            <th>Page</th>
                            <th style="width: 110px; text-align: center;">Emoticon</th>
                            @if ($tab === 'backend')
                                <th style="width: 140px;">Nama</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $l)
                            <tr>
                                <td>{{ ($logs->currentPage() - 1) * $logs->perPage() + $loop->iteration }}</td>
                                <td>{{ $l->created_at ?? '-' }}</td>
                                <td>{{ $l->ip_address ?: '-' }}</td>
                                <td>{{ $l->page ?: '/' }}</td>
                                <td class="td-emoticon">
                                    @if ($l->emoticon === null || $l->emoticon === '')
                                        &ndash;
                                    @elseif ((int) $l->emoticon === 1)
                                        😊
                                    @elseif ((int) $l->emoticon === 0)
                                        😐
                                    @else
                                        {{ $l->emoticon }}
                                    @endif
                                </td>
                                @if ($tab === 'backend')
                                    <td>{{ $l->username ?: 'superadmin' }}</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $tab === 'backend' ? 6 : 5 }}" style="text-align: center; padding: 28px; color: #777;">
                                    Tidak ada data pengunjung pada rentang tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->hasPages())
                <div class="clearfix" style="margin-top: 16px;">
                    <div class="pull-right">
                        {{ $logs->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        (function () {
            var points = @json($chartPoints);
            var svg = document.getElementById('visitorChartSvg');
            var tooltip = document.getElementById('visitorChartTooltip');
            var container = document.getElementById('visitorChartContainer');

            if (!svg) return;

            var W = Math.max(960, container ? container.clientWidth : 1200);
            var H = 460;
            svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
            var padLeft = 74;
            var padRight = 28;
            var padTop = 24;
            var padBottom = 46;
            var plotW = W - padLeft - padRight;
            var plotH = H - padTop - padBottom;

            var maxVal = 0;
            for (var i = 0; i < points.length; i++) {
                if (points[i].count > maxVal) {
                    maxVal = points[i].count;
                }
            }

            // Skala Y tetap: 0, 250, 500, 750, 1000, 1250
            var step = 250;
            var ticks = 5;
            var yMax = Math.max(1250, Math.ceil(maxVal / step) * step);
            var bottomY = padTop + plotH;

            // Buat kurva halus (monotone cubic bezier) agar tidak patah-patah tajam
            function buildSmoothPath(pts) {
                if (pts.length === 0) return '';
                if (pts.length === 1) return 'M ' + pts[0].x.toFixed(2) + ' ' + pts[0].y.toFixed(2);

                var d = 'M ' + pts[0].x.toFixed(2) + ' ' + pts[0].y.toFixed(2);
                for (var i = 0; i < pts.length - 1; i++) {
                    var p0 = pts[i];
                    var p1 = pts[i + 1];
                    var cpx1 = p0.x + (p1.x - p0.x) * 0.45;
                    var cpy1 = p0.y;
                    var cpx2 = p0.x + (p1.x - p0.x) * 0.55;
                    var cpy2 = p1.y;
                    d += ' C ' + cpx1.toFixed(2) + ' ' + cpy1.toFixed(2) + ', ' +
                         cpx2.toFixed(2) + ' ' + cpy2.toFixed(2) + ', ' +
                         p1.x.toFixed(2) + ' ' + p1.y.toFixed(2);
                }
                return d;
            }

            var html = '<defs>' +
                '<linearGradient id="visitorAreaGrad" x1="0" y1="0" x2="0" y2="1">' +
                '<stop offset="0%" stop-color="#3c8dbc" stop-opacity="0.28" />' +
                '<stop offset="85%" stop-color="#7cb5ec" stop-opacity="0.05" />' +
                '<stop offset="100%" stop-color="#7cb5ec" stop-opacity="0.0" />' +
                '</linearGradient>' +
                '<filter id="lineGlow" x="-5%" y="-10%" width="110%" height="130%">' +
                '<feDropShadow dx="0" dy="2" stdDeviation="2" flood-color="#3c8dbc" flood-opacity="0.22" />' +
                '</filter>' +
                '</defs>';

            // Grid horizontal & label sumbu Y
            for (var t = 0; t <= ticks; t++) {
                var val = Math.round((yMax / ticks) * t);
                var y = padTop + plotH - (val / yMax) * plotH;
                html += '<line x1="' + padLeft + '" y1="' + y.toFixed(1) + '" x2="' + (W - padRight) + '" y2="' + y.toFixed(1) + '" stroke="#eef2f6" stroke-dasharray="' + (t === 0 ? '0' : '4,3') + '" stroke-width="1" />';
                html += '<text x="' + (padLeft - 14) + '" y="' + (y + 4).toFixed(1) + '" text-anchor="end" fill="#555" font-size="12.5" font-family="Segoe UI, Arial, sans-serif">' + val + '</text>';
            }

            // Label vertikal "Jumlah" pada sumbu Y
            var midY = padTop + plotH / 2;
            html += '<text x="20" y="' + midY + '" text-anchor="middle" fill="#555" font-size="13.5" font-weight="600" font-family="Segoe UI, Arial, sans-serif" transform="rotate(-90 20 ' + midY + ')">Jumlah</text>';

            var coords = [];
            if (points.length > 0) {
                var n = points.length;

                for (var j = 0; j < n; j++) {
                    var cx = padLeft + (n === 1 ? plotW / 2 : (j / (n - 1)) * plotW);
                    var cy = padTop + plotH - (points[j].count / yMax) * plotH;
                    coords.push({ x: cx, y: cy, label: points[j].label, count: points[j].count });
                }

                // Label sumbu X (Bulan 'Tahun, tetap sama)
                var labelStep = Math.max(1, Math.round(n / 15));
                for (var k = 0; k < n; k++) {
                    var ymParts = points[k].ym ? points[k].ym.split('-') : [];
                    var monthNum = ymParts.length === 2 ? parseInt(ymParts[1], 10) : 0;
                    var showTick = (n <= 16) ? true : (monthNum === 1 || monthNum === 7 || (k % labelStep === 0 && n < 36));
                    if (showTick) {
                        var lx = coords[k].x;
                        html += '<line x1="' + lx.toFixed(1) + '" y1="' + bottomY + '" x2="' + lx.toFixed(1) + '" y2="' + (bottomY + 6) + '" stroke="#ccd6eb" stroke-width="1" />';
                        html += '<text x="' + lx.toFixed(1) + '" y="' + (bottomY + 24) + '" text-anchor="middle" fill="#555" font-size="12.5" font-family="Segoe UI, Arial, sans-serif">' + points[k].label + '</text>';
                    }
                }

                // Kurva halus + gradasi area di bawah garis
                var smoothD = buildSmoothPath(coords);
                var areaD = smoothD + ' L ' + coords[coords.length - 1].x.toFixed(2) + ' ' + bottomY.toFixed(2) +
                            ' L ' + coords[0].x.toFixed(2) + ' ' + bottomY.toFixed(2) + ' Z';

                html += '<path d="' + areaD + '" fill="url(#visitorAreaGrad)" />';
                html += '<path d="' + smoothD + '" fill="none" stroke="#3c8dbc" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" filter="url(#lineGlow)" />';

                // Garis bantu vertikal & titik aktif saat hover
                html += '<line id="chartHoverLine" x1="0" y1="' + padTop + '" x2="0" y2="' + bottomY + '" stroke="#94a3b8" stroke-width="1.2" stroke-dasharray="4,3" style="display:none;" />';

                // Titik data (tampilkan marker lembut pada titik yang memiliki data > 0)
                for (var c = 0; c < coords.length; c++) {
                    var hasVal = coords[c].count > 0;
                    html += '<circle class="chart-pt" data-idx="' + c + '" data-label="' + coords[c].label + '" data-count="' + coords[c].count + '" cx="' + coords[c].x.toFixed(2) + '" cy="' + coords[c].y.toFixed(2) + '" r="' + (hasVal ? '4' : '2.5') + '" fill="' + (hasVal ? '#ffffff' : '#3c8dbc') + '" fill-opacity="' + (hasVal ? '1' : '0') + '" stroke="' + (hasVal ? '#3c8dbc' : 'none') + '" stroke-width="2.2" style="transition: r 0.12s;" />';
                }
            } else {
                html += '<text x="' + (padLeft + plotW / 2) + '" y="' + (padTop + plotH / 2) + '" text-anchor="middle" fill="#999" font-size="13">Belum ada data grafik</text>';
            }

            // Garis bawah sumbu X
            html += '<line x1="' + padLeft + '" y1="' + bottomY + '" x2="' + (W - padRight) + '" y2="' + bottomY + '" stroke="#ccd6eb" stroke-width="1" />';

            svg.innerHTML = html;

            // Interaksi hover di sepanjang area grafik (mudah diarahkan tanpa harus pas di titik kecil)
            var hoverLine = document.getElementById('chartHoverLine');
            var circles = svg.querySelectorAll('.chart-pt');
            var activeCircle = null;

            svg.addEventListener('mousemove', function (e) {
                if (coords.length === 0 || !container) return;
                var svgRect = svg.getBoundingClientRect();
                var scaleX = W / svgRect.width;
                var mouseX = (e.clientX - svgRect.left) * scaleX;

                // Cari titik terdekat pada sumbu X
                var nearestIdx = 0;
                var minDist = Infinity;
                for (var i = 0; i < coords.length; i++) {
                    var d = Math.abs(coords[i].x - mouseX);
                    if (d < minDist) {
                        minDist = d;
                        nearestIdx = i;
                    }
                }

                var pt = coords[nearestIdx];
                if (activeCircle && activeCircle !== circles[nearestIdx]) {
                    var prevCount = parseInt(activeCircle.getAttribute('data-count'), 10) || 0;
                    activeCircle.setAttribute('r', prevCount > 0 ? '4' : '2.5');
                    activeCircle.setAttribute('fill', prevCount > 0 ? '#ffffff' : '#3c8dbc');
                    activeCircle.setAttribute('fill-opacity', prevCount > 0 ? '1' : '0');
                }

                activeCircle = circles[nearestIdx];
                if (activeCircle) {
                    activeCircle.setAttribute('r', '6.5');
                    activeCircle.setAttribute('fill', '#3c8dbc');
                    activeCircle.setAttribute('stroke', '#ffffff');
                    activeCircle.setAttribute('fill-opacity', '1');
                }

                if (hoverLine) {
                    hoverLine.setAttribute('x1', pt.x.toFixed(1));
                    hoverLine.setAttribute('x2', pt.x.toFixed(1));
                    hoverLine.style.display = 'block';
                }

                if (tooltip) {
                    tooltip.innerHTML = '<div style="font-size:11px;color:#64748b;margin-bottom:2px;">' + pt.label + '</div>' +
                        '<div><span style="color:#3c8dbc;">\u25CF</span> Pengunjung: <b>' + pt.count + '</b></div>';
                    tooltip.style.display = 'block';
                    var cRect = container.getBoundingClientRect();
                    var left = (pt.x / W) * cRect.width + 12;
                    var top = (pt.y / H) * cRect.height - 38;
                    if (left + 145 > cRect.width) left -= 155;
                    tooltip.style.left = Math.max(8, left) + 'px';
                    tooltip.style.top = Math.max(4, top) + 'px';
                }
            });

            svg.addEventListener('mouseleave', function () {
                if (activeCircle) {
                    var prevCount = parseInt(activeCircle.getAttribute('data-count'), 10) || 0;
                    activeCircle.setAttribute('r', prevCount > 0 ? '4' : '2.5');
                    activeCircle.setAttribute('fill', prevCount > 0 ? '#ffffff' : '#3c8dbc');
                    activeCircle.setAttribute('stroke', prevCount > 0 ? '#3c8dbc' : 'none');
                    activeCircle.setAttribute('fill-opacity', prevCount > 0 ? '1' : '0');
                    activeCircle = null;
                }
                if (hoverLine) hoverLine.style.display = 'none';
                if (tooltip) tooltip.style.display = 'none';
            });
        })();
    </script>
@endsection
