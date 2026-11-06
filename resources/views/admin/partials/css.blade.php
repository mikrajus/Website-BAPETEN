@verbatim

        /* Style utama panel admin. Semuanya di satu file ini (dimuat dari layout
           lewat @include di dalam <style>) biar gampang dicari pas mau ubah. */

        /* ── Reset & dasar (AdminLTE-2 / Bootstrap-3) ─────────────────────── */
        * { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            font-family: "Source Sans Pro", "Helvetica Neue", Arial, sans-serif;
            font-size: 14px;
            line-height: 1.42857143;
            color: #444;
            background-color: #ecf0f5;
            margin: 0;
        }
        a { color: #3c8dbc; text-decoration: none; }
        a:hover, a:focus { color: #367fa9; text-decoration: none; }
        h1, h2, h3, h4, h5, h6 { margin: 0; font-weight: 500; line-height: 1.1; color: inherit; }
        p { margin: 0 0 10px; }
        code { padding: 2px 4px; font-size: 90%; color: #c7254e; background-color: #f9f2f4; border-radius: 4px; }
        .pull-right { float: right !important; }
        .pull-left { float: left !important; }
        .clearfix:before, .clearfix:after { display: table; content: " "; }
        .clearfix:after { clear: both; }

        /* ── Wrapper ───────────────────────────────────────────────────────── */
        .wrapper { position: relative; overflow-x: hidden; }

        /* ── Main Header ───────────────────────────────────────────────────── */
        .main-header { position: relative; max-height: 100px; z-index: 1030; }
        .main-header .logo {
            transition: width .3s ease-in-out;
            display: block;
            float: left;
            height: 50px;
            font-size: 20px;
            line-height: 50px;
            text-align: center;
            width: 230px;
            font-family: "Source Sans Pro", "Helvetica Neue", Arial, sans-serif;
            padding: 0 15px;
            font-weight: 300;
            overflow: hidden;
            background-color: #0f4c81;
            color: #fff;
        }
        .main-header .logo .logo-lg { display: block; }
        .main-header .logo .logo-lg b { font-weight: 700; }
        .main-header .logo .logo-mini { display: none; font-size: 18px; }
        .main-header .navbar {
            min-height: 50px;
            border: none;
            margin-bottom: 0;
            margin-left: 230px;
            background-color: #0f4c81;
            border-radius: 0;
            display: flex;
            align-items: center;
            transition: margin-left .3s ease-in-out;
        }
        .navbar-custom-menu { margin-left: auto; padding-right: 15px; }
        .navbar-nav { list-style: none; margin: 0; padding: 0; display: flex; align-items: center; }
        .navbar-nav > li { position: relative; }
        .navbar-nav > li > a { display: block; padding: 10px 15px; color: #fff; font-size: 14px; }
        .navbar-nav > li > a:hover, .navbar-nav > li > a:focus { color: #fff; background-color: #008d4c; }
        .navbar-nav .user-menu > a { color: #fff; font-weight: 400; }
        .navbar-nav .user-menu .caret { margin-left: 6px; border-top: 4px dashed; border-top: 4px solid\9; border-right: 4px solid transparent; border-left: 4px solid transparent; display: inline-block; }
        .sidebar-toggle {
            float: left;
            background-color: transparent;
            background-image: none;
            padding: 14px 15px;
            font-family: fontAwesome;
            color: #fff;
            border: 0;
            font-size: 24px;
            line-height: 1;
        }
        .sidebar-toggle:hover { background-color: #008d4c; color: #fff; }
        .sidebar-toggle:before { content: "\f0c9"; }
        .navbar .logout-link {
            display: block;
            padding: 10px 15px;
            color: #fff;
        }
        .navbar .logout-link:hover { color: #fff; background-color: #008d4c; }

        /* ── Sidebar ───────────────────────────────────────────────────────── */
        .main-sidebar {
            position: absolute;
            top: 0;
            left: 0;
            padding-top: 50px;
            min-height: 100%;
            width: 230px;
            z-index: 810;
            background-color: #222d32;
            transition: margin-left .3s ease-in-out;
        }
        .sidebar { padding-bottom: 10px; }
        .user-panel {
            position: relative;
            width: 100%;
            padding: 10px;
            overflow: hidden;
        }
        .user-panel .image { float: left; padding-left: 10px; }
        .user-panel .img-btn {
            width: 35px; height: 35px;
            border-radius: 50%;
            background-color: #fff;
            color: #0b2545;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }
        .user-panel .info { padding: 7px 5px 5px 15px; line-height: 1; position: absolute; left: 55px; }
        .user-panel .info .username { color: #fff; font-size: 14px; display: block; white-space: nowrap; }
        .user-panel .info .role { color: #4b646f; display: block; font-size: 12px; margin-top: 3px; }
        .sidebar-menu { list-style: none; margin: 0; padding: 0; }
        .sidebar-menu > li { position: relative; margin: 0; padding: 0; }
        .sidebar-menu > li.header {
            color: #4b646f;
            background: #1a2226;
            padding: 10px 17px 10px 20px;
            font-size: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: clip;
            border: 0;
            margin: 0;
        }
        .sidebar-menu > li > a {
            padding: 12px 5px 12px 20px;
            display: block;
            color: #b8c7ce;
            border-left: 3px solid transparent;
            font-size: 14px;
        }
        .sidebar-menu > li > a:hover { color: #fff; background: #1e282c; border-left-color: #3c8dbc; }
        .sidebar-menu > li.active > a { color: #fff; background: #1e282c; border-left-color: #3c8dbc; }
        .sidebar-menu > li > a > i { width: 20px; margin-right: 5px; text-align: center; }
        .sidebar-menu > li > a > span { white-space: nowrap; }
        .sidebar-menu > li.treeview > a { cursor: pointer; }
        .sidebar-menu > li.treeview > a .pull-right-container {
            float: right; display: inline-block; width: auto; right: 10px; position: absolute; color: #8aa4af;
        }
        .sidebar-menu > li.treeview.menu-open > a .fa-angle-left { -webkit-transform: rotate(-90deg); -ms-transform: rotate(-90deg); -o-transform: rotate(-90deg); transform: rotate(-90deg); }
        .sidebar-menu > li.treeview > a .fa-angle-left { transition: transform .3s ease; margin-top: 2px; }
        .sidebar-menu .treeview-menu {
            display: none;
            list-style: none;
            padding: 0;
            margin: 0;
            padding-bottom: 0;
        }
        .sidebar-menu .treeview.menu-open > .treeview-menu { display: block; }
        .sidebar-menu .treeview-menu, .sidebar-menu .treeview-menu > li { margin: 0; }
        .sidebar-menu .treeview-menu > li > a {
            padding: 5px 5px 5px 20px;
            display: block;
            font-size: 14px;
            color: #8aa4af;
            background-color: #2c3b41;
        }
        .sidebar-menu .treeview-menu > li > a > i { width: 20px; margin-right: 5px; text-align: center; }
        .sidebar-menu .treeview-menu > li > a:hover { color: #fff; }
        .sidebar-menu .treeview-menu > li.active > a { color: #fff; background-color: #1e282c; border-left: 3px solid #3c8dbc; }

        /* ── Content wrapper ───────────────────────────────────────────────── */
        .content-wrapper {
            margin-left: 230px;
            min-height: 100vh;
            background-color: #ecf0f5;
            z-index: 800;
            padding-bottom: 40px;
            transition: margin-left .3s ease-in-out;
        }
        .content-header { position: relative; padding: 15px 15px 0 15px; }
        .content-header h1 { font-size: 24px; margin: 0; display: inline-block; }
        .content-header h1 small { font-size: 65%; color: #777; margin-left: 8px; }
        .content-header .breadcrumb {
            float: right;
            background: transparent;
            margin-top: 0;
            margin-bottom: 0;
            font-size: 12px;
            padding: 7px 5px;
            position: absolute;
            top: 15px;
            right: 10px;
            list-style: none;
        }
        .content-header .breadcrumb li { display: inline-block; }
        .content-header .breadcrumb li:before { content: "/\00a0"; padding: 0 5px; color: #ccc; }
        .content-header .breadcrumb li:first-child:before { content: none; }
        .content-header .breadcrumb a { color: #367fa9; }
        .content { padding: 15px 15px 0 15px; min-height: 250px; }

        /* ── Box ───────────────────────────────────────────────────────────── */
        .box {
            position: relative;
            border-radius: 3px;
            background: #ffffff;
            border-top: 3px solid #d2d6de;
            margin-bottom: 20px;
            width: 100%;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
        }
        .box.box-primary { border-top-color: #3c8dbc; }
        .box.box-success { border-top-color: #0f4c81; }
        .box.box-warning { border-top-color: #f39c12; }
        .box.box-danger { border-top-color: #dd4b39; }
        .box-header { color: #444; display: block; padding: 14px 16px; position: relative; }
        .box-header.with-border { border-bottom: 1px solid #f4f4f4; }
        .box-header .box-title { display: inline-block; font-size: 18px; margin: 0; line-height: 1; color: #444; }
        .box-tools { position: absolute; right: 12px; top: 8px; }
        .box-tools .btn { font-size: 12px; }
        .box-body { padding: 16px; border-top-left-radius: 0; border-top-right-radius: 0; border-bottom-right-radius: 3px; border-bottom-left-radius: 3px; }
        .box-body.no-padding { padding: 0; }
        .box-footer { display: block; border-top: 1px solid #f4f4f4; padding: 10px; padding-bottom: 0; }
        .box-footer.small { padding: 6px 10px; background-color: #fff; }

        /* ── Tabel ─────────────────────────────────────────────────────────── */
        .table-responsive { overflow-x: auto; min-height: .01%; }
        table.table { width: 100%; max-width: 100%; margin-bottom: 0; border-collapse: collapse; }
        table.table > thead > tr > th {
            padding: 8px;
            vertical-align: bottom;
            border-bottom: 2px solid #ddd;
            font-weight: 700;
            color: #444;
            font-size: 13px;
            white-space: nowrap;
            text-align: left;
        }
        table.table > tbody > tr > td, table.table > tbody > tr > th {
            padding: 9px 8px;
            line-height: 1.42857143;
            vertical-align: middle;
            border-top: 1px solid #ddd;
            font-size: 13.5px;
            color: #444;
        }
        table.table > tbody > tr:hover { background-color: #f5f5f5; }
        .t-align-c { text-align: center; }
        table.table .t-strong { font-weight: 600; }
        table.table .t-sub { font-size: 12px; color: #999; margin-top: 2px; }
        table.table .t-url {
            display: inline-block; font-size: 12px; color: #999;
            vertical-align: middle; line-height: 1.5;
        }
        table.table .t-url a { color: #5b6574; text-decoration: none; }
        table.table .t-url a:hover { color: #3c8dbc; text-decoration: underline; }

        /* ── Buttons ───────────────────────────────────────────────────────── */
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
            touch-action: manipulation;
            cursor: pointer;
            user-select: none;
            background-image: none;
            border: 1px solid transparent;
            border-radius: 4px;
            color: #444;
            background-color: #fff;
            border-color: #ddd;
        }
        .btn:hover { background-color: #e6e6e6; border-color: #adadad; color: #333; }
        .btn-primary { color: #fff; background-color: #3c8dbc; border-color: #367fa9; }
        .btn-primary:hover { color: #fff; background-color: #367fa9; border-color: #204d74; }
        .btn-success { color: #fff; background-color: #0f4c81; border-color: #008d4c; }
        .btn-success:hover { color: #fff; background-color: #008d4c; border-color: #006633; }
        .btn-danger { color: #fff; background-color: #dd4b39; border-color: #d73925; }
        .btn-danger:hover { color: #fff; background-color: #d73925; border-color: #ac2925; }
        .btn-warning { color: #fff; background-color: #f39c12; border-color: #e08e0b; }
        .btn-warning:hover { color: #fff; background-color: #e08e0b; border-color: #c87f0a; }
        .btn-info { color: #fff; background-color: #00c0ef; border-color: #00acd6; }
        .btn-info:hover { color: #fff; background-color: #00acd6; border-color: #0089b0; }
        .btn-flat { border-radius: 0; box-shadow: none; }
        .btn-sm { padding: 5px 10px; font-size: 12px; line-height: 1.5; border-radius: 3px; }
        .btn-xs { padding: 1px 5px; font-size: 12px; line-height: 1.5; border-radius: 3px; }
        .btn-block { display: block; width: 100%; }
        .btn-group { display: inline-block; vertical-align: middle; }
        .btn-group .btn { border-radius: 0; margin-left: 0; }
        .btn-group .btn + .btn { margin-left: 2px; }

        /* ── Forms ─────────────────────────────────────────────────────────── */
        .form-group { margin-bottom: 15px; }
        .form-group.inline { display: inline-block; margin-right: 6px; margin-bottom: 0; vertical-align: middle; }
        .control-label {
            display: block;
            margin-bottom: 5px;
            max-width: 100%;
            font-weight: 700;
            color: #333;
        }
        div.required label.control-label:after { content: " *"; color: red; }
        .form-control {
            display: block;
            width: 100%;
            height: 34px;
            padding: 6px 12px;
            font-size: 14px;
            line-height: 1.42857143;
            color: #555;
            background-color: #fff;
            background-image: none;
            border: 1px solid #d2d6de;
            border-radius: 4px;
            transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
            font-family: inherit;
        }
        .form-control:focus { border-color: #3c8dbc; outline: 0; box-shadow: none; }
        textarea.form-control { height: auto; min-height: 120px; resize: vertical; }
        .form-control[readonly] { background: #eee; opacity: 1; }
        .form-hint { display: block; margin-top: 5px; color: #999; font-size: 12px; }
        .form-error { color: #dd4b39; font-size: 12px; margin-top: 5px; display: block; }
        .checkbox { position: relative; display: block; margin: 10px 0; }
        .checkbox label { min-height: 20px; padding-left: 20px; margin-bottom: 0; font-weight: 400; cursor: pointer; }
        .checkbox input[type=checkbox] { position: absolute; margin-left: -20px; margin-top: 4px\9; }
        .input-sm { height: 30px; padding: 5px 10px; font-size: 12px; line-height: 1.5; border-radius: 3px; }

        /* ── Label / Badge ─────────────────────────────────────────────────── */
        .label {
            display: inline-block;
            padding: .2em .6em .3em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25em;
        }
        .label-success { background-color: #0f4c81; }
        .label-danger { background-color: #dd4b39; }
        .label-warning { background-color: #f39c12; }
        .label-info { background-color: #00c0ef; }
        .label-primary { background-color: #3c8dbc; }
        .label-default { background-color: #d2d6de; color: #444; }

        /* ── Callout / Alert ───────────────────────────────────────────────── */
        .callout {
            border-radius: 3px;
            margin: 0 0 20px 0;
            padding: 12px 25px 12px 15px;
            border-left: 3px solid #eee;
            position: relative;
        }
        .callout-success { background-color: #dff0d8; border-color: #d6e9c6; color: #3c763d; }
        .callout-danger { background-color: #f2dede; border-color: #ebccd1; color: #a94442; }
        .callout-warning { background-color: #fcf8e3; border-color: #faebcc; color: #8a6d3b; }
        .callout-info { background-color: #d9edf7; border-color: #bce8f1; color: #31708f; }
        .callout .close { float: right; color: inherit; background: none; border: none; font-size: 18px; cursor: pointer; }

        /* ── Mode Virtual Login (Impersonation) ────────────────────────────── */
        body.is-virtual-login .main-header .navbar {
            background: linear-gradient(90deg, #9a3412 0%, #c2410c 55%, #b45309 100%);
        }
        body.is-virtual-login .main-header .logo {
            background-color: #7c2d12;
        }
        .navbar-virtual-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-right: 8px;
            letter-spacing: 0.2px;
        }
        .virtual-pulse {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #fde047;
            box-shadow: 0 0 0 0 rgba(253, 224, 71, 0.8);
            animation: vlogin-pulse 1.6s infinite;
            display: inline-block;
        }
        @keyframes vlogin-pulse {
            0% { box-shadow: 0 0 0 0 rgba(253, 224, 71, 0.75); }
            70% { box-shadow: 0 0 0 7px rgba(253, 224, 71, 0); }
            100% { box-shadow: 0 0 0 0 rgba(253, 224, 71, 0); }
        }
        .user-panel.is-impersonating {
            background: rgba(245, 158, 11, 0.14);
            border-left: 3px solid #f59e0b;
        }
        .user-panel.is-impersonating .img-btn {
            background-color: #f59e0b;
            color: #111827;
        }
        .user-panel.is-impersonating .role-virtual {
            color: #fbbf24;
            font-size: 11px;
            font-weight: 700;
            display: block;
            margin-top: 3px;
        }
        .virtual-login-banner {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-bottom: 2px solid #f59e0b;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            color: #78350f;
            box-shadow: 0 4px 12px -4px rgba(180, 83, 9, 0.18);
        }
        .virtual-login-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1 1 320px;
        }
        .virtual-login-ico {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #d97706;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            box-shadow: 0 4px 10px -2px rgba(217, 119, 6, 0.5);
        }
        .virtual-login-badge {
            display: inline-block;
            background: #b45309;
            color: #fff;
            font-size: 10.5px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 4px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-right: 6px;
            vertical-align: middle;
        }
        .virtual-login-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #78350f;
            margin-bottom: 2px;
        }
        .virtual-login-sub {
            font-size: 12.5px;
            color: #92400e;
        }
        .virtual-login-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .virtual-timer-chip {
            background: rgba(180, 83, 9, 0.12);
            border: 1px solid rgba(180, 83, 9, 0.28);
            color: #78350f;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-leave-virtual {
            background: #dc2626;
            color: #fff;
            border: 1px solid #b91c1c;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background .15s, transform .1s;
        }
        .btn-leave-virtual:hover {
            background: #b91c1c;
            color: #fff;
        }
        tr.row-virtual-active {
            background-color: #fffbeb !important;
            border-left: 4px solid #f59e0b;
        }

        /* ── Toast notifikasi (pojok kanan atas layar) ─────────────────────── */
        .toast-wrap {
            position: fixed;
            top: 16px;
            right: 16px;
            z-index: 2147483000;
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 380px;
            max-width: calc(100vw - 32px);
            pointer-events: none;
        }
        .toast {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 34px 12px 12px;
            background: #fff;
            border-radius: 6px;
            border-left: 4px solid #999;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, .22), 0 4px 6px -4px rgba(0, 0, 0, .2);
            pointer-events: auto;
            overflow: hidden;
            animation: toast-in .28s cubic-bezier(.22, 1, .36, 1) both;
        }
        .toast.toast-hide { animation: toast-out .25s ease forwards; }
        .toast-ico { font-size: 20px; line-height: 1.2; }
        .toast-body { flex: 1 1 auto; min-width: 0; }
        .toast-judul { font-size: 13px; font-weight: 700; color: #1f2937; margin-bottom: 2px; }
        .toast-teks { font-size: 12.5px; line-height: 1.45; color: #4b5563; overflow-wrap: anywhere; }
        .toast-teks + .toast-teks { margin-top: 2px; }
        .toast-close {
            position: absolute;
            top: 6px;
            right: 8px;
            border: none;
            background: none;
            font-size: 20px;
            line-height: 1;
            color: #9ca3af;
            cursor: pointer;
            padding: 0;
        }
        .toast-close:hover { color: #374151; }
        .toast-bar {
            position: absolute;
            left: 0;
            bottom: 0;
            height: 3px;
            width: 100%;
            background: #999;
            animation: toast-bar linear forwards;
            animation-duration: 5s;
        }
        .toast:hover .toast-bar { animation-play-state: paused; }
        .toast-success { border-left-color: #0f4c81; }
        .toast-success .toast-ico { color: #0f4c81; }
        .toast-success .toast-bar { background-color: #0f4c81; }
        .toast-danger { border-left-color: #dd4b39; }
        .toast-danger .toast-ico { color: #dd4b39; }
        .toast-danger .toast-bar { background-color: #dd4b39; }
        .toast-warning { border-left-color: #f39c12; }
        .toast-warning .toast-ico { color: #f39c12; }
        .toast-warning .toast-bar { background-color: #f39c12; }
        .toast-info { border-left-color: #00c0ef; }
        .toast-info .toast-ico { color: #00c0ef; }
        .toast-info .toast-bar { background-color: #00c0ef; }
        @keyframes toast-in { from { opacity: 0; transform: translateX(110%); } to { opacity: 1; transform: translateX(0); } }
        @keyframes toast-out { from { opacity: 1; transform: translateX(0); } to { opacity: 0; transform: translateX(110%); } }
        @keyframes toast-bar { from { width: 100%; } to { width: 0; } }
        @media (max-width: 480px) {
            .toast-wrap { top: 10px; right: 10px; left: 10px; width: auto; }
        }


        /* ── Pagination (Bootstrap-3 look) ─────────────────────────────────── */
        .pagination { display: inline-block; padding-left: 0; margin: 10px 0; list-style: none; }
        .pagination > li { display: inline; }
        .pagination > li > a, .pagination > li > span {
            position: relative;
            float: left;
            padding: 6px 12px;
            line-height: 1.42857143;
            text-decoration: none;
            color: #3c8dbc;
            background-color: #fff;
            border: 1px solid #ddd;
            margin-left: -1px;
        }
        .pagination > li:first-child > a { margin-left: 0; border-bottom-left-radius: 4px; border-top-left-radius: 4px; }
        .pagination > li:last-child > a { border-bottom-right-radius: 4px; border-top-right-radius: 4px; }
        .pagination > li > a:hover, .pagination > li > span:hover { color: #367fa9; background-color: #eee; border-color: #ddd; }
        .pagination > li.active > a, .pagination > li.active > span {
            z-index: 2;
            color: #fff;
            background-color: #3c8dbc;
            border-color: #3c8dbc;
            cursor: default;
        }
        .pagination > li.disabled > span, .pagination > li.disabled > a { color: #777; background-color: #fff; border-color: #ddd; cursor: not-allowed; }
        .pagination > li > a { cursor: pointer; }
        .pagination-container { text-align: center; padding: 4px 0; }

        /* ── Small box (dashboard) ─────────────────────────────────────────── */
        .row { margin-left: -15px; margin-right: -15px; }
        .row:before, .row:after { display: table; content: " "; }
        .row:after { clear: both; }
        .col-md-3, .col-sm-6, .col-xs-6, .col-md-4, .col-md-8, .col-md-6, .col-xs-12, .col-sm-12 { position: relative; min-height: 1px; padding-left: 15px; padding-right: 15px; }
        .col-xs-12 { float: left; width: 100%; }
        .col-xs-6 { float: left; width: 50%; }
        @media (min-width: 768px) {
            .col-sm-6 { float: left; width: 50%; }
            .col-sm-12 { float: left; width: 100%; }
        }
        @media (min-width: 992px) {
            .col-md-3, .col-md-4, .col-md-6, .col-md-8 { float: left; }
            .col-md-3 { width: 25%; }
            .col-md-4 { width: 33.33333333%; }
            .col-md-6 { width: 50%; }
            .col-md-8 { width: 66.66666667%; }
        }
        /* HP kecil (≤480px, target 360px): kolom 6/12 menumpuk jadi satu kolom penuh */
        @media (max-width: 480px) {
            .col-xs-6 { float: none; width: 100%; }
        }
        .small-box {
            border-radius: 2px;
            position: relative;
            display: block;
            margin-bottom: 20px;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
            color: #fff;
        }
        .small-box > .inner { padding: 10px; }
        .small-box h3 { font-size: 38px; font-weight: 700; margin: 0 0 10px 0; white-space: nowrap; padding: 0; color: #fff; }
        .small-box p { font-size: 15px; color: #fff; margin: 0; }
        .small-box .icon { position: absolute; top: auto; bottom: 5px; right: 5px; z-index: 0; font-size: 90px; color: rgba(0, 0, 0, 0.15); }
        .small-box:hover { color: #fff; }
        .small-box:hover .icon { font-size: 95px; }
        .small-box > .small-box-footer {
            position: relative;
            text-align: center;
            padding: 3px 0 4px;
            color: rgba(255, 255, 255, 0.8);
            display: block;
            z-index: 10;
            background: rgba(0, 0, 0, 0.1);
            font-size: 12px;
        }
        .small-box > .small-box-footer:hover { color: #fff; background: rgba(0, 0, 0, 0.15); }
        .bg-aqua { background-color: #00c0ef !important; }
        .bg-green { background-color: #0f4c81 !important; }
        .bg-yellow { background-color: #f39c12 !important; }
        .bg-red { background-color: #dd4b39 !important; }
.bg-blue { background-color: #0073b7 !important; }
        .bg-maroon { background-color: #dd4b39 !important; }
        .bg-navy { background-color: #001f3f !important; }
        .bg-orange { background-color: #ff851b !important; }

        /* ── Kotak menu / grup ─────────────────────────────────────────────── */
        .bulat {
            display: inline-flex; align-items: center; justify-content: center;
            width: 26px; height: 26px; border-radius: 50%; color: #fff;
            font-size: 13px; margin-right: 6px; vertical-align: middle;
        }
        .deskripsi {
            margin: 0; padding: 8px 16px; font-size: 12.5px; color: #999;
            background: #fafafa; border-bottom: 1px solid #f4f4f4;
        }
        .btn-box-tool {
            display: inline-block; padding: 5px 8px; border: none; background: transparent;
            color: #97a0b3; font-size: 14px; cursor: pointer; line-height: 1;
        }
        .btn-box-tool { color: #97a0b3; }
        .box.box-primary .bulat { vertical-align: -6px; }
        .box.box-primary .label-primary { vertical-align: 2px; }
        .small-box.kartu-tab {
            cursor: pointer; user-select: none;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .small-box.kartu-tab:hover { transform: translateY(-2px); }
        .small-box.kartu-tab.pilih {
            box-shadow: 0 0 0 3px #3c8dbc, 0 0 0 6px #fff, 0 4px 12px rgba(0,0,0,.22);
            transform: translateY(-2px);
        }
        .small-box.kartu-tab.pilih:hover { transform: translateY(-2px); }

        /* Kartu info statis: tanpa interaksi hover */
        .small-box.statis { cursor: default; }
        .small-box.statis:hover .icon { font-size: 90px; }

        /* ── Thumbnail ─────────────────────────────────────────────────────── */
        .thumb, .thumb-sm {
            width: 90px; height: 50px; object-fit: cover;
            border: 1px solid #ddd; background: #f5f5f5;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 20px; color: #999; overflow: hidden; border-radius: 2px;
        }
        .thumb-sm { width: 62px; height: 38px; font-size: 14px; }
        .thumb-prev { width: 210px; height: 118px; object-fit: cover; border: 1px solid #ddd; background: #f5f5f5; }
        .thumb-prev.placeholder { display: inline-flex; align-items: center; justify-content: center; font-size: 34px; color: #999; }

        /* ── URL video + thumbnail (halaman Video) ─────────────────────────── */
        .video-url { display: flex; gap: 10px; align-items: center; }
        .video-url-teks { color: #5b6574; word-break: break-all; line-height: 1.35; }
        .video-url:hover .video-url-teks { color: #3c8dbc; }
        .video-thumb {
            flex: 0 0 auto;
            width: 120px; height: 68px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 3px;
            background: #000;
        }
        .video-thumb.placeholder {
            display: inline-flex; align-items: center; justify-content: center;
            background: #f5f5f5; color: #999; font-size: 22px;
        }

        /* ── Empty state ───────────────────────────────────────────────────── */
        .empty { padding: 44px 20px; text-align: center; color: #999; }
        .empty .empty-ico { font-size: 40px; margin-bottom: 10px; color: #d2d6de; }
        .empty p { margin: 0 0 6px; font-weight: 600; color: #666; font-size: 15px; }
        .empty span { font-size: 13px; }

        /* ── Main footer ───────────────────────────────────────────────────── */
        .main-footer {
            background: #fff;
            border-top: 1px solid #d2d6de;
            color: #444;
            padding: 15px;
            margin-left: 230px;
            transition: margin-left .3s ease-in-out;
            position: relative;
            z-index: 800;
        }
        .main-footer .pull-right { color: #999; font-size: 12px; }

        /* ── Sidebar collapse ──────────────────────────────────────────────── */
        body.sidebar-collapse .main-sidebar { margin-left: -230px; }
        body.sidebar-collapse .content-wrapper, body.sidebar-collapse .main-footer, body.sidebar-collapse .main-header .navbar { margin-left: 0; }
        body.sidebar-collapse .main-header .logo { width: 50px; padding: 0 4px; }
        body.sidebar-collapse .main-header .logo .logo-lg { display: none; }
        body.sidebar-collapse .main-header .logo .logo-mini { display: block; }

        @media (max-width: 767px) {
            /* Di mobile `body.sidebar-collapse` = sidebar TERBUKA (trik AdminLTE) */
            .main-header { position: relative; z-index: 820; }
            .main-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: 230px;
                margin-left: -230px;
                padding-top: 50px;
                z-index: 810;
                transition: margin-left .25s ease-in-out;
            }
            body.sidebar-collapse .main-sidebar { margin-left: 0; }
            body.sidebar-collapse { overflow: hidden; }
            .sidebar-backdrop { display: none; position: fixed; top: 0; right: 0; bottom: 0; left: 0; background: rgba(0, 0, 0, .45); z-index: 805; }
            body.sidebar-collapse .sidebar-backdrop { display: block; }
            .content-wrapper, .main-footer, .main-header .navbar { margin-left: 0; }
            .main-header .logo { width: 50px; }
            .main-header .logo .logo-lg { display: none; }
            .main-header .logo .logo-mini { display: block; }
            .content { padding: 12px 12px 0 12px; }
            .content-header .breadcrumb { display: none; }
            .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
            /* Tabel daftar: jaga lebar baca minimum → gulir horizontal, jangan menyusut */
            .table-responsive > table.table { min-width: 640px; }
            .hidden-xs { display: none !important; }
            /* judul box + tombol di kanan: biar wrap dan rata, jangan ditumpuk absolute lagi */
            .box-header { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
            .box-header .box-title { flex: 1 1 auto; line-height: 1.3; font-size: 16px; }
            .box-tools { position: static; margin-left: auto; }
        }

        /* Tabel daftar berita lebar (10 kolom fixed) → gulir mulai tablet potret */
        @media (max-width: 991px) {
            .table-responsive > table.tabel-berita { min-width: 1040px; }
        }

        /* Tabel detail (satu baris = satu field label+nilai) → tumpukan kartu di HP,
           tanpa perlu atribut data-label karena label ada di <th> tiap baris */
        @media (max-width: 600px) {
            .table-responsive > table.table-bordered,
            .table-responsive > table.table.mb-0 { min-width: 0; display: block; }
            .table-responsive > table.table-bordered > tbody,
            .table-responsive > table.table.mb-0 > tbody { display: block; }
            .table-responsive > table.table-bordered > tbody > tr,
            .table-responsive > table.table.mb-0 > tbody > tr {
                display: block;
                margin-bottom: 8px;
                border: 1px solid #ddd;
                background: #fff;
            }
            .table-responsive > table.table-bordered > tbody > tr:last-child,
            .table-responsive > table.table.mb-0 > tbody > tr:last-child { margin-bottom: 0; }
            .table-responsive > table.table-bordered > tbody > tr > th,
            .table-responsive > table.table.mb-0 > tbody > tr > th {
                display: block;
                width: auto !important;
                max-width: none;
                background: #f7f9f8;
                border: 0;
                border-bottom: 1px solid #eef1f0;
                color: #7c8b84;
                font-size: 11.5px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: .4px;
                white-space: normal;
                padding: 8px 10px;
            }
            .table-responsive > table.table-bordered > tbody > tr > td,
            .table-responsive > table.table.mb-0 > tbody > tr > td {
                display: block;
                border: 0;
                padding: 8px 10px;
            }
        }

        /* ── Embed responsif (YouTube/Vimeo di halaman video) ─────────────── */
        .embed-responsive { position: relative; display: block; max-width: 100%; }
        .embed-responsive-16by9 { padding-bottom: 56.25%; height: 0; overflow: hidden; }
        .embed-responsive-item { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }

        /* ── Tabel komentar: pengelompokan per berita ───────────────────────── */
        /* Kolom: ID · Berita · Komentar (isi komentar ditumpuk di kolom ketiga).
           Baris kosong pemisah supaya tiap berita tidak tertukar. */
        table.table-komentar { min-width: 1000px; }
        table.table-komentar > tbody > tr.grup-jarak > td {
            height: 6px;
            padding: 0;
            border: 0;
            background: #fff;
        }
        table.table-komentar > tbody > tr.grup-jarak:hover > td { background: #fff; }
        table.table-komentar > tbody > tr.grup-komentar > td {
            border-top: 0;
            vertical-align: top;
        }

        /* kolom nomor urut */
        table.table-komentar > tbody > tr.grup-komentar > td.grup-id {
            background: transparent;
            color: #333;
            text-align: center;
            font-weight: 700;
        }

        /* kolom ID */
        table.table-komentar > tbody > tr.grup-komentar > td.grup-id code {
            background: transparent;
            color: inherit;
            padding: 0;
        }

        /* kolom BERITA */
        table.table-komentar > tbody > tr.grup-komentar > td.grup-judul-sel {
            background: transparent;
            color: #333;
        }
        table.table-komentar > tbody > tr.grup-komentar > td.grup-judul-sel .grup-judul {
            display: block;
            font-weight: 700;
            margin-bottom: 5px;
        }
        table.table-komentar > tbody > tr.grup-komentar > td.grup-judul-sel .label { margin: 0 4px 4px 0; }
        table.table-komentar > tbody > tr.grup-komentar > td.grup-judul-sel .grup-meta {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        table.table-komentar > tbody > tr.grup-komentar > td.grup-judul-sel .grup-aksi {
            display: flex;
            gap: 8px;
            margin-top: 8px;
            font-weight: 400;
        }

        /* kolom KOMENTAR: #id · status · nama · isi · waktu · total balasan · aksi */
        table.table-komentar > tbody > tr.grup-komentar > td.grup-komentar-sel { background: transparent; }

        /* Zebra per baris berita: berita ganjil #D3D3D3, genap putih */
        table.table-komentar > tbody:nth-of-type(odd) > tr.grup-komentar > td { background: #D3D3D3; }
        table.table-komentar > tbody:nth-of-type(even) > tr.grup-komentar > td { background: #fff; }
        /* Grid kolom agar header & tiap baris lurus sempurna:
           Status · Nama · Isi(fleksibel) · Waktu · Total Balasan · Aksi */
        .komentar-header,
        .komentar-item {
            display: grid;
            grid-template-columns: 74px 104px minmax(0, 1fr) 112px 100px 88px;
            column-gap: 8px;
            align-items: center;
        }
        .komentar-header {
            padding: 7px 8px;
            background: #e8e8e8;
            border-bottom: 2px solid #c2c2c2;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #333;
        }
        .komentar-header > span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .komentar-item {
            padding: 8px;
            border-bottom: 1px dashed #e3e8ee;
        }
        .komentar-item:last-child { border-bottom: 0; }
        .komentar-item > .komentar-nama { font-weight: 600; overflow-wrap: anywhere; }
        .komentar-item > .komentar-nama .email { display: block; font-weight: 400; font-size: 11px; color: #999; overflow-wrap: anywhere; }
        .komentar-item > .komentar-isi { color: #2a6ca8; overflow-wrap: anywhere; }
        .komentar-item > .komentar-isi .isi-kosong { color: #dd4b39; }
        .komentar-item > .komentar-waktu { white-space: nowrap; color: #666; font-size: 12px; }
        .komentar-item > .komentar-balasan { white-space: nowrap; font-size: 12px; color: #3c8dbc; }
        .komentar-item > .komentar-balasan.kosong { color: #bbb; }
        .komentar-item > .komentar-aksi form { margin: 0; }

        /* tombol "Kelola N komentar lainnya" di dalam kolom komentar */
        .grup-opsi { padding: 8px; text-align: center; background: transparent; border-top: 1px dashed #e3e8ee; }

        /* halaman komentar satu berita */
        table.table-komentar > tbody > tr.komentar-baris > td { vertical-align: top; }
        table.table-komentar > tbody > tr.komentar-baris > td.pengirim { font-weight: 600; }
        table.table-komentar > tbody > tr.komentar-baris > td.pengirim .email { display: block; font-weight: 400; font-size: 12px; color: #999; }
        table.table-komentar > tbody > tr.komentar-baris > td.isi-kosong { color: #dd4b39; }
        table.table-komentar > tbody > tr.komentar-baris > td.waktu { white-space: nowrap; color: #666; }
        table.table-komentar > tbody > tr.komentar-baris > td .isi-ringkas { color: #2a6ca8; }
        table.table-komentar > tbody > tr.komentar-baris > td .isi-potong.isi-penuh { color: #2a6ca8; }

        /* isi komentar panjang: potong di server, penuh saat diklik */
        .isi-potong { display: none; margin-top: 4px; }
        .buka-isi { background: none; border: 0; padding: 0; color: #3c8dbc; cursor: pointer; font-size: 12px; }
        .buka-isi:hover { text-decoration: underline; }
        .isi-penuh { white-space: pre-wrap; word-break: break-word; }

        /* judul berita pada halaman komentar satu berita */
        .box-judul-berita {
            background: linear-gradient(90deg, #2a6496 0%, #3c8dbc 100%);
            color: #fff; border-left: 0; border-radius: 3px;
        }
        .box-judul-berita a { color: #fff; }
        .box-judul-berita .t-sub { color: rgba(255, 255, 255, .78) !important; }

        /* ── Tabel komentar (index & per-berita) — tumpuk jadi kartu di tablet/HP ── */
        /* Keduanya terlalu lebar untuk layar kecil: kolom tetap + grid komentar
           butuh ~880px, jadi kalau cuma digulir horizontal pengunjung (petugas)
           harus nyaris tiap saat geser. Di ≤767px satu baris jadi satu kartu:
           index = satu kartu per berita (judul + daftar komentar di dalamnya),
           halaman berita = satu kartu per komentar. Kepala kolom disembunyikan
           karena label tiap isi sudah jelas dari susunannya. */
        @media (max-width: 767px) {
            .table-responsive > table.table-komentar { min-width: 0; display: block; }
            table.table-komentar > thead { display: none; }
            table.table-komentar > tbody { display: block; }
            table.table-komentar > tbody > tr { display: block; }
            table.table-komentar > tbody > tr > td {
                display: block;
                width: auto !important;
                max-width: none;
            }

            /* index: baris pemisah antar grup dibuang, penomoran jadi awalan teks */
            table.table-komentar > tbody > tr.grup-jarak { display: none; }
            table.table-komentar > tbody > tr.grup-komentar > td.grup-id {
                text-align: left;
                font-size: 12px;
                font-weight: 400;
                color: #7c8b84;
                padding: 10px 12px 0;
            }
            table.table-komentar > tbody > tr.grup-komentar > td.grup-id::before { content: "No. "; }

            /* kartu per berita (index): netralkan zebra lama, judul jadi kepala kartu */
            table.table-komentar > tbody[data-grup] {
                margin-bottom: 12px;
                border: 1px solid #d9dee5;
                border-radius: 6px;
                overflow: hidden;
                background: #fff;
            }
            table.table-komentar > tbody:nth-of-type(odd) > tr.grup-komentar > td,
            table.table-komentar > tbody:nth-of-type(even) > tr.grup-komentar > td { background: #fff; }
            table.table-komentar > tbody > tr.grup-komentar > td.grup-judul-sel {
                background: #eef2f5;
                padding: 10px 12px;
            }
            table.table-komentar > tbody > tr.grup-komentar > td.grup-komentar-sel { padding: 0; }

            /* kartu per komentar (halaman berita): waktu · status · aksi sebaris */
            table.table-komentar > tbody > tr.komentar-baris {
                margin-bottom: 10px;
                padding: 10px 12px;
                border: 1px solid #d9dee5;
                border-radius: 6px;
                background: #fff;
            }
            table.table-komentar > tbody > tr.komentar-baris > td { border: 0; padding: 0; }
            table.table-komentar > tbody > tr.komentar-baris > td.pengirim { margin-bottom: 2px; }
            table.table-komentar > tbody > tr.komentar-baris > td.kol-isi { margin-top: 4px; }
            table.table-komentar > tbody > tr.komentar-baris > td.waktu,
            table.table-komentar > tbody > tr.komentar-baris > td.kol-status,
            table.table-komentar > tbody > tr.komentar-baris > td.kol-aksi {
                display: inline-flex;
                align-items: center;
                margin: 8px 12px 0 0;
            }
            table.table-komentar > tbody > tr.komentar-baris > td.kol-aksi .aksi-tengah {
                justify-content: flex-start;
            }

            /* isi komentar per baris: kepala grid hilang, item jadi baris bertumpuk */
            .komentar-header { display: none; }
            .komentar-item {
                grid-template-columns: minmax(0, 1fr) auto;
                grid-template-areas:
                    "status waktu"
                    "nama nama"
                    "isi isi"
                    "balasan aksi";
                row-gap: 6px;
            }
            .komentar-item > .komentar-status { grid-area: status; }
            .komentar-item > .komentar-waktu { grid-area: waktu; justify-self: end; }
            .komentar-item > .komentar-nama { grid-area: nama; }
            .komentar-item > .komentar-isi { grid-area: isi; }
            .komentar-item > .komentar-balasan { grid-area: balasan; align-self: center; }
            .komentar-item > .komentar-aksi { grid-area: aksi; justify-self: end; }
        }

        /* ── Utilitas umum ─────────────────────────────────────────────────── */
        .d-ib { display: inline-block; }
        .d-inline { display: inline; }
        .d-flex { display: flex; }
        .d-none { display: none; }
        .flex-none { flex: 0 0 auto; }
        .flex-120 { flex: 0 0 120px; }
        .flex-190 { flex: 0 0 190px; }
        .flex-220 { flex: 1 1 220px; min-width: 200px; }
        .flex-240 { flex: 1 1 240px; min-width: 200px; }
        .flex-260 { flex: 1 1 260px; min-width: 220px; padding: 0 4px; }
        .flex-wrap { flex-wrap: wrap; }
        .flex-col { flex-direction: column; }
        .items-center { align-items: center; }
        .items-end { align-items: flex-end; }
        .justify-center { justify-content: center; }
        .justify-end { justify-content: flex-end; }
        .gap-8 { gap: 8px; }
        .break-all { word-break: break-all; }
        .pe-none { pointer-events: none; }
        .clear-both { clear: both; }

        .fs-12 { font-size: 12px; }
        .fs-15 { font-size: 15px; }
        .lh-30 { line-height: 30px; }
        .muted { color: #999; }
        .muted-12 { color: #999; font-size: 12px; }

        .m-0 { margin: 0; }
        .my-6 { margin: 6px 0; }
        .mt-0 { margin-top: 0; }
        .mt-3 { margin-top: 3px; }
        .mt-4 { margin-top: 4px; }
        .mt-10 { margin-top: 10px; }
        .mt-6 { margin-top: 6px; }
        .mt-8 { margin-top: 8px; }
        .mt-n6 { margin-top: -6px; }
        .mb-0 { margin-bottom: 0; }
        .mb-6 { margin-bottom: 6px; }
        .mb-8 { margin-bottom: 8px; }
        .mb-12 { margin-bottom: 12px; }
        .mb-16 { margin-bottom: 16px; }
        .ml-6 { margin-left: 6px; }
        .ml-8 { margin-left: 8px; }
        .ml-20 { margin-left: 20px; }
        .mr-6 { margin-right: 6px; }
        .mr-25 { margin-right: 25px; }
        .p-24 { padding: 24px; }
        .px-4 { padding: 0 4px; }
        .pl-18 { padding-left: 18px; }
        .pt-6 { padding-top: 6px; }
        .pt-12 { padding-top: 12px; }
        .pt-18 { padding-top: 18px; }
        .py-4 { padding-top: 4px; padding-bottom: 4px; }
        .py-8 { padding-top: 8px; padding-bottom: 8px; }
        .py-10 { padding-top: 10px; padding-bottom: 10px; }
        .maxw-720 { max-width: 720px; }
        .minw-130 { min-width: 130px; }
        .minw-150 { min-width: 150px; }
        .minw-165 { min-width: 165px; }

        .w-auto { width: auto; }
        .h-28 { height: 28px; }
        .w-48 { width: 48px; }
        .w-55 { width: 55px; }
        .w-56 { width: 56px; }
        .w-60 { width: 60px; }
        .w-70 { width: 70px; }
        .w-75 { width: 75px; }
        .w-80 { width: 80px; }
        .w-85 { width: 85px; }
        .w-90 { width: 90px; }
        .w-100 { width: 100px; }
        .w-110 { width: 110px; }
        .w-120 { width: 120px; }
        .w-130 { width: 130px; }
        .w-140 { width: 140px; }
        .w-150 { width: 150px; }
        .w-160 { width: 160px; }
        .w-170 { width: 170px; }
        .w-180 { width: 180px; }
        .w-190 { width: 190px; }
        .w-200 { width: 200px; }
        .w-215 { width: 215px; }
        .w-220 { width: 220px; }
        .w-230 { width: 230px; }
        .w-240 { width: 240px; }
        .w-260 { width: 260px; }
        .w-270 { width: 270px; }
        .w-280 { width: 280px; }
        .col-url-video { width: 430px; min-width: 480px; }
        .col-berita { width: 320px; min-width: 320px; }

        /* pola gabungan yang berulang */
        .bar-filter { padding-top: 8px; padding-bottom: 8px; background: #f7f9fb; }
        .baris-flex { display: flex; gap: 8px; align-items: center; }
        .baris-flex-end { display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-end; }
        .flex-26 { display: flex; flex-wrap: wrap; gap: 26px; align-items: center; }
        .aksi-tengah { display: flex; gap: 8px; justify-content: center; align-items: center; flex-wrap: wrap; }
        .aksi-kanan { display: flex; gap: 8px; justify-content: flex-end; }
        .radius-kanan-0 { border-top-right-radius: 0; border-bottom-right-radius: 0; }
        .radius-kiri-0 { border-top-left-radius: 0; border-bottom-left-radius: 0; margin-left: -1px; }
        .thumb-prev.thumb-prev-wide { width: 100%; height: 150px; margin-top: 8px; }
        .gambar-unggah-prev { display: flex; align-items: center; gap: 10px; margin-top: 8px; }
        .gambar-unggah-prev[hidden] { display: none; }
        .gambar-unggah-img { height: 72px; width: auto; max-width: 160px; padding: 2px; background: #fff; border: 1px solid #e4e8ee; border-radius: 3px; object-fit: contain; }
        .gambar-unggah-label { font-size: 12px; color: #8896a6; }
        .gambar-unggah-hapus { border: 1px solid #e05252; background: #fff; color: #e05252; border-radius: 3px; padding: 3px 10px; font-size: 12px; line-height: 1.6; cursor: pointer; }
        .gambar-unggah-hapus:hover { background: #e05252; color: #fff; }
        .gambar-unggah-hapus i { margin-right: 3px; }
        .thumb-prev.kotak-penuh { display: none; width: 100%; height: auto; min-height: 180px; padding: 12px; margin-top: 8px; overflow: auto; }
        .filter-row { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 -4px; align-items: center; }
        .stat-num { font-size: 26px; font-weight: 600; line-height: 1.2; }
        .stat-num.stat-warn { color: #f39c12; }
        .stat-num.stat-ok { color: #0f4c81; }
        .info-box { border: 1px solid #f4f4f4; background: #fafafa; padding: 12px 16px; border-radius: 3px; margin-bottom: 18px; }
        .info-box-padat { border: 1px solid #f4f4f4; background: #fafafa; padding: 16px; border-radius: 3px; }

        /* ── Radio (senada dengan .checkbox) ───────────────────────────────── */
        .radio { position: relative; display: block; margin: 10px 0; }
        .radio label { min-height: 20px; padding-left: 20px; margin-bottom: 0; font-weight: 400; cursor: pointer; }
        .radio input[type=radio] { position: absolute; margin-left: -20px; margin-top: 4px\9; }
        .radio-inline { position: relative; display: inline-block; padding-left: 20px; margin-bottom: 0; font-weight: 400; vertical-align: middle; cursor: pointer; }
        .radio-inline + .radio-inline { margin-left: 24px; }
        .radio-inline input[type=radio] { position: absolute; margin-left: -20px; margin-top: 4px\9; }
        .radio-satu-baris { display: flex; flex-wrap: wrap; gap: 16px 24px; align-items: center; padding-top: 6px; }
        .radio-satu-baris .radio { margin: 0; }

        /* ── Pemilih warna (satu tombol → popover palet + kode hex) ────────── */
        .warna-baris { position: relative; display: flex; align-items: center; gap: 8px; }
        .warna-konci {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid #ccd0d7;
            border-radius: 4px;
            background: #fff;
            cursor: pointer;
        }
        .warna-konci:hover { border-color: #3c8dbc; }
        .warna-konci .warna-sampel {
            width: 18px;
            height: 18px;
            border-radius: 3px;
            border: 1px solid rgba(0, 0, 0, .15);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .4);
        }
        .warna-konci .warna-caret {
            width: 0;
            height: 0;
            border-left: 4px solid transparent;
            border-right: 4px solid transparent;
            border-top: 4px solid #7b8794;
        }
        .warna-popover {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            z-index: 1000;
            display: grid;
            grid-template-columns: repeat(6, 32px);
            gap: 8px;
            padding: 10px;
            background: #fff;
            border: 1px solid #d2d6dc;
            border-radius: 6px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .16);
        }
        .warna-popover[hidden] { display: none; }
        .warna-popover .swatch {
            width: 32px;
            height: 32px;
            padding: 0;
            border: 1px solid #ccd0d7;
            border-radius: 6px;
            cursor: pointer;
        }
        .warna-popover .swatch.aktif { outline: 2px solid #3c8dbc; outline-offset: 2px; }

        /* ── Dropdown tanpa jQuery (untuk aksi "Lainnya") ──────────────────── */
        .dropdown { position: relative; }
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            z-index: 1000;
            min-width: 180px;
            max-width: 240px;
            max-height: 320px;
            overflow-y: auto;
            margin: 2px 0 0;
            padding: 5px 0;
            list-style: none;
            background: #fff;
            border: 1px solid #d2d6de;
            border-radius: 2px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        .dropdown.open .dropdown-menu { display: block; }
        .dropdown-menu li a,
        .dropdown-menu li button {
            display: block;
            width: 100%;
            padding: 6px 14px;
            clear: both;
            color: #333;
            background: none;
            border: 0;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
            white-space: nowrap;
        }
        .dropdown-menu li a:hover,
        .dropdown-menu li button:hover { background: #f5f5f5; }
        .dropdown-menu li form { margin: 0; }
        .dropdown-menu li .teks-hapus { color: #dd4b39; }
        .dropdown-menu li .teks-hapus:hover { color: #fff; background-color: #dd4b39; }
        .dropdown-menu li .teks-penuh { cursor: default; color: #999; font-size: 12px; }
        .dropdown-menu li .teks-penuh:hover { background: #fff; }
        .aksi-kiri { display: flex; gap: 8px; justify-content: flex-start; align-items: center; flex-wrap: wrap; }
        .caret {
            display: inline-block;
            width: 0; height: 0;
            margin-left: 2px;
            vertical-align: middle;
            border-top: 4px dashed;
            border-right: 4px solid transparent;
            border-left: 4px solid transparent;
        }
        .dropdown-menu li.divider { height: 1px; margin: 5px 0; background: #e5e5e5; overflow: hidden; }
        .dropdown-menu li.catatan { padding: 4px 14px; font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: .4px; }
        .dropdown-aksi > .btn { min-width: 72px; }

        /* ── Tombol geser (toggle switch) status aktif/nonaktif ────────────── */
        .form-switch-status { line-height: 1; }
        .switch { position: relative; display: inline-block; width: 42px; height: 22px; margin: 0; vertical-align: middle; }
        .switch input { position: absolute; opacity: 0; width: 0; height: 0; }
        .switch .switch-slider {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            cursor: pointer;
            background: #c2c2c2;
            border-radius: 22px;
            transition: background .2s ease;
        }
        .switch .switch-slider::before {
            content: "";
            position: absolute;
            height: 16px; width: 16px;
            left: 3px; top: 3px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 1px 2px rgba(0, 0, 0, .3);
            transition: transform .2s ease;
        }
        .switch input:checked + .switch-slider { background: #0f4c81; }
        .switch input:checked + .switch-slider::before { transform: translateX(20px); }
        .switch input:focus + .switch-slider { box-shadow: 0 0 0 2px rgba(60, 141, 188, .45); }
        .switch:hover .switch-slider { filter: brightness(.95); }
        .switch-teks { margin-left: 7px; font-size: 12px; color: #888; vertical-align: middle; }
        .switch-teks.aktif { color: #0f4c81; font-weight: 600; }

        /* ── Info jumlah data (terpisah dari kotak tabel) ──────────────────── */
        .info-daftar {
            margin: 0 0 12px;
            padding: 8px 14px;
            background: #fff;
            border: 1px solid #e4e8ee;
            border-left: 3px solid #3c8dbc;
            border-radius: 3px;
            font-size: 12.5px;
            color: #667085;
        }
        .info-daftar.dalam { margin: 0 12px 12px; }

        /* ── Tabel daftar berita: kolom Judul (tanpa lebar) menyerap sisa ──── */
        .tabel-berita { width: 100%; table-layout: fixed; }
        .tabel-berita > thead > tr > th { vertical-align: middle !important; white-space: nowrap; }
        .tabel-berita > tbody > tr > td { vertical-align: middle !important; }
        .tabel-berita > thead > tr > th:first-child,
        .tabel-berita > tbody > tr > td:first-child { padding-left: 10px; padding-right: 4px; }
        .tabel-berita > thead > tr > th:nth-child(1) { width: 46px; }   /* no */
        .tabel-berita > thead > tr > th:nth-child(2) { width: 80px; }   /* action */
        .tabel-berita > thead > tr > th:nth-child(3) { width: 78px; }   /* bahasa */
        /* kolom 4 (Judul) tanpa lebar -> menyerap ruang tersisa */
        .tabel-berita > thead > tr > th:nth-child(5) { width: 280.5px; height: 37.33px; }  /* url */
        .tabel-berita > thead > tr > th:nth-child(6) { width: 78px; }   /* status */
        .tabel-berita > thead > tr > th:nth-child(7) { width: 100px; }  /* kategori */
        .tabel-berita > thead > tr > th:nth-child(8) { width: 84px; }   /* duration */
        .tabel-berita > thead > tr > th:nth-child(9) { width: 110px; }  /* publish */
        .tabel-berita > thead > tr > th:nth-child(10) { width: 100px; } /* created */
        .tabel-berita .judul-berita { word-break: break-word; }
        .tabel-berita a.t-url { display: block; white-space: normal; word-break: break-all; }
        .tabel-berita .label-kategori {
            display: inline-block;
            white-space: normal;
            word-break: break-word;
            line-height: 1.35;
            text-align: left;
        }
        td.nomor { color: #8a94a6; }

        /* ── Editor rich text (contenteditable + toolbar) ──────────────────── */
        .editor { border: 1px solid #d2d6de; border-radius: 4px; background: #fff; }
        .editor:focus-within { border-color: #3c8dbc; }
        .editor-toolbar {
            display: flex; flex-wrap: wrap; gap: 2px;
            padding: 4px 6px;
            border-bottom: 1px solid #e2e6ea;
            background: #f8f9fb;
            border-radius: 4px 4px 0 0;
        }
        .editor-toolbar .btn { border-radius: 0; }
        .editor-toolbar .ed-pisah { width: 1px; margin: 2px 4px; background: #d2d6de; }
        .editor-toolbar .btn.aktif { background-color: #3c8dbc; border-color: #367fa9; color: #fff; }
        .editor-toolbar select.ed-fmt, .editor-toolbar select.ed-font {
            height: 28px; padding: 2px 4px; font-size: 12px; border: 1px solid #d2d6de; border-radius: 0; background: #fff;
        }
        /* Tombol dengan popover (Tautan / Warna huruf / Warna latar) */
        .editor-toolbar .ed-pop-wrap { position: relative; display: inline-block; }
        .editor-toolbar .ed-pop-wrap > .btn i.fa-caret-down { font-size: 9px; opacity: .6; margin-left: 2px; }
        .editor-toolbar .ed-pop-wrap.open > .btn { background-color: #e6ebf0; border-color: #b9c4ce; }
        .ed-pop {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 70;
            margin-top: 4px;
            padding: 10px;
            width: 246px;
            background: #fff;
            border: 1px solid #cfd6dd;
            border-radius: 6px;
            box-shadow: 0 8px 22px rgba(0, 0, 0, .16);
        }
        .ed-pop-wrap.open > .ed-pop { display: block; }
        .ed-pop-judul { font-size: 12px; font-weight: 700; color: #333; margin-bottom: 6px; }
        .ed-pop-label { display: block; font-size: 11px; color: #667; margin: 8px 0 3px; }
        .ed-pop-input {
            width: 100%; height: 30px; padding: 4px 8px; font-size: 12px;
            border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        .ed-pop-input:focus { border-color: #3c8dbc; outline: none; }
        .ed-pop-check {
            display: flex; align-items: center; gap: 6px;
            font-size: 12px; color: #444; margin: 10px 0 0; cursor: pointer; font-weight: 400;
        }
        .ed-pop-check input { margin: 0; }
        .ed-pop-aksi { display: flex; gap: 6px; margin-top: 10px; }
        .ed-pop-lebar { width: 300px; }
        .ed-pop-file { display: block; width: 100%; margin: 2px 0 4px; font-size: 12px; }
        .ed-pop-teks {
            height: auto; min-height: 72px; font-family: inherit; resize: vertical; line-height: 1.4;
        }
        .ed-pop-status { min-height: 14px; margin-top: 6px; font-size: 11px; color: #8a949e; }
        .ed-swatches { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
        .ed-swatch {
            width: 100%; height: 22px; padding: 0; cursor: pointer;
            border: 1px solid #b9c0c7; border-radius: 3px;
        }
        .ed-swatch:hover { outline: 2px solid #3c8dbc; outline-offset: 0; }
        /* Menu dropdown Tabel */
        .ed-pop-menu { width: 210px; padding: 6px; }
        .ed-menu-item {
            display: flex; align-items: center; gap: 8px;
            width: 100%; padding: 7px 9px; font-size: 12px; color: #333;
            background: none; border: 0; border-radius: 4px; text-align: left; cursor: pointer;
        }
        .ed-menu-item i.fa { width: 14px; text-align: center; color: #7a8794; font-size: 12px; }
        .ed-menu-item:hover { background: #eaf3fa; color: #2a6496; }
        .ed-menu-item:hover i.fa { color: #2a6496; }
        .ed-menu-pisah { height: 1px; margin: 5px 4px; background: #e6e9ec; }
        .ed-menu-bahaya { color: #c0392b; }
        .ed-menu-bahaya i.fa { color: #c0392b; }
        .ed-menu-bahaya:hover { background: #fdecea; color: #a93226; }
        .ed-menu-bahaya:hover i.fa { color: #a93226; }
        .ed-menu-judul { padding: 4px 6px 6px; font-size: 11px; font-weight: 700; color: #333; }
        .ed-tabel-ukuran { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; padding: 0 6px; }
        .ed-tabel-field { display: flex; flex-direction: column; gap: 3px; margin: 0; font-size: 11px; font-weight: 400; color: #667; }
        .ed-tabel-field .ed-pop-input { height: 28px; }
        .ed-tabel-buat { width: calc(100% - 12px); margin: 8px 6px 2px; }
        /* Tabel di dalam editor */
        [data-editor-area] table { border-collapse: collapse; width: 100%; margin: 8px 0; }
        [data-editor-area] td, [data-editor-area] th { border: 1px solid #cbd2d9; padding: 6px 8px; vertical-align: top; }
        [data-editor-area] th { background: #eef2f6; font-weight: 700; text-align: left; }
        .editor-area {
            padding: 12px;
            min-height: 130px;
            outline: none;
            color: #444;
            font-size: 14px;
            line-height: 1.6;
            overflow-y: auto;
        }
        .editor-hint-kosong { color: #aaa; font-style: italic; }
        .editor-area.isi-kosong { color: #aaa; font-style: italic; }
        .editor-area:empty:before { content: attr(data-placeholder); color: #aaa; font-style: italic; }
        .editor-source { width: 100%; border: 0; padding: 12px; font-family: Consolas, Menlo, monospace; font-size: 13px; min-height: 130px; resize: vertical; outline: none; }
        .editor-sync { display: none; }

@endverbatim