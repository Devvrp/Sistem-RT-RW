# Sistem Layanan RT - PHP OOP MVC

Sistem informasi layanan RT berbasis web dengan fitur lengkap untuk manajemen warga, pengumuman, dan pelayanan surat menyurat.

## 🚀 Fitur Utama

### ✅ Sistem Autentikasi & Otorisasi
- Login dengan 3 role berbeda: **Admin RT**, **Sekretaris**, dan **Warga**
- Pemisahan hak akses berdasarkan role
- CSRF Protection pada setiap form
- Session management yang aman

### 👥 Manajemen Data Warga
- CRUD (Create, Read, Update, Delete) data warga
- Pencarian data warga berdasarkan nama, NIK, alamat
- Soft Delete dengan Recycle Bin
- Bulk Restore untuk pemulihan massal
- Validasi NIK 16 digit

### 📢 Manajemen Pengumuman
- Tambah, edit, hapus pengumuman
- Kategori pengumuman
- Pengumuman dengan periode aktif
- Tampil di dashboard semua role

### 📝 Layanan Pembuatan Surat
- **Warga**: Ajukan permohonan surat (Domisili, Pengantar Nikah, Keterangan Usaha, dll)
- **Sekretaris/Admin**: Proses dan cetak surat
- Tracking status surat (Pending, Proses, Selesai, Ditolak)
- History permohonan surat

### 🛠️ Fitur Teknis
- **OOP PHP** dengan Design Pattern MVC
- **Builder Pattern** untuk Query Builder
- **Validator Class** dengan berbagai validasi
- **Helper Classes** (Auth, CSRF, Flash, Validation)
- **Soft Delete** dengan Recycle Bin
- **Bulk Operations** (Bulk Restore)
- **CSRF Protection** di semua form
- **PDO** untuk koneksi database yang aman
- **Base Model** dengan inheritance

## 📁 Struktur Folder

```
sistem_layanan_rt/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── WargaController.php
│   │   ├── PengumumanController.php
│   │   └── SuratController.php
│   ├── Core/
│   │   ├── App.php (Router & Front Controller)
│   │   ├── Controller.php (Base Controller)
│   │   └── Builder.php (Query Builder)
│   ├── Models/
│   │   ├── Database.php (PDO Connection & Base Model)
│   │   ├── UserModel.php
│   │   ├── WargaModel.php
│   │   ├── PengumumanModel.php
│   │   └── SuratModel.php
│   └── Helpers/
│       ├── AuthHelper.php (Authentication & Authorization)
│       ├── CSRFHelper.php (CSRF Token Management)
│       ├── Validation.php (Form Validation)
│       └── FlashHelper.php (Flash Messages)
├── public/
│   ├── index.php (Entry Point)
│   ├── .htaccess (URL Rewrite)
│   ├── css/
│   └── js/
├── views/
│   ├── auth/
│   │   └── login.php
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   ├── dashboard/
│   │   └── index.php
│   ├── warga/
│   │   ├── index.php
│   │   ├── create.php
│   │   ├── edit.php
│   │   └── recycle.php
│   ├── pengumuman/
│   └── surat/
├── logs/
├── .env.example
├── database.sql
└── README.md
```

## ⚙️ Instalasi

### 1. Requirements
- PHP >= 7.4
- MySQL >= 5.7
- Apache with mod_rewrite enabled
- Composer (optional)

### 2. Clone & Setup

```bash
# Clone repository
git clone https://github.com/your-repo/sistem-layanan-rt.git
cd sistem-layanan-rt

# Copy environment file
cp .env.example .env

# Edit database configuration
nano .env
```

### 3. Database Setup

```bash
# Create database
mysql -u root -p

# Import schema
mysql -u root -p sistem_rt < database.sql
```

### 4. Configure .env

```env
DB_HOST=localhost
DB_NAME=sistem_rt
DB_USER=root
DB_PASS=your_password
```

### 5. Set Permissions

```bash
chmod -R 755 logs/
chmod 644 .env
```

### 6. Apache Configuration

Pastikan `mod_rewrite` aktif:
```bash
sudo a2enmod rewrite
sudo service apache2 restart
```

## 👤 Default Accounts

| Role | Username | Password |
|------|----------|----------|
| Admin RT | admin | password |
| Sekretaris | sekretaris | password |
| Warga | warga | password |

**⚠️ PENTING: Ganti password default setelah instalasi!**

## 🔐 Keamanan

### Fitur Keamanan yang Diimplementasikan:
1. **CSRF Protection** - Setiap form dilindungi CSRF token
2. **Password Hashing** - Menggunakan bcrypt
3. **SQL Injection Prevention** - Prepared statements PDO
4. **XSS Protection** - htmlspecialchars() pada output
5. **Session Security** - Session regeneration setelah login
6. **Role-based Access Control** - Middleware untuk setiap role
7. **Input Validation** - Validator class dengan berbagai rule
8. **Secure Headers** - X-Frame-Options, X-XSS-Protection, dll

## 📖 Penggunaan

### Role: Admin RT
- Full access ke semua fitur
- Manajemen data warga (CRUD + Soft Delete)
- Kelola pengumuman
- Proses permohonan surat
- Akses Recycle Bin
- Bulk restore data

### Role: Sekretaris
- Manajemen data warga
- Kelola pengumuman
- Proses permohonan surat
- Cetak surat yang disetujui

### Role: Warga
- Lihat pengumuman
- Ajukan permohonan surat
- Tracking status surat
- Lihat history permohonan

## 🔧 Development

### Query Builder Example
```php
$users = (new QueryBuilder('users'))
    ->select(['id', 'nama', 'email'])
    ->where('role', '=', 'warga')
    ->whereNull('deleted_at')
    ->orderBy('nama', 'ASC')
    ->limit(10)
    ->get();
```

### Validation Example
```php
$validator = new Validation($_POST);
$validator->required('nama')
          ->email('email')
          ->min('password', 8)
          ->unique('username', 'users');

if ($validator->fails()) {
    $errors = $validator->errors();
}
```

### CSRF Protection
```php
// Dalam form
<?= CSRFHelper::field() ?>

// Verifikasi di controller
CSRFHelper::verify();
```

## 📝 License

MIT License - Free to use and modify

## 👨‍💻 Developer

Developed with ❤️ for RT Management System