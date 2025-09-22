# 📚 Aplikasi Manajemen Buku

<p align="center">
  <img src="public/digital_book.ico" width="100" alt="Digital Book Logo">
</p>

<p align="center">
  <strong>Aplikasi CRUD sederhana untuk manajemen koleksi buku berbasis Laravel</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-red?style=flat-square&logo=laravel" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.x-blue?style=flat-square&logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/Bootstrap-5.3.0-purple?style=flat-square&logo=bootstrap" alt="Bootstrap">
  <img src="https://img.shields.io/badge/Status-Active-green?style=flat-square" alt="Status">
</p>

---

## 🎯 Tentang Aplikasi

Aplikasi Manajemen Buku adalah sistem CRUD (Create, Read, Update, Delete) yang dibangun menggunakan Laravel framework. Aplikasi ini memungkinkan pengguna untuk mengelola koleksi buku dengan antarmuka yang elegant dan user-friendly.

### ✨ Fitur Utama

- 📖 **CRUD Lengkap**: Tambah, lihat, edit, dan hapus buku
- 🔍 **Pencarian Canggih**: Cari berdasarkan judul, penulis, ISBN, atau tahun terbit
- 📊 **Dashboard Statistik**: Total buku, penulis unik, dan rentang tahun
- 🎨 **UI Modern**: Desain responsive dengan Bootstrap 5.3.0
- 🔧 **Tanpa Database**: Menggunakan hybrid storage (array + JSON)
- 📱 **Mobile Friendly**: Responsive design untuk semua device

### 🚀 Quick Start

```bash
# Clone & Setup
git clone <repository-url> && cd manajemen-buku
composer install && npm install
cp .env.example .env && php artisan key:generate

# Run Application
php artisan serve
# Akses: http://127.0.0.1:8000
```

### 🌟 Demo Live

> **Try it now!** Aplikasi sudah include 3 buku sample untuk testing:
> 1. **Laravel: Up & Running** - Matt Stauffer (2019)
> 2. **Clean Code** - Robert C. Martin (2008)  
> 3. **Design Patterns** - Gang of Four (1994)

---

## 📸 Tampilan Aplikasi

### 🏠 Dashboard / Beranda
Dashboard utama menampilkan statistik koleksi buku dan form pencarian yang powerful.

<!-- ![Dashboard](public/images/screenshots/dashboard.png) -->
```
📊 Statistik: Total Buku | Penulis Unik | Rentang Tahun
🔍 Search: Form pencarian dengan filter dan sorting
📚 Grid: Tampilan card buku yang elegant
```

### 📋 Daftar Buku
Tampilan grid card yang menampilkan semua buku dengan informasi lengkap.

<!-- ![Book List](public/images/screenshots/book-list.png) -->
```
📖 Card Layout: Judul, Penulis, ISBN, Tahun Terbit
⚡ Actions: View, Edit, Delete untuk setiap buku
📱 Responsive: Grid yang menyesuaikan ukuran layar
```

### ➕ Tambah Buku
Form untuk menambahkan buku baru dengan validasi lengkap.

<!-- ![Add Book](public/images/screenshots/add-book.png) -->
```
📝 Form Fields: Judul, Penulis, ISBN, Tahun, Deskripsi
✅ Validation: Real-time validation dengan error messages
🎨 UI: Floating labels dan modern styling
```

### ✏️ Edit Buku
Form untuk mengedit informasi buku yang sudah ada.

<!-- ![Edit Book](public/images/screenshots/edit-book.png) -->
```
📖 Pre-filled: Form sudah terisi dengan data existing
🔄 Update: Memperbarui data tanpa menambah entry baru
🧩 Breadcrumb: Navigasi yang jelas dari detail ke edit
```

### 👁️ Detail Buku
Halaman detail yang menampilkan informasi lengkap sebuah buku.

<!-- ![Book Detail](public/images/screenshots/book-detail.png) -->
```
📚 Complete Info: Semua informasi buku secara detail
🎯 Actions: Edit dan Delete dengan konfirmasi
🔙 Navigation: Breadcrumb dan tombol kembali
```

### 🔍 Hasil Pencarian
Tampilan hasil pencarian dengan highlight dan filter options.

<!-- ![Search Results](public/images/screenshots/search-results.png) -->
```
🎯 Filtered Results: Hasil pencarian yang relevan
🔄 Sort Options: Berbagai opsi pengurutan
🏷️ Active Filters: Indikator filter yang sedang aktif
```

---

## 🚀 Instalasi & Setup

### Prasyarat
- PHP 8.1 atau lebih tinggi
- Composer
- Node.js & npm (untuk asset compilation)

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd manajemen-buku
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Compile Assets**
   ```bash
   npm run build
   ```

5. **Jalankan Server**
   ```bash
   php artisan serve
   ```

6. **Akses Aplikasi**
   ```
   http://127.0.0.1:8000
   ```

---

## 📁 Struktur Project

```
manajemen-buku/
├── app/
│   ├── Http/Controllers/
│   │   └── BukuController.php      # Controller utama
│   └── Models/
│       └── Buku.php                # Model buku (hybrid storage)
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php       # Layout utama
│       └── buku/
│           ├── index.blade.php     # Dashboard & daftar buku
│           ├── create.blade.php    # Form tambah buku
│           ├── edit.blade.php      # Form edit buku
│           └── show.blade.php      # Detail buku
├── public/
│   ├── digital_book.ico            # Logo aplikasi
│   └── images/screenshots/         # Screenshot dokumentasi
├── storage/app/
│   └── buku.json                   # Penyimpanan data JSON
└── routes/
    └── web.php                     # Route definitions
```

---

## 🛠️ Teknologi yang Digunakan

### Backend
- **Laravel 11.x** - PHP Framework
- **Blade Templates** - Templating Engine
- **Hybrid Storage** - Array + JSON File Storage

### Frontend
- **Bootstrap 5.3.0** - CSS Framework
- **Bootstrap Icons** - Icon Library
- **Inter Font** - Modern Typography
- **Custom CSS** - Gradient & Modern Styling

### Tools & Libraries
- **Composer** - PHP Dependency Manager
- **Vite** - Asset Bundling
- **Artisan** - Laravel CLI

---

## 🎨 Fitur Design

### Modern UI Components
- ✅ **Floating Labels** - Form input yang modern
- ✅ **Gradient Backgrounds** - Visual yang menarik
- ✅ **Card Layouts** - Organisasi konten yang rapi
- ✅ **Responsive Grid** - Layout yang fleksibel
- ✅ **Breadcrumb Navigation** - Navigasi yang jelas

### Color Scheme
- **Primary**: Gradient blue-purple
- **Success**: Green tones
- **Warning**: Orange tones
- **Danger**: Red tones
- **Background**: Light gray dengan gradients

---

## 📊 Manajemen Data

### Data Storage
Aplikasi menggunakan sistem hybrid storage:

1. **Initial Data**: Array statis di model (3 buku awal)
2. **New Data**: Disimpan ke file JSON
3. **Updated Data**: Disimpan ke JSON dengan marker `is_updated`
4. **Deleted Data**: Ditandai dengan marker di JSON

### Data Structure
```json
{
  "id": 1,
  "judul": "Laravel: Up & Running",
  "penulis": "Matt Stauffer",
  "isbn": "978-1491936672",
  "tahun_terbit": 2019,
  "deskripsi": "A comprehensive guide...",
  "is_updated": true
}
```

---

## 🔍 Fitur Pencarian

### Search Options
- **All Fields**: Cari di semua field sekaligus
- **Judul**: Pencarian spesifik di judul buku
- **Penulis**: Pencarian spesifik di nama penulis
- **ISBN**: Pencarian spesifik di nomor ISBN
- **Tahun**: Pencarian spesifik di tahun terbit

### Sorting Options
- **ID**: Urutan berdasarkan ID (default)
- **Judul**: Urutan alfabetis judul
- **Penulis**: Urutan alfabetis penulis
- **Tahun**: Urutan kronologis tahun terbit

---

## 🧪 Testing

### Manual Testing Checklist
- [ ] Tambah buku baru
- [ ] Edit buku existing
- [ ] Hapus buku
- [ ] Pencarian dengan berbagai filter
- [ ] Sorting dengan berbagai opsi
- [ ] Validasi form input
- [ ] Responsivitas di mobile device

### Automated Testing
```bash
# Run PHPUnit tests (jika tersedia)
php artisan test

# Run feature tests
php artisan test --testsuite=Feature
```

---

## ❓ FAQ & Troubleshooting

### Q: Data buku hilang setelah restart server?
**A:** Data buku baru tersimpan di `storage/app/buku.json`. Pastikan file ini tidak terhapus dan memiliki permission yang benar.

### Q: Edit buku tidak berfungsi?
**A:** Pastikan:
1. File `storage/app/buku.json` dapat ditulis
2. Form menggunakan method `PUT` dengan `@method('PUT')`
3. CSRF token sudah benar

### Q: Bagaimana cara reset data ke awal?
**A:** Hapus atau kosongkan file `storage/app/buku.json`, maka aplikasi akan kembali ke 3 buku awal.

### Q: Aplikasi tidak bisa diakses?
**A:** Periksa:
1. Server Laravel berjalan: `php artisan serve`
2. Port 8000 tidak digunakan aplikasi lain
3. PHP requirements terpenuhi (PHP 8.1+)

### Q: Error 500 Internal Server Error?
**A:** Periksa log error di `storage/logs/laravel.log` untuk detail error.

---

## 🛠️ Development Guide

### Struktur Kode

#### Model Pattern
```php
// app/Models/Buku.php
- Hybrid storage (array + JSON)
- CRUD operations
- Data validation
- Search & filter methods
```

#### Controller Pattern
```php
// app/Http/Controllers/BukuController.php
- Resource controller
- Form validation
- Search handling
- Response formatting
```

#### View Pattern
```blade
// resources/views/buku/
- Blade templating
- Component reusability
- Responsive design
- Form validation display
```

### Adding New Features

1. **Tambah Field Buku**
   - Update model properties
   - Tambah field di form create/edit
   - Update validation rules

2. **Tambah Filter Baru**
   - Update controller search logic
   - Tambah option di dropdown filter
   - Test dengan berbagai input

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:

1. Fork repository ini
2. Buat branch feature (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 📝 Changelog

### Version 1.0.0 (Current)
- ✅ CRUD operations lengkap
- ✅ Search & filter functionality
- ✅ Modern responsive UI
- ✅ Dashboard dengan statistik
- ✅ Hybrid storage system
- ✅ Data validation
- ✅ Custom logo integration

---

## 📄 License

Aplikasi ini menggunakan **MIT License**. Lihat file `LICENSE` untuk detail lengkap.

---

## 👨‍💻 Developer

Dibuat dengan ❤️ oleh Banar Pambudi menggunakan Laravel Framework

**Contact:**
- 📧 Email: [banarpambudi094@gmail.com]
- 🌐 Website: [https://bnrpmbd.github.io/Portfolio-Website]
- 💼 LinkedIn: [https://linkedin.com/in/banarpambudi]

---

<p align="center">
  <strong>⭐ Jika aplikasi ini bermanfaat, jangan lupa beri star! ⭐</strong>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
