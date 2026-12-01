<section class="strategic-section">
    <div class="container">
        <div class="strategic-top-bar">
            <div>
                <h2>{{ ($isEn ?? false) ? 'BAPETEN Strategic Information' : 'Informasi Strategis BAPETEN' }}</h2>
                <p>{{ ($isEn ?? false) ? 'Official press release channel for nuclear regulatory supervision' : 'Kanal resmi siaran pers pengawasan ketenaganukliran' }}</p>
            </div>
        </div>

        <div class="strategic-filter-row">
            <span class="s-filter-btn active">
                {{ ($isEn ?? false) ? 'All' : 'Semua' }}
            </span>
            <a href="{{ route('public.publikasi', ['kategori' => 'siaran-pers']) }}" class="s-filter-btn">
                {{ ($isEn ?? false) ? 'Press Release' : 'Siaran Pers' }}
            </a>
            <a href="{{ route('public.publikasi', ['kategori' => 'berita']) }}" class="s-filter-btn">
                {{ ($isEn ?? false) ? 'News' : 'Berita' }}
            </a>
        </div>

        <div class="strategic-grid">
            <div>
                <div class="bt-col-header">
                    <h3>{{ ($isEn ?? false) ? 'Press Release' : 'Siaran Pers' }}</h3>
                </div>
                <div class="sp-featured-wrap">
                    @if(!empty($strategic['featured']))
                        <div class="sp-img-box">
                            <img src="{{ $strategic['featured']['image'] }}"
                                 alt="{{ $strategic['featured']['title'] }}"
                                 onerror="this.onerror=null;this.src='{{ asset('assets/img/default-news.svg') }}'">
                        </div>

                        <div class="sp-card-body">
                            <div class="sp-meta-row">
                                <div class="sp-meta-left">
                                    <span class="sp-meta-date"><i class="fa fa-calendar"></i> {{ $strategic['featured']['date'] }}</span>
                                    <span class="sp-meta-sep">|</span>
                                    <span class="unit-name">{{ $strategic['featured']['unit'] }}</span>
                                </div>
                                <div class="sp-meta-views">
                                    | <i class="fa fa-eye"></i> {{ $strategic['featured']['views'] }}
                                </div>
                            </div>

                            <h3 class="sp-title" id="featuredSpeechTitle">
                                <a href="{{ $strategic['featured']['url'] }}">
                                    {{ $strategic['featured']['title'] }}
                                </a>
                            </h3>

                            <p class="sp-desc" id="featuredSpeechDesc">
                                {{ $strategic['featured']['description'] }}
                            </p>

                            <div class="sp-actions-row">
                                <div class="sp-btns-left">
                                    <button type="button" class="btn-sp-gold" onclick="speakFeatured(this)" aria-pressed="false">
                                        <i class="fa fa-volume-up" aria-hidden="true"></i> {{ ($isEn ?? false) ? 'Listen' : 'Dengarkan' }}
                                    </button>
                                    <button type="button" class="btn-sp-gold" onclick="shareArticle('{{ $strategic['featured']['url'] }}')">
                                        <i class="fa fa-share-alt"></i> {{ ($isEn ?? false) ? 'Share' : 'Bagikan' }}
                                    </button>
                                </div>
                                <a href="{{ $strategic['featured']['url'] }}" class="sp-readmore">
                                    {{ ($isEn ?? false) ? 'Read More' : 'Baca Selengkapnya' }} <i class="fa fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="sp-empty-state">
                            <i class="fa fa-bullhorn" aria-hidden="true"></i>
                            <p>{{ ($isEn ?? false) ? 'No press releases have been published yet.' : 'Belum ada siaran pers yang dipublikasikan.' }}</p>
                        </div>
                    @endif
                </div>
                <div class="sp-bottom-index-wrap">
                    <a href="{{ route('public.publikasi', ['kategori' => 'siaran-pers']) }}" class="btn-indeks-lengkap">
                        <span>{{ ($isEn ?? false) ? 'Complete Press Release Index' : 'Indeks Siaran Pers Lengkap' }}</span>
                        <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div>
                <div class="bt-col-header">
                    <h3>{{ ($isEn ?? false) ? 'Latest News' : 'Berita Terkini' }}</h3>
                </div>

                <div class="bt-cards-stack">
                    @foreach($strategic['news_cards'] as $card)
                        <x-public.news-card-compact
                            :card="$card"
                            :read-more-label="($isEn ?? false) ? 'Read More' : 'Baca Selengkapnya'"
                        />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

