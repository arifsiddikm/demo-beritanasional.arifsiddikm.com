# CLAUDE PROMPT — BeritaNasional

> Upload file ini ke Claude baru untuk langsung rebuild website BeritaNasional dari awal.

---

## Konteks Proyek

Buatkan saya website portal berita bernama **BeritaNasional** menggunakan **Laravel 12 + PHP 8.3 + Tailwind CSS CDN**. Website ini adalah portal berita dari satu instansi media yang bisa diakses publik, dengan admin panel untuk kelola konten.

---

## Tech Stack

- **Backend:** PHP 8.3, Laravel 12
- **Database:** SQLite (default) atau MySQL
- **Frontend:** Tailwind CSS via CDN, Alpine.js (opsional), SweetAlert2
- **Font:** Playfair Display (heading) + Source Sans 3 (body) dari Google Fonts
- **Rich Text:** Tidak perlu CKEditor, cukup `<textarea>` biasa untuk input konten artikel
- **Storage:** Laravel Storage (`storage/app/public/thumbnails`) untuk upload lokal + support URL thumbnail eksternal

---

## Struktur Database

### Tabel `users`
- `id`, `name`, `username` (unique), `email`, `password`, `role` (enum: admin/editor), `is_active` (boolean), `timestamps`

### Tabel `categories`
- `id`, `name`, `slug`, `color` (hex), `order`, `is_active`, `timestamps`

### Tabel `tags`
- `id`, `name`, `slug`, `timestamps`

### Tabel `articles`
- `id`, `user_id` (FK), `category_id` (FK), `title`, `slug` (unique), `excerpt`, `content` (longText), `thumbnail` (nullable, URL atau path lokal), `status` (enum: draft/published), `is_featured` (boolean), `is_breaking` (boolean), `views` (integer, default 0), `published_at` (nullable datetime), `timestamps`

### Pivot: `article_tag` (`article_id`, `tag_id`)

---

## Fitur Frontend Publik

1. **Beranda (`/`)**
   - Breaking news ticker (scroll otomatis) dari artikel `is_breaking=true`
   - Hero section: 1 artikel utama featured besar + 4 artikel featured sampingnya
   - Grid berita terbaru (12 artikel, paginated)
   - Sidebar: artikel terpopuler (views terbanyak), daftar kategori dengan warna
   - Navbar sticky dengan logo **BeritaNasional**, search bar, date, dan tombol **Admin Panel** (link ke `/webmin/login`)
   - Nav kategori horizontal scrollable di bawah header
   - Footer dengan kolom: tentang, kategori, tentang kami, sosial media

2. **Detail Artikel (`/berita/{slug}`)**
   - Judul, thumbnail, kategori, tanggal, konten HTML
   - Auto-increment views saat dibuka
   - Artikel terkait (kategori sama, 4 artikel)
   - Tag artikel

3. **Halaman Kategori (`/kategori/{slug}`)** — grid artikel dari kategori tersebut
4. **Halaman Tag (`/tag/{slug}`)** — grid artikel dari tag tersebut
5. **Pencarian (`/cari?q=keyword`)** — full-text search di title, excerpt, content

---

## Fitur Admin Panel (`/webmin`)

### Auth
- Login form di `/webmin/login`
- Redirect `/admin`, `/admin/login`, `/webmin` → `/webmin/login` (301)
- Logout via POST
- Middleware `auth` untuk semua route admin

### Dashboard (`/webmin/dashboard`)
- Statistik: total artikel, total kategori, total tag, total user
- Tabel artikel terbaru

### CRUD Artikel (`/webmin/articles`)
- Index: tabel artikel dengan filter status, kategori, pencarian
- Create/Edit: form dengan field title, slug (auto-generate), kategori, tag (multi-select), excerpt, content (textarea), thumbnail (pilih: URL atau upload file), status, is_featured, is_breaking, published_at
- Hapus artikel

### CRUD Kategori (`/webmin/categories`)
- Tabel kategori + inline form tambah/edit di modal SweetAlert atau modal Bootstrap
- Field: name, slug (auto), color (color picker), order, is_active

### CRUD Tag (`/webmin/tags`)
- Sama seperti kategori, lebih simpel

### Manajemen User (`/webmin/users`)
- Hanya bisa diakses role admin
- CRUD user: name, username, email, password, role, is_active

---

## Routing

```php
// Frontend
GET  /                          → HomeController@index
GET  /berita/{slug}             → HomeController@show
GET  /kategori/{slug}           → HomeController@category
GET  /tag/{slug}                → HomeController@tag
GET  /cari                      → HomeController@search

// Redirect
GET  /admin          → redirect /webmin/login (301)
GET  /admin/login    → redirect /webmin/login (301)
GET  /webmin         → redirect /webmin/login (301)

// Admin prefix: webmin, name prefix: admin.
GET  /webmin/login              → LoginController@showLogin    [admin.login]
POST /webmin/login              → LoginController@login        [admin.login.post]
POST /webmin/logout             → LoginController@logout       [admin.logout]

// Auth middleware
GET  /webmin/dashboard          → DashboardController@index    [admin.dashboard]
RESOURCE /webmin/articles       → ArticleController            [admin.articles.*]
GET|POST /webmin/categories     → CategoryController           [admin.categories.*]
GET|POST /webmin/tags           → TagController                [admin.tags.*]
GET|POST /webmin/users          → UserController               [admin.users.*]
```

---

## Seeder Data

Jalankan `php artisan db:seed` untuk mengisi:

**Users:**
- Admin: `admin@beritanasional.id` / `admin123`
- Editor: `editor@beritanasional.id` / `editor123`

**Kategori (9):** Nasional, Internasional, Politik, Ekonomi, Hukum, Olahraga, Teknologi, Hiburan, Kesehatan

**Tag (15):** Jakarta, Pemerintah, DPR, Presiden, Korupsi, Banjir, Pilkada, APBN, Inflasi, Liga Champions, Startup, Energi, Lingkungan, Pendidikan, UMKM

**Artikel (30 artikel dummy)** — tersebar di semua kategori, pakai thumbnail dari Unsplash (via URL), beberapa `is_featured=true`, satu `is_breaking=true`

---

## Layout & Styling

- **Warna utama:** `primary: #1d4ed8` (biru), `accent: #ef4444` (merah)
- **Logo:** Inisial "BN" di kotak biru, teks "Berita**Nasional**" (Nasional merah)
- **Breaking news bar:** latar merah, teks putih, ticker scroll CSS animation
- **Card berita:** thumbnail dengan zoom on hover, badge kategori berwarna, title 2-line clamp
- **Admin layout:** sidebar gelap (`gray-900`), header putih, konten area abu muda
- **Tailwind CDN:** gunakan `tailwind.config` inline untuk extend warna dan font

---

## Catatan Teknis

- Thumbnail: cek apakah value diawali `http` → tampilkan langsung; jika tidak → `asset('storage/' . $thumbnail)`
- Slug artikel: auto-generate dari title saat user ngetik (JS), bisa diedit manual
- Upload thumbnail lokal: simpan ke `storage/app/public/thumbnails/`, lalu `php artisan storage:link`
- Pagination menggunakan Laravel default dengan Tailwind styling
- SweetAlert2 untuk konfirmasi hapus di semua halaman admin

---

## File yang Perlu Dibuat

```
app/Models/               Article.php, Category.php, Tag.php, User.php
app/Http/Controllers/     HomeController.php
app/Http/Controllers/Admin/
                          DashboardController.php, ArticleController.php
                          CategoryController.php, TagController.php
                          UserController.php, Auth/LoginController.php
database/migrations/      users, categories, tags, articles, article_tag
database/seeders/         DatabaseSeeder.php
resources/views/
  layouts/                frontend.blade.php, admin.blade.php
  frontend/               home.blade.php, article.blade.php,
                          category.blade.php, tag.blade.php, search.blade.php
  admin/
    auth/                 login.blade.php
    dashboard.blade.php
    articles/             index, create, edit
    categories/           index
    tags/                 index
    users/                index
routes/                   web.php
```

---

*Prompt ini dibuat untuk proyek BeritaNasional — arifsiddikm.com*
