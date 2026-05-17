# BeritaNasional — Portal Berita Indonesia

Website portal berita modern untuk satu instansi media, dilengkapi admin panel (CMS) untuk mengelola seluruh konten artikel, kategori, dan tag.

🌐 **Live Demo:** [demo-beritanasional.arifsiddikm.com](https://demo-beritanasional.arifsiddikm.com)

---

## Tech Stack

- **Backend:** PHP 8.3 + Laravel 12
- **Database:** SQLite / MySQL
- **Frontend:** Tailwind CSS CDN · Alpine.js · SweetAlert2
- **Font:** Playfair Display + Source Sans 3 (Google Fonts)

---

## Fitur

**Frontend Publik**
- Halaman Beranda dengan berita unggulan, breaking news ticker, dan berita terbaru
- Filter berita per Kategori dan Tag
- Halaman Detail Artikel dengan artikel terkait
- Pencarian berita
- Tombol Login Admin Panel di navbar

**Admin Panel** (`/webmin`)
- Login admin dengan proteksi middleware
- Dashboard ringkasan statistik
- CRUD Artikel (dengan thumbnail URL atau upload lokal)
- CRUD Kategori & Tag
- Manajemen User (admin & editor)
- Redirect otomatis: `/admin`, `/admin/login`, `/webmin` → `/webmin/login`

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/arifsiddikm/beritanasional.git
cd beritanasional

# 2. Install dependencies
composer install

# 3. Copy dan konfigurasi .env
cp file env to .env and setting your password
php artisan key:generate

# 4. Setup database (SQLite default)
touch database/database.sqlite
php artisan migrate
php artisan db:seed

# 5. Storage link
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Akses di `http://localhost:8000`

---

## Login Admin

```
URL   : http://localhost:8000/webmin/login
Email : admin@beritanasional.id
Pass  : admin123
```

> Bisa juga akses lewat `/admin` atau `/admin/login` — otomatis redirect ke `/webmin/login`.

---

## Konfigurasi MySQL (opsional)

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beritanasional
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan ulang:
```bash
php artisan migrate
php artisan db:seed
```

---

### Support me on
<a href="https://saweria.co/arifsiddikm" target="_blank"><img src="https://user-images.githubusercontent.com/26188697/180601310-e82c63e4-412b-4c36-b7b5-7ba713c80380.png" alt="Sawer me" height="41" width="174"></a>
