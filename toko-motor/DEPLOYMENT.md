# 🚀 Panduan Deployment

Panduan lengkap untuk deploy aplikasi Toko Motor Online ke berbagai platform.

## 📦 Persiapan Sebelum Deploy

### 1. Optimize Aplikasi

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize untuk production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. Update .env untuk Production

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tokomotor.com

# Gunakan database production
DB_CONNECTION=mysql
DB_HOST=your-production-host
DB_PORT=3306
DB_DATABASE=production_db
DB_USERNAME=production_user
DB_PASSWORD=strong-password

# Set session dan cache driver yang sesuai
SESSION_DRIVER=database
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
```

### 3. Buat Storage Link

```bash
php artisan storage:link
```

---

## 🌐 Deploy ke Shared Hosting (cPanel)

### Langkah 1: Persiapan File

1. **Compress project:**
```bash
zip -r toko-motor.zip . -x "node_modules/*" "vendor/*" ".git/*"
```

2. **Upload ke hosting:**
   - Login ke cPanel
   - Buka File Manager
   - Upload `toko-motor.zip` ke folder `public_html`

### Langkah 2: Extract dan Setup

1. **Extract file:**
   - Klik kanan > Extract
   - Pindahkan isi folder `toko-motor` ke `public_html`

2. **Setup .htaccess:**
   
   Buat file `.htaccess` di `public_html`:
   ```apache
   <IfModule mod_rewrite.c>
       RewriteEngine On
       RewriteRule ^(.*)$ public/$1 [L]
   </IfModule>
   ```

3. **Install dependencies:**
   - Akses terminal SSH (jika tersedia)
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

### Langkah 3: Setup Database

1. **Buat database di cPanel:**
   - MySQL Databases > Create New Database
   - Buat user dan assign ke database

2. **Import database:**
   - phpMyAdmin > Import
   - Atau jalankan migration via SSH:
   ```bash
   php artisan migrate --force
   php artisan db:seed
   ```

### Langkah 4: Set Permissions

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

---

## ☁️ Deploy ke VPS (Ubuntu/Debian)

### Prerequisites

```bash
sudo apt update
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-mbstring php8.1-xml php8.1-zip nginx mysql-server composer git
```

### Langkah 1: Clone Repository

```bash
cd /var/www
sudo git clone https://github.com/username/toko-motor.git
cd toko-motor
```

### Langkah 2: Setup Aplikasi

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Copy .env
cp .env.example .env

# Generate key
php artisan key:generate

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Create storage link
php artisan storage:link
```

### Langkah 3: Setup Database

```bash
# Masuk ke MySQL
sudo mysql

# Buat database
CREATE DATABASE toko_motor;
CREATE USER 'toko_user'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON toko_motor.* TO 'toko_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Jalankan migration
php artisan migrate --force
php artisan db:seed
```

### Langkah 4: Konfigurasi Nginx

Buat file `/etc/nginx/sites-available/toko-motor`:

```nginx
server {
    listen 80;
    server_name tokomotor.com www.tokomotor.com;
    root /var/www/toko-motor/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan site:

```bash
sudo ln -s /etc/nginx/sites-available/toko-motor /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Langkah 5: Setup SSL (Let's Encrypt)

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d tokomotor.com -d www.tokomotor.com
```

---

## 🐳 Deploy dengan Docker

### Dockerfile

```dockerfile
FROM php:8.1-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy application
COPY . .

# Install dependencies
RUN composer install --optimize-autoloader --no-dev

# Set permissions
RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
```

### docker-compose.yml

```yaml
version: '3.8'

services:
  app:
    build: .
    container_name: toko-motor
    restart: unless-stopped
    working_dir: /var/www
    volumes:
      - ./:/var/www
    networks:
      - toko-network

  nginx:
    image: nginx:alpine
    container_name: toko-nginx
    restart: unless-stopped
    ports:
      - "80:80"
    volumes:
      - ./:/var/www
      - ./docker/nginx:/etc/nginx/conf.d
    networks:
      - toko-network

  db:
    image: mysql:8.0
    container_name: toko-db
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: toko_motor
      MYSQL_ROOT_PASSWORD: root_password
      MYSQL_USER: toko_user
      MYSQL_PASSWORD: password
    volumes:
      - dbdata:/var/lib/mysql
    networks:
      - toko-network

networks:
  toko-network:
    driver: bridge

volumes:
  dbdata:
    driver: local
```

### Jalankan:

```bash
docker-compose up -d
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan db:seed
```

---

## 🎯 Deploy ke Heroku

### Langkah 1: Setup Heroku

```bash
# Install Heroku CLI
curl https://cli-assets.heroku.com/install.sh | sh

# Login
heroku login

# Buat aplikasi
heroku create toko-motor
```

### Langkah 2: Setup Procfile

Buat file `Procfile`:

```
web: vendor/bin/heroku-php-apache2 public/
```

### Langkah 3: Deploy

```bash
# Tambahkan MySQL addon
heroku addons:create jawsdb:kitefin

# Set environment
heroku config:set APP_KEY=$(php artisan --no-ansi key:generate --show)
heroku config:set APP_ENV=production
heroku config:set APP_DEBUG=false

# Deploy
git push heroku main

# Jalankan migration
heroku run php artisan migrate --force
heroku run php artisan db:seed
```

---

## ✅ Post-Deployment Checklist

- [ ] Aplikasi bisa diakses via browser
- [ ] Database connection berhasil
- [ ] Upload gambar berfungsi
- [ ] SSL certificate aktif (https)
- [ ] Error logs termonitor
- [ ] Backup database terjadwal
- [ ] Performance optimal (cache aktif)
- [ ] Security headers terpasang

---

## 🔧 Troubleshooting

### Error: 500 Internal Server Error

```bash
# Check logs
tail -f storage/logs/laravel.log

# Check permissions
sudo chmod -R 775 storage bootstrap/cache
```

### Error: Storage link tidak berfungsi

```bash
# Hapus link lama
rm public/storage

# Buat ulang
php artisan storage:link
```

### Error: CSS/JS tidak load

```bash
# Compile assets
npm install
npm run build

# Atau pastikan APP_URL di .env benar
```

---

## 📊 Monitoring

### Setup Cron untuk Queue & Scheduler

```bash
# Buka crontab
crontab -e

# Tambahkan:
* * * * * cd /var/www/toko-motor && php artisan schedule:run >> /dev/null 2>&1
```

### Setup Log Monitoring

- Gunakan tools seperti Papertrail, Loggly
- Atau setup local dengan ELK stack

---

## 🔒 Security Best Practices

1. **Jangan commit .env ke git**
2. **Gunakan strong password untuk database**
3. **Enable firewall (UFW)**
4. **Update dependencies secara berkala**
5. **Setup rate limiting untuk API**
6. **Gunakan HTTPS**
7. **Disable directory listing**

---

Semoga berhasil! 🚀
