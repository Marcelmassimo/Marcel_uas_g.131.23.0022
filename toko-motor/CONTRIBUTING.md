# 🤝 Panduan Kontribusi

Terima kasih telah tertarik untuk berkontribusi pada project Toko Motor Online! Kami sangat menghargai setiap kontribusi yang masuk.

## 📋 Cara Berkontribusi

### 1. Fork Repository

Klik tombol **"Fork"** di pojok kanan atas halaman repository ini.

### 2. Clone Repository

```bash
git clone https://github.com/username/toko-motor.git
cd toko-motor
```

### 3. Buat Branch Baru

```bash
git checkout -b fitur-baru
```

Nama branch yang baik:
- `fitur-payment-gateway` - untuk fitur baru
- `fix-upload-gambar` - untuk bug fix
- `docs-readme-update` - untuk update dokumentasi

### 4. Lakukan Perubahan

- Tulis code yang clean dan readable
- Follow coding standards Laravel
- Tambahkan komentar jika perlu
- Update dokumentasi jika ada perubahan API

### 5. Test Perubahan

```bash
# Jalankan aplikasi
php artisan serve

# Test manual semua fitur yang terpengaruh
# Pastikan tidak ada error
```

### 6. Commit Perubahan

```bash
git add .
git commit -m "Menambahkan fitur payment gateway"
```

**Format Commit Message:**
- `feat: Menambahkan fitur X`
- `fix: Memperbaiki bug Y`
- `docs: Update dokumentasi Z`
- `style: Perbaikan formatting`
- `refactor: Refactoring code A`
- `test: Menambahkan test B`

### 7. Push ke GitHub

```bash
git push origin fitur-baru
```

### 8. Buat Pull Request

1. Buka repository Anda di GitHub
2. Klik **"Pull Request"** > **"New Pull Request"**
3. Pilih branch yang ingin di-merge
4. Isi deskripsi PR dengan detail:
   - Apa yang diubah
   - Kenapa perubahan ini diperlukan
   - Screenshot jika ada perubahan UI

## 📝 Coding Standards

### PHP/Laravel

```php
// ✅ Good
public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'harga' => 'required|numeric|min:0'
    ]);
    
    return Motor::create($validated);
}

// ❌ Bad
public function store($request){
    Motor::create($request->all());
}
```

### Blade Templates

```blade
{{-- ✅ Good --}}
@if($motors->isEmpty())
    <p>Tidak ada motor</p>
@else
    @foreach($motors as $motor)
        <div>{{ $motor->nama }}</div>
    @endforeach
@endif

{{-- ❌ Bad --}}
<?php if(count($motors) == 0){ ?>
    <p>Tidak ada motor</p>
<?php } ?>
```

## 🐛 Melaporkan Bug

Jika menemukan bug, silakan buat **Issue** baru dengan:

1. **Judul yang jelas:** "Bug: Upload gambar gagal"
2. **Deskripsi lengkap:**
   - Langkah-langkah untuk reproduce bug
   - Expected behavior
   - Actual behavior
   - Screenshot (jika perlu)
   - Environment (OS, PHP version, Laravel version)

## 💡 Mengusulkan Fitur

Untuk mengusulkan fitur baru:

1. Buat **Issue** dengan label `enhancement`
2. Jelaskan fitur yang diusulkan
3. Jelaskan use case dan manfaatnya
4. Jika ada mockup/wireframe, sertakan

## ✅ Checklist PR

Sebelum submit PR, pastikan:

- [ ] Code sudah ditest manual
- [ ] Tidak ada error atau warning
- [ ] Code mengikuti coding standards
- [ ] Dokumentasi sudah diupdate (jika perlu)
- [ ] Commit message jelas dan deskriptif
- [ ] PR description lengkap dan jelas

## 🎯 Area Kontribusi

Kami sangat terbuka untuk kontribusi di area:

- **Backend:** Fitur baru, API, database optimization
- **Frontend:** UI/UX improvement, responsive design
- **Dokumentasi:** README, tutorial, komentar code
- **Testing:** Unit test, integration test
- **Bug Fix:** Perbaikan bug yang ada
- **Security:** Improvement keamanan aplikasi

## 📞 Kontak

Jika ada pertanyaan, bisa hubungi:
- **Email:** email@example.com
- **GitHub Issues:** [Link Issues](https://github.com/username/toko-motor/issues)

Terima kasih atas kontribusi Anda! 🙏
