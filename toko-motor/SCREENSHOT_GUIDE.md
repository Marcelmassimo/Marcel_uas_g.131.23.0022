# 📸 Panduan Upload Gambar ke GitHub

## Metode 1: Upload Folder Screenshots Langsung

### Langkah 1: Siapkan Gambar
1. Buat folder `screenshots` di root project
2. Simpan screenshot aplikasi Anda dengan nama yang deskriptif:
   - `homepage.png` - Tampilan halaman utama
   - `daftar-motor.png` - Halaman daftar motor
   - `detail-motor.png` - Halaman detail motor
   - `form-pemesanan.png` - Form pemesanan
   - `admin-dashboard.png` - Dashboard admin

### Langkah 2: Upload via Git
```bash
# Tambahkan folder screenshots
git add screenshots/

# Commit
git commit -m "Add application screenshots"

# Push ke GitHub
git push origin main
```

### Langkah 3: Gunakan di README.md
```markdown
## 📸 Screenshots

### Homepage
![Homepage](screenshots/homepage.png)

### Daftar Motor
![Daftar Motor](screenshots/daftar-motor.png)

### Detail Motor
![Detail Motor](screenshots/detail-motor.png)

### Form Pemesanan
![Form Pemesanan](screenshots/form-pemesanan.png)
```

---

## Metode 2: Upload via GitHub Web Interface

### Langkah 1: Buka Repository di GitHub
1. Buka repository Anda di browser
2. Klik tombol **"Add file"** > **"Upload files"**

### Langkah 2: Upload Gambar
1. Drag & drop gambar atau klik "choose your files"
2. Tunggu hingga upload selesai
3. Tulis commit message: "Add screenshots"
4. Klik **"Commit changes"**

### Langkah 3: Dapatkan URL Gambar
1. Klik pada gambar yang sudah di-upload
2. Klik tombol **"Download"** atau klik kanan > **"Copy image address"**
3. URL akan berbentuk:
   ```
   https://github.com/username/toko-motor/blob/main/screenshots/homepage.png?raw=true
   ```

---

## Metode 3: Menggunakan GitHub Issues (Recommended)

### Keuntungan:
- Tidak perlu commit gambar
- Hemat space repository
- URL stabil dan cepat

### Langkah-langkah:

1. **Buka tab Issues di repository**
   - Buka repository di GitHub
   - Klik tab **"Issues"**
   - Klik **"New issue"**

2. **Upload Gambar**
   - Beri judul: "Screenshots - Toko Motor"
   - Di kotak komentar, drag & drop gambar atau paste (Ctrl+V)
   - GitHub akan otomatis upload dan generate URL

3. **Copy URL**
   - Setelah upload, GitHub akan menampilkan markdown:
   ```markdown
   ![homepage](https://user-images.githubusercontent.com/12345678/123456789-abc123.png)
   ```
   - Copy URL tersebut

4. **Gunakan di README**
   - Edit README.md
   - Paste URL gambar
   - Commit dan push

5. **Close Issue** (opsional)
   - Setelah semua gambar sudah dicopy, Anda bisa close issue tersebut
   - Gambar tetap akan tersedia

---

## Metode 4: Menggunakan Imgur atau Image Hosting

### Langkah 1: Upload ke Imgur
1. Buka [Imgur.com](https://imgur.com)
2. Klik **"New post"**
3. Upload gambar Anda
4. Copy link gambar (pilih "Direct link")

### Langkah 2: Gunakan di README
```markdown
![Homepage](https://i.imgur.com/abc123.png)
```

---

## 🎨 Tips Screenshot yang Baik

### 1. Ukuran dan Resolusi
- Gunakan resolusi 1920x1080 atau 1366x768
- Compress gambar untuk mengurangi ukuran file
- Tools: TinyPNG, ImageOptim, Squoosh

### 2. Konten Screenshot
Tangkap screenshot dari:
- ✅ Homepage dengan hero section
- ✅ Halaman daftar motor (minimal 6 motor)
- ✅ Detail motor dengan spesifikasi lengkap
- ✅ Form pemesanan yang sudah terisi
- ✅ Halaman daftar pesanan
- ✅ Mobile responsive view

### 3. Tools Screenshot
- **Windows:** Win + Shift + S, Snipping Tool
- **Mac:** Cmd + Shift + 4
- **Linux:** Flameshot, Shutter
- **Browser:** Firefox Developer Tools (Responsive Mode)

### 4. Edit Screenshot (Opsional)
- Tambahkan border/shadow untuk estetika
- Blur informasi sensitif
- Tambahkan arrow/highlight untuk fitur penting
- Tools: Figma, Canva, Photopea

---

## 📝 Template README dengan Screenshots

```markdown
# 🏍️ Toko Motor Online

## 📸 Screenshots

<details>
<summary>Klik untuk lihat screenshots</summary>

### 🏠 Homepage
![Homepage](screenshots/homepage.png)
*Tampilan halaman utama dengan daftar motor terbaru*

### 📋 Daftar Motor
![Daftar Motor](screenshots/daftar-motor.png)
*Halaman katalog motor dengan fitur search dan filter*

### 🔍 Detail Motor
![Detail Motor](screenshots/detail-motor.png)
*Informasi lengkap spesifikasi motor*

### 🛒 Form Pemesanan
![Form Pemesanan](screenshots/form-pemesanan.png)
*Form pemesanan dengan validasi real-time*

### 📊 Daftar Pesanan
![Daftar Pesanan](screenshots/daftar-pesanan.png)
*Management pesanan dengan status tracking*

### 📱 Mobile Responsive
<p align="center">
  <img src="screenshots/mobile-1.png" width="200" />
  <img src="screenshots/mobile-2.png" width="200" />
  <img src="screenshots/mobile-3.png" width="200" />
</p>
*Tampilan responsive untuk mobile device*

</details>
```

---

## 🎬 Alternatif: GIF Animasi

Untuk demo yang lebih interaktif, gunakan GIF:

### Tools:
- **ScreenToGif** (Windows)
- **Kap** (Mac)
- **Peek** (Linux)
- **LICEcap** (Cross-platform)

### Ukuran File:
- Maksimal 10MB untuk GitHub
- Kurangi FPS dan durasi jika terlalu besar
- Compress dengan ezgif.com

### Contoh Penggunaan:
```markdown
## 🎬 Demo

![Demo](demo/toko-motor-demo.gif)
*Demo fitur lengkap aplikasi toko motor*
```

---

## ✅ Checklist Sebelum Push

- [ ] Gambar sudah di-compress
- [ ] Nama file deskriptif dan lowercase
- [ ] Ukuran total folder screenshots < 50MB
- [ ] README.md sudah update dengan link gambar
- [ ] Test link gambar di GitHub
- [ ] Hapus gambar duplikat atau tidak terpakai

---

## 🚀 Quick Start

```bash
# 1. Buat folder screenshots
mkdir screenshots

# 2. Pindahkan gambar ke folder
mv ~/Downloads/*.png screenshots/

# 3. Tambahkan ke git
git add screenshots/

# 4. Commit
git commit -m "Add application screenshots"

# 5. Push
git push origin main
```

---

## 📌 Catatan Penting

1. **Jangan upload gambar sensitif** (password, API key, data pribadi)
2. **Gunakan placeholder data** untuk screenshot
3. **Blur informasi pribadi** jika perlu
4. **Optimize ukuran file** sebelum upload
5. **Gunakan format PNG** untuk UI, JPG untuk foto produk

---

Selamat mencoba! 🎉
