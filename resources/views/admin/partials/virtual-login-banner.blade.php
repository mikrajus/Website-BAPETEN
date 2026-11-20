{{-- Banner peringatan dan hitung mundur saat Superadmin sedang menjalankan sesi Virtual Login --}}
@if (session()->has('impersonator_id'))
    @php
        $expiresAt = session('impersonation_expires_at');
        $remainingSec = $expiresAt ? max(0, (int) now()->diffInSeconds($expiresAt, false)) : 0;
    @endphp
    <div class="virtual-login-banner" role="status" aria-live="polite">
        <div class="virtual-login-left">
            <div class="virtual-login-ico">
                <i class="fa fa-user"></i>
            </div>
            <div>
                <div class="virtual-login-title">
                    <span class="virtual-login-badge">Mode Virtual Login Aktif</span>
                    Anda sedang masuk sebagai <strong>{{ Auth::user()->username }}</strong>
                    <small>({{ ucfirst(Auth::user()->primary_role ?? 'User') }})</small>
                </div>
                <div class="virtual-login-sub">
                    Sesi ini dijalankan oleh Superadmin <strong>{{ session('impersonator_name') }}</strong>. Seluruh aktivitas tercatat pada audit log.
                </div>
            </div>
        </div>
        <div class="virtual-login-actions">
            @if ($remainingSec > 0)
                <span class="virtual-timer-chip" id="virtual-timer-chip" data-seconds="{{ $remainingSec }}" title="Sisa waktu sebelum sesi Virtual Login berakhir otomatis">
                    <i class="fa fa-clock-o"></i>
                    <span id="virtual-timer-text">{{ gmdate('i:s', $remainingSec) }}</span>
                </span>
            @endif
            <form action="{{ route('admin.impersonate.leave') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-leave-virtual">
                    <i class="fa fa-sign-out"></i> Akhiri Virtual Login &amp; Kembali ke Superadmin
                </button>
            </form>
        </div>
    </div>
@endif
