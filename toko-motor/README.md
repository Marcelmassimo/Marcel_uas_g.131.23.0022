# 🏍️ Toko Motor Online - Laravel

Aplikasi web toko online untuk jual beli motor menggunakan Laravel. Sistem ini dilengkapi dengan fitur manajemen produk motor, pemesanan, dan tracking status pesanan.

![Laravel](https://img.shields.io/badge/Laravel-10.x-red)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue)
![License](https://img.shields.io/badge/License-MIT-green)

## 📋 Fitur Utama

- ✅ **Manajemen Motor**
  - Tambah, edit, dan hapus data motor
  - Upload gambar motor
  - Filter dan pencarian motor
  
- ✅ **Sistem Pemesanan**
  - Form pemesanan dengan validasi
  - Kalkulasi otomatis total harga
  - Manajemen stok otomatis
  
- ✅ **Tracking Pesanan**
  - Status pesanan (Pending, Dikonfirmasi, Diproses, Selesai, Dibatalkan)
  - Detail pesanan lengkap
  - Riwayat pesanan

- ✅ **UI/UX Modern**
  - Responsive design dengan Bootstrap 5
  - Icon menggunakan Font Awesome
  - Tampilan menarik dan user-friendly

## 🛠️ Teknologi yang Digunakan

- **Backend:** Laravel 10.x
- **Frontend:** Bootstrap 5, Font Awesome
- **Database:** MySQL
- **Server:** PHP 8.1+

## 📦 Instalasi

### Prasyarat

Pastikan sistem Anda sudah terinstall:
- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Node.js & NPM (opsional)

### Langkah Instalasi

1. **Clone repository ini**
```bash
git clone https://github.com/username/toko-motor.git
cd toko-motor
```

2. **Install dependencies**
```bash
composer install
```

3. **Copy file .env**
```bash
cp .env.example .env
```

4. **Generate application key**
```bash
php artisan key:generate
```

5. **Konfigurasi database**

Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_motor
DB_USERNAME=root
DB_PASSWORD=
```

6. **Buat database**
```bash
mysql -u root -p
CREATE DATABASE toko_motor;
exit;
```

7. **Jalankan migrasi**
```bash
php artisan migrate
```

8. **Buat symbolic link untuk storage**
```bash
php artisan storage:link
```

9. **Jalankan aplikasi**
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 📁 Struktur Database

### Tabel `motors`
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary Key |
| nama | varchar(255) | Nama motor |
| merk | varchar(100) | Merk motor |
| tipe | varchar(100) | Tipe motor |
| tahun | int | Tahun produksi |
| harga | decimal(15,2) | Harga motor |
| stok | int | Jumlah stok |
| deskripsi | text | Deskripsi detail |
| warna | varchar(50) | Warna motor |
| cc | int | Kapasitas mesin |
| transmisi | enum | Manual/Matic |
| gambar | varchar(255) | Path gambar |

### Tabel `orders`
| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary Key |
| user_id | bigint | Foreign Key ke users |
| motor_id | bigint | Foreign Key ke motors |
| jumlah | int | Jumlah unit |
| total_harga | decimal(15,2) | Total harga |
| nama_pembeli | varchar(255) | Nama pembeli |
| email | varchar(255) | Email pembeli |
| telepon | varchar(20) | No. telepon |
| alamat | text | Alamat lengkap |
| status | enum | Status pesanan |

## 🚀 Upload ke GitHub

### 1. Buat Repository di GitHub

1. Login ke [GitHub](https://github.com)
2. Klik tombol **"New"** atau **"+"** di pojok kanan atas
3. Pilih **"New repository"**
4. Isi detail repository:
   - **Repository name:** toko-motor
   - **Description:** Aplikasi toko online jual motor dengan Laravel
   - **Visibility:** Public atau Private
   - ✅ Centang "Add a README file" (opsional)
5. Klik **"Create repository"**

### 2. Push Code ke GitHub

```bash
# Inisialisasi Git (jika belum)
git init

# Tambahkan remote repository
git remote add origin https://github.com/username/toko-motor.git

# Tambahkan semua file
git add .

# Commit pertama
git commit -m "Initial commit: Toko Motor Laravel Application"

# Push ke GitHub
git push -u origin main
```

### 3. File .gitignore

Pastikan file `.gitignore` sudah mencakup:
```gitignore
/node_modules
/public/hot
/public/storage
/storage/*.key
/vendor
.env
.env.backup
.phpunit.result.cache
Homestead.json
Homestead.yaml
npm-debug.log
yarn-error.log
```

## 📸 Menambahkan Screenshot/Gambar

### Cara 1: Upload Langsung di GitHub

1. Buat folder `screenshots` di repository
2. Upload gambar melalui GitHub web interface
3. Gunakan di README:
```markdown
![Homepage](screenshots/homepage.png)
![Detail Motor](screenshots/detail.png)
```

### Cara 2: Menggunakan Issues

1. Buat issue baru di repository
2. Drag & drop gambar ke kotak komentar
3. Copy URL gambar yang dihasilkan
4. Gunakan di README:
```markdown
![Homepage](https://user-images.githubusercontent.com/xxx/xxx.png)
```

## 🎯 Panduan Penggunaan

### Menambah Motor Baru

1. Klik menu **"Tambah Motor"**
2. Isi form dengan data motor:
   - Nama, Merk, Tipe
   - Tahun, Harga, Stok
   - Warna, CC, Transmisi
   - Deskripsi
   - Upload gambar (opsional)
3. Klik **"Simpan Motor"**

### Memesan Motor

1. Browse motor di halaman **"Daftar Motor"**
2. Klik **"Lihat Detail"** pada motor yang diinginkan
3. Klik **"Pesan Sekarang"**
4. Isi form pemesanan:
   - Jumlah unit
   - Data pembeli (nama, email, telepon, alamat)
5. Klik **"Kirim Pesanan"**

### Mengelola Pesanan

1. Akses menu **"Pesanan"**
2. Lihat daftar semua pesanan
3. Klik **"Detail"** untuk melihat informasi lengkap
4. Update status pesanan sesuai kebutuhan

## 🔧 Kustomisasi

### Mengubah Warna Tema

Edit file `resources/views/layouts/app.blade.php`:
```css
:root {
    --primary-color: #e74c3c;    /* Ubah warna primer */
    --secondary-color: #2c3e50;  /* Ubah warna sekunder */
    --accent-color: #3498db;     /* Ubah warna aksen */
}
```

### Menambah Fitur Autentikasi

```bash
composer require laravel/ui
php artisan ui bootstrap --auth
npm install && npm run build
php artisan migrate
```

## 🐛 Troubleshooting

### Error: "Class 'PDO' not found"
```bash
# Install PHP MySQL extension
sudo apt-get install php8.1-mysql
sudo systemctl restart apache2
```

### Error: Storage link tidak bekerja
```bash
php artisan storage:link
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Error: Upload gambar gagal
```bash
# Periksa permission folder storage
chmod -R 775 storage/app/public
```

## 📝 Todo / Fitur Mendatang

- [ ] Sistem autentikasi user
- [ ] Role & permission (Admin, Customer)
- [ ] Payment gateway integration
- [ ] Rating & review produk
- [ ] Wishlist/favorite
- [ ] Export data ke Excel/PDF
- [ ] Email notification
- [ ] Dashboard analytics

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan:

1. Fork repository ini
2. Buat branch fitur (`git checkout -b fitur-baru`)
3. Commit perubahan (`git commit -m 'Menambah fitur baru'`)
4. Push ke branch (`git push origin fitur-baru`)
5. Buat Pull Request

## 📄 Lisensi

Project ini menggunakan [MIT License](LICENSE)

## 👨‍💻 Author

**Nama Anda**
- GitHub: [@username](https://github.com/username)
- Email: email@example.com

## 🙏 Acknowledgments

- Laravel Framework
- Bootstrap 5
- Font Awesome
- Komunitas Laravel Indonesia

---

⭐ Jika project ini membantu, jangan lupa beri **star** di GitHub!
