# 📊 Diagram & Struktur Aplikasi

## 🎨 Entity Relationship Diagram (ERD)

```
┌─────────────────────┐          ┌─────────────────────┐
│      MOTORS         │          │      ORDERS         │
├─────────────────────┤          ├─────────────────────┤
│ • id (PK)           │          │ • id (PK)           │
│ • nama              │          │ • user_id (FK)      │
│ • merk              │◄─────────│ • motor_id (FK)     │
│ • tipe              │ 1      * │ • jumlah            │
│ • tahun             │          │ • total_harga       │
│ • harga             │          │ • nama_pembeli      │
│ • stok              │          │ • email             │
│ • deskripsi         │          │ • telepon           │
│ • warna             │          │ • alamat            │
│ • cc                │          │ • status            │
│ • transmisi         │          │ • created_at        │
│ • gambar            │          │ • updated_at        │
│ • created_at        │          └─────────────────────┘
│ • updated_at        │
└─────────────────────┘
```

**Relationship:**
- One Motor can have Many Orders (1:N)
- One Order belongs to One Motor

---

## 🏗️ Arsitektur Aplikasi

```
┌────────────────────────────────────────────────────────────┐
│                       CLIENT SIDE                          │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐    │
│  │   Browser    │  │    Mobile    │  │   Postman    │    │
│  │   (Web UI)   │  │     App      │  │   (API)      │    │
│  └──────────────┘  └──────────────┘  └──────────────┘    │
└────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌────────────────────────────────────────────────────────────┐
│                      WEB SERVER                             │
│                     (Nginx/Apache)                          │
└────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌────────────────────────────────────────────────────────────┐
│                   LARAVEL APPLICATION                       │
│  ┌──────────────────────────────────────────────────────┐  │
│  │              ROUTES (web.php / api.php)              │  │
│  └──────────────────────────────────────────────────────┘  │
│                              │                              │
│                              ▼                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │                    CONTROLLERS                        │  │
│  │  • MotorController   • OrderController               │  │
│  └──────────────────────────────────────────────────────┘  │
│                              │                              │
│                              ▼                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │                      MODELS                           │  │
│  │  • Motor Model       • Order Model                   │  │
│  └──────────────────────────────────────────────────────┘  │
│                              │                              │
│                              ▼                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │                      VIEWS                            │  │
│  │  • Blade Templates   • JSON Response                 │  │
│  └──────────────────────────────────────────────────────┘  │
└────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌────────────────────────────────────────────────────────────┐
│                     DATABASE (MySQL)                        │
│  ┌──────────────┐              ┌──────────────┐           │
│  │ motors table │              │ orders table │           │
│  └──────────────┘              └──────────────┘           │
└────────────────────────────────────────────────────────────┘
```

---

## 🔄 Request Flow

### 1. User Visit Homepage

```
User Browser
    │
    ├─► GET /
    │
    ▼
Routes (web.php)
    │
    ├─► MotorController@index
    │
    ▼
Motor Model
    │
    ├─► Query Database
    │
    ▼
Database
    │
    ├─► Return Data
    │
    ▼
View (motors/index.blade.php)
    │
    ├─► Render HTML
    │
    ▼
User Browser (Display)
```

### 2. Create Order

```
User Browser
    │
    ├─► POST /orders + Form Data
    │
    ▼
Routes (web.php)
    │
    ├─► OrderController@store
    │
    ▼
Validation
    │
    ├─► Validate Input
    │
    ▼
Order Model
    │
    ├─► Create Order
    ├─► Update Stock
    │
    ▼
Database
    │
    ├─► Insert Data
    │
    ▼
Redirect
    │
    ├─► /orders/success
    │
    ▼
User Browser (Success Page)
```

---

## 📁 Struktur File Detail

```
toko-motor/
│
├── 📁 app/                          # Aplikasi Logic
│   ├── 📁 Http/
│   │   └── 📁 Controllers/
│   │       ├── MotorController.php  # Controller Motor
│   │       └── OrderController.php  # Controller Order
│   └── 📁 Models/
│       ├── Motor.php                # Model Motor
│       ├── Order.php                # Model Order
│       └── User.php                 # Model User
│
├── 📁 database/                     # Database Files
│   ├── 📁 migrations/
│   │   ├── create_motors_table.php
│   │   └── create_orders_table.php
│   └── 📁 seeders/
│       └── MotorSeeder.php
│
├── 📁 public/                       # Public Assets
│   ├── 📁 images/
│   │   └── 📁 motors/              # Motor Images
│   ├── 📁 css/
│   └── 📁 js/
│
├── 📁 resources/                    # Views & Assets
│   └── 📁 views/
│       ├── 📁 layouts/
│       │   └── app.blade.php       # Main Layout
│       ├── 📁 motors/
│       │   ├── index.blade.php     # List Motors
│       │   ├── show.blade.php      # Motor Detail
│       │   ├── create.blade.php    # Add Motor
│       │   └── edit.blade.php      # Edit Motor
│       └── 📁 orders/
│           ├── index.blade.php     # List Orders
│           ├── show.blade.php      # Order Detail
│           ├── create.blade.php    # Create Order
│           └── success.blade.php   # Success Page
│
├── 📁 routes/
│   ├── web.php                      # Web Routes
│   └── api.php                      # API Routes
│
├── 📁 storage/                      # Storage Files
│   ├── 📁 app/
│   │   └── 📁 public/
│   │       └── 📁 motors/          # Uploaded Images
│   └── 📁 logs/                    # Log Files
│
├── .env                             # Environment Config
├── composer.json                    # PHP Dependencies
├── README.md                        # Main Documentation
├── QUICKSTART.md                    # Quick Start Guide
├── DEPLOYMENT.md                    # Deployment Guide
├── SCREENSHOT_GUIDE.md              # Screenshot Guide
├── API_DOCUMENTATION.md             # API Docs
├── CONTRIBUTING.md                  # Contribution Guide
└── LICENSE                          # License File
```

---

## 🎯 Use Case Diagram

```
                    ┌─────────────┐
                    │   VISITOR   │
                    └──────┬──────┘
                           │
        ┌──────────────────┼──────────────────┐
        │                  │                  │
        ▼                  ▼                  ▼
   ┌─────────┐      ┌──────────┐      ┌──────────┐
   │ Browse  │      │  View    │      │  Search  │
   │ Motors  │      │  Detail  │      │  Motors  │
   └─────────┘      └──────────┘      └──────────┘
                           │
                           ▼
                    ┌──────────┐
                    │  Order   │
                    │  Motor   │
                    └─────┬────┘
                          │
                ┌─────────┴─────────┐
                │                   │
                ▼                   ▼
         ┌────────────┐      ┌────────────┐
         │   Fill     │      │   Submit   │
         │   Form     │      │   Order    │
         └────────────┘      └────────────┘


                    ┌─────────────┐
                    │    ADMIN    │
                    └──────┬──────┘
                           │
        ┌──────────────────┼──────────────────┐
        │                  │                  │
        ▼                  ▼                  ▼
   ┌─────────┐      ┌──────────┐      ┌──────────┐
   │  Add    │      │   Edit   │      │  Delete  │
   │  Motor  │      │   Motor  │      │  Motor   │
   └─────────┘      └──────────┘      └──────────┘
                           │
                           ▼
                    ┌──────────┐
                    │  Manage  │
                    │  Orders  │
                    └─────┬────┘
                          │
                ┌─────────┴─────────┐
                │                   │
                ▼                   ▼
         ┌────────────┐      ┌────────────┐
         │   View     │      │   Update   │
         │   Orders   │      │   Status   │
         └────────────┘      └────────────┘
```

---

## 🔄 State Diagram - Order Status

```
        ┌─────────────┐
        │   START     │
        └──────┬──────┘
               │
               ▼
        ┌─────────────┐
        │   PENDING   │ ◄──────────┐
        └──────┬──────┘            │
               │                   │
               │ Confirm           │ Cancel
               ▼                   │
        ┌─────────────┐            │
        │ DIKONFIRMASI│            │
        └──────┬──────┘            │
               │                   │
               │ Process           │
               ▼                   │
        ┌─────────────┐            │
        │  DIPROSES   │            │
        └──────┬──────┘            │
               │                   │
               │ Complete          │
               ▼                   │
        ┌─────────────┐            │
        │   SELESAI   │            │
        └─────────────┘            │
                                   │
        ┌─────────────┐            │
        │ DIBATALKAN  │ ◄──────────┘
        └─────────────┘
```

---

## 🗺️ Site Map

```
Home (/)
│
├── Daftar Motor (/motors)
│   ├── Detail Motor (/motors/{id})
│   │   └── Pesan Motor (/orders/create/{id})
│   │       └── Success (/orders/success)
│   ├── Tambah Motor (/motors/create)
│   └── Edit Motor (/motors/{id}/edit)
│
└── Pesanan (/orders)
    └── Detail Pesanan (/orders/{id})
```

---

## 📊 Data Flow Diagram

### Level 0 (Context Diagram)

```
┌─────────┐                              ┌─────────┐
│         │                              │         │
│  USER   │ ───► Browse & Order ───►    │  SISTEM │
│         │                              │  TOKO   │
│         │ ◄─── Confirmation ◄────     │  MOTOR  │
│         │                              │         │
└─────────┘                              └─────────┘
                                              │
                                              │ Store
                                              ▼
                                         ┌─────────┐
                                         │DATABASE │
                                         └─────────┘
```

### Level 1 (Detailed)

```
        ┌──────────┐
        │   USER   │
        └─────┬────┘
              │
    ┌─────────┼─────────┐
    │         │         │
    ▼         ▼         ▼
┌────────┐ ┌────────┐ ┌────────┐
│ Browse │ │  View  │ │ Order  │
│ Motors │ │ Detail │ │ Motor  │
└───┬────┘ └───┬────┘ └───┬────┘
    │          │          │
    └──────────┼──────────┘
               │
               ▼
        ┌─────────────┐
        │   PROCESS   │
        └──────┬──────┘
               │
               ▼
        ┌─────────────┐
        │   DATABASE  │
        └─────────────┘
```

---

## 🎨 UI Wireframe (Text-based)

### Homepage

```
┌─────────────────────────────────────────────────────────┐
│  🏍️ TOKO MOTOR                    [Daftar] [Pesanan]   │
├─────────────────────────────────────────────────────────┤
│                                                          │
│         SELAMAT DATANG DI TOKO MOTOR                    │
│         Temukan motor impian Anda                       │
│                                                          │
│         [________________ Cari Motor ___] [Cari]        │
│                                                          │
├─────────────────────────────────────────────────────────┤
│  ┌──────────┐  ┌──────────┐  ┌──────────┐             │
│  │  [IMG]   │  │  [IMG]   │  │  [IMG]   │             │
│  │          │  │          │  │          │             │
│  │ Vario    │  │  NMAX    │  │  GSX     │             │
│  │ 160      │  │  155     │  │  R150    │             │
│  │          │  │          │  │          │             │
│  │ 28.5 jt  │  │ 32.5 jt  │  │ 34.5 jt  │             │
│  │ [Detail] │  │ [Detail] │  │ [Detail] │             │
│  └──────────┘  └──────────┘  └──────────┘             │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

### Detail Motor

```
┌─────────────────────────────────────────────────────────┐
│  🏍️ Honda Vario 160                                     │
├─────────────────────────────────────────────────────────┤
│  ┌──────────────┐  │  Nama: Honda Vario 160            │
│  │              │  │  Merk: Honda                       │
│  │   [IMAGE]    │  │  Tipe: Matic                       │
│  │              │  │  Tahun: 2024                       │
│  │              │  │  Warna: Hitam                      │
│  └──────────────┘  │  CC: 160                           │
│                    │  Transmisi: Matic                  │
│                    │  Stok: 15 unit                     │
│                    │                                    │
│                    │  Harga: Rp 28.500.000              │
│                    │                                    │
│                    │  [PESAN SEKARANG]                  │
│                    │  [Kembali]                         │
└─────────────────────────────────────────────────────────┘
```

---

Gunakan diagram-diagram ini sebagai referensi untuk memahami struktur dan alur aplikasi! 🚀
