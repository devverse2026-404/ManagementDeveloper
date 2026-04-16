# 📊 Dokumentasi Database - Aplikasi Management

## 🎯 Koneksi Database

**Database**: management (MySQL)  
**Host**: 127.0.0.1:3306  
**Username**: root  
**Password**: (kosong)

Konfigurasi ada di file `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=management
DB_USERNAME=root
DB_PASSWORD=
```

---

## 📋 Struktur Tabel Database

### 1️⃣ **users** - Tabel User/Admin

Menyimpan data pengguna sistem (Super Admin & Admin)

| Field             | Type         | Keterangan                 |
| ----------------- | ------------ | -------------------------- |
| id                | bigint       | Primary Key                |
| name              | varchar(255) | Nama pengguna              |
| email             | varchar(255) | Email (unique)             |
| password          | varchar(255) | Password terenkripsi       |
| role              | enum         | `super_admin` atau `admin` |
| project_id        | bigint       | FK ke tabel projects       |
| remember_token    | varchar(100) | Remember me token          |
| email_verified_at | timestamp    | Verification email         |
| created_at        | timestamp    | Waktu dibuat               |
| updated_at        | timestamp    | Waktu diupdate             |

**Sample Data:**

- Super Admin: superadmin@management.local (password: password123)
- Admin: admin@management.local (password: password123)

---

### 2️⃣ **projects** - Tabel Proyek

Menyimpan data proyek/perumahan

| Field               | Type          | Keterangan                             |
| ------------------- | ------------- | -------------------------------------- |
| id                  | bigint        | Primary Key                            |
| name                | varchar(255)  | Nama proyek                            |
| description         | text          | Deskripsi proyek                       |
| location            | varchar(255)  | Lokasi proyek                          |
| start_date          | date          | Tanggal mulai                          |
| end_date            | date          | Tanggal selesai                        |
| status              | enum          | `planning`, `on_progress`, `completed` |
| land_price          | decimal(15,2) | Harga tanah                            |
| construction_budget | decimal(15,2) | Budget konstruksi                      |
| created_at          | timestamp     | Waktu dibuat                           |
| updated_at          | timestamp     | Waktu diupdate                         |

**Sample Data:**

```
Nama: PT. Dian Bangun Negeri
Lokasi: Jakarta Selatan
Status: on_progress
Harga Tanah: Rp 15,000,000,000
Budget Konstruksi: Rp 25,000,000,000
```

---

### 3️⃣ **units** - Tabel Unit Rumah

Menyimpan data unit-unit rumah/properti

| Field       | Type          | Keterangan                                     |
| ----------- | ------------- | ---------------------------------------------- |
| id          | bigint        | Primary Key                                    |
| project_id  | bigint        | FK ke projects                                 |
| unit_name   | varchar(255)  | Nama unit                                      |
| unit_type   | varchar(255)  | Tipe unit (Rumah Tipe A, B, C)                 |
| area        | decimal(8,2)  | Luas (m²)                                      |
| price       | decimal(15,2) | Harga unit                                     |
| status      | enum          | `available`, `reserved`, `sold`, `on_progress` |
| description | text          | Deskripsi unit                                 |
| created_at  | timestamp     | Waktu dibuat                                   |
| updated_at  | timestamp     | Waktu diupdate                                 |

**Sample Data:**

```
Total Unit: 44 buah
- Rumah Tipe A (100 m²): Rp 500,000,000 - 15 unit
- Rumah Tipe B (150 m²): Rp 750,000,000 - 15 unit
- Rumah Tipe C (200 m²): Rp 1,000,000,000 - 14 unit

Breakdown Status:
- Terjual: 9 unit
- Ready Stock: 12 unit
- On Progress: 5 unit
- Available: 18 unit
```

---

### 4️⃣ **sales** - Tabel Penjualan

Menyimpan data penjualan unit

| Field          | Type          | Keterangan                    |
| -------------- | ------------- | ----------------------------- |
| id             | bigint        | Primary Key                   |
| project_id     | bigint        | FK ke projects                |
| unit_id        | bigint        | FK ke units                   |
| buyer_name     | varchar(255)  | Nama pembeli                  |
| buyer_phone    | varchar(255)  | No. telpon pembeli            |
| buyer_email    | varchar(255)  | Email pembeli                 |
| sale_date      | date          | Tanggal penjualan             |
| sale_price     | decimal(15,2) | Harga jual                    |
| down_payment   | decimal(15,2) | Down payment                  |
| payment_status | enum          | `not_paid`, `partial`, `paid` |
| notes          | text          | Catatan penjualan             |
| created_at     | timestamp     | Waktu dibuat                  |
| updated_at     | timestamp     | Waktu diupdate                |

**Sample Data:**

```
Total Penjualan: 9 unit
Rata-rata Down Payment: 30% dari harga jual
Status Pembayaran: Sebagian besar PARTIAL (menunggu cicilan)
```

---

### 5️⃣ **finances** - Tabel Keuangan

Menyimpan semua transaksi keuangan (Cash In & Cash Out)

| Field            | Type          | Keterangan                     |
| ---------------- | ------------- | ------------------------------ |
| id               | bigint        | Primary Key                    |
| project_id       | bigint        | FK ke projects                 |
| type             | enum          | `cash_in` atau `cash_out`      |
| category         | enum          | Kategori transaksi             |
| description      | varchar(255)  | Deskripsi transaksi            |
| amount           | decimal(15,2) | Jumlah rupiah                  |
| transaction_date | date          | Tanggal transaksi              |
| payment_method   | varchar(255)  | Metode pembayaran              |
| notes            | text          | Catatan tambahan               |
| created_by       | bigint        | FK ke users (siapa yang input) |
| created_at       | timestamp     | Waktu dibuat                   |
| updated_at       | timestamp     | Waktu diupdate                 |

**Kategori Cash In:**

- `penjualan` - Dari penjualan unit
- `pemasukan_lain` - Pemasukan lain

**Kategori Cash Out:**

- `tanah` - Harga tanah
- `konstruksi` - Biaya konstruksi
- `pajak` - Pajak & perizinan
- `marketing` - Marketing & promosi
- `overhead` - Overhead operasional
- `administrasi` - Administrasi & legal
- `modal` - Modal awal proyek

**Sample Data (Dashboard):**

```
Cash In Total: Rp 10,857,364,000
├─ Penjualan: Rp 10,857,364,000
└─ Pemasukan Lain: Rp 250,000,000

Cash Out Total: Rp 4,300,853,060
├─ Modal: Rp 3,450,404,000
├─ Tanah: Rp 1,500,000,000
├─ Konstruksi: Rp 1,850,000,000
├─ Pajak: Rp 200,000,000
├─ Marketing: Rp 300,000,000
├─ Overhead: Rp 250,853,060
└─ Administrasi: Rp 200,000,000

Balance/SALDO: Rp 643,550,940
Total Profit: Rp 660,069,700
```

---

### 6️⃣ **project_progress** - Tabel Progress Proyek

Menyimpan tracking progress pembangunan proyek

| Field       | Type         | Keterangan                             |
| ----------- | ------------ | -------------------------------------- |
| id          | bigint       | Primary Key                            |
| project_id  | bigint       | FK ke projects                         |
| phase       | varchar(255) | Nama fase                              |
| percentage  | int          | Persentase progress (0-100%)           |
| description | text         | Deskripsi fase                         |
| target_date | date         | Target selesai                         |
| actual_date | date         | Tanggal sebenarnya selesai             |
| status      | enum         | `planning`, `in_progress`, `completed` |
| updated_by  | bigint       | FK ke users (siapa update terakhir)    |
| created_at  | timestamp    | Waktu dibuat                           |
| updated_at  | timestamp    | Waktu diupdate                         |

**Sample Data:**

```
1. Site Preparation
   Progress: 100%
   Status: COMPLETED
   Actual Date: 30 Maret 2024

2. Foundation & Infrastructure
   Progress: 85%
   Status: IN PROGRESS
   Target: 31 Agustus 2024

3. Building Construction
   Progress: 60%
   Status: IN PROGRESS
   Target: 30 Juni 2025

4. Finishing & Handover
   Progress: 25%
   Status: PLANNING
   Target: 31 Desember 2026
```

---

## 🔗 Relasi Antar Tabel

```
projects
    ├── users (1 to many)
    ├── units (1 to many)
    ├── sales (1 to many)
    ├── finances (1 to many)
    └── project_progress (1 to many)

units
    ├── sales (1 to many)
    └── projects (many to 1)

sales
    ├── units (many to 1)
    └── projects (many to 1)

finances
    ├── projects (many to 1)
    └── created_by -> users (many to 1)

users
    ├── projects (many to 1)
    ├── finances (1 to many - sebagai creator)
    └── project_progress (1 to many - sebagai updater)

project_progress
    ├── projects (many to 1)
    └── updated_by -> users (many to 1)
```

---

## 💡 Perhitungan Otomatis

### Cash In =

- Penjualan unit
- Pemasukan lainnya

### Cash Out =

- Harga tanah
- Biaya konstruksi
- Pajak
- Marketing
- Overhead
- Administrasi
- Modal (Capital)

### Balance =

Cash In - Cash Out

### Profit =

Cash In - (Cash Out - Modal)

### Unit Statistics:

- Total Units: COUNT(units)
- Sold Units: COUNT(units WHERE status='sold')
- Ready Stock: COUNT(units WHERE status='available')
- On Progress: COUNT(units WHERE status='on_progress')

---

## 🚀 Cara Menggunakan

### Login Pertama Kali

```
Super Admin:
Email: superadmin@management.local
Password: password123

Admin:
Email: admin@management.local
Password: password123
```

### Workflow Aplikasi

1. Super Admin membuat user admin untuk setiap proyek
2. Admin menginput data penjualan, keuangan, progress
3. Sistem menghitung otomatis cash in, cash out, profit
4. Dashboard menampilkan grafik dan statistik real-time

---

## 📊 Model Methods yang Tersedia

### Project Model

```php
$project->getTotalUnits() // Total unit
$project->getSoldUnits() // Unit terjual
$project->getReadyStockUnits() // Ready stock
$project->getProgressUnits() // On progress
$project->getTotalCashIn() // Total pemasukan
$project->getTotalCashOut() // Total pengeluaran
$project->getCapital() // Modal awal
$project->getProfit() // Profit
$project->getBalance() // Balance/SALDO
```

### User Model

```php
$user->isSuperAdmin() // Cek apakah super admin
$user->isAdmin() // Cek apakah admin
$user->project // Get project yang ditugaskan
```

### Finance Model

```php
// Scopes
$finances->cashIn() // Filter cash in
$finances->cashOut() // Filter cash out
$finances->byCategory('konstruksi') // Filter by category
$finances->byProject(1) // Filter by project

// Methods
$finance->isCashIn() // Cek tipe cash in
$finance->isCashOut() // Cek tipe cash out
```

---

## 🔄 Refresh Database

Jika ingin reset database dengan seed ulang:

```bash
php artisan migrate:fresh --seed
```

Jika hanya ingin seed saja:

```bash
php artisan db:seed
```

---

**✅ Database siap digunakan untuk mengembangkan dashboard dan modul aplikasi management!**
