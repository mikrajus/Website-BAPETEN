<section class="hero-slider" id="heroSlider">
    @forelse($sliders as $s)
        <div class="hero-slide hero-slide-dynamic {{ $loop->first ? 'active' : '' }}" data-bg="{{ $s->thumb_url }}">
            <div class="hero-overlay"></div>
            <div class="container hero-slide-inner">
                <div class="hero-card-glass">
                    <h1>{{ $s->short_title }}</h1>
                    <p>{{ $s->short_description }}</p>
                    <a href="{{ $s->target_url }}" class="btn-hero-gold">
                        {{ ($isEn ?? false) ? 'Learn More' : 'Selengkapnya' }} <i class="fa fa-arrow-circle-right"></i>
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
        <button type="button" class="hero-arrow prev" onclick="moveSlide(-1)" aria-label="Previous Slide">
            <i class="fa fa-chevron-left"></i>
        </button>
        <button type="button" class="hero-arrow next" onclick="moveSlide(1)" aria-label="Next Slide">
            <i class="fa fa-chevron-right"></i>
        </button>
    @endif
</section>
