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
                @php
                    $itemKey = $tab['key'] ?? (string) $key;
                    $isPane = array_key_exists('is_pane', $tab) ? (bool) $tab['is_pane'] : empty($tab['url']);
                    $isExternal = ! empty($tab['external']);
                @endphp

                @if(! $isPane && ! empty($tab['url']))
                    <a href="{{ $tab['url'] }}"
                       class="{{ $btnClass }} {{ $active === $itemKey ? 'active' : '' }}"
                       @if($isExternal) target="_blank" rel="noopener" @endif>
                        @if(!empty($tab['icon']))
                            <i class="fa {{ $tab['icon'] }}"></i>
                        @endif
                        {{ $tab['label'] }}
                        @if($isExternal)
                            <i class="fa fa-external-link" aria-hidden="true" style="font-size:11px;margin-left:4px;"></i>
                        @endif
                    </a>
                @else
                    <button type="button"
                            class="{{ $btnClass }} {{ $active === $itemKey ? 'active' : '' }}"
                            @if($jsHandler) onclick="{{ $jsHandler }}('{{ $itemKey }}', this)" @endif>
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

