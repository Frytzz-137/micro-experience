# ⚡ MicroXP — Platform Micro-Experience & Virtual Internship

Platform PHP Native (tanpa framework) untuk menghubungkan pencari kerja dengan perusahaan melalui proyek jangka pendek 1–4 minggu.

---

## 📁 Struktur Folder

```
micro-experience/
├── index.php                  ← Front Controller (entry point)
├── .htaccess                  ← URL Rewriting (Apache)
│
├── config/
│   ├── config.php             ← Konstanta aplikasi & path
│   └── database.php           ← Kredensial database (GANTI INI!)
│
├── core/
│   ├── App.php                ← Router / Dispatcher
│   ├── Controller.php         ← Base Controller
│   ├── Model.php              ← Base Model (prepared statements)
│   ├── Database.php           ← PDO Singleton
│   ├── Session.php            ← Session & CSRF manager
│   ├── Validator.php          ← Server-side validation
│   ├── Logger.php             ← File-based logging
│   └── helpers.php            ← Global helper functions
│
├── app/
│   ├── controllers/
│   │   ├── HomeController.php        ← Landing page
│   │   ├── AuthController.php        ← Login, Register, Logout
│   │   ├── ProjectController.php     ← Marketplace & CRUD proyek
│   │   ├── CompanyController.php     ← Dashboard perusahaan
│   │   ├── SeekerController.php      ← Dashboard pencari kerja
│   │   ├── RatingController.php      ← Sistem rating dua arah
│   │   └── PortfolioController.php   ← Portofolio publik
│   │
│   ├── models/
│   │   ├── User.php           ← Autentikasi & profil
│   │   ├── Project.php        ← CRUD proyek
│   │   ├── Application.php    ← Lamaran & pengerjaan
│   │   ├── Rating.php         ← Rating dua arah
│   │   └── Payment.php        ← Simulasi escrow
│   │
│   └── views/
│       ├── layouts/main.php           ← Layout utama (navbar+footer)
│       ├── landing/index.php          ← Landing page publik
│       ├── auth/{login,register}.php  ← Halaman autentikasi
│       ├── projects/{index,detail,form}.php  ← Marketplace
│       ├── dashboard/                 ← Dashboard per role
│       └── portfolio/view.php         ← Portofolio digital publik
│
├── public/
│   ├── assets/css/app.css     ← Stylesheet utama
│   ├── assets/js/app.js       ← JavaScript utama
│   └── uploads/               ← Upload file hasil kerja
│
├── database/
│   └── schema.sql             ← DDL + Seed data
│
└── logs/                      ← File log otomatis (auto-created)
```

---

## 🚀 Instalasi

### 1. Prasyarat
- PHP >= 8.0
- MySQL >= 5.7 / MariaDB >= 10.4
- Apache dengan `mod_rewrite` aktif

### 2. Setup Database
```sql
CREATE DATABASE microxp_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE microxp_db;
SOURCE database/schema.sql;
```

### 3. Konfigurasi
Edit `config/database.php`:
```php
return [
    'host'     => 'localhost',
    'dbname'   => 'microxp_db',
    'username' => 'root',
    'password' => 'your_password',
    // ...
];
```

Edit `config/config.php`:
```php
define('APP_URL', 'http://localhost/micro-experience'); // Sesuaikan URL
```

### 4. Pastikan Direktori `public/uploads/` Dapat Ditulis
```bash
chmod -R 755 public/uploads/
chmod -R 755 logs/
```

### 5. Enable mod_rewrite (Apache)
```bash
a2enmod rewrite
service apache2 restart
```

---

## 🔐 Akun Demo

| Role       | Email                  | Password   |
|------------|------------------------|------------|
| Company    | admin@company.com      | password   |
| Seeker     | seeker@example.com     | password   |

---

## 🗺️ Routing

Pattern URL: `/{controller}/{method}/{param}`

| URL                              | Controller → Method         | Akses     |
|----------------------------------|-----------------------------|-----------|
| `/`                              | HomeController::index       | Publik    |
| `/auth/login`                    | AuthController::login       | Guest     |
| `/auth/register`                 | AuthController::register    | Guest     |
| `/auth/logout`                   | AuthController::logout      | Auth      |
| `/project/index`                 | ProjectController::index    | Publik    |
| `/project/detail/{id}`           | ProjectController::detail   | Publik    |
| `/project/create`                | ProjectController::create   | Company   |
| `/project/apply/{id}`            | ProjectController::apply    | Seeker    |
| `/company/dashboard`             | CompanyController::dashboard| Company   |
| `/company/applicants/{projectId}`| CompanyController::applicants| Company  |
| `/company/accept/{appId}`        | CompanyController::accept   | Company   |
| `/seeker/dashboard`              | SeekerController::dashboard | Seeker    |
| `/seeker/work/{appId}`           | SeekerController::work      | Seeker    |
| `/seeker/submit/{appId}`         | SeekerController::submit    | Seeker    |
| `/rating/give`                   | RatingController::give      | Auth      |
| `/portfolio/view/{userId}`       | PortfolioController::view   | Publik    |

---

## 🔒 Keamanan

- **Prepared Statements** — semua query pakai PDO named placeholder
- **CSRF Token** — setiap form POST diproteksi token unik
- **Password Hashing** — bcrypt dengan cost 12
- **XSS Protection** — fungsi `h()` wajib di semua output view
- **SQL Injection** — parameter binding di `Model::prepare()`
- **Session Fixation** — regenerate session ID saat login
- **File Upload** — validasi tipe & ukuran, nama file di-generate ulang
- **Security Headers** — X-Frame-Options, X-Content-Type-Options, dll

---

## 🛠 Pengembangan Lanjutan

Fitur yang bisa ditambahkan:
1. **Notifikasi Real-time** — WebSocket atau polling
2. **Email Notifikasi** — PHPMailer untuk email konfirmasi
3. **Payment Gateway** — Integrasi Midtrans/Xendit
4. **AI Matching** — Algoritma rekomendasi proyek
5. **Sertifikat Digital** — Generate PDF dengan TCPDF
6. **Admin Panel** — Dashboard administrator

---

## 📋 Struktur Database (7 Tabel)

```
users ─┬─ seeker_profiles ─── portfolios ─── portfolio_items
       └─ company_profiles         │
                │                  ▼
           projects ──── applications ─┬─ work_submissions
                                       ├─ ratings
                                       └─ payments
```
