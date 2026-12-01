<div align="center">

# 📦 Sistem Inventaris

### Modern Inventory Management System

*Solusi lengkap untuk mengelola stok barang dengan efisien dan terstruktur*

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue.svg)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange.svg)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

[Demo](#-demo) • [Fitur](#-fitur-utama) • [Instalasi](#-instalasi) • [Dokumentasi](#-dokumentasi)

</div>

---

## 🌟 Tentang Sistem

**Sistem Inventaris** adalah aplikasi berbasis web yang dirancang untuk memudahkan pengelolaan stok barang secara real-time. Dikembangkan dengan teknologi modern dan antarmuka yang intuitif, sistem ini cocok untuk bisnis kecil hingga menengah yang membutuhkan solusi manajemen inventaris yang handal.

### ✨ Mengapa Memilih Sistem Ini?

- 🚀 **Multi-Item Transaction** - Input multiple barang dalam satu transaksi
- 📊 **Dashboard** - Ringkasan stok dan transaksi
- 📄 **Auto-Generate Reports** - Export ke Excel & PDF dengan satu klik
- 🔐 **Role-Based Access** - Keamanan dengan sistem role Admin & CS
- 📱 **Responsive Design** - Tampilan optimal di semua perangkat
- 🎯 **User-Friendly** - Interface yang mudah dipahami dan digunakan

---

## 🎯 Fitur Utama

### 📋 Manajemen Master Data
- **Kategori Barang** - Kelola kategori dengan mudah
- **Data Barang** - CRUD lengkap dengan auto-generate kode barang
- **Status Stok** - Indikator visual (Aman, Menipis, Habis)
- **Pencarian & Filter** - Temukan data dengan cepat

### 🔄 Transaksi Multi-Item
- **Stok Masuk** - Input multiple barang dengan supplier tracking
- **Stok Keluar** - Validasi stok real-time & auto-generate surat pengeluaran
- **Batch Processing** - Grouping transaksi dengan batch ID
- **Transaction Integrity** - Database transaction untuk data consistency

### 📊 Pelaporan Komprehensif
- **Laporan Stok** - Filter berdasarkan kategori
- **Laporan Transaksi** - Filter range tanggal
- **Export Excel** - Format professional dengan merged cells
- **Print PDF** - Direct download dengan html2pdf.js

### 👥 User Management
- **Role-Based Access Control** - Administrator and CS can manage inventory; Owner has read-only access with report exports
- **Activity Logging** - Track semua aktivitas user
- **Password Security** - Migrasikan hashing password legacy sebelum aplikasi dibuka ke publik
- **Session Management** - Auto-timeout untuk keamanan

---

## 🛠️ Teknologi

<div align="center">

| Backend | Frontend | Database | Web Server |
|---------|----------|----------|-------------|
| PHP 8.2+ | Bootstrap 5, JavaScript | MySQL 5.7+ / MariaDB | Apache / Nginx |

</div>

### 📚 Libraries & Dependencies
- **html2pdf.js** - Client-side PDF generation
- **Font Awesome** - Icon library
- **DataTables** - Interactive data tables

---

## 📦 Instalasi

### Prerequisites
- PHP 8.2 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache Web Server

### Quick Start

```bash
# 1. Clone repository
git clone https://github.com/Vlod-Coding/skirpsi-BSI.git
cd skirpsi-BSI

# 2. Salin template konfigurasi
cp .env.example .env

# 3. Edit .env dan isi koneksi database
# 4. Siapkan database dari backup/skema yang sudah diverifikasi
# 5. Tinjau migrasi yang diperlukan sebelum menjalankannya

# 6. Akses aplikasi
http://localhost/inventaris
```

> Repository ini tidak menyertakan dump skema database. Jangan commit file `.env` atau kredensial database.

### Initial Access

Tidak ada akun default yang disertakan. Gunakan akun pada database yang sudah disiapkan.

---

## 📖 Dokumentasi

### Struktur Direktori

```
skirpsi-BSI/
├── assets/              # CSS, JavaScript, images, dan fonts
├── auth/                # Login dan logout
├── barang/              # Manajemen data barang
├── config/              # Konfigurasi dan helper
├── includes/            # Komponen layout
├── laporan/             # Laporan dan ekspor
├── logs/                # Halaman log aktivitas
├── migrations/          # Migrasi database
├── profile/             # Pengaturan profil
├── transaksi/           # Transaksi stok masuk dan keluar
├── users/               # Manajemen pengguna
└── index.php            # Dashboard
```

### Database Schema

Repository ini tidak menyertakan dump skema database. Aplikasi menggunakan tabel:

- `users` - Data pengguna dan role
- `barang` - Master data barang; kategori disimpan pada kolom `kategori`
- `stok_masuk` - Transaksi stok masuk
- `stok_keluar` - Transaksi stok keluar
- `activity_logs` - Log aktivitas user

Siapkan database dari dump yang sudah diverifikasi dan uji proses pemulihannya sebelum deployment.

---

## 🚀 Fitur Unggulan

### 1. Multi-Item Transaction
Input multiple barang dalam satu transaksi dengan validasi real-time:
- ✅ Dynamic add/remove item rows
- ✅ Duplicate item detection
- ✅ Stock availability check
- ✅ Batch ID grouping

### 2. Auto-Generate Documents
Sistem otomatis generate dokumen profesional:
- 📄 Surat Pengeluaran Barang (auto-print)
- 📊 Laporan Excel dengan format header
- 🖨️ PDF download langsung tanpa dialog

### 3. Real-Time Validation
Validasi instant untuk mencegah error:
- ⚠️ Warning jika stok tidak cukup
- 🚫 Block submit jika ada error
- ✓ Visual feedback untuk setiap aksi

---

## 🔐 Keamanan

Sistem dilengkapi dengan multiple security layers:

- 🔒 **Password Hashing** - Bcrypt algorithm
- 🛡️ **SQL Injection Prevention** - Prepared statements & escaping
- 🔑 **Session Security** - Auto-timeout & validation
- 👮 **Role-Based Access Control** - Granular permissions
- 📝 **Activity Logging** - Complete audit trail

---

## 📊 Use Cases

### Cocok untuk:
- 🏪 Toko retail
- 🏭 Gudang penyimpanan
- 🏢 Kantor dengan inventory
- 🏥 Klinik/Apotek (non-medical)
- 🎓 Laboratorium sekolah/kampus

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Berikut cara berkontribusi:

1. Fork repository ini
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

### Development Guidelines
- Follow PSR-12 coding standards
- Write clear commit messages
- Add comments untuk code yang kompleks
- Test sebelum submit PR

---

## 📝 Changelog

### Version 2.0.0 (2025-01-01)
- ✨ **NEW**: Multi-item transaction untuk stok masuk & keluar
- ✨ **NEW**: Batch ID untuk grouping transaksi
- ✨ **NEW**: Direct PDF download dengan html2pdf.js
- 🐛 **FIX**: Excel export button functionality
- 🐛 **FIX**: Print color untuk badges
- 🎨 **IMPROVE**: Responsive design untuk mobile
- 🎨 **IMPROVE**: Activity logging system

### Version 1.0.0 (2024-12-01)
- 🎉 Initial release
- ✅ Basic CRUD operations
- ✅ Single-item transactions
- ✅ Reports & exports

---

## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.

---

## 👨‍💻 Author

**[Your Name]**

- GitHub: [Vlod-Coding](https://github.com/Vlod-Coding)

---

## 🙏 Acknowledgments

- [Bootstrap](https://getbootstrap.com/) - Frontend framework
- [SweetAlert2](https://sweetalert2.github.io/) - Beautiful alerts
- [Font Awesome](https://fontawesome.com/) - Icon library

---

## 📞 Support

Jika Anda menemukan bug atau memiliki pertanyaan:

- 🐛 [Report Bug](https://github.com/Vlod-Coding/skirpsi-BSI/issues)
- 💡 [Request Feature](https://github.com/Vlod-Coding/skirpsi-BSI/issues)

---

<div align="center">

### ⭐ Jika project ini membantu, berikan star!

**Made with ❤️ by [Your Name]**

[⬆ Back to Top](#-sistem-inventaris)

</div>