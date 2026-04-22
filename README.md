# News Web - Laravel CRUD Berita

## Fitur
- ✅ Halaman publik daftar berita
- ✅ Autentikasi Admin (login/logout)
- ✅ CRUD Berita lengkap (tambah, lihat, edit, hapus)
- ✅ Summernote rich text editor untuk konten berita
- ✅ Upload thumbnail & gambar ke Storage
- ✅ Auto-generate slug dari judul
- ✅ Status berita: published / draft
- ✅ Upload gambar inline di Summernote editor

---

## Setup & Instalasi

### 1. Install dependencies
```bash
composer install
```

### 2. Copy file environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi database di `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=news_web
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Jalankan migrasi dan seeder
```bash
php artisan migrate
php artisan db:seed
```

### 5. Buat storage link (untuk akses gambar)
```bash
php artisan storage:link
```

### 6. Jalankan server
```bash
php artisan serve
```

---

## Akses Aplikasi

| URL | Keterangan |
|-----|-----------|
| `http://localhost:8000/` | Halaman publik berita |
| `http://localhost:8000/admin/login` | Login admin |
| `http://localhost:8000/admin/news` | Manajemen berita (butuh login) |

### Kredensial Admin Default (dari seeder)
- **Email:** admin@newsweb.com
- **Password:** password

> Untuk membuat admin baru via tinker:
> ```bash
> php artisan tinker
> \App\Models\User::create(['name'=>'Admin Baru','email'=>'admin@example.com','password'=>bcrypt('rahasia123')]);
> ```

---

## Struktur File Penting

```
app/
├── Http/Controllers/
│   ├── Admin/
│   │   ├── AuthController.php      ← Login/Logout admin
│   │   └── NewsController.php      ← CRUD berita (index, create, store, edit, update, destroy, uploadImage)
│   └── NewsController.php          ← Halaman publik
├── Models/
│   ├── News.php
│   ├── Category.php
│   └── User.php

resources/views/
├── layouts/
│   └── admin.blade.php             ← Layout sidebar admin
├── admin/
│   ├── auth/
│   │   └── login.blade.php         ← Halaman login
│   └── news/
│       ├── index.blade.php         ← Daftar berita
│       ├── create.blade.php        ← Form tambah + Summernote
│       └── edit.blade.php          ← Form edit + Summernote
└── welcome.blade.php               ← Halaman publik

routes/
└── web.php                         ← Semua routing web

database/
├── migrations/
│   ├── 2024_01_01_000000_create_users_table.php
│   ├── 2024_01_01_000001_create_categories_table.php
│   ├── 2024_01_01_000002_create_news_table.php
│   └── 2024_01_01_000003_create_personal_access_tokens_table.php
└── seeders/
    └── DatabaseSeeder.php          ← Admin user + sample data
```

---

## Catatan Pengembangan

Proyek ini mengimplementasikan materi dari slide CRUD BERITA:
- Controller berita tanpa Resource (AdminNewsController manual)
- Halaman index, create, edit berita
- Summernote sebagai text editor dengan upload gambar
- Upload thumbnail ke `storage/app/public/thumbnails/`
- Gambar Summernote ke `storage/app/public/news-images/`
- Validasi input di setiap form
- Fitur tambahan: autentikasi admin, update & hapus berita
