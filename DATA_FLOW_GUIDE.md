# 📊 Dashboard Data Flow Documentation

## Alur Data: Input → Database → Dashboard

### 1️⃣ DATA PLAN (Rencana)

**Cara Input:**

- Buka menu **Projects** → **Edit Project** atau **Create Project**
- Isi form bagian **Rencana (Plan)**:
    - Rencana Jumlah Unit: 44
    - Target Penjualan Unit: 80
    - Budget Konstruksi (Rp): 3.000.000.000
    - Budget Marketing (Rp): 500.000.000
    - Target Pemasukan (Rp): 10.857.364.000
    - Target Profit (Rp): 660.069.700
- Klik **Simpan/Update**

**Rencana detail**

Untuk perincian anggaran sesuai tabel Excel atau entry manual, gunakan menu **Data Plan** pada sidebar:

1. Pilih proyek → klik **Data Plan**
2. Jika proyek baru belum memiliki baris anggaran, tekan tombol **Muat Template Plan** untuk menambahkan semua kategori dan deskripsi standar. Ini akan memasukkan data kosong sehingga admin hanya perlu mengisi angka (qty, satuan, harga) tanpa mengetik kembali teksnya.
3. Untuk impor Excel, tekan tombol **Import Excel** dan unggah file yang mengandung struktur biaya (kategori, subkategori, item, qty, satuan, harga satuan, total). Template harus mengikuti contoh di halaman import.
4. Alternatifnya klik **Tambah Item** untuk membuat baris baru secara manual, lengkapi fields Qty, Satuan, Harga Satuan dan sistem menghitung total.
5. Sistem akan mem-parse kolom plan dan actual secara otomatis dan menyimpannya ke tabel `project_budget_items`.
6. Anda dapat mengedit setiap baris untuk mengisi data Actual atau meng-upload file actual terpisah untuk memperbarui realisasi.

**Kategori dan contoh deskripsi yang dimuat oleh template:**

A. Biaya Harga Dasar Lahan

- Pengukuran Lahan Tahap Awal
- Harga Dasar Pembelian Tanah
- Pekerjaan Land Clearing
- BPHTB
- Biaya Pelepasan Hak Jual Beli di Notaris
- Biaya Pendirian PT dan Pengurusan NIB
- Rekomendasi Dirjen Pengendalian

B. Biaya Perijinan dan Legalitas

- Izin Peil Banjir
- UKL UPL + Ijin Lingkungan
- Andalalin Dishub
- Pengesahan Site Plan
- Izin Rekom Desa dan Camat
- Pengesahan IMB / PBG Induk
- Konsultan PBG
- Lahan Pemakaman
- IPPT / Pertek BPN
- Sertifikat Induk SHGB
- IPR
- Rekomendasi Damkar

C. Perencanaan

- Jasa Perencana
- Operasional Proyek
- Overhead

D. Biaya Prasarana

- Pintu Gerbang Utama
- Jembatan dan Taman
- Pembangunan Jalan Batu Obrog
- Pembangunan Jalan Sirtu
- Jalan Aspal
- Saluran Lingkungan
- Decker Jalan
- Lampu Jalan
- Sarana Ibadah
- Tempat Sampah
- Pagar Keliling

E. Biaya Sarana

- Instalasi Listrik
- Sumur Bor dan Pompa
- Jalur PLN
- Pemecahan Sertifikat SHGB
- Pemecahan PBB Kavling

F. Biaya Konstruksi Rumah

- Biaya konstruksi rumah Type 32/60

G. Pajak Penjualan Rumah

- PPH Penjualan Unit
- PPN Penjualan Unit
- BPHTB Penjualan Unit
- Biaya Proses KPR
- Biaya AJB Notaris
- Biaya LPA
- Sertifikat Laik Fungsi

H. Marketing

- Fee Marketing
- Brosur dan Ads
- Spanduk
- Banner
- Iklan
- Biaya Operasional Marketing

I. Inventaris Kantor

- Meja dan Kursi
- Komputer dan Printer
- CCTV
- Kitchen

**Tempat Tampil:**

- Dashboard → Bagian **PLAN** (atas)
- Menampilkan: Target Penjualan, Budget Konstruksi, Budget Marketing, Target Profit

---

### 2️⃣ DATA ACTUAL (Realisasi)

Menu Actual terintegrasi dengan Data Plan; setiap baris plan dapat diperbarui dengan nilai realisasi saat pengeluaran terjadi.

**Cara Input:**

- Buka menu **Data Plan**, klik ikon edit pada baris item yang sudah ada.
- Lengkapi kolom Actual:
    - Qty Actual
    - Satuan Actual
    - Unit Price Actual
    - Total Actual (otomatis dihitung: qty × unit price)
- Atau unggah file Excel khusus Actual melalui tombol **Upload Data Actual** di halaman Budget.

**Rumus sistem:**

```
Total Actual = Qty Actual × Unit Price Actual
Deviasi = Plan Total - Actual Total
```

Setelah data Actual diisi, dashboard akan memperbarui angka:

- Total Actual keseluruhan
- Deviasi per item dan total
- Progress realisasi (persentase terhadap plan)

Catatan: Finance dan Sales tetap tersedia untuk mencatat transaksi umum jika diperlukan, namun perbandingan Plan/Actual detail terkelola dalam modul Data Plan ini.

---

### 3️⃣ PROGRESS (Monitoring)

**Dihitung Otomatis di Dashboard:**

```
Progress % = (Actual / Plan) × 100%

Contoh:
- Progress Penjualan = (9 unit terjual / 80 target) × 100% = 11.25%
- Progress Pemasukan = (10.857.364.000 / 10.857.364.000) × 100% = 100%
- Progress Konstruksi = (1.850.000.000 / 3.000.000.000) × 100% = 61.67%
```

**Tampil di:**

- ACTUAL/REALISASI section dengan progress bars
- Color: Hijau (sesuai plan), Kuning (ada penyimpangan)

---

### 4️⃣ GRAFIK

#### CASH IN (Pie/Donut Chart)

- **Data dari:** Finance table where type='cash_in'
- **Breakdown:** Penjualan vs Pemasukan Lain
- **Update otomatis** saat ada input penjualan baru

#### BIAYA POKOK PRODUKSI (Pie/Donut Chart)

- **Data dari:** Finance table where type='cash_out' (kecuali modal)
- **Breakdown:** Tanah, Konstruksi, Pajak, Marketing, Overhead, Administrasi
- **Update otomatis** saat ada input pengeluaran baru

#### SALES TARGET (Bar Chart)

- **Data dari:** Sales table
- **Tampil:** Target vs Realisasi per bulan
- **Update otomatis** saat ada input penjualan baru

---

## 🔄 Database Schema (Simplified)

```
projects
├── planned_units (44)
├── planned_sales (80)
├── planned_construction_budget (3M)
├── planned_marketing_budget (500jt)
├── planned_revenue (10.8M)
└── planned_profit (660jt)

finances
├── type: 'cash_in' atau 'cash_out'
├── category: 'penjualan', 'konstruksi', 'marketing', 'overhead', dll
├── amount: jumlah uang
└── transaction_date: tanggal

sales
├── unit_id
├── sale_price
└── sale_date

units
├── status: 'sold', 'available', 'on_progress'
└── price
```

---

## ✅ Seeder Data (Sample)

Sudah di-seed dengan:

- **Super Admin:** superadmin@management.local / password123
- **Admin:** admin@management.local / password123
- **Project:** PT. Dian Bangun Negeri dengan 44 units
- **Plan Data:** Sudah terisi sesuai dashboard gambar
- **Sample Finances:** Penjualan + Pengeluaran sudah ada

---

## 🚀 Cara Test

1. **Jalankan server:**

    ```bash
    cd d:\laragon\www\menegement\management
    php artisan serve
    ```

2. **Login ke dashboard:**
    - Email: admin@management.local
    - Password: password123

3. **Lihat dashboard:**
    - Semua grafik sudah muncul dengan data dari database
    - PLAN section menampilkan target yang sudah di-input
    - ACTUAL/REALISASI menampilkan progress bars
    - Grafik pie dan bar muncul dengan warna dan data yang benar

4. **Tambah data baru:**
    - Setiap input dari Penjualan, Pengeluaran, atau Progress
    - Otomatis update di dashboard (refresh halaman)

---

## 📝 Catatan

- Chart.js sudah terpasang di CDN
- Data di-format dengan Intl.NumberFormat (currency IDR)
- Progress bars di-update real-time sesuai data di database
- Seeder bisa dijalankan ulang dengan: `php artisan migrate:fresh --seed`
