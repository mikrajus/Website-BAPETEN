<section class="hero-slider" id="heroSlider">
    @forelse($sliders as $s)
        @php($videoEmbed = $s->video_embed_url)
        <div class="hero-slide hero-slide-dynamic {{ $loop->first ? 'active' : '' }}" @if($s->thumb_url) data-bg="{{ $s->thumb_url }}" @endif>
            @if($videoEmbed)
                <iframe class="hero-slide-video"
                        src="{{ $videoEmbed }}"
                        title="{{ $s->short_title }}"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        loading="lazy"></iframe>
            @endif
            <div class="hero-overlay"></div>
            <div class="container hero-slide-inner">
                <div class="hero-card-glass">
                    <h1>{{ $s->short_title }}</h1>
                    @if($s->short_description !== '')
                        <p>{{ $s->short_description }}</p>
                    @endif
                    <a href="{{ $s->target_url }}" class="btn-hero-gold">
                        {{ __('portal.hero.learn_more') }} <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="hero-slide active hero-slide-default">
            <div class="hero-overlay"></div>
        </div>
    @endforelse

    @if($sliders->count() > 1)
        <button type="button" class="hero-arrow prev" onclick="moveSlide(-1)" aria-label="{{ __('portal.hero.prev_slide') }}">
            <i class="fa fa-chevron-left"></i>
        </button>
        <button type="button" class="hero-arrow next" onclick="moveSlide(1)" aria-label="{{ __('portal.hero.next_slide') }}">
            <i class="fa fa-chevron-right"></i>
        </button>
    @endif
</section>
