<div class="top-bar">
    <div class="container top-bar-inner">
        <a href="{{ route('public.kontak') }}">{{ ($isEn ?? false) ? 'Contact Us' : 'Kontak Kami' }}</a>
        <span class="sep">|</span>
        <div class="lang-switch">
            <a href="{{ route('public.lang', 'en') }}" class="{{ ($isEn ?? false) ? 'active' : '' }}" id="lang-en">English</a>
            <span class="sep">|</span>
            <a href="{{ route('public.lang', 'id') }}" class="{{ ! ($isEn ?? false) ? 'active' : '' }}" id="lang-id">Bahasa Indonesia</a>
        </div>
    </div>
</div>

