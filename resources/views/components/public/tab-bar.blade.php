@props([
    'tabs' => [],
    'active' => '',
    'barClass' => 'profil-tabs-bar',
    'navClass' => 'profil-tabs-nav',
    'btnClass' => 'ptab-btn',
    'jsHandler' => null,
])

<div class="{{ $barClass }}">
    <div class="container">
        <div class="{{ $navClass }}">
            @foreach($tabs as $key => $tab)
                @if(!empty($tab['url']))
                    <a href="{{ $tab['url'] }}" class="{{ $btnClass }} {{ $active === $key ? 'active' : '' }}">
                        @if(!empty($tab['icon']))
                            <i class="fa {{ $tab['icon'] }}"></i>
                        @endif
                        {{ $tab['label'] }}
                    </a>
                @else
                    <button type="button"
                            class="{{ $btnClass }} {{ $active === $key ? 'active' : '' }}"
                            @if($jsHandler) onclick="{{ $jsHandler }}('{{ $key }}', this)" @endif>
                        @if(!empty($tab['icon']))
                            <i class="fa {{ $tab['icon'] }}"></i>
                        @endif
                        {{ $tab['label'] }}
                    </button>
                @endif
            @endforeach
        </div>
    </div>
</div>

