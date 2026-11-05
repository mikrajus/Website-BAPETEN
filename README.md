# Web BAPETEN

Redesign situs BAPETEN dan panel adminnya, berbasis Laravel.

## Menjalankan

```
php artisan serve
```

Buka `http://localhost:8000/webgo` untuk halaman login admin.

Kalau view sudah diubah dan hasilnya aneh, bersihkan cache view dulu:

```
php artisan view:clear
```

## Struktur yang sering disentuh

- `resources/views/admin/layout.blade.php` — kerangka semua halaman admin
  (header, sidebar, footer). Tidak memakai jQuery/Bootstrap JS; interaksi
  ditulis vanilla JS per halaman lewat `@yield('scripts')`.
- `resources/views/admin/partials/css.blade.php` — seluruh CSS admin, satu file.
- `resources/views/admin/partials/` — potongan yang dipakai lintas halaman
  (dropdown tabel, pratinjau gambar, toast, toggle status).
- `app/Http/Controllers/Admin/` — CRUD tiap menu di sidebar.
- `routes/web.php` — route admin diprefix `webgo/` (route name tetap `admin.*`).

Catatan perubahan dan ide lanjutan ada di `docs/ide-berikutnya.md`.

## Test

```
vendor/bin/phpunit
vendor/bin/pint
```
