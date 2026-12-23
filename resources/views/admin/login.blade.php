<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · Admin BAPETEN.Go.Id</title>
    <link href="{{ \App\Support\Asset::url('font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ \App\Support\Asset::url('assets/css/admin/admin-login.css') }}" rel="stylesheet">
</head>
<body class="hold-transition login-page">

    <div class="login-box">
        <div class="login-brand">
            <h1 class="login-logo">
                <a href="{{ url('/') }}"><b>BAPETEN</b>.GO.ID</a>
            </h1>
            <p class="login-subtitle">Portal Administrasi WebGo</p>
        </div>

        <div class="login-box-body">
            @if ($errors->any())
                <div class="callout-danger" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <p class="login-box-msg">Silakan masuk menggunakan akun administrator Anda.</p>

            <form id="login-form" action="{{ route('admin.login.proses') }}" method="post" novalidate>
                @csrf

                <div class="form-group required">
                    <label class="control-label" for="loginform-username">Username</label>
                    <div class="input-wrap">
                        <i class="fa fa-user input-icon" aria-hidden="true"></i>
                        <input type="text"
                               id="loginform-username"
                               class="form-control {{ $errors->has('username') ? 'is-invalid' : '' }}"
                               name="username"
                               value="{{ old('username') }}"
                               placeholder="Masukkan username"
                               required
                               autofocus
                               autocomplete="username">
                    </div>
                </div>

                <div class="form-group required">
                    <label class="control-label" for="password-field">Password</label>
                    <div class="input-wrap">
                        <i class="fa fa-lock input-icon" aria-hidden="true"></i>
                        <input type="password"
                               id="password-field"
                               class="form-control has-toggle {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               name="password"
                               placeholder="Masukkan password"
                               required
                               autocomplete="current-password">
                        <button type="button" class="password-toggle" id="password-toggle" aria-label="Tampilkan kata sandi" title="Tampilkan/Sembunyikan Password">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group required">
                    <label class="control-label" for="captcha-field">Kode Keamanan (Captcha)</label>
                    <div class="captcha-row">
                        <div class="captcha-preview" id="captcha-preview" title="Klik untuk memuat ulang kode">
                            <img id="captcha-img"
                                 src="{{ route('admin.captcha') }}"
                                 data-captcha-url="{{ route('admin.captcha') }}"
                                 alt="Gambar Kode Captcha">
                        </div>
                        <button type="button" class="btn-refresh-captcha" id="refresh-captcha" title="Ganti kode keamanan">
                            <i class="fa fa-refresh"></i> Ubah Kode
                        </button>
                    </div>
                    <div class="input-wrap">
                        <i class="fa fa-shield input-icon" aria-hidden="true"></i>
                        <input type="text"
                               id="captcha-field"
                               class="form-control captcha-input {{ $errors->has('captcha') ? 'is-invalid' : '' }}"
                               name="captcha"
                               maxlength="5"
                               placeholder="Ketik 5 karakter di atas"
                               required
                               autocomplete="off">
                    </div>
                </div>

                <div class="form-actions">
                    <label class="checkbox" for="loginform-rememberme">
                        <input type="checkbox" id="loginform-rememberme" name="remember" value="1" {{ old('remember', true) ? 'checked' : '' }}>
                        <span>Ingat Saya</span>
                    </label>
                    <button type="submit" class="btn-submit" name="login-button">
                        <i class="fa fa-sign-in"></i> Masuk
                    </button>
                </div>
            </form>

            <div class="login-footer">
                <a href="{{ url('/') }}" class="back-link">
                    <i class="fa fa-arrow-left"></i> Kembali ke halaman pengunjung
                </a>
            </div>
        </div>
    </div>

    <script src="{{ \App\Support\Asset::url('assets/js/admin/login.js') }}"></script>
</body>
</html>
