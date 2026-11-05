@use('App\Support\Html')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAPETEN · Integrasi Data</title>
    <style>
        :root {
            --primary: #1d4ed8;
            --primary-dark: #1e40af;
            --navy: #0b2545;
            --navy-2: #12315c;
            --bg: #f4f7fb;
            --surface: #ffffff;
            --border: #e5eaf1;
            --text: #1e293b;
            --text-2: #475569;
            --text-3: #94a3b8;
            --green: #16a34a;
            --font: "Segoe UI", system-ui, -apple-system, Roboto, "Helvetica Neue", Arial, sans-serif;
            --radius: 16px;
        }
        * { box-sizing: border-box; }
        body { font-family: var(--font); margin: 0; background: var(--bg); color: var(--text); line-height: 1.55; }
        a { color: var(--primary); text-decoration: none; }
        code { background: #eef2f7; border: 1px solid var(--border); border-radius: 5px; padding: 1px 6px; font-size: 12px; color: var(--text-2); }

        /* Navbar */
        .navbar {
            position: sticky; top: 0; z-index: 20;
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
        }
        .navbar-inner { max-width: 1180px; margin: 0 auto; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 11px; color: var(--navy); }
        .brand-logo { width: 38px; height: 38px; border-radius: 11px; background: linear-gradient(135deg, #2f6ee0, var(--primary-dark)); color: #fff; font-weight: 800; display: flex; align-items: center; justify-content: center; font-size: 16px; }
        .brand strong { font-size: 15px; display: block; line-height: 1.2; }
        .brand span { font-size: 11.5px; color: var(--text-3); }
        .nav-actions { display: flex; gap: 10px; }
        .btn-admin {
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text-2);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: all .15s;
        }
        .btn-admin:hover { border-color: var(--primary); color: var(--primary); background: #eff6ff; }

        /* Hero */
        .hero {
            max-width: 1180px; margin: 28px auto 0; padding: 0 24px;
        }
        .hero-inner {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-2) 55%, #1d4ed8 140%);
            border-radius: 22px;
            padding: 40px 44px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            box-shadow: 0 24px 50px -30px rgba(11, 37, 69, .8);
            position: relative;
            overflow: hidden;
        }
        .hero h1 { font-size: clamp(22px, 3vw, 30px); margin: 0 0 10px; }
        .hero p { margin: 0; max-width: 560px; color: #c3d0e4; font-size: 14.5px; }
        .hero-badge {
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 12.5px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .hero-badge b { font-size: 15px; color: #fff; }

        /* Layout */
        .container { max-width: 1180px; margin: 0 auto; padding: 28px 24px 60px; }
        .section { margin-bottom: 36px; }
        .section-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .section-head h2 { margin: 0; font-size: 18px; color: var(--navy); }
        .section-head .count { background: #eef2f7; color: var(--text-2); border-radius: 999px; font-size: 12px; font-weight: 700; padding: 4px 11px; }

        /* Cards */
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); box-shadow: 0 1px 2px rgba(15, 23, 42, .05); padding: 20px; }
        .grid { display: grid; gap: 16px; }
        .grid-slider { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); }
        .grid-news { grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
        .slider-card {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--border);
            background: var(--surface);
            box-shadow: 0 1px 2px rgba(15,23,42,.05);
            transition: transform .15s, box-shadow .15s;
        }
        .slider-card:hover { transform: translateY(-3px); box-shadow: 0 18px 34px -20px rgba(15, 23, 42, .4); }
        .slider-thumb { height: 110px; background: linear-gradient(135deg, #1e3a8a, #2563eb); display: flex; align-items: center; justify-content: center; font-size: 30px; color: rgba(255,255,255,.85); overflow: hidden; }
        .slider-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .slider-body { padding: 14px 16px; }
        .slider-body h3 { margin: 0 0 4px; font-size: 14.5px; }
        a.slider-body h3 { color: var(--text); }
        a.slider-body h3:hover { color: var(--primary); }
        .slider-body p { margin: 0; font-size: 12.5px; color: var(--text-3); }

        .news-card { display: flex; flex-direction: column; }
        .news-top { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px; }
        .tag { background: #eff6ff; color: var(--primary-dark); border-radius: 999px; font-size: 11px; font-weight: 700; padding: 4px 11px; }
        .news-card h3 { margin: 0 0 8px; font-size: 15px; line-height: 1.4; }
        .news-card h3 a { color: var(--text); }
        .news-card h3 a:hover { color: var(--primary); }
        .news-meta { margin-top: auto; font-size: 12px; color: var(--text-3); padding-top: 12px; border-top: 1px dashed var(--border); }

        .galeri-card { text-align: center; overflow: hidden; padding: 0 0 18px; }
        .galeri-card .galeri-thumb { height: 130px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #eef2ff, #e0f2fe); font-size: 38px; color: var(--primary); }
        .galeri-card .galeri-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .galeri-card .galeri-body { padding: 14px 18px 0; }
        .galeri-card h3 { margin: 0 0 4px; font-size: 14px; }
        .galeri-card p { margin: 0; font-size: 12px; color: var(--text-3); }

        /* Chip kategori */
        .chip-wrap { display: flex; flex-wrap: wrap; gap: 10px; }
        .chip {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-2);
            font-weight: 600;
            font-size: 13px;
            padding: 9px 16px;
            border-radius: 999px;
            transition: all .15s;
        }
        .chip:hover { border-color: var(--primary); color: var(--primary); background: #eff6ff; }

        /* Dokumen */
        .doc-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 12px; }
        .doc-item { display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; transition: border-color .15s; }
        .doc-item:hover { border-color: var(--primary); }
        .doc-ico { width: 40px; height: 40px; border-radius: 11px; background: #f8fafc; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .doc-item strong { font-size: 13px; display: block; }
        .doc-item span { font-size: 11.5px; color: var(--text-3); }

        /* Footer */
        .footer { border-top: 1px solid var(--border); background: var(--surface); }
        .footer-inner { max-width: 1180px; margin: 0 auto; padding: 22px 24px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 12.5px; color: var(--text-3); }
        .footer-inner b { color: var(--text-2); }

        @media (max-width: 640px) {
            .hero-inner { padding: 28px 24px; }
            .navbar-inner, .footer-inner { padding: 14px 16px; }
            .container { padding: 20px 16px 40px; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-logo">B</span>
                <span>
                    <strong>BAPETEN</strong>
                    <span>Integrasi Data &amp; Informasi</span>
                </span>
            </a>
            <div class="nav-actions">
                <a href="{{ url('/webgo/login') }}" class="btn-admin">CMS Admin →</a>
            </div>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-inner">
            <div>
                <h1>Badan Pengawas Tenaga Nuklir</h1>
                <p>Seluruh data pada halaman ini diambil langsung dari database situs: banner slider, berita, kategori, galeri media, dan kelompok dokumen.</p>
            </div>
            <div class="hero-badge">
                <span style="color:#8fa6c6;">Data terhubung</span>
                <b>🟢 {{ $sliders->count() }} banner aktif</b>
            </div>
        </div>
    </div>

    <div class="container">

        @if($sliders->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <h2>🖼️ Banner Slider</h2>
                <span class="count">Tabel slider</span>
            </div>
            <div class="grid grid-slider">
                @foreach($sliders as $slider)
                    <div class="slider-card">
                        <div class="slider-thumb">
                            @if($slider->thumb_url)
                                <img src="{{ $slider->thumb_url }}" alt="{{ $slider->title }}">
                            @else
                                🖼️
                            @endif
                        </div>
                        <div class="slider-body">
                            @if($slider->url)
                                <a href="{{ $slider->url }}"><h3>{{ $slider->title }}</h3></a>
                            @else
                                <h3>{{ $slider->title }}</h3>
                            @endif
                            @if($slider->description)
                                <p>{{ Html::excerpt($slider->description, 90) }}</p>
                            @else
                                <p>File: <code>{{ $slider->file ?? 'Belum tersedia' }}</code></p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        <section class="section">
            <div class="section-head">
                <h2>📰 Berita Terbaru</h2>
                <span class="count">{{ $beritaTerbaru->count() }} data · tabel post</span>
            </div>
            <div class="grid grid-news">
                @forelse($beritaTerbaru as $berita)
                    <div class="card news-card">
                        <div class="news-top">
                            @if($berita->kategori)
                                <span class="tag">{{ $berita->kategori->nama_kategori }}</span>
                            @else
                                <span class="tag" style="background:#f1f5f9; color:var(--text-3);">Umum</span>
                            @endif
                        </div>
                        <h3>{{ $berita->judul }}</h3>
                        <div class="news-meta">📅 {{ $berita->tgl_tayang ?? $berita->created_at ?? '-' }}</div>
                    </div>
                @empty
                    <p style="color:var(--text-3);">Belum ada berita.</p>
                @endforelse
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <h2>📸 Galeri Media</h2>
                <span class="count">{{ $galeriList->count() }} data · tabel galeri</span>
            </div>
            <div class="grid grid-news">
                @forelse($galeriList as $galeri)
                    <div class="card galeri-card">
                        <div class="galeri-thumb">
                            @if($galeri->first_image_url)
                                <img src="{{ $galeri->first_image_url }}" alt="{{ $galeri->name }}">
                            @else
                                📸
                            @endif
                        </div>
                        <div class="galeri-body">
                            <h3>{{ $galeri->name }}</h3>
                            @if($galeri->description)
                                <p>{{ Html::excerpt($galeri->description, 80) }}</p>
                            @else
                                <p>Tidak ada deskripsi</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p style="color:var(--text-3);">Belum ada data galeri.</p>
                @endforelse
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <h2>🏷️ Kategori Berita</h2>
                <span class="count">{{ $kategoriList->count() }} kategori</span>
            </div>
            <div class="chip-wrap">
                @foreach($kategoriList as $kategori)
                    <span class="chip">{{ $kategori->nama_kategori }}</span>
                @endforeach
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <h2>📂 Kelompok Dokumen</h2>
                <span class="count">{{ $dokumenGroups->count() }} group</span>
            </div>
            <div class="doc-list">
                @forelse($dokumenGroups as $dok)
                    <div class="doc-item">
                        <div class="doc-ico">📄</div>
                        <div>
                            <strong>Group ID: {{ $dok->GroupId }}</strong>
                            <span>Pengelola: {{ $dok->user_id ?? '—' }}</span>
                        </div>
                    </div>
                @empty
                    <p style="color:var(--text-3);">Belum ada data dokumen.</p>
                @endforelse
            </div>
        </section>

    </div>

    <footer class="footer">
        <div class="footer-inner">
            <span><b>WebGo BAPETEN</b> · Badan Pengawas Tenaga Nuklir</span>
            <span>Data langsung dari <code>db_bapeten_dev</code></span>
        </div>
    </footer>
</body>
</html>