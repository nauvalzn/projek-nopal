# Projek Nopal - Sistem Manajemen Aset

## 📋 Deskripsi Proyek

Projek Nopal adalah aplikasi web berbasis Laravel untuk mengelola aset organisasi/perusahaan. Sistem ini memungkinkan pengguna untuk mencatat dan memantau:
- **Tanah** - Data kepemilikan tanah
- **Bangunan** - Informasi bangunan dan struktur
- **Ruangan** - Data ruang di dalam bangunan
- **Barang** - Inventaris barang/aset
- **Kategori** - Kategori untuk pengklasifikasian barang

## 🚀 Fitur Utama

✅ Sistem autentikasi login dan register  
✅ Dashboard untuk melihat ringkasan aset  
✅ CRUD (Create, Read, Update, Delete) untuk setiap aset  
✅ Manajemen kategori dan klasifikasi barang  
✅ Sistem role-based access control  
✅ Logout dan session management  

## 📦 Teknologi yang Digunakan

- **Framework**: Laravel 12.0
- **Database**: MySQL/SQLite
- **PHP**: ^8.2
- **Frontend**: Blade Template
- **Package Manager**: Composer

## 💻 Cara Install

### 1. Clone Repository
```bash
git clone <repository-url>
cd projek-nopal
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projek_nopal
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi Database
```bash
php artisan migrate
```

### 6. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 🔐 Default Login

Buat user terlebih dahulu melalui register, atau gunakan seeder:
```bash
php artisan db:seed
```

## 📁 Struktur Folder

```
projek-nopal/
├── app/
│   ├── Controllers/        # Controller untuk setiap resource
│   ├── Models/            # Model database
│   └── Helpers/           # Helper functions
├── database/
│   ├── migrations/        # File migrasi database
│   └── seeders/          # Database seeders
├── resources/
│   └── views/            # Blade templates
│       ├── layouts/      # Layout utama
│       ├── auth/         # Auth pages
│       └── ...
├── routes/
│   └── web.php           # Routing web
└── ...
```

## 🛠️ Routes

| Method | Route | Deskripsi |
|--------|-------|-----------|
| GET | `/` | Redirect ke login |
| GET | `/login` | Halaman login |
| POST | `/login` | Proses login |
| POST | `/register` | Proses register |
| GET | `/dashboard` | Dashboard (protected) |
| CRUD | `/tanah` | Manajemen tanah |
| CRUD | `/bangunan` | Manajemen bangunan |
| CRUD | `/ruangan` | Manajemen ruangan |
| CRUD | `/kategori` | Manajemen kategori |
| CRUD | `/barang` | Manajemen barang |
| POST | `/logout` | Logout |

## 📸 Screenshot/Demo

<img width="1920" height="1080" alt="Screenshot (258)" src="https://github.com/user-attachments/assets/037f8e7d-2fdd-4233-877d-9c55724793f5" />
<img width="1920" height="1080" alt="Screenshot (259)" src="https://github.com/user-attachments/assets/ad9262d5-fbbe-46ef-ab8f-a1d8e2a42cf4" />
<img width="1920" height="1080" alt="Screenshot (263)" src="https://github.com/user-attachments/assets/1bff5a68-80ad-4d68-a1d6-2fe7173b973a" />
<img width="1920" height="1080" alt="Screenshot (262)" src="https://github.com/user-attachments/assets/401753cc-6c6c-4ccb-8f7d-f59f083169d2" />
<img width="1920" height="1080" alt="Screenshot (261)" src="https://github.com/user-attachments/assets/66db3a61-2397-43c1-8a34-82a19dc67171" />
<img width="1920" height="1080" alt="Screenshot (260)" src="https://github.com/user-attachments/assets/338ed20a-b7fd-4f56-9a66-d58eda0453a3" />
<img width="1920" height="1080" alt="Screenshot (265)" src="https://github.com/user-attachments/assets/2c3c4fc3-a55b-43b6-8546-bfc0529d78d0" />
<img width="1920" height="1080" alt="Screenshot (264)" src="https://github.com/user-attachments/assets/1cea6fc1-faff-4047-8979-3bc8df0d54f3" />


## 👤 Author

Dibuat oleh: [Naufal Zidan Hanifan]

## 📝 Lisensi

MIT License - Bebas digunakan

## ❓ Support

Jika ada pertanyaan atau masalah, silakan buat issue atau hubungi developer.
