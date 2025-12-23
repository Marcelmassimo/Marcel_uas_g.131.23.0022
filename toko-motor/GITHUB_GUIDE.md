# 📸 Panduan Lengkap Upload ke GitHub dengan Gambar

Panduan step-by-step untuk upload project Toko Motor ke GitHub dan menambahkan screenshot.

---

## 📋 Daftar Isi

1. [Persiapan Awal](#persiapan-awal)
2. [Upload Project ke GitHub](#upload-project-ke-github)
3. [Menambahkan Screenshot](#menambahkan-screenshot)
4. [Update README dengan Screenshot](#update-readme-dengan-screenshot)
5. [Tips & Tricks](#tips--tricks)

---

## 🎯 Persiapan Awal

### 1. Install Git

**Windows:**
- Download dari: https://git-scm.com/download/win
- Install dengan default settings
- Verify: buka CMD, ketik `git --version`

**Mac:**
```bash
brew install git
```

**Linux:**
```bash
sudo apt-get install git
```

### 2. Setup Git Config

```bash
git config --global user.name "Nama Anda"
git config --global user.email "email@example.com"
```

### 3. Buat Akun GitHub

- Kunjungi: https://github.com
- Klik "Sign Up"
- Isi form registrasi
- Verify email

---

## 🚀 Upload Project ke GitHub

### Step 1: Buat Repository Baru di GitHub

```
┌─────────────────────────────────────────┐
│  GitHub.com                             │
├─────────────────────────────────────────┤
│  [+] New Repository                     │
│                                          │
│  Repository name: toko-motor            │
│  Description: Toko Motor Online Laravel │
│  [x] Public  [ ] Private                │
│  [ ] Add README                          │
│  [ ] Add .gitignore                      │
│  [ ] Choose license                      │
│                                          │
│  [Create Repository]                    │
└─────────────────────────────────────────┘
```

**Langkah Detail:**
1. Login ke GitHub
2. Klik tombol **"+"** di pojok kanan atas
3. Pilih **"New repository"**
4. Isi:
   - Repository name: `toko-motor`
   - Description: `Aplikasi toko online jual motor dengan Laravel`
   - Visibility: **Public** (atau Private jika ingin private)
   - **JANGAN** centang "Add a README file"
5. Klik **"Create repository"**

### Step 2: Initialize Git di Project

Buka terminal/CMD di folder project:

```bash
cd /path/to/toko-motor

# Initialize git
git init

# Add all files
git add .

# Commit pertama
git commit -m "Initial commit: Toko Motor Laravel Application"
```

### Step 3: Connect ke GitHub

Setelah create repository, GitHub akan menampilkan commands. Copy dan jalankan:

```bash
# Add remote
git remote add origin https://github.com/username/toko-motor.git

# Push ke GitHub
git branch -M main
git push -u origin main
```

**Jika diminta login:**
- Username: username GitHub Anda
- Password: Gunakan **Personal Access Token**, bukan password biasa

**Cara buat Personal Access Token:**
1. GitHub > Settings
2. Developer settings > Personal access tokens > Tokens (classic)
3. Generate new token
4. Beri nama, pilih scope: `repo`
5. Copy token (simpan, tidak akan muncul lagi!)

### Step 4: Verify Upload

```
┌─────────────────────────────────────────┐
│  https://github.com/username/toko-motor │
├─────────────────────────────────────────┤
│  📁 app/                                 │
│  📁 database/                            │
│  📁 resources/                           │
│  📁 routes/                              │
│  📄 .env.example                         │
│  📄 .gitignore                           │
│  📄 composer.json                        │
│  📄 README.md                            │
│  📄 QUICKSTART.md                        │
│  📄 ... dan file lainnya                │
└─────────────────────────────────────────┘
```

Buka browser, kunjungi repository Anda untuk verify semua file terupload.

---

## 📸 Menambahkan Screenshot

### Metode 1: Upload via GitHub Web (RECOMMENDED)

#### Step 1: Buat Issue untuk Upload Gambar

```
Repository > Issues > New Issue

Title: Screenshots untuk README
Komentar: (Kosongkan dulu)
```

#### Step 2: Drag & Drop Screenshot

```
┌─────────────────────────────────────────┐
│  Write                           Preview │
├─────────────────────────────────────────┤
│  │                                       │
│  │  [Drag gambar kesini atau Ctrl+V]   │
│  │                                       │
│  ▼                                       │
│  Uploading: homepage.png...             │
│  ![homepage](https://user-images...)    │
│                                          │
└─────────────────────────────────────────┘
```

**Langkah:**
1. Ambil screenshot aplikasi Anda
2. Drag screenshot ke kotak komentar
3. Tunggu upload selesai
4. GitHub akan generate URL markdown
5. Copy URL tersebut
6. Ulangi untuk screenshot lainnya

**Screenshot yang Perlu:**
- `homepage.png` - Halaman utama
- `daftar-motor.png` - List motor
- `detail-motor.png` - Detail motor
- `form-pemesanan.png` - Form order
- `daftar-pesanan.png` - List pesanan

#### Step 3: Tutup Issue (Opsional)

Setelah semua URL dicopy, Anda bisa close issue tersebut. Gambar tetap tersedia.

### Metode 2: Upload Folder Screenshots

#### Step 1: Buat Folder Screenshots Lokal

```bash
cd toko-motor
mkdir screenshots
```

#### Step 2: Simpan Screenshot

Simpan semua screenshot ke folder `screenshots/`:
```
screenshots/
├── homepage.png
├── daftar-motor.png
├── detail-motor.png
├── form-pemesanan.png
└── daftar-pesanan.png
```

#### Step 3: Push ke GitHub

```bash
git add screenshots/
git commit -m "Add application screenshots"
git push origin main
```

#### Step 4: Verify

```
Repository > screenshots/
├── homepage.png
├── daftar-motor.png
└── ...
```

---

## 📝 Update README dengan Screenshot

### Edit README.md

Buka file README.md, tambahkan section screenshots:

```markdown
## 📸 Screenshots

### Homepage
![Homepage](screenshots/homepage.png)
*Tampilan halaman utama dengan hero section dan daftar motor*

### Daftar Motor
![Daftar Motor](screenshots/daftar-motor.png)
*Katalog motor dengan fitur search dan pagination*

### Detail Motor
![Detail Motor](screenshots/detail-motor.png)
*Informasi lengkap spesifikasi dan harga motor*

### Form Pemesanan
![Form Pemesanan](screenshots/form-pemesanan.png)
*Form pemesanan dengan validasi real-time*

### Daftar Pesanan
![Daftar Pesanan](screenshots/daftar-pesanan.png)
*Management pesanan dengan status tracking*
```

**Jika menggunakan GitHub Issues (Metode 1):**
```markdown
### Homepage
![Homepage](https://user-images.githubusercontent.com/12345/abc123.png)
```

### Push Update

```bash
git add README.md
git commit -m "Add screenshots to README"
git push origin main
```

---

## 🎨 Tips Screenshot yang Bagus

### 1. Ukuran dan Kualitas

```
✅ DO:
- Resolusi: 1920x1080 atau 1366x768
- Format: PNG (untuk UI)
- Compress: Gunakan TinyPNG.com
- Ukuran: < 1MB per gambar

❌ DON'T:
- Screenshot blur
- Ukuran terlalu besar (> 5MB)
- Format GIF untuk static image
```

### 2. Konten Screenshot

**Yang Perlu Ditangkap:**
- ✅ Homepage dengan minimal 6 motor
- ✅ Form yang sudah terisi (gunakan data dummy)
- ✅ UI yang clean tanpa console error
- ✅ Responsive view untuk mobile

**Yang Harus Dihindari:**
- ❌ Data pribadi (email real, nomor telepon)
- ❌ Screenshot dengan error
- ❌ Browser dengan banyak tab personal

### 3. Tools Screenshot

**Windows:**
```
Win + Shift + S  → Screenshot area
Win + PrtScn     → Full screen
```

**Mac:**
```
Cmd + Shift + 4  → Screenshot area
Cmd + Shift + 3  → Full screen
```

**Browser DevTools:**
```
F12 > Toggle Device Toolbar > Screenshot
```

**Tools External:**
- Lightshot
- ShareX
- Snagit
- Awesome Screenshot (Chrome Extension)

---

## 📊 Struktur README yang Ideal

```markdown
# 🏍️ Toko Motor Online

[Badges: Laravel, PHP, License]

## 📋 Deskripsi
Brief description...

## ✨ Fitur Utama
- Feature 1
- Feature 2

## 📸 Screenshots
[Screenshots dengan caption]

## 🛠️ Teknologi
- Laravel
- Bootstrap
- MySQL

## 📦 Instalasi
Step by step...

## 🚀 Penggunaan
How to use...

## 🤝 Kontribusi
How to contribute...

## 📄 Lisensi
MIT License

## 👨‍💻 Author
Your info...
```

---

## 🔄 Update Project di GitHub

### Setiap Kali Ada Perubahan:

```bash
# Check status
git status

# Add changes
git add .

# Commit
git commit -m "Deskripsi perubahan"

# Push
git push origin main
```

### Commit Message yang Baik:

```
✅ Good:
- feat: Tambah fitur payment gateway
- fix: Perbaiki bug upload gambar
- docs: Update README
- style: Perbaiki formatting code

❌ Bad:
- update
- fix bug
- asdkljasd
- test
```

---

## 🎯 Checklist Akhir

### Before Push:
- [ ] Hapus file `.env` (sudah di .gitignore)
- [ ] Hapus folder `vendor/` dan `node_modules/`
- [ ] Update README.md dengan info lengkap
- [ ] Tambahkan LICENSE file
- [ ] Test semua link di README

### After Push:
- [ ] Verify semua file terupload
- [ ] Test clone repository baru
- [ ] Check screenshots tampil di README
- [ ] Buat release/tag (opsional)

---

## 🌟 Contoh Repository yang Bagus

Lihat contoh repository Laravel yang bagus:

1. **Laravel Breeze**
   - https://github.com/laravel/breeze
   - Clean README, good documentation

2. **Laravel Nova**
   - https://github.com/laravel/nova-issues
   - Good issue management

3. **Voyager**
   - https://github.com/the-control-group/voyager
   - Great screenshots and demos

---

## 💡 Tips Tambahan

### 1. Membuat GIF Demo

```bash
# Windows: ScreenToGif
# Mac: Kap
# Linux: Peek

# Atau online: ezgif.com
```

### 2. Badges untuk README

Tambahkan badges dari shields.io:

```markdown
![Laravel](https://img.shields.io/badge/Laravel-10.x-red)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue)
![License](https://img.shields.io/badge/License-MIT-green)
```

### 3. GitHub Pages untuk Demo

Aktifkan GitHub Pages untuk deploy demo static:
```
Settings > Pages > Source: main branch
```

### 4. Add Topics

```
Repository > About > Add topics
Topics: laravel, php, motorcycle, e-commerce, bootstrap
```

---

## 🆘 Troubleshooting

### Problem: "Permission denied (publickey)"

**Solution:**
```bash
# Generate SSH key
ssh-keygen -t ed25519 -C "your_email@example.com"

# Add to SSH agent
eval "$(ssh-agent -s)"
ssh-add ~/.ssh/id_ed25519

# Copy public key
cat ~/.ssh/id_ed25519.pub

# Add to GitHub: Settings > SSH Keys > New SSH Key
```

### Problem: "! [rejected] main -> main (fetch first)"

**Solution:**
```bash
git pull origin main --rebase
git push origin main
```

### Problem: File terlalu besar

**Solution:**
```bash
# Gunakan Git LFS untuk file besar
git lfs install
git lfs track "*.psd"
git lfs track "*.mp4"
```

---

## ✅ Summary

1. **Buat repository** di GitHub
2. **Initialize git** di project lokal
3. **Push code** ke GitHub
4. **Ambil screenshot** aplikasi
5. **Upload screenshot** via GitHub Issues atau folder
6. **Update README** dengan link screenshot
7. **Push update** ke GitHub
8. **Verify** tampilan di browser

---

Selamat! Project Anda sekarang sudah di GitHub dengan screenshot yang menarik! 🎉

**Next Steps:**
- Share repository ke portfolio
- Add ke LinkedIn/CV
- Invite collaborators
- Create releases
- Setup CI/CD (GitHub Actions)

---

**Butuh bantuan?** Create issue di repository atau hubungi via email!
