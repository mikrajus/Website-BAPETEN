<header class="main-header">
    <div class="container header-inner">
        <a href="{{ route('public.home') }}" class="brand-logo">
            <div class="brand-emblem">
                <img src="{{ asset('assets/img/logo_bapeten.jpg') }}" alt="Logo BAPETEN" class="brand-emblem-img">
            </div>
            <div class="brand-text">
                @if($isEn ?? false)
                    <span>NUCLEAR ENERGY</span>
                    <span>REGULATORY AGENCY</span>
                @else
                    <span>BADAN PENGAWAS</span>
                    <span>TENAGA NUKLIR</span>
                @endif
            </div>
        </a>

        <nav class="main-nav" id="mainNav">
            @foreach(($headerNavItems ?? []) as $navItem)
                @php($hasChildren = !empty($navItem['children']))
                <div class="nav-item">
                    <a href="{{ $navItem['url'] }}"
                       class="nav-link {{ !empty($navItem['active']) ? 'active' : '' }}"
                       @if(!empty($navItem['external'])) target="_blank" rel="noopener noreferrer" @endif>
                        {{ $navItem['label'] }}
                        @if($hasChildren)
                            <i class="fa fa-chevron-down"></i>
                        @endif
                    </a>

                    @if($hasChildren)
                        <div class="dropdown-menu">
                            @foreach($navItem['children'] as $child)
                                @php($hasSubChildren = !empty($child['children']))
                                <div class="dropdown-item-group {{ $hasSubChildren ? 'has-children' : '' }}">
                                    <a href="{{ $child['url'] }}"
                                       class="dropdown-link"
                                       @if($hasSubChildren) onclick="toggleDropdownSubmenu(event, this)" @endif
                                       @if(!empty($child['external']) && !$hasSubChildren) target="_blank" rel="noopener noreferrer" @endif>
                                        @if($hasSubChildren)
                                            <svg class="dropdown-layers-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                                <polyline points="2 12 12 17 22 12"></polyline>
                                                <polyline points="2 17 12 22 22 17"></polyline>
                                            </svg>
                                        @elseif(!empty($child['icon']))
                                            <i class="fa {{ $child['icon'] }}"></i>
                                        @endif
                                        <span>{{ $child['label'] }}</span>
                                    </a>

                                    @if($hasSubChildren)
                                        <div class="dropdown-sublist">
                                            @foreach($child['children'] as $subChild)
                                                <a href="{{ $subChild['url'] }}"
                                                   class="dropdown-sublink"
                                                   @if(!empty($subChild['external'])) target="_blank" rel="noopener noreferrer" @endif>
                                                    {{ $subChild['label'] }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </nav>

        <div class="header-actions-wrap">
            <button type="button" class="btn-emergency-header" onclick="openEmergencyModal()">
                <span class="siren-dot">
                    <img src="{{ asset('assets/img/kedaruratan-logo.png') }}" alt="Kedaruratan 24 Jam" class="siren-dot-img">
                </span>
                <span class="btn-text">
                    <span>{{ ($isEn ?? false) ? 'Emergency' : 'Kedaruratan' }}</span>
                    <span>{{ ($isEn ?? false) ? '24 Hours' : '24 Jam' }}</span>
                </span>
            </button>
            <button type="button" class="mobile-menu-btn" onclick="document.getElementById('mainNav').classList.toggle('mobile-open')">
                <i class="fa fa-bars"></i>
            </button>
        </div>
    </div>
</header>
