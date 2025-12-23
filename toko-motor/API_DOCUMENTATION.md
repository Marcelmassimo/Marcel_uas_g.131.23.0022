# 🔌 API Documentation

Dokumentasi API untuk integrasi dengan aplikasi mobile atau sistem eksternal.

## 📋 Base URL

```
http://localhost:8000/api
```

---

## 🔐 Authentication

Saat ini API belum menggunakan authentication. Untuk production, disarankan menggunakan:
- Laravel Sanctum (untuk SPA)
- Laravel Passport (untuk OAuth2)
- JWT Token

---

## 📌 Endpoints

### 1️⃣ Motors

#### Get All Motors

```http
GET /api/motors
```

**Response:**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "nama": "Honda Vario 160",
      "merk": "Honda",
      "tipe": "Matic",
      "tahun": 2024,
      "harga": "28500000.00",
      "stok": 15,
      "deskripsi": "Motor matic terbaru...",
      "warna": "Hitam Metalik",
      "cc": 160,
      "transmisi": "matic",
      "gambar": "motors/image.jpg",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

#### Get Motor by ID

```http
GET /api/motors/{id}
```

**Response:**
```json
{
  "status": "success",
  "data": {
    "id": 1,
    "nama": "Honda Vario 160",
    "merk": "Honda",
    ...
  }
}
```

#### Create Motor

```http
POST /api/motors
```

**Request Body:**
```json
{
  "nama": "Yamaha NMAX 155",
  "merk": "Yamaha",
  "tipe": "Matic Premium",
  "tahun": 2024,
  "harga": 32500000,
  "stok": 20,
  "deskripsi": "Skutik premium...",
  "warna": "Biru Metalik",
  "cc": 155,
  "transmisi": "matic"
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Motor berhasil ditambahkan",
  "data": {
    "id": 2,
    "nama": "Yamaha NMAX 155",
    ...
  }
}
```

#### Update Motor

```http
PUT /api/motors/{id}
```

**Request Body:** Same as Create

#### Delete Motor

```http
DELETE /api/motors/{id}
```

**Response:**
```json
{
  "status": "success",
  "message": "Motor berhasil dihapus"
}
```

#### Search Motors

```http
GET /api/motors/search?q=honda
```

**Response:**
```json
{
  "status": "success",
  "data": [...]
}
```

---

### 2️⃣ Orders

#### Get All Orders

```http
GET /api/orders
```

**Response:**
```json
{
  "status": "success",
  "data": [
    {
      "id": 1,
      "motor_id": 1,
      "jumlah": 1,
      "total_harga": "28500000.00",
      "nama_pembeli": "John Doe",
      "email": "john@example.com",
      "telepon": "081234567890",
      "alamat": "Jl. Contoh No. 123",
      "status": "pending",
      "motor": {
        "id": 1,
        "nama": "Honda Vario 160",
        ...
      },
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

#### Get Order by ID

```http
GET /api/orders/{id}
```

#### Create Order

```http
POST /api/orders
```

**Request Body:**
```json
{
  "motor_id": 1,
  "jumlah": 1,
  "nama_pembeli": "John Doe",
  "email": "john@example.com",
  "telepon": "081234567890",
  "alamat": "Jl. Contoh No. 123"
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Pesanan berhasil dibuat",
  "data": {
    "id": 1,
    "motor_id": 1,
    "jumlah": 1,
    "total_harga": "28500000.00",
    ...
  }
}
```

#### Update Order Status

```http
PUT /api/orders/{id}/status
```

**Request Body:**
```json
{
  "status": "dikonfirmasi"
}
```

**Valid Status Values:**
- `pending`
- `dikonfirmasi`
- `diproses`
- `selesai`
- `dibatalkan`

---

## 📊 Response Format

### Success Response

```json
{
  "status": "success",
  "message": "Operation successful",
  "data": {}
}
```

### Error Response

```json
{
  "status": "error",
  "message": "Error message",
  "errors": {}
}
```

---

## 🔧 Implementation Guide

### Step 1: Create API Controller

```bash
php artisan make:controller Api/MotorApiController
```

### Step 2: Define Routes

File: `routes/api.php`

```php
<?php

use App\Http\Controllers\Api\MotorApiController;
use App\Http\Controllers\Api\OrderApiController;

Route::prefix('motors')->group(function () {
    Route::get('/', [MotorApiController::class, 'index']);
    Route::get('/{id}', [MotorApiController::class, 'show']);
    Route::post('/', [MotorApiController::class, 'store']);
    Route::put('/{id}', [MotorApiController::class, 'update']);
    Route::delete('/{id}', [MotorApiController::class, 'destroy']);
    Route::get('/search', [MotorApiController::class, 'search']);
});

Route::prefix('orders')->group(function () {
    Route::get('/', [OrderApiController::class, 'index']);
    Route::get('/{id}', [OrderApiController::class, 'show']);
    Route::post('/', [OrderApiController::class, 'store']);
    Route::put('/{id}/status', [OrderApiController::class, 'updateStatus']);
});
```

### Step 3: Create API Controller

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;

class MotorApiController extends Controller
{
    public function index()
    {
        $motors = Motor::all();
        
        return response()->json([
            'status' => 'success',
            'data' => $motors
        ]);
    }

    public function show($id)
    {
        $motor = Motor::find($id);
        
        if (!$motor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Motor not found'
            ], 404);
        }
        
        return response()->json([
            'status' => 'success',
            'data' => $motor
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'merk' => 'required|string|max:100',
            'tipe' => 'required|string|max:100',
            'tahun' => 'required|integer',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'deskripsi' => 'required|string',
            'warna' => 'required|string|max:50',
            'cc' => 'required|integer',
            'transmisi' => 'required|in:manual,matic'
        ]);

        $motor = Motor::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Motor berhasil ditambahkan',
            'data' => $motor
        ], 201);
    }
}
```

### Step 4: Test API

**Using cURL:**
```bash
# Get all motors
curl http://localhost:8000/api/motors

# Get motor by ID
curl http://localhost:8000/api/motors/1

# Create motor
curl -X POST http://localhost:8000/api/motors \
  -H "Content-Type: application/json" \
  -d '{"nama":"Honda Beat","merk":"Honda","tipe":"Matic",...}'
```

**Using Postman:**
1. Import collection
2. Set base URL: `http://localhost:8000/api`
3. Test each endpoint

---

## 📱 Mobile Integration Example

### Flutter/Dart

```dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class MotorService {
  final String baseUrl = 'http://localhost:8000/api';
  
  Future<List<Motor>> getMotors() async {
    final response = await http.get(Uri.parse('$baseUrl/motors'));
    
    if (response.statusCode == 200) {
      final data = json.decode(response.body);
      return (data['data'] as List)
          .map((json) => Motor.fromJson(json))
          .toList();
    }
    throw Exception('Failed to load motors');
  }
}
```

### React Native

```javascript
const API_URL = 'http://localhost:8000/api';

export const getMotors = async () => {
  try {
    const response = await fetch(`${API_URL}/motors`);
    const data = await response.json();
    return data.data;
  } catch (error) {
    console.error('Error fetching motors:', error);
    throw error;
  }
};
```

---

## 🔒 Security Best Practices

1. **Enable CORS** for specific domains only
2. **Implement rate limiting**
3. **Add API authentication** (Sanctum/Passport)
4. **Validate all inputs**
5. **Use HTTPS** in production
6. **Log API requests**
7. **Version your API** (/api/v1/motors)

---

## 📈 Future Enhancements

- [ ] Add pagination
- [ ] Add filtering and sorting
- [ ] Implement API versioning
- [ ] Add API documentation with Swagger
- [ ] Add webhooks for order notifications
- [ ] Implement GraphQL endpoint
- [ ] Add real-time updates with WebSocket

---

Untuk informasi lebih lanjut, silakan hubungi tim development.
