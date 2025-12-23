# ❓ FAQ (Frequently Asked Questions)

Kumpulan pertanyaan yang sering ditanyakan beserta jawabannya.

---

## 📦 Instalasi & Setup

### Q: Bagaimana cara menginstall aplikasi ini?
**A:** Ikuti langkah-langkah di [QUICKSTART.md](QUICKSTART.md):
1. Clone repository
2. Install dependencies dengan `composer install`
3. Setup database
4. Jalankan migration
5. Jalankan server dengan `php artisan serve`

### Q: Error "composer: command not found", bagaimana solusinya?
**A:** Install Composer terlebih dahulu:
- **Windows:** Download dari https://getcomposer.org/download/
- **Mac:** `brew install composer`
- **Linux:** 
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### Q: Error "SQLSTATE[HY000] [1049] Unknown database", apa maksudnya?
**A:** Database belum dibuat. Buat database dengan:
```bash
mysql -u root -p
CREATE DATABASE toko_motor;
EXIT;
```

### Q: Bagaimana cara generate APP_KEY?
**A:** Jalankan command:
```bash
php artisan key:generate
```

---

## 🔧 Development

### Q: Bagaimana cara menambahkan fitur baru?
**A:** 
1. Buat branch baru: `git checkout -b fitur-baru`
2. Develop fitur Anda
3. Test dengan baik
4. Commit dan push
5. Buat Pull Request

### Q: Dimana saya bisa upload gambar motor?
**A:** Gambar akan otomatis tersimpan di `storage/app/public/motors/` setelah Anda menjalankan `php artisan storage:link`

### Q: Bagaimana cara mengubah tema warna?
**A:** Edit file `resources/views/layouts/app.blade.php` pada bagian CSS variables:
```css
:root {
    --primary-color: #e74c3c;    /* Ubah ini */
    --secondary-color: #2c3e50;   /* Ubah ini */
}
```

### Q: Bagaimana cara menambah field baru di tabel motors?
**A:** 
1. Buat migration baru:
```bash
php artisan make:migration add_field_to_motors_table
```
2. Edit file migration, tambahkan field
3. Jalankan: `php artisan migrate`
4. Update Model, Controller, dan View

---

## 🚀 Deployment

### Q: Apakah aplikasi ini bisa di-deploy ke shared hosting?
**A:** Ya, bisa. Ikuti panduan di [DEPLOYMENT.md](DEPLOYMENT.md) bagian Shared Hosting.

### Q: Platform hosting apa yang direkomendasikan?
**A:** 
- **Shared Hosting:** Niagahoster, Hostinger, DomaiNesia
- **VPS:** DigitalOcean, Vultr, Linode
- **Cloud:** AWS, Google Cloud, Azure
- **Easy Deploy:** Heroku, Railway

### Q: Apakah perlu SSL certificate?
**A:** Sangat direkomendasikan untuk production. Gunakan Let's Encrypt (gratis).

### Q: Bagaimana cara setup cron job untuk scheduler?
**A:** Tambahkan di crontab:
```bash
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🐛 Troubleshooting

### Q: Error 500 Internal Server Error, apa penyebabnya?
**A:** Kemungkinan penyebab:
1. Permission error - jalankan: `chmod -R 775 storage bootstrap/cache`
2. .env tidak terkonfigurasi dengan benar
3. APP_KEY belum di-generate
4. Check error di `storage/logs/laravel.log`

### Q: Upload gambar tidak berfungsi, bagaimana solusinya?
**A:** 
1. Pastikan storage link sudah dibuat: `php artisan storage:link`
2. Cek permission: `chmod -R 775 storage/app/public`
3. Pastikan form memiliki `enctype="multipart/form-data"`
4. Cek size limit di php.ini: `upload_max_filesize` dan `post_max_size`

### Q: CSS/JS tidak load setelah deploy, kenapa?
**A:** 
1. Pastikan APP_URL di .env benar
2. Run `php artisan config:clear`
3. Pastikan symbolic link sudah dibuat
4. Check file permissions

### Q: Session logout sendiri, bagaimana mengatasinya?
**A:** 
1. Set SESSION_DRIVER di .env ke `file` atau `database`
2. Jika menggunakan database: `php artisan session:table` lalu `php artisan migrate`
3. Set SESSION_LIFETIME lebih lama (dalam menit)

---

## 💾 Database

### Q: Bagaimana cara backup database?
**A:** 
```bash
# Via command line
mysqldump -u root -p toko_motor > backup.sql

# Via phpMyAdmin
Export > SQL > Go
```

### Q: Bagaimana cara restore database?
**A:** 
```bash
# Via command line
mysql -u root -p toko_motor < backup.sql

# Via phpMyAdmin
Import > Choose File > Go
```

### Q: Bagaimana cara reset database ke awal?
**A:** 
```bash
php artisan migrate:fresh
php artisan db:seed
```
**Warning:** Ini akan menghapus semua data!

### Q: Bagaimana cara menambah data dummy?
**A:** Jalankan seeder:
```bash
php artisan db:seed --class=MotorSeeder
```

---

## 🔐 Security

### Q: Bagaimana cara mengamankan aplikasi?
**A:** 
1. Jangan commit file .env
2. Gunakan HTTPS di production
3. Set APP_DEBUG=false di production
4. Update dependencies secara berkala
5. Implement rate limiting
6. Validasi semua input user
7. Gunakan prepared statements (sudah otomatis di Laravel)

### Q: Bagaimana cara menambahkan autentikasi?
**A:** 
```bash
composer require laravel/ui
php artisan ui bootstrap --auth
npm install && npm run build
php artisan migrate
```

### Q: Apakah aplikasi ini aman dari SQL Injection?
**A:** Ya, Laravel Eloquent ORM sudah menggunakan prepared statements secara otomatis.

---

## 📱 Features

### Q: Apakah bisa menambahkan payment gateway?
**A:** Ya, bisa integrate dengan:
- Midtrans
- Xendit
- Doku
- PayPal
- Stripe

### Q: Apakah bisa menambahkan email notification?
**A:** Ya, configure MAIL di .env dan gunakan Laravel Mail:
```php
Mail::to($order->email)->send(new OrderConfirmation($order));
```

### Q: Bagaimana cara membuat API untuk mobile app?
**A:** Lihat panduan di [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

### Q: Apakah responsive untuk mobile?
**A:** Ya, aplikasi menggunakan Bootstrap 5 yang sudah responsive.

---

## 🎨 Customization

### Q: Bagaimana cara mengubah logo?
**A:** 
1. Simpan logo di `public/images/logo.png`
2. Edit `resources/views/layouts/app.blade.php`
3. Ganti text logo dengan:
```html
<img src="{{ asset('images/logo.png') }}" alt="Logo">
```

### Q: Bagaimana cara menambahkan footer social media?
**A:** Edit file `resources/views/layouts/app.blade.php` di bagian footer, tambahkan:
```html
<a href="https://facebook.com"><i class="fab fa-facebook"></i></a>
<a href="https://instagram.com"><i class="fab fa-instagram"></i></a>
```

### Q: Bagaimana cara mengubah format currency?
**A:** Edit Model Motor/Order, ubah method `getFormattedHargaAttribute()`:
```php
return 'USD ' . number_format($this->harga, 2, '.', ',');
```

---

## 📊 Performance

### Q: Aplikasi lambat, bagaimana optimasinya?
**A:** 
1. Enable cache:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
2. Optimize autoloader: `composer install --optimize-autoloader --no-dev`
3. Gunakan Redis/Memcached untuk cache dan session
4. Enable lazy loading untuk images
5. Minimize database queries (use eager loading)

### Q: Bagaimana cara enable query caching?
**A:** Install Redis dan set di .env:
```env
CACHE_DRIVER=redis
SESSION_DRIVER=redis
```

---

## 🤝 Contribution

### Q: Bagaimana cara berkontribusi?
**A:** 
1. Fork repository
2. Buat branch baru
3. Develop dan test
4. Submit Pull Request
Lihat detail di [CONTRIBUTING.md](CONTRIBUTING.md)

### Q: Saya menemukan bug, kemana melapornya?
**A:** Buat Issue di GitHub dengan template bug report yang ada di [TESTING.md](TESTING.md)

### Q: Bolehkah saya menggunakan code ini untuk project komersial?
**A:** Ya, project ini menggunakan MIT License yang membolehkan penggunaan komersial.

---

## 📚 Learning Resources

### Q: Dimana saya bisa belajar Laravel lebih lanjut?
**A:** 
- Official Documentation: https://laravel.com/docs
- Laracasts: https://laracasts.com
- Laravel News: https://laravel-news.com
- YouTube: Traversy Media, The Net Ninja

### Q: Apa yang harus dipelajari sebelum menggunakan Laravel?
**A:** 
- PHP dasar
- OOP PHP
- Database (MySQL)
- HTML/CSS
- JavaScript (basic)
- Composer
- MVC Pattern

---

## 🔄 Updates

### Q: Bagaimana cara update Laravel ke versi terbaru?
**A:** 
1. Backup database dan files
2. Update composer.json
3. Run `composer update`
4. Test aplikasi
5. Deploy

### Q: Apakah ada rencana fitur baru?
**A:** Lihat roadmap di [README.md](README.md) bagian "Todo / Fitur Mendatang"

---

## 📞 Support

### Q: Dimana saya bisa mendapat bantuan?
**A:** 
- GitHub Issues: [Create Issue](https://github.com/username/toko-motor/issues)
- Email: email@example.com
- Documentation: Baca semua file .md di repository

### Q: Apakah ada komunitas Laravel Indonesia?
**A:** Ya:
- Facebook: Laravel Indonesia
- Telegram: @laravelindonesia
- Discord: Laravel Indonesia

---

## 💡 Tips & Tricks

### Q: Apa saja best practices untuk Laravel development?
**A:** 
1. Ikuti PSR standards
2. Gunakan Eloquent daripada raw queries
3. Implement repository pattern untuk project besar
4. Pisahkan business logic dari controller (use Service classes)
5. Write tests
6. Keep controllers thin
7. Use form requests untuk validation

### Q: Tools apa yang direkomendasikan untuk development?
**A:** 
- IDE: PhpStorm, VS Code
- Database: phpMyAdmin, TablePlus, MySQL Workbench
- API Testing: Postman, Insomnia
- Version Control: Git, GitHub Desktop
- Terminal: iTerm2 (Mac), Windows Terminal (Windows)

---

Tidak menemukan jawaban? Buat Issue di GitHub! 🚀
