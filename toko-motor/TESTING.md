# 🧪 Testing Guide

Panduan lengkap untuk melakukan testing pada aplikasi Toko Motor Online.

## 📋 Jenis Testing

### 1. Manual Testing
### 2. Unit Testing (PHPUnit)
### 3. Browser Testing (Laravel Dusk)
### 4. API Testing (Postman)

---

## 🎯 Manual Testing Checklist

### ✅ Feature: Browse Motors

**Test Case 1: View Motor List**
- [ ] Buka homepage `/`
- [ ] Pastikan semua motor ditampilkan
- [ ] Verifikasi gambar, nama, harga muncul
- [ ] Cek pagination berfungsi
- [ ] Test dengan data kosong

**Test Case 2: Search Motor**
- [ ] Input keyword "Honda" di search box
- [ ] Klik tombol Cari
- [ ] Verifikasi hasil sesuai keyword
- [ ] Test dengan keyword yang tidak ada
- [ ] Test dengan keyword kosong

**Test Case 3: View Motor Detail**
- [ ] Klik "Lihat Detail" pada motor
- [ ] Verifikasi semua informasi lengkap
- [ ] Cek gambar tampil dengan benar
- [ ] Test tombol "Pesan Sekarang"
- [ ] Test tombol "Kembali"

---

### ✅ Feature: Order Motor

**Test Case 4: Create Order - Success**
- [ ] Pilih motor dengan stok tersedia
- [ ] Klik "Pesan Sekarang"
- [ ] Isi form dengan data valid:
  - Jumlah: 1
  - Nama: John Doe
  - Email: john@example.com
  - Telepon: 081234567890
  - Alamat: Jl. Contoh No. 123
- [ ] Submit form
- [ ] Verifikasi redirect ke success page
- [ ] Cek stok motor berkurang

**Test Case 5: Create Order - Validation**
- [ ] Submit form dengan field kosong
- [ ] Verifikasi error message muncul
- [ ] Test dengan email invalid
- [ ] Test dengan jumlah > stok
- [ ] Test dengan jumlah = 0

**Test Case 6: View Orders**
- [ ] Klik menu "Pesanan"
- [ ] Verifikasi daftar pesanan tampil
- [ ] Cek detail pesanan
- [ ] Verifikasi status badge sesuai

---

### ✅ Feature: Manage Motors (Admin)

**Test Case 7: Add Motor**
- [ ] Klik "Tambah Motor"
- [ ] Isi form lengkap
- [ ] Upload gambar
- [ ] Submit form
- [ ] Verifikasi motor baru muncul di list

**Test Case 8: Edit Motor**
- [ ] Klik tombol "Edit" pada motor
- [ ] Ubah beberapa field
- [ ] Ganti gambar (opsional)
- [ ] Submit form
- [ ] Verifikasi perubahan tersimpan

**Test Case 9: Delete Motor**
- [ ] Klik tombol "Hapus"
- [ ] Konfirmasi penghapusan
- [ ] Verifikasi motor terhapus
- [ ] Cek gambar ikut terhapus

---

### ✅ Edge Cases Testing

**Test Case 10: Upload File**
- [ ] Upload file > 2MB (should fail)
- [ ] Upload file non-image (should fail)
- [ ] Upload file valid (should success)

**Test Case 11: Stock Management**
- [ ] Order dengan jumlah = stok (stok jadi 0)
- [ ] Try order motor dengan stok 0 (should fail)
- [ ] Cancel order (stok kembali)

**Test Case 12: Responsive Design**
- [ ] Test di mobile (< 768px)
- [ ] Test di tablet (768px - 1024px)
- [ ] Test di desktop (> 1024px)

---

## 🔬 Unit Testing dengan PHPUnit

### Setup

```bash
# Install PHPUnit (already included in Laravel)
composer require --dev phpunit/phpunit

# Create test
php artisan make:test MotorTest
```

### Example Test: MotorTest.php

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Motor;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MotorTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function can_view_motor_list()
    {
        // Arrange
        Motor::factory()->count(5)->create();

        // Act
        $response = $this->get('/motors');

        // Assert
        $response->assertStatus(200);
        $response->assertViewIs('motors.index');
        $response->assertViewHas('motors');
    }

    /** @test */
    public function can_create_motor()
    {
        // Arrange
        $motorData = [
            'nama' => 'Test Motor',
            'merk' => 'Honda',
            'tipe' => 'Matic',
            'tahun' => 2024,
            'harga' => 25000000,
            'stok' => 10,
            'deskripsi' => 'Test description',
            'warna' => 'Merah',
            'cc' => 150,
            'transmisi' => 'matic'
        ];

        // Act
        $response = $this->post('/motors', $motorData);

        // Assert
        $response->assertRedirect('/motors');
        $this->assertDatabaseHas('motors', [
            'nama' => 'Test Motor'
        ]);
    }

    /** @test */
    public function cannot_create_motor_with_invalid_data()
    {
        // Arrange
        $invalidData = [
            'nama' => '', // Required field
            'harga' => -1000 // Invalid price
        ];

        // Act
        $response = $this->post('/motors', $invalidData);

        // Assert
        $response->assertSessionHasErrors(['nama', 'harga']);
    }

    /** @test */
    public function can_update_motor()
    {
        // Arrange
        $motor = Motor::factory()->create();
        $updateData = [
            'nama' => 'Updated Motor',
            'merk' => $motor->merk,
            'tipe' => $motor->tipe,
            'tahun' => $motor->tahun,
            'harga' => 30000000,
            'stok' => $motor->stok,
            'deskripsi' => $motor->deskripsi,
            'warna' => $motor->warna,
            'cc' => $motor->cc,
            'transmisi' => $motor->transmisi
        ];

        // Act
        $response = $this->put("/motors/{$motor->id}", $updateData);

        // Assert
        $response->assertRedirect('/motors');
        $this->assertDatabaseHas('motors', [
            'id' => $motor->id,
            'nama' => 'Updated Motor',
            'harga' => 30000000
        ]);
    }

    /** @test */
    public function can_delete_motor()
    {
        // Arrange
        $motor = Motor::factory()->create();

        // Act
        $response = $this->delete("/motors/{$motor->id}");

        // Assert
        $response->assertRedirect('/motors');
        $this->assertDatabaseMissing('motors', [
            'id' => $motor->id
        ]);
    }
}
```

### Example Test: OrderTest.php

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Motor;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function can_create_order()
    {
        // Arrange
        $motor = Motor::factory()->create(['stok' => 10]);
        $orderData = [
            'motor_id' => $motor->id,
            'jumlah' => 2,
            'nama_pembeli' => 'John Doe',
            'email' => 'john@example.com',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Test No. 123'
        ];

        // Act
        $response = $this->post('/orders', $orderData);

        // Assert
        $response->assertRedirect('/orders/success');
        $this->assertDatabaseHas('orders', [
            'motor_id' => $motor->id,
            'jumlah' => 2,
            'nama_pembeli' => 'John Doe'
        ]);
        
        // Check stock decreased
        $motor->refresh();
        $this->assertEquals(8, $motor->stok);
    }

    /** @test */
    public function cannot_order_more_than_available_stock()
    {
        // Arrange
        $motor = Motor::factory()->create(['stok' => 5]);
        $orderData = [
            'motor_id' => $motor->id,
            'jumlah' => 10, // More than stock
            'nama_pembeli' => 'John Doe',
            'email' => 'john@example.com',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Test No. 123'
        ];

        // Act
        $response = $this->post('/orders', $orderData);

        // Assert
        $response->assertSessionHas('error');
    }

    /** @test */
    public function can_update_order_status()
    {
        // Arrange
        $order = Order::factory()->create(['status' => 'pending']);

        // Act
        $response = $this->put("/orders/{$order->id}/status", [
            'status' => 'dikonfirmasi'
        ]);

        // Assert
        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'dikonfirmasi'
        ]);
    }

    /** @test */
    public function stock_restored_when_order_cancelled()
    {
        // Arrange
        $motor = Motor::factory()->create(['stok' => 10]);
        $order = Order::factory()->create([
            'motor_id' => $motor->id,
            'jumlah' => 3,
            'status' => 'pending'
        ]);
        $motor->update(['stok' => 7]); // Simulate stock decrease

        // Act
        $this->put("/orders/{$order->id}/status", [
            'status' => 'dibatalkan'
        ]);

        // Assert
        $motor->refresh();
        $this->assertEquals(10, $motor->stok); // Stock restored
    }
}
```

### Run Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/MotorTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter=can_create_motor
```

---

## 🌐 Browser Testing dengan Laravel Dusk

### Setup

```bash
# Install Dusk
composer require --dev laravel/dusk
php artisan dusk:install

# Run ChromeDriver
php artisan dusk:chrome-driver

# Create test
php artisan dusk:make MotorBrowserTest
```

### Example: MotorBrowserTest.php

```php
<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class MotorBrowserTest extends DuskTestCase
{
    /** @test */
    public function user_can_browse_motors()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                    ->assertSee('Toko Motor')
                    ->assertSee('Daftar Motor');
        });
    }

    /** @test */
    public function user_can_search_motors()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                    ->type('q', 'Honda')
                    ->press('Cari')
                    ->assertSee('Honda');
        });
    }

    /** @test */
    public function user_can_create_order()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/motors/1')
                    ->click('@order-button')
                    ->type('jumlah', '1')
                    ->type('nama_pembeli', 'John Doe')
                    ->type('email', 'john@example.com')
                    ->type('telepon', '081234567890')
                    ->type('alamat', 'Jl. Test')
                    ->press('Kirim Pesanan')
                    ->assertPathIs('/orders/success')
                    ->assertSee('Pesanan Berhasil');
        });
    }
}
```

### Run Dusk Tests

```bash
php artisan dusk
```

---

## 📮 API Testing dengan Postman

### Setup Collection

1. Create new collection "Toko Motor API"
2. Add environment variables:
   - `base_url`: http://localhost:8000/api

### Test Cases

#### 1. Get All Motors

```
GET {{base_url}}/motors

Tests:
- Status code is 200
- Response has "data" array
- First item has "nama" property
```

#### 2. Get Motor by ID

```
GET {{base_url}}/motors/1

Tests:
- Status code is 200
- Response has "data" object
- data.id equals 1
```

#### 3. Create Motor

```
POST {{base_url}}/motors
Body (JSON):
{
  "nama": "Test Motor",
  "merk": "Honda",
  "tipe": "Matic",
  "tahun": 2024,
  "harga": 25000000,
  "stok": 10,
  "deskripsi": "Test",
  "warna": "Merah",
  "cc": 150,
  "transmisi": "matic"
}

Tests:
- Status code is 201
- Response has "data" object
- data.nama equals "Test Motor"
```

---

## 📊 Performance Testing

### Load Testing dengan Apache Bench

```bash
# Test 100 requests with 10 concurrent users
ab -n 100 -c 10 http://localhost:8000/

# Test with POST
ab -n 100 -c 10 -p data.json -T application/json http://localhost:8000/api/motors
```

### Expected Results:
- Response time < 200ms
- No failed requests
- Requests per second > 50

---

## ✅ Testing Checklist

### Before Commit
- [ ] All unit tests passing
- [ ] Manual testing completed
- [ ] No console errors
- [ ] Responsive on mobile
- [ ] Cross-browser compatible

### Before Deploy
- [ ] Production database tested
- [ ] Performance testing done
- [ ] Security scanning completed
- [ ] Backup created
- [ ] Rollback plan ready

---

## 🐛 Bug Report Template

```markdown
**Title:** [Clear description of the bug]

**Environment:**
- OS: Windows 10
- Browser: Chrome 120
- Laravel: 10.x
- PHP: 8.1

**Steps to Reproduce:**
1. Go to '...'
2. Click on '...'
3. See error

**Expected Behavior:**
[What should happen]

**Actual Behavior:**
[What actually happens]

**Screenshots:**
[If applicable]

**Additional Context:**
[Any other relevant information]
```

---

Selamat testing! 🧪
