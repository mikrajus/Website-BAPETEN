(function () {
    'use strict';

    var dataEl = document.getElementById('visitor-chart-data');
    var points = [];
    if (dataEl && dataEl.textContent) {
        try {
            points = JSON.parse(dataEl.textContent) || [];
        } catch (e) {
            points = [];
        }
    }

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
        for (var idx = 0; idx < pts.length - 1; idx++) {
            var p0 = pts[idx];
            var p1 = pts[idx + 1];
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

        // Label sumbu X (Bulan 'Tahun)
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

        // Titik data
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

    // Interaksi hover di sepanjang area grafik
    var hoverLine = document.getElementById('chartHoverLine');
    var circles = svg.querySelectorAll('.chart-pt');
    var activeCircle = null;

    svg.addEventListener('mousemove', function (e) {
        if (coords.length === 0 || !container) return;
        var svgRect = svg.getBoundingClientRect();
        var scaleX = W / svgRect.width;
        var mouseX = (e.clientX - svgRect.left) * scaleX;

        var nearestIdx = 0;
        var minDist = Infinity;
        for (var m = 0; m < coords.length; m++) {
            var d = Math.abs(coords[m].x - mouseX);
            if (d < minDist) {
                minDist = d;
                nearestIdx = m;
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
