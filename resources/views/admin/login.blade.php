<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · Admin BAPETEN.Go.Id</title>
    <link href="{{ asset('font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <style>
        :root {
            --navy: #0b2545;
            --navy-2: #12315c;
            --primary: #1d4ed8;
            --primary-hover: #1e40af;
            --bg: #eef2f7;
            --surface: #ffffff;
            --border: #d8e0ec;
            --text: #1e293b;
            --text-muted: #64748b;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", "Source Sans Pro", system-ui, -apple-system, Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: var(--text);
            background: radial-gradient(circle at top right, #dbeafe 0%, var(--bg) 45%, #e2e8f0 100%);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            transition: color .15s;
        }
        a:hover {
            color: var(--primary-hover);
        }

        .login-box {
            width: 100%;
            max-width: 410px;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-logo {
            font-size: 26px;
            font-weight: 400;
            letter-spacing: -0.3px;
            margin: 0;
        }
        .login-logo a {
            color: var(--navy);
        }
        .login-logo b {
            font-weight: 800;
        }
        .login-subtitle {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        .login-box-body {
            background: var(--surface);
            border: 1px solid rgba(216, 224, 236, 0.85);
            border-top: 4px solid var(--primary);
            border-radius: var(--radius);
            padding: 28px 26px 24px;
            box-shadow: 0 20px 40px -24px rgba(11, 37, 69, 0.25);
        }

        .login-box-msg {
            margin: 0 0 20px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13.5px;
        }

        .callout-danger {
            border-radius: 10px;
            margin: 0 0 18px 0;
            padding: 12px 14px;
            border: 1px solid var(--danger-border);
            border-left: 4px solid var(--danger);
            background-color: var(--danger-bg);
            color: #991b1b;
            font-size: 13px;
        }
        .callout-danger ul {
            margin: 0;
            padding-left: 18px;
        }
        .callout-danger li + li {
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .control-label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 13px;
            color: var(--navy);
        }
        .required .control-label::after {
            content: " *";
            color: var(--danger);
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
            pointer-events: none;
        }

        .form-control {
            display: block;
            width: 100%;
            height: 40px;
            padding: 8px 12px 8px 36px;
            font-size: 14px;
            color: var(--text);
            background-color: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-family: inherit;
            transition: border-color .15s, background-color .15s, box-shadow .15s;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
            outline: 0;
        }
        .form-control.has-toggle {
            padding-right: 38px;
        }
        .form-control.is-invalid {
            border-color: var(--danger);
            background-color: #fffafa;
        }

        .password-toggle {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: #64748b;
            font-size: 14px;
            transition: color .15s, background-color .15s;
        }
        .password-toggle:hover {
            color: var(--navy);
            background-color: #f1f5f9;
        }

        /* Captcha */
        .captcha-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .captcha-preview {
            flex: 1;
            height: 48px;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .captcha-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .btn-refresh-captcha {
            height: 48px;
            padding: 0 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #f8fafc;
            color: var(--text);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 600;
            transition: all .15s;
            flex-shrink: 0;
        }
        .btn-refresh-captcha:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: #eff6ff;
        }

        .captcha-input {
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
        }
        .captcha-input::placeholder {
            text-transform: none;
            letter-spacing: normal;
            font-weight: 400;
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
        }

        .checkbox {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin: 0;
            font-size: 13px;
            color: var(--text-muted);
            cursor: pointer;
            user-select: none;
        }
        .checkbox input[type="checkbox"] {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 22px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            border: none;
            border-radius: 9px;
            cursor: pointer;
            box-shadow: 0 8px 18px -6px rgba(29, 78, 216, 0.55);
            transition: transform .12s, box-shadow .15s, filter .15s;
        }
        .btn-submit:hover {
            filter: brightness(1.05);
            box-shadow: 0 10px 22px -6px rgba(29, 78, 216, 0.7);
        }
        .btn-submit:active {
            transform: translateY(1px);
        }

        .login-footer {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 13px;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            font-weight: 500;
        }
        .back-link:hover {
            color: var(--primary);
        }
    </style>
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
                            <img id="captcha-img" src="{{ route('admin.captcha') }}" alt="Gambar Kode Captcha">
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

    <script>
        (function () {
            var toggleBtn = document.getElementById('password-toggle');
            var passwordField = document.getElementById('password-field');

            if (toggleBtn && passwordField) {
                toggleBtn.addEventListener('click', function () {
                    var isPassword = passwordField.getAttribute('type') === 'password';
                    passwordField.setAttribute('type', isPassword ? 'text' : 'password');
                    var icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-eye', !isPassword);
                        icon.classList.toggle('fa-eye-slash', isPassword);
                    }
                });
            }

            var captchaImg = document.getElementById('captcha-img');
            var refreshBtn = document.getElementById('refresh-captcha');
            var previewBox = document.getElementById('captcha-preview');
            var captchaInput = document.getElementById('captcha-field');
            var baseUrl = "{{ route('admin.captcha') }}";

            function reloadCaptcha() {
                if (!captchaImg) return;
                captchaImg.src = baseUrl + '?t=' + Date.now();
                if (captchaInput) {
                    captchaInput.value = '';
                    captchaInput.focus();
                }
            }

            if (refreshBtn) {
                refreshBtn.addEventListener('click', reloadCaptcha);
            }
            if (previewBox) {
                previewBox.addEventListener('click', reloadCaptcha);
            }
        })();
    </script>
</body>
</html>
