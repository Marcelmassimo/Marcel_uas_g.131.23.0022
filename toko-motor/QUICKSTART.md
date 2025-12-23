# ⚡ Quick Start Guide

Panduan cepat untuk menjalankan aplikasi Toko Motor Online di komputer lokal.

## 🎯 Prasyarat

Pastikan terinstall:
- ✅ PHP 8.1 atau lebih tinggi
- ✅ Composer
- ✅ MySQL/MariaDB
- ✅ Git

### Cek Versi

```bash
php -v
composer --version
mysql --version
git --version
```

---

## 🚀 Langkah Instalasi (5 Menit)

### 1️⃣ Clone Repository

```bash
git clone https://github.com/username/toko-motor.git
cd toko-motor
```

### 2️⃣ Install Dependencies

```bash
composer install
```

### 3️⃣ Setup Environment

```bash
# Copy .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4️⃣ Konfigurasi Database

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_motor
DB_USERNAME=root
DB_PASSWORD=
```

### 5️⃣ Buat Database

**Cara 1: Via MySQL Command Line**
```bash
mysql -u root -p
CREATE DATABASE toko_motor;
EXIT;
```

**Cara 2: Via phpMyAdmin**
1. Buka http://localhost/phpmyadmin
2. Klik "New" (Database baru)
3. Nama database: `toko_motor`
4. Klik "Create"

### 6️⃣ Jalankan Migration & Seeder

```bash
# Buat tabel
php artisan migrate

# Isi data contoh (opsional)
php artisan db:seed --class=MotorSeeder
```

### 7️⃣ Buat Storage Link

```bash
php artisan storage:link
```

### 8️⃣ Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser: **http://localhost:8000** 🎉

---

## 📱 Fitur yang Tersedia

### 1. Halaman Utama
- Daftar motor terbaru
- Search & filter motor
- Hero section menarik

### 2. Detail Motor
- Spesifikasi lengkap
- Harga dan stok
- Tombol pesan

### 3. Form Pemesanan
- Input data pembeli
- Kalkulasi otomatis
- Validasi form

### 4. Manajemen Motor
- Tambah motor baru
- Edit data motor
- Hapus motor
- Upload gambar

### 5. Daftar Pesanan
- Lihat semua pesanan
- Status tracking
- Detail pesanan

---

## 🔧 Perintah Berguna

### Development

```bash
# Jalankan server
php artisan serve

# Jalankan di port berbeda
php artisan serve --port=8080

# Jalankan di network
php artisan serve --host=0.0.0.0

# Clear cache
php artisan cache:clear

# Clear config
php artisan config:clear

# View routes
php artisan route:list
```

### Database

```bash
# Jalankan migration
php artisan migrate

# Rollback migration
php artisan migrate:rollback

# Fresh migration (hapus semua data)
php artisan migrate:fresh

# Jalankan seeder
php artisan db:seed

# Fresh + seed
php artisan migrate:fresh --seed
```

### Generate

```bash
# Generate controller
php artisan make:controller NamaController

# Generate model
php artisan make:model NamaModel

# Generate migration
php artisan make:migration create_nama_table
```

---

## 🐛 Troubleshooting

### Error: "Please provide a valid cache path"

```bash
mkdir -p storage/framework/{sessions,views,cache}
chmod -R 775 storage
```

### Error: "Access denied for user"

Pastikan kredensial database di `.env` benar:
```env
DB_USERNAME=root
DB_PASSWORD=your_password  # Kosongkan jika tidak ada password
```

### Error: "No application encryption key"

```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000] [1049] Unknown database"

Buat database terlebih dahulu:
```bash
mysql -u root -p
CREATE DATABASE toko_motor;
```

### Error: Upload gambar tidak berfungsi

```bash
php artisan storage:link
chmod -R 775 storage/app/public
```

### Error: "Class 'xxx' not found"

```bash
composer dump-autoload
```

---

## 📊 Struktur Project

```
toko-motor/
├── app/
│   ├── Http/Controllers/
│   │   ├── MotorController.php
│   │   └── OrderController.php
│   └── Models/
│       ├── Motor.php
│       └── Order.php
├── database/
│   ├── migrations/
│   │   ├── xxxx_create_motors_table.php
│   │   └── xxxx_create_orders_table.php
│   └── seeders/
│       └── MotorSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── motors/
│       │   ├── index.blade.php
│       │   ├── show.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       └── orders/
│           ├── index.blade.php
│           ├── create.blade.php
│           └── success.blade.php
├── routes/
│   └── web.php
├── .env
├── composer.json
└── README.md
```

---

## 🎓 Tutorial Penggunaan

### Menambah Motor Baru

1. Klik menu "Tambah Motor"
2. Isi semua field:
   - **Nama**: Honda Vario 160
   - **Merk**: Honda
   - **Tipe**: Matic
   - **Tahun**: 2024
   - **Harga**: 28500000
   - **Stok**: 10
   - **Warna**: Hitam
   - **CC**: 160
   - **Transmisi**: Matic
   - **Deskripsi**: Motor matic terbaru...
3. Upload gambar (opsional)
4. Klik "Simpan"

### Memesan Motor

1. Browse motor di homepage
2. Klik "Lihat Detail"
3. Klik "Pesan Sekarang"
4. Isi form:
   - Jumlah unit
   - Nama lengkap
   - Email
   - Telepon
   - Alamat
5. Klik "Kirim Pesanan"

### Mengelola Pesanan

1. Klik menu "Pesanan"
2. Lihat daftar pesanan
3. Klik "Detail" untuk info lengkap
4. Update status sesuai kebutuhan

---

## 💡 Tips

1. **Gunakan data dummy** untuk testing
2. **Backup database** secara berkala
3. **Test di berbagai browser** (Chrome, Firefox, Safari)
4. **Test responsive** di mobile
5. **Monitor error logs** di `storage/logs/laravel.log`

---

## 📞 Bantuan

Jika mengalami masalah:

1. **Check error logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Clear semua cache:**
   ```bash
   php artisan optimize:clear
   ```

3. **Reinstall dependencies:**
   ```bash
   rm -rf vendor composer.lock
   composer install
   ```

4. **Buat issue di GitHub:**
   [Create Issue](https://github.com/username/toko-motor/issues)

---

## ✅ Next Steps

Setelah aplikasi berjalan:

- [ ] Tambahkan data motor lebih banyak
- [ ] Test semua fitur
- [ ] Customize tampilan sesuai kebutuhan
- [ ] Setup autentikasi user
- [ ] Implementasi payment gateway
- [ ] Deploy ke production

---

Selamat coding! 💻 🚀
