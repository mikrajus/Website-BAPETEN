<section class="strategic-section">
    <div class="container">
        <div class="strategic-top-bar">
            <div>
                <h2>{{ __('portal.home.strategic.title') }}</h2>
                <p>{{ __('portal.home.strategic.subtitle') }}</p>
            </div>
        </div>

        <div class="strategic-filter-row">
            <span class="s-filter-btn active">
                {{ __('portal.nav.all') }}
            </span>
            <a href="{{ route('public.publikasi', ['kategori' => 'siaran-pers']) }}" class="s-filter-btn">
                {{ __('portal.nav.press_release') }}
            </a>
            <a href="{{ route('public.publikasi', ['kategori' => 'berita']) }}" class="s-filter-btn">
                {{ __('portal.nav.news') }}
            </a>
        </div>

        <div class="strategic-grid">
            <div>
                <div class="bt-col-header">
                    <h3>{{ __('portal.home.strategic.press_release') }}</h3>
                </div>
                <div class="sp-featured-wrap">
                    @if(!empty($strategic['featured']))
                        @if(!empty($strategic['featured']['image']))
                            <div class="sp-img-box">
                                <img src="{{ $strategic['featured']['image'] }}"
                                     alt="{{ $strategic['featured']['title'] }}">
                            </div>
                        @endif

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
                                        <i class="fa fa-volume-up" aria-hidden="true"></i> {{ __('portal.home.strategic.listen') }}
                                    </button>
                                    <button type="button" class="btn-sp-gold" onclick="shareArticle('{{ $strategic['featured']['url'] }}')">
                                        <i class="fa fa-share-alt"></i> {{ __('portal.home.strategic.share') }}
                                    </button>
                                </div>
                                <a href="{{ $strategic['featured']['url'] }}" class="sp-readmore">
                                    {{ __('portal.home.strategic.read_more') }} <i class="fa fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="sp-empty-state">
                            <i class="fa fa-bullhorn" aria-hidden="true"></i>
                            <p>{{ __('portal.home.strategic.empty_press_release') }}</p>
                        </div>
                    @endif
                </div>
                <div class="sp-bottom-index-wrap">
                    <a href="{{ route('public.publikasi', ['kategori' => 'siaran-pers']) }}" class="btn-indeks-lengkap">
                        <span>{{ __('portal.home.strategic.full_press_index') }}</span>
                        <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div>
                <div class="bt-col-header">
                    <h3>{{ __('portal.home.strategic.latest_news') }}</h3>
                </div>

                <div class="bt-cards-stack">
                    @foreach($strategic['news_cards'] as $card)
                        <x-public.news-card-compact
                            :card="$card"
                            :read-more-label="__('portal.home.strategic.read_more')"
                        />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

