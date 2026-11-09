<section class="hero-slider" id="heroSlider">
    <div class="hero-slide active hero-slide-default">
        <div class="hero-overlay"></div>
        <div class="container hero-slide-inner">
            <div class="hero-card-glass">
                <h1>{{ ($isEn ?? false) ? 'Radiation Detection and Nuclear Material Security' : 'Deteksi Radiasi dan Pengamanan Bahan Nuklir' }}</h1>
                <p>
                    @if($isEn ?? false)
                        Operation of <em>Radiation Portal Monitor</em> (RPM) systems at major international container ports to detect radioactive material anomalies and prevent cross-border nuclear smuggling.
                    @else
                        Pengoperasian sistem <em>Radiation Portal Monitor</em> (RPM) di pelabuhan utama peti kemas internasional untuk mendeteksi anomali zat radioaktif dan mencegah penyelundupan bahan nuklir lintas batas negara.
                    @endif
                </p>
                <a href="{{ route('public.iconsep') }}" class="btn-hero-gold">
                    {{ ($isEn ?? false) ? 'Explore I-CoNCEPT' : 'Jelajahi I-CoNCEPT' }} <i class="fa fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    @foreach($sliders as $s)
        <div class="hero-slide hero-slide-dynamic" data-bg="{{ $s->thumb_url }}">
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
    @endforeach

    <button type="button" class="hero-arrow prev" onclick="moveSlide(-1)" aria-label="Previous Slide">
        <i class="fa fa-chevron-left"></i>
    </button>
    <button type="button" class="hero-arrow next" onclick="moveSlide(1)" aria-label="Next Slide">
        <i class="fa fa-chevron-right"></i>
    </button>
</section>

