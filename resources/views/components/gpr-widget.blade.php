@props(['gpr' => []])

<div class="shortcut-block">
    <h3>{{ __('portal.home.shortcuts.gpr_articles') }}</h3>
    @if(($gpr['mode'] ?? '') === 'widget')
        <div class="gpr-widget-wrap">
            {!! $gpr['widget_html'] !!}
        </div>
        @if(!empty($gpr['script_url']))
            <script type="text/javascript" src="{{ $gpr['script_url'] }}" async></script>
        @endif
    @elseif(!empty($gpr['items']))
        <div class="gpr-card gpr-home-card">
            <div class="gpr-list">
                @foreach($gpr['items'] as $gprItem)
                    <a href="{{ $gprItem['url'] }}"
                       @if(!empty($gprItem['external'])) target="_blank" rel="noopener" @endif
                       class="gpr-item">
                        <div>
                            <div class="gpr-item-date">{{ $gprItem['meta'] }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
