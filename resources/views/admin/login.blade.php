<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · Admin BAPETEN.Go.Id</title>
    <link href="{{ asset('font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Source Sans Pro", "Helvetica Neue", Arial, sans-serif;
            font-size: 14px;
            line-height: 1.42857143;
            color: #444;
            background-color: #ecf0f5;
            margin: 0;
        }
        a { color: #3c8dbc; text-decoration: none; }
        a:hover { color: #367fa9; }

        .login-box { width: 360px; margin: 7% auto; }
        @media (max-width: 400px) { .login-box { width: 100%; padding: 0 15px; } }

        .login-logo { font-size: 35px; text-align: center; margin-bottom: 25px; font-weight: 300; }
        .login-logo a { color: #444; }
        .login-logo b { font-weight: 700; }

        .login-box-body {
            background: #fff;
            border-top: 5px solid green;
            padding: 20px;
            color: #666;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
            margin: 0 auto;
        }

        .login-box-msg { margin: 0; text-align: center; padding: 0 0 20px 0; }

        .form-group { margin-bottom: 15px; }
        .control-label { display: block; margin-bottom: 5px; font-weight: 700; color: #333; }
        div.required label.control-label:after { content: " *"; color: red; }
        .has-feedback { position: relative; }
        .form-control {
            display: block;
            width: 100%;
            height: 34px;
            padding: 6px 12px;
            font-size: 14px;
            line-height: 1.42857143;
            color: #555;
            background-color: #fff;
            border: 1px solid #d2d6de;
            border-radius: 4px;
            font-family: inherit;
        }
        .form-control:focus { border-color: #3c8dbc; outline: 0; }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 34px;
            background: none;
            border: none;
            cursor: pointer;
            z-index: 10;
            color: #999;
            font-size: 15px;
        }

        .checkbox { position: relative; display: block; margin: 10px 0; }
        .checkbox label { min-height: 20px; padding-left: 20px; margin-bottom: 0; font-weight: 400; cursor: pointer; }
        .checkbox input[type=checkbox] { position: absolute; margin-left: -20px; }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.42857143;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            cursor: pointer;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .btn-block { display: block; width: 100%; }
        .btn-flat { border-radius: 0; -webkit-box-shadow: none; box-shadow: none; }
        .btn-primary { color: #fff; background-color: #3c8dbc; border-color: #367fa9; }
        .btn-primary:hover { color: #fff; background-color: #367fa9; border-color: #204d74; }

        .callout-danger {
            border-radius: 3px;
            margin: 0 0 15px 0;
            padding: 12px 15px;
            border-left: 3px solid #ebccd1;
            background-color: #f2dede;
            color: #a94442;
        }

        .back-link { display: block; text-align: center; margin-top: 10px; }
    </style>
</head>
<body class="hold-transition login-page">

    <div class="login-box">
        <div class="login-logo">
            <a href="#"><b>BAPETEN</b>.GO.ID</a>
        </div>

        <div class="login-box-body">
            @if ($errors->any())
                <div class="callout-danger">
                    <ul class="m-0 pl-18">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <p class="login-box-msg">Isi form di bawah ini agar dapat masuk ke halaman administrator.</p>

            <form id="login-form" action="{{ route('admin.login.proses') }}" method="post">
                @csrf
                <div class="form-group has-feedback">
                    <div class="form-group required">
                        <label class="control-label" for="loginform-username">Username</label>
                        <input type="text" id="loginform-username" class="form-control" name="username"
                               value="{{ old('username') }}" autofocus autocomplete="username">
                    </div>
                </div>
                <div class="form-group has-feedback">
                    <div class="form-group required">
                        <label class="control-label" for="password-field">Password</label>
                        <input type="password" id="password-field" class="form-control" name="password" autocomplete="current-password">
                    </div>
                    <button type="button" class="password-toggle" aria-label="Tampilkan kata sandi">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
                <div class="row m-0">
                    <div class="checkbox pull-left my-6">
                        <label for="loginform-rememberme">
                            <input type="checkbox" id="loginform-rememberme" name="remember" value="1" checked>
                            Remember Me
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-flat pull-right w-120" name="login-button">Masuk</button>
                </div>
            </form>

            <a href="{{ url('/') }}" class="back-link">Kembali ke halaman pengunjung</a>
        </div>
    </div>

    <script>
        document.querySelector('.password-toggle').addEventListener('click', function () {
            var f = document.getElementById('password-field');
            var t = f.getAttribute('type') === 'password' ? 'text' : 'password';
            f.setAttribute('type', t);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>