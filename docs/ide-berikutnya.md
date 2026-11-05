# Ide Lanjutan (Belum Dikerjakan)

Dikumpulkan saat mengerjakan halaman Daftar Berita, Detail Berita, dan Kategori Berita.
Status semua item di bawah ini: **MENUNGGU** — belum ada perubahan kode yang dibuat.

---

## 1. Pesan validasi bahasa Inggris → Indonesia (prioritas utama)

### Masalah
Admin ini berbahasa Indonesia, tapi **seluruh** pesan error validasi masih bahasa Inggris,
misalnya `The nama kategori has already been taken.` atau `The nama kategori field is required.`

### Penyebab
- Proyek **tidak punya folder `lang/` sama sekali**.
- `config/app.php` masih `env('APP_LOCALE', 'en')` dan `APP_FALLBACK_LOCALE=en`.
- Tidak ada controller yang memakai `->messages()`, jadi semua pesan jatuh ke default framework.

### Rencana
1. Buat `lang/id/validation.php` — salin dari default framework
   (`vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php`) lalu terjemahkan
   nilai string-nya. Struktur key **tidak boleh diubah** agar tidak ada key yang hilang.
2. Buat `lang/id/auth.php`, `lang/id/passwords.php`, dan `lang/id/pagination.php` dengan alasan sama.
   `pagination.php` sekaligus mengganti label `&laquo; Previous` / `Next &raquo;` yang sekarang
   tampil di semua paginasi menjadi bahasa Indonesia.
3. Set `APP_LOCALE=id` di `.env` (biarkan `APP_FALLBACK_LOCALE=en` sebagai jaring pengaman).
4. Kalau `lang:publish` tersedia di Laravel 13, pakai perintah itu untuk scaffold,
   jangan menyalin file manual.

### Catatan penting
- Ter impacting **semua** form admin, bukan cuma halaman kategori.
  Kalau nanti hanya mau sebagian, alternatifnya adalah `->messages()` per-controller,
  tapi itu akan membuat bahasa tidak konsisten antar halaman.
- Setelah ganti locale, cek juga: pesan error dari `Rule::unique()` (kategori),
  validasi upload berkas, dan pesan lockout auth di halaman login.

---

## 2. `LEGACY_ASSET_URL` kosong → thumbnail tidak pernah tampil

Di `config/legacy_media.php`, `base_url` membaca `env('LEGACY_ASSET_URL')`, tapi nilainya kosong
di `.env` dan folder `public/uploads/thumb` juga belum ada di mesin dev.

Akibatnya **setiap** berita tanpa gambar lokal jatuh ke ikon placeholder — di daftar berita,
di detail berita, dan di form edit. Logikanya (`MediaUrl::src()`) sudah benar, tinggal
diisi URL server aset lama, misalnya `http://dummy-bapeten.bapeten.go.id/`.

Perlu dipastikan: apakah URL aset lama memakai path yang sama dengan `thumbnail` di database?

---

## 3. 179 berita punya `created_by` yang tidak ada di tabel `user`

Kueri untuk mencari kasusnya:

```sql
SELECT COUNT(*) FROM post p
LEFT JOIN user u ON u.id = p.created_by
WHERE u.id IS NULL;
```

Contoh: berita #5888 (`Ibu Ani Yudhoyono Meninggal Dunia`, 385 komentar) → `created_by = 15`,
user #15 tidak terdaftar. Akun kemungkinan sudah dihapus dari `user` tanpa efek ke `post`
(redundansi data, tidak ada FK).

Sudah ditangani di halaman detail berita dengan teks
`User #15 (akun tidak ditemukan)`. Kalau ingin menuntaskan, opsi lain adalah
menambah kolom `created_by_name` sebagai denormalisasi, atau menyimpan histori di tabel log.

---

## 4. Opsi interaksi tabel yang belum diputuskan

Pada sesi sebelumnya ada tawaran dan **belum dijawab**:

- **Baris tabel bisa diklik** untuk membuka detail (cursor jadi pointer + highlight hover).
  Tiap baris sudah punya tautan di judulnya, jadi ini hanya pintasan tambahan.
- **Tombol aksi ikon saja + tooltip** (lebih ringkas, tapi kurang ramah untuk sentuh/layar kecil).
  Yang sekarang dipakai adalah ikon + teks dengan `btn-sm`, hasil dari keluhan tombol `btn-xs`.

---

## 5. Catatan teknis yang sudah ditemukan (sudah diperbaiki, dicatat agar tidak terulang)

| Temuan | Perbaikan |
|---|---|
| `Paginator::useBootstrapFive()` padahal CSS admin Bootstrap 3 → paginasi tanpa style di semua halaman daftar | `AppServiceProvider`: `useBootstrapThree()` |
| `bootstrap/cache/routes-v7.php` stale → route baru tidak terdaftar | `php artisan route:clear` setelah tambah route |
| Checkbox `is_active` tanpa hidden field → tidak bisa di-uncheck | pola `<input type="hidden" name="is_active" value="0">` + checkbox |
| `PostKategoriController@show` pakai `->get()` → kategori "Berita BAPETEN" memuat 2.074 baris | `paginate(20)` + filter + urutan |
| `$post->galeri->name ?? '-'` tetap fatal saat relasi null | null-safe operator `?->` |
| `Post::NAMA` di Blade tanpa namespace → resolve ke `\Post` | `\App\Models\Post::` atau import |

---

## 6. Sisa pekerjaan yang diketahui

- Halaman lain yang masih pola lama (`btn-xs` + `btn-group` + form delete di dalam grup):
  `post-komentar`, `post-status`, `main-menu`, `menu`, `galeri`, `dokumen`, `sliders`,
  `videos`, `users`, `pengawasan`. Semuanya bisa mengikuti pola yang sudah dipakai di
  `admin/posts/index.blade.php`.
- Belum ada test suite (Pest/PHPUnit) yang menutupi controller admin.
  Semua verifikasi selama ini masih render smoke test manual lewat script PHP.

---

## 7. Clean code view admin — komponen + ekstrak inline style SELESAI

### Sudah selesai (jangan diulang)
Dibuat 2 komponen Blade bersama di `resources/views/components/admin/`:

- **`page-header.blade.php`** — menggantikan 47 blok `<section class="content-header">`.
  Props: `title`, `subtitle` (default `Admin BAPETEN.Go.Id`), `smallClass` (mis. `t-sub`),
  `parent`, `parentRoute`, `parentParams` (array), `active`. Breadcrumb Home otomatis.
- **`pesan.blade.php`** — flash + error validasi. Dipakai di **39** view (semua halaman berform).
  Menggantikan blok `@if (session('success'))`, `@if (session('error'))`, `@if ($errors->any())`.
  **Penting:** pernah terjadi bug — 19 halaman create/edit hanya punya blok `$errors->any()`
  (tanpa blok sukses) sehingga ringkasan error ikut terhapus saat transform. Sudah diperbaiki:
  komponen disisipkan tepat setelah `<section class="content">`. `admin/login.blade.php`
  sengaja dibiarkan (markup login khusus, tidak memakai layout admin).

Verifikasi: **48 route admin render 200** (script smoke test) + `vendor/bin/pint` lolos.

### Selesai: ekstrak inline style berulang → utility class
**308 atribut `style=` inline** di 49 view dikurangi menjadi **7** (semuanya dinamis /
berisi ekspresi `{{ }}`). Utility class ditambahkan di akhir
`resources/views/admin/partials/css.blade.php` (blok "Utilitas umum").

Nama class yang dipakai (sebagian): display/flex `d-ib d-inline d-flex d-none flex-none
flex-wrap flex-col items-center items-end justify-center justify-end gap-8 baris-flex
aksi-tengah aksi-kanan`; teks `muted muted-12 fs-12 fs-15 lh-30 t-align-c`; margin/padding
`m-0 my-6 mt-* mb-* ml-* mr-* p-24 px-4 pl-18 pt-* py-*`; lebar `.w-48 … .w-280`,
`.w-auto`, `.minw-130/150/165`, `.h-28`, `.col-url-video`, `.col-berita`; gabungan
`bar-filter filter-row stat-num stat-ok stat-warn thumb-prev-wide kotak-penuh
radius-kanan-0 radius-kiri-0 info-box info-box-padat flex-26`.
Proses: script `preg_replace_callback` atas tag HTML (regex tag sadar-kutip), nilai style
eksak dipetakan ke class; lebar `width:Npx` dan `width:Npx; text-align:center` dipetakan
otomatis ke `.w-N`/`.w-N .t-align-c`. Class yang sudah ada di tag digabung (dedupe token).

Sisa inline (sengaja dibiarkan — dinamis): `{{ $tipe === ... }}` (sliders create/edit),
`{{ $g[1] === 'frontends' ... }}` (menu), `background:{{ $mainMenu->color }}` (main-menu
show), `background-image:url('{{ $post->thumbnail_url }}')` (posts edit).

Verifikasi: semua kelas utilitas yang dipakai terbukti ada di CSS (kecuali `col-md-2/5/12`
yang **pre-existing**, sudah ada sebelum perubahan); **48 route admin render 200**.

### Catatan penting saat mengubah CSS admin
- CSS admin berada di `<style>` (`partials/css.blade.php`, di-inline via `admin/layout.blade.php`)
  → browser cache, perlu **hard refresh (Ctrl+F5)** untuk melihat perubahan.
- Hati-hati specificity: dulu inline style selalu menang; setelah jadi class, pastikan class
  baru diletakkan setelah rule lama di CSS (blok utilitas ada di akhir file, jadi aman) atau
  pakai selector gabungan (mis. `.thumb-prev.kotak-penuh`).
- File terpadat inline style (dulu): `post-komentar/*`, `post-kategori/*`, `posts/*`,
  `main-menu/*`, `dashboard.blade.php`, `sliders/*`, `videos/*`.
- Backup view admin sebelum refactor massal ada di
  `%TEMP%\opencode\admin-views-backup` (tidak ada Git di proyek ini).

### Catatan bug Blade
`<small@if (...)>` (directive langsung menempel setelah nama tag) **gagal kompilasi**
(`syntax error, unexpected token "endif"`). Gunakan `@if/@else` eksplisit atau beri spasi
sebelum `@if` di dalam tag.

---

## 8. Revisi UI besar (11 butir) — SEDANG DIKERJAKAN

### Sudah selesai
- **Editor rich text** vanilla `contenteditable` + `document.execCommand`, tanpa aset/CDN:
  partial `admin/posts/_editor.blade.php` (toolbar ringkas `abstrak` / lengkap `konten`) +
  `admin/posts/_editor-script.blade.php`. Mode HTML (source), sinkron ke `textarea`.
  Editor **`abstrak` tanpa dropdown "Format"** (dropdown itu hanya untuk `konten`).
  Tautan pakai **popover "Tautan"** (isi Teks tautan + URL + checkbox **"Buka di tab baru"**)
  plus tombol **Hapus tautan** (unlink) terpisah. Warna **huruf** dan **latar** memakai
  **palet swatch warna preset** (bukan `<input type="color">`), masing-masing punya tombol
  berlabel "Warna huruf" / "Warna latar" agar jelas bedanya. Script menyimpan & memulihkan
  seleksi (`simpanSeleksi`/`pulihkanSeleksi`) supaya klik toolbar/popover tak menghilangkan
  teks yang sudah dipilih. CSS: `.ed-pop-wrap/.ed-pop/.ed-pop-input/.ed-pop-check/.ed-swatches/.ed-swatch`.
  Tombol **"Tabel"** berupa dropdown 10 aksi: **Insert Table** (isi **Baris** & **Kolom**
  langsung di dropdown, bukan `window.prompt` browser),
  **Add Row Above/Below**, **Add Column Left/Right**, **Add Head / Delete Head**,
  serta **Delete Column / Delete Row / Delete Table** (aksi non-insert butuh kursor berada
  di dalam tabel, bila tidak muncul peringatan). CSS menu: `.ed-pop-menu/.ed-menu-item/.ed-menu-pisah/.ed-menu-bahaya`.
  Tombol **Gambar / Berkas** memakai input berkas + URL opsional; unggahan via AJAX
  (`POST admin.posts.media` → `PostController@uploadMedia`, `jenis=gambar|berkas`, simpan ke
  `public/uploads/konten`, return `{url,path,nama}`; `.php` ditolak 422). Tombol **Video**
  menerima **embed code** (`<iframe>`) atau **tautan YouTube/Vimeo** yang otomatis diubah ke
  `<iframe>` (YouTube/Vimeo). Popover lebar & file input: `.ed-pop-lebar/.ed-pop-file/.ed-pop-teks/.ed-pop-status`.
- **Form Tambah/Edit Berita** ditulis ulang mengikuti urutan 13 input (Bahasa radio, Judul,
  Thumbnail+preview, Abstrak, Konten, Sumber; Publish ke server radio, Status radio,
  Kategori, Tanggal Tayang, Status komentar radio, Galeri, Menu terkait). Field **URL/slug,
  Tipe, dan Duration dihapus dari form** (URL create dibuat otomatis dari judul via
  `makeSlug`; pada edit kolom `url` tak lagi dikirim sehingga tetap).
  Hint **"Ditampilkan di daftar berita &amp; halaman kategori."** (Abstrak) dan
  **"Konten disimpan pada kolom `post.konten` (mendukung HTML)."** (Konten) **dihapus total**
  (default `$hint` di `_editor.blade.php` dikosongkan, tak lagi tampil di Tambah maupun Edit).
- **Daftar Berita** dirombak: info "Menampilkan …" di atas tabel, kolom **Gambar/preview
  dihapus** (tidak ada kolom kosong di kiri), tabel **stabil** (`table-layout: fixed` +
  `min-width` via `.tabel-berita`, scroll horizontal lewat `.table-responsive`).
  Urutan kolom final: **# · Action · Bahasa · Judul · URL · Status · Kategori · Duration ·
  Publish ke Server · Created At**. Tabel pakai `table-layout: fixed` dengan lebar kolom
  terpusat di `.tabel-berita th:nth-child(...)`; kolom **Judul** tanpa lebar sehingga menyerap
  ruang tersisa (menjadi paling lebar). Kolom **Bahasa** ringkas (`Indonesia`/`Inggris` via
  `Post::BAHASA_SINGKAT`), kolom **URL** menampilkan **tautan lengkap** (`$urlBerita($post)`,
  lebar kolom **280.5px**),
  **Created At rata-kiri**, dan label **Kategori membungkus ke bawah** bila terlalu panjang
  (`.label-kategori`: `white-space: normal`).
  **Semua aksi masuk satu dropdown "Aksi"** (Lihat isi,
  Edit, Buka di portal, Hapus). Dropdown pakai posisi `fixed` (partial
  `admin/partials/dropdown-script.blade.php`) supaya tidak terpotong oleh `.table-responsive`.
- **Kategori Berita**: pencarian jadi **satu input**, info di atas tabel, kolom **ID dihapus**;
  form create/edit pakai **radio is_active** (Aktif/Nonaktif). Daftar kategori diurutkan
  **berdasarkan `id` (ascending)** dan **tanpa fitur kontrol "Urutkan"**
  (di halaman detail kategori, daftar berita tetap punya `BERITA_SORT`).
- **Status Berita**: kolom **ID dihapus** pada daftar & halaman detail, info di atas tabel,
  baris detail pakai `Html::waktu` (fallback `created_at`).
- **Komentar**: info "Menampilkan …" dipindah ke atas tabel, ditambah baris header kolom
  (`.komentar-header`), waktu komentar tampil **datetime lengkap** (relatif jadi tooltip).
  Zebra **per baris berita** (`tbody:nth-of-type(odd)` = `#D3D3D3`, genap = putih), kolom **ID
  dihapus**, header diperjelas (bg `#e8e8e8`, garis bawah `#c2c2c2`). Kolom dalam (Status · Nama ·
  Isi · Waktu · Total Balasan · Aksi) pakai **CSS grid** `74px 104px minmax(0,1fr) 112px 100px 88px`
  agar header & tiap baris **lurus sempurna**. `.col-berita` 520→**320px**,
  `table.table-komentar { min-width: 1000px }`, dan tombol Lihat/Edit/Balas/Hapus diganti
  **satu dropdown "Aksi"** (pakai `dropdown-script`). **Semua tampilan ID berita di halaman
  komentar dihapus**: badge `#id` di samping judul (daftar), `active="Berita #id"` breadcrumb,
  heading `Komentar Berita #id` (jadi "Daftar Komentar"), teks `Berita #id` di ringkasan berita,
  dan label filter `Berita #id` (jadi "Filter berita"). **ID komentar juga dihapus** di semua
  halaman komentar: kolom **ID** pada tabel per-berita, label `Balasan #id` (jadi "Balasan"),
  heading `Detail/Balas/Edit Komentar #id`, tautan `#id` di baris "Membalas", teks `Berita #id`
  di form balas, pesan sukses (flash) tanpa `#id`, dan tooltip "komentar #id". Komentar diurutkan
  **terlama → terbaru**: halaman per-berita (`created_at asc`, tie-break `id asc`) dan komentar di
  dalam tiap grup halaman daftar (`id asc`; label "Komentar terakhir" pakai elemen terakhir).
- **Slider**: kolom **No** (bukan ID), aksi kiri + dropdown, radio Status/Tipe Konten. Kini pakai
  **2 kartu filter** (Aktif / Tidak aktif) di atas tabel, masing-masing jadi link filter
  (`?status=aktif|nonaktif|semua`); teks footer kartu jadi **"Sedang ditampilkan"** kalau
  status tersebut difilter, sebaliknya **"Selengkapnya"**. **default menampilkan slider Aktif**
  (`?status=aktif`), dapat dipilih `semua`/`nonaktif`. Redirect simpan/update mengarah ke
  grup sesuai status slider. Info "Menampilkan ..." di atas tabel.
  Redirect simpan/update mengarah ke grup sesuai status slider. Info "Menampilkan …" di atas tabel.
- **Video**: kolom **No** + **Dibuat**, aksi kiri + dropdown, radio Status. Daftar kini
  **dipaginasi** (15/halaman) dengan info "Menampilkan …" di atas tabel dan navigasi halaman di
  footer kotak.
- **Menu Utama**: urutan kolom **persis** `# · Action · Nama · Nama Inggris · Slug · Parent · Url ·
  Urutan` (kolom **Status** dihapus dari tabel; data & toggle status tetap ada di halaman Edit).
  Tombol View/Update/Delete lama diganti **satu dropdown "Aksi"** ala daftar Berita
  (`Lihat · Edit · Hapus`, pakai `admin/partials/dropdown-script`). Ditambah **pencarian** (`?q=`)
  yang cocok pada **Nama, Nama Inggris, Slug, URL, dan nama Parent** (form Cari/Reset + chip
  "Pencarian aktif" + pesan kosong berbeda saat mencari), serta **paginasi 20 menu/halaman** dengan
  info `Menampilkan …` **di atas tabel** (`info-daftar dalam`) dan navigasi halaman di footer kotak
  (`appends` menjaga `q`).
- **Menu Utama — form Tambah/Edit**: urutan field **persis** `Nama · Nama Inggris · Slug · Parent ·
  Url · Icon (berkas gambar) · Warna · Status (radio Aktif/Nonaktif)`; field **Urutan dihapus** dari
  form (di controller `order` jadi `nullable`, dan saat tambah diisi otomatis `max(order)+1`).
  Warna pakai **satu tombol warna** (menampilkan sampel warna + ikon caret/tanda dropdown) → ditekan
  memunculkan **popover palet** 12 pilihan (klik untuk memilih, klik di luar/ESC menutup) + input hex
  manual yang sinkron dua arah (CSS `.warna-baris/.warna-konci/.warna-sampel/.warna-caret/
  .warna-popover`, script `tandai()`/`buka()`; tanpa slider/native color picker).
  Di bawah **Url** ada hint: "Tambahkan # jika data memiliki sub-menu. contoh: Publikasi, urlnya
  #publikasi"; placeholder URL dihapus dan **Url tidak wajib** (validasi `nullable`, saat kosong disimpan
  `''` karena kolom DB `url` bertipe `text NOT NULL`).
- **Menu Utama — detail (`show`)**: menampilkan baris **`ID · Nama · Nama Inggris · Slug · Url ·
  Parent · Urutan · Warna Background · Icon · Status Aktif`** (persis urutan itu), nilainya dari DB apa
  adanya (`-` bila NULL/kosong); Parent = menu induk (link, `-` bila root), Icon = nama file + pratinjau
  bila ada, Warna Background = nilai + swatch, Status Aktif = label Aktif/Nonaktif. Kolom `created_*`/
  `updated_*` **tidak** ditampilkan. `MainMenuController::show()` cukup mengirim `$mainMenu`.
- **Menu (tabel `menu`) — daftar (`admin.menu.index`)**: urutan header **persis** `# · Action · Name ·
  English Name · Parent · Route · Order · Position · Status Aktif · Status Header` (di partial
  `_tabel.blade.php`, dipakai ketiga grup Frontend/Backend/RSS). English Name kini **kolom sendiri**
  (dulu sub-baris di bawah Name); kolom baru **Status Header** = `is_header` (Ya/Tidak); Action =
  dropdown Lihat/Edit/Hapus (`admin/partials/dropdown-script` di-include di `index`); `colspan` baris
  kosong 8→10. Info **"Menampilkan 1–25 dari 152 data"** dipindah ke **atas tabel** (`.info-daftar dalam
  isi-kotak`, ikut terlipat), footer hanya menyisakan `links()`.
- **Judul kolom "Status Header" melebar keluar kolom saat zoom (Menu)**: `table.table > thead > tr > th`
  memakai `white-space: nowrap` + `font-size: 13px` + `padding: 8px` (dengan `box-sizing: border-box`
  global). Judul "Status Header" (bold, Arial fallback karena Source Sans Pro tidak terpasang) ukurannya
  **±96px**, jadi kolom harus **≥112px**; th hanya `w-95` (content 79px) → teks meluber melewati batas
  kolom (terutama kelihatan saat zoom mengecil). Tambahan: kelas `.w-95` **tidak terdefinisi** di
  `admin/partials/css.blade.php`. Perbaikan: ganti class th menjadi **`w-120`** (sudah ada; content
  104px) di `admin/menu/_tabel.blade.php`; `.w-95` sengaja **tidak** ditambahkan karena tidak dipakai
  di mana pun. Catatan: judul "Status Aktif" (`w-90`, ±78px vs content 74px) masih tipis meleset
   beberapa px tapi masih di dalam padding 8px sehingga tak terlihat — opsional dinaikkan ke `w-100`.
- **Header web diwarnai hijau `#00a65a`**: di `admin/partials/css.blade.php`, latar `.main-header .logo`
  (`#367fa9`) dan `.main-header .navbar` (`#3c8dbc`) diubah keduanya jadi **`#00a65a`** (pita header jadi
  satu warna hijau). Hover di baris header ikut dipindah ke hijau gelap **`#008d4c`** (shade yang sama
  dengan `border`   `.btn-success`, agar umpan balik hover tetap terlihat): `.navbar-nav > li > a:hover`,
  `.sidebar-toggle:hover`, `.navbar .logout-link:hover`. Aturan biru lain (`btn-primary`, `label-primary`,
  tautan, `border-left` sidebar, dll.) **tidak** diubah.
- **Semua tombol "Tambah …" jadi hijau**: tiap tombol aksi `Tambah X` diseragamkan ke **`btn-success`**
  (background sudah `#00a65a`, sehingga sama dengan header). Yang berubah: `galeri/index` (dulu
  `btn-primary`), `users/index` (dulu `btn-primary`), dan keenam tombol di `dashboard` (dulu
  `btn-primary`/`btn-info`×2/`btn-danger`/`btn-warning`, hanya "Tambah Banner Slider" yang sudah
  `btn-success`). Tombol lain (Simpan, Edit, Hapus, Lihat) tidak disentuh. Verified: render 12 halaman
  admin — 16 tombol berlabel "Tambah" semuanya `btn-success`, nol penyimpangan.
- **Responsivitas admin (target layar 360px)** — 5 perbaikan di `admin/partials/css.blade.php` +
  2 baris di `admin/layout.blade.php`:
  1. **Sidebar bisa dibuka di HP**: sebelumnya `@media (max-width:767px)` selalu
     `margin-left:-230px` tanpa aturan buka, jadi tombol hamburger **tidak berfungsi sama sekali**
     di layar kecil (dan aturan logo saat `sidebar-collapse` justru terbalik — logo melebar 230px).
     Kini `.main-sidebar` jadi off-canvas (`position:fixed; z-index:810; transition`),
     `body.sidebar-collapse .main-sidebar { margin-left:0 }`, backdrop `.sidebar-backdrop`
     (klik = tutup, Esc = tutup), `body.sidebar-collapse { overflow:hidden }`, dan
     `.main-header { z-index:820 }` supaya tombol toggle tetap di atas sidebar. Di mobile
     `sidebar-collapse` = **terbuka** (trik AdminLTE).
  2. **Grid lengkap + menumpuk**: `.col-lg-3` dibuang dari selector dasar (tak pernah punya
     lebar/float = kelas mati); `.col-xs-6`/`.col-xs-12` kini float di semua lebar, tambah
     `.col-sm-12`, dan `@media (max-width:480px){ .col-xs-6{float:none;width:100%} }` → kartu
     dashboard/kategori/pengawasan/sliders jadi **1 kolom penuh** di HP kecil (dulu 50% sampai 320px).
     Urutan cascade xs → sm → md (sama seperti Bootstrap) agar `col-md-*` tetap menang di ≥992px.
  3. **`.embed-responsive*` didefinisikan** (dipakai `videos/show.blade.php:42` tapi tak ada di CSS;
     iframe jatuh ke 300×150) — aturan standar: `padding-bottom:56.25%` + item `position:absolute`.
  4. **`.hidden-xs` didefinisikan** (`@media(max-width:767px){display:none!important}`) → teks footer
     `layout.blade.php:141` ("WebGo BAPETEN …") hilang di HP.
  5. **`.box-tools` tidak bertabrakan dengan judul di layar sempit**: `@media(max-width:767px)`
     `.box-header{display:flex;flex-wrap:wrap}` + `.box-tools{position:static;margin-left:auto}` →
     judul panjang + tombol "Tambah …" wrap, bukan tumpang tindih (float `pull-right` otomatis
     diabaikan di flex).
  Verified: `view:clear` + render **29 halaman admin 200** (satu 302 = `admin.login` redirect karena
  sudah login, wajar) + 15 assertion (kehadiran aturan baru, hilangnya aturan lama/terbalik, regresi
  `w-120`/`#00a65a`/`btn-success`) — nol gagal.
- **Semua tabel admin jadi responsif** — masalah sebelumnya: `table.table { width:100%; max-width:100% }`
  membuat tabel selalu muat di kotak sehingga `.table-responsive { overflow-x:auto }` **tidak pernah
  aktif** → kolom menyusut jadi sempit dan isi berantakan; 9 tabel detail juga tidak dibungkus sama
  sekali sehingga bisa meluber keluar box. Perbaikan:
  1. **9 tabel dibungkus `.table-responsive`**: `main-menu/show:46`, `menu/show:40`,
     `post-komentar/balas:23`, `post-komentar/edit:28`, `post-komentar/show:45`, `videos/show:47`,
     `sliders/show:42`, dan `posts/show` (2 tabel, per `col-md-6`) — kini `</table></div>` per file
     dicek seimbang.
  2. **Tabel daftar gulir, bukan menyusut**: `@media (max-width:767px)` →
     `.table-responsive > table.table { min-width:640px }` (+ `-webkit-overflow-scrolling:touch`);
     `.tabel-berita` (10 kolom fixed, `table-layout:fixed`) dapat `min-width:1040px` mulai
     `@media (max-width:991px)` supaya tablet potret juga gulir.
  3. **Tabel detail tumpuk jadi kartu** `@media (max-width:600px)`: `table.table-bordered` dan
     `table.table.mb-0` (semuanya tabel baris-per-field `th` label + `td` nilai — terverifikasi di
     menu/main-menu/sliders/videos/post-komentar show+edit+balas/posts show) jadi
     `display:block` per baris; `th` jadi kepala kartu (bg `#f7f9f8`, uppercase 11.5px, warna
     `#7c8b84`, `width:auto !important` untuk menimpa `.w-170`/`.w-150`) + `td` di bawahnya —
     **tanpa perlu atribut `data-label`**. Urutan cascade: kartu (600) > min-width (767).
  Verified: `view:clear` + render **35 halaman admin 200** (302 hanya `admin.login`, wajar) +
  24 assertion: 15 regresi/priores sebelumnya, **pemeriksaan DOMXPath seluruh halaman — 0 tabel DOM
  di luar `.table-responsive`** (kecuali tabel dalam `[data-editor-area]`), 4 aturan CSS baru ada,
  `<div>` seimbang (8 file yang diedit). Catatan: `<table` di konten editor `_editor-script` bukan
  DOM halaman, sengaja dikecualikan.
- **Form Menu (tambah & edit) — urutan input mengikuti kolom DB `menu`** (persis): `name · english_name ·
  content · parent · route · order · data · type · position · is_active · is_header · kolom` (12 kolom
  selain `id`). Label: Nama, Nama Inggris, Konten, Parent, Route, Urutan, Gambar, Type, Position,
  Status Aktif, Status Header, Kolom. Verified: DOM order kedua form = urutan DB. Layout grid `6/6`
  (Nama+Nama Inggris · Konten penuh · Parent+Route · Urutan+Gambar · Type+Position · Status Aktif+Status
  Header+Kolom), placeholder route dihapus. Field **Gambar** pakai partial
  `admin/partials/gambar-unggah-script.blade.php` + kelas `.gambar-unggah-*`: saat user memilih berkas
  muncul **thumbnail pratinjau** (`URL.createObjectURL`) + tombol **Hapus** (mengosongkan `input.value`
  → batal unggah, hanya untuk pilihan baru, bukan data tersimpan). Di Edit, gambar tersimpan ditampilkan
  diam (`.gambar-unggah-prev[data-gambar-lama]` via `MediaUrl::src($menu->data,'menu')`, tanpa tombol
  hapus) dan disembunyikan sementara saat ada berkas baru dipilih.
- **Pratinjau + Hapus unggahan gambar diterapkan di SEMUA input gambar** via partial bersama
  `admin/partials/gambar-unggah-script.blade.php`: Menu (Gambar), Menu Utama (Icon), Berita (Thumbnail),
  Slider (Pilih File Gambar), dan Galeri (Tambah File). Markup: bungkus `.form-group` dengan
  `data-gambar-unggah`, input `data-gambar-input`, pratinjau `data-gambar-prev` + `data-gambar-thumb` +
  tombol `data-gambar-hapus`; gambar tersimpan ditandai `data-gambar-lama` (tanpa tombol hapus, auto
  sembunyi saat file baru dipilih). Skrip hanya mempratinjau berkas `image/*` (aman untuk Galeri yang
  juga menerima video). Di Berita, pratinjau besar lama (`thumb-prev`) + JS `FileReader` diganti pola ini.
  Terverifikasi: 9 halaman (create+edit) 200, pratinjau & tombol Hapus render tepat satu kali.
- **Manajemen User (`admin.users`)**: daftar `# · Username · Email · Status · Hak Akses · Created At ·
  Last Login · Aksi` — kolom **NIP dihapus**; **Hak Akses** = badge role dari RBAC `auth_assignment`
  (admin/drafter/editor/publisher/superadmin, `-` bila belum ada); Created At & Last Login via
  `Html::waktu`. Form tambah/edit: `Username · Password (+ Retype Password) · Email · Hak Akses ·
  Dokumen` (+ Status); role disimpan/diperbarui ke `auth_assignment` (dihapus dulu lalu insert), password
  pakai validasi `confirmed`; daftar role dari `auth_item` type=1. `UserController@index` mengirim
  `$roleMap` (groupBy `user_id`).
- **Data Pengawasan (`admin.pengawasan.index`)**: header `# · Title · File · Url · Created At · Aksi`.
  Dua **kartu ringkasan** (`small-box bg-green` Aktif / `bg-navy` Tidak aktif) sebagai **filter** lewat
  `?status=aktif|nonaktif|semua`; **default membuka filter `aktif`**; `.info-daftar` menampilkan jumlah
  + link "Lihat semua". `PengawasanController@index` mengirim `$status` & `$statistik` (aktif/nonaktif/
  total). **Tanpa kolom Status** di tabel (ubah status lewat form Edit → checkbox "Aktifkan").
- **Tombol status (Kategori · Slider · Video)**: label + tombol "Aktifkan/Nonaktifkan"
  diganti **satu tombol geser klasik (toggle switch)** via partial bersama
  `admin/partials/toggle-status.blade.php` (form PATCH + `onchange="this.form.submit()"`,
  CSS `.switch/.switch-slider/.switch-teks`). Kolom **Status** dan **Aksi** dibuat **rata-kiri**
  (header + isi) agar sakelar sejajar dengan tombol aksi.
- **Galeri**: kolom **ID → No**, kolom **Preview dihapus**, tombol aksi **rata-kiri**,
  `created_at` pakai `Html::waktu`, info di atas tabel.
- **Hapus Kategori Berita**: **semua kategori kini bisa dihapus** (dulu ditolak bila masih dipakai
  berita). Berita di kategori yang dihapus **dipindahkan otomatis ke "Tak Berkategori"**
  (`PostKategori::PENAMPUNG`, konstanta + helper `PostKategori::penampung()` yang `firstOrCreate`).
  Pemindahan pakai query builder `DB::table('post')->update(...)` agar `updated_at` berita tidak
  berubah; flash sukses menyebut jumlah berita yang dipindah. Kategori penampung sendiri
  **tidak boleh dihapus** (tombol Hapus di-`disabled`).
- **Notifikasi popup (toast)**: setiap aksi admin menampilkan **popup di pojok kanan atas layar**
  (partial bersama `admin/partials/toast.blade.php`, `@include` sekali di `layout.blade.php`).
  Sumber: flash `success`/`error`/`warning`/`info` + `$errors` validasi. Fitur: ikon + judul +
  pesan, animasi slide-in/out, **progress bar auto-dismiss 5 detik** (pause saat hover), tombol
  close, `position: fixed` + `z-index` besar. Komponen lama `components/admin/pesan.blade.php`
  **dikosongkan** (jadi no-op) supaya 39 halaman yang memakainya tidak dobel.
- CSS baru: `.radio/.radio-inline/.radio-satu-baris`, `.dropdown/.dropdown-menu` + `.open`,
  `.switch/.switch-slider` (toggle status), blok editor, `.komentar-header`, `.teks-hapus`,
  `.toast/.toast-wrap/.toast-*` (notifikasi), `.caret`; partial bersama
  `admin/partials/dropdown-script.blade.php` (toggle dropdown via
  `[data-dropdown]`), `admin/partials/toggle-status.blade.php`, dan `admin/partials/toast.blade.php`.
- **Pembersihan project + komentar**:
  - Dihapus (tidak terpakai): `resources/views/welcome.blade.php`, `dashboard.blade.php`,
    `login.blade.php` (view root tanpa route), `resources/css/app.css` + `package.json` +
    `vite.config.js` + `.npmrc` (Vite mati total — tidak ada `node_modules`, tidak ada
    `resources/js`, `@vite` hanya ada di welcome), `app/Models/Berita.php` (0 referensi),
    `resources/views/components/admin/pesan.blade.php` (no-op) beserta
    `admin/post-komentar/_pesan.blade.php`, folder kosong `public/css` & `public/js`,
    `.phpunit.result.cache`, dan `storage/logs/laravel.log` (5,6 MB). Baris `<x-admin.pesan />`
    dihapus dari **43 file view** dan `@include('admin.post-komentar._pesan')` dari 5 file
    (sisa kemunculan: 0).
  - `README.md` ditulis ulang: stok Laravel → ringkasan singkat (cara jalan, struktur yang
    sering disentuh, perintah test).
  - Komentar ditambah bergaya ringkas: struktur + toggle sidebar di `admin/layout.blade.php`,
    intro file + catatan aturan `box-header`/`box-tools` di `admin/partials/css.blade.php`,
    header pada `dropdown-script.blade.php` & `gambar-unggah-script.blade.php`, dan komentar
    satu baris di 14 controller (`AdminController` + seluruh `app/Http/Controllers/Admin/*`).
    Komentar lama yang sudah manusiawi (toast, toggle-status, docblock Support/Model) tidak disentuh.
  - `vendor/bin/pint` dijalankan (fix) → **21 file dirapikan** (sebagian besar pelanggaran lama di
    Model/bootstrap/config, bukan dari perubahan sesi ini) → `pint --test` **passed**.
  Verified: `view:clear` + render **35 halaman admin 200** + 24 assertion (wrap table 0 pelanggaran,
  regresi hijau/`w-120` utuh) + halaman publik `/` **200** + `phpunit` unit lolos (1 gagal
  pre-existing: `pdo_sqlite` tidak tersedia di PHP CLI — test Feature pakai `sqlite::memory:`).
- **Halaman komentar berita jadi responsif (≤767px)** — dua tabel `table-komentar` terlalu lebar
  untuk layar kecil (kolom tetap `w-190/w-120/w-280` + `.col-berita` 320px + grid komentar
  `74/104/112/100/88px` ≈ min-content ~880px), jadi di HP harus digulir horizontal terus.
  Blok baru `@media (max-width:767px)` di `admin/partials/css.blade.php` (setelah aturan
  komentar, sebelum Utilitas): `table-komentar` → `min-width:0; display:block`, `<thead>` disembunyikan.
  1. **Index (per berita)**: tiap `<tbody data-grup>` jadi **kartu per berita** (border+radius,
     baris `grup-jarak` dibuang, `td.grup-id` jadi awalan "No. …" kecil, `grup-judul-sel` jadi
     kepala kartu `#eef2f5` + netralkan zebra `#D3D3D3` lama, `grup-komentar-sel` putih).
  2. **`.komentar-item`**: grid 6 kolom → tumpuk `grid-template-areas`
     "status waktu" / "nama nama" / "isi isi" / "balasan aksi"; `.komentar-header` disembunyikan.
  3. **Halaman berita (per komentar)**: tiap `tr.komentar-baris` jadi kartu; `td.waktu/kol-status/
     kol-aksi` jadi `inline-flex` sebaris, `.aksi-tengah` rata kiri.
  Ditambahkan kelas `kol-isi`/`kol-status`/`kol-aksi` di `post-komentar/berita.blade.php`
  (sebelumnya dua `<td>` tanpa kelas). Verified: render 5 halaman komentar 200, aturan CSS baru
  terpasang, regresi `cek-responsif.php` **35 halaman 200 / 0 assertion gagal**, `pint --test` passed.
  (`show`/`edit`/`balas` sudah `table-bordered` → kartu ≤600px sejak aturan sebelumnya, tidak disentuh.)
- **Dokumen (kelompok dokumen) disamakan dengan database** — `index` dari kosong
  jadi tabel `daf_document_group` (urutan terbaru pertama): `# · ID · Nama Group (GroupId) · Pengelola ·
  Aksi`. Menampilkan `user.username` (dan `nip` jika ada) via relasi `DafDocumentGroup::pengelola()`
  (belongsTo `user`, `user_id`), tombol **Tambah Kelompok** (`btn-success`), total di footer.
  `DokumenController@index` now `with('pengelola')`; form tambah/edit label dibenahi ke "Nama Group"
  & hint ke tabel/kolom DB. Verified: 3 halaman dokumen 200, data `id 143 / GroupId 73 / r.rehantoro`
  tampil, regresi 35 halaman 0 gagal, pint passed.
- **Menu "Kontrol Panel" di sidebar admin** — treeview baru di bawah Statistik
  (`fa-sliders`, auto `active`/`menu-open` lewat `request()->routeIs('admin.kontrol-panel.*')`) berisi
  4 submenu: **Generator** (`fa-magic`), **Route** (`fa-road`), **Role** (`fa-user-secret`),
  **Assignment** (`fa-link`). Route baru di grup `webgo` (auth):
  `admin.kontrol-panel.{generator,route,role,assignment}` → `/kontrol-panel/*` →
  `KontrolPanelController` (4 method, `app/Http/Controllers/Admin`). View baru
  `admin/kontrol-panel/{generator,route,role,assignment}.blade.php` + partial
  `_placeholder.blade.php` (callout keterangan + empty state). **Belum menyentuh database** —
  Role/Assignment nanti dibaca dari `auth_item` (type 1) / `auth_assignment`.
  Verified: 4 halaman 200, link + status aktif submenu benar, regresi 35 halaman / 0 gagal, pint passed.

Verifikasi: `view:clear` → **48 route admin render 200** (render.php) + `vendor/bin/pint` lolos.
Uji tambahan (script sementara `test-hapus-kategori.php`/`test-toast.php`, pakai transaksi + rollback):
hapus kategori memindah berita ke penampung (3/3), kategori penampung tidak terhapus, dan toast
ter-render (container + pesan + JS auto-dismiss) setelah aksi.

### Belum diputuskan / sisa
- Perilaku interaksi tabel (baris bisa diklik? tombol ikon saja?) masih terbuka (butir 4 di atas).
- Belum ada test otomatis; verifikasi masih render smoke test manual.
