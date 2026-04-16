Deskripsi Aplikasi

Aplikasi Developer adalah sistem informasi berbasis web yang digunakan untuk membantu pengelolaan perencanaan dan realisasi keuangan proyek pembangunan perumahan.

Sistem ini digunakan untuk mencatat, mengelola, dan memonitor berbagai data terkait proyek seperti:

- Perencanaan anggaran proyek (Plan)
- Realisasi pengeluaran proyek (Actual)
- Progres pembangunan proyek (Progress)

Dengan adanya aplikasi ini, pengelolaan data proyek perumahan seperti biaya pembangunan, pengeluaran material, serta perkembangan pembangunan dapat dilakukan secara terstruktur, transparan, dan mudah dipantau.

Aplikasi ini dibuat menggunakan framework Laravel dengan sistem login dan manajemen data berbasis role user.

Tujuan Aplikasi

Tujuan dibuatnya aplikasi ini adalah:

- Membantu developer atau pengelola proyek dalam mengatur rencana keuangan pembangunan.
- Mencatat realisasi pengeluaran proyek secara sistematis.
- Memantau progres pembangunan proyek perumahan.
- Menghindari kesalahan pencatatan data keuangan proyek.
- Memudahkan monitoring perkembangan proyek secara digital.

Role User

Dalam sistem ini terdapat 3 jenis pengguna, yaitu:

- Super Admin
- Admin Operator
- Pegawai

1. Super Admin

Super Admin adalah pengguna dengan hak akses tertinggi dalam sistem.

Tugas Super Admin

Super Admin bertanggung jawab atas pengelolaan seluruh data utama dalam aplikasi, serta melakukan approval terhadap akun Admin Operator sebelum dapat digunakan.

Tugas utama Super Admin:

- Mengelola semua pengguna (termasuk Admin Operator)
- Menyetujui (approve) akun Admin Operator yang melakukan registrasi
- Mengelola data perusahaan
- Memantau proyek di setiap perusahaan
- Melihat dan mengekspor laporan proyek
- Mengakses dashboard monitoring sistem secara keseluruhan

Fitur Super Admin

1. Manajemen User

Fitur ini digunakan untuk mengelola seluruh pengguna yang terdaftar dalam sistem.

Fungsinya:

- Melihat daftar seluruh user
- Menyetujui (approve) akun Admin Operator baru yang mendaftar
- Mengubah role user (mis. Admin Operator, Pegawai)
- Mengedit data user
- Menghapus user

2. Manajemen Perusahaan

Fitur ini digunakan untuk mengelola data perusahaan yang terdaftar dalam sistem.

Fungsinya:

- Melihat daftar perusahaan yang terdaftar
- Menambahkan perusahaan baru
- Mengedit data perusahaan
- Menghapus perusahaan
- Melihat detail perusahaan

Alur Fitur Manajemen Perusahaan

1. Super Admin membuka menu **Manajemen Perusahaan**.
2. Sistem menampilkan daftar perusahaan yang telah terdaftar dalam bentuk tabel.
3. Pada halaman ini Super Admin dapat:
    - Menambahkan perusahaan baru
    - Mengedit data perusahaan
    - Menghapus perusahaan
4. Jika Super Admin mengklik salah satu perusahaan, maka sistem menampilkan halaman detail perusahaan.

Detail Perusahaan

Halaman detail perusahaan menampilkan informasi:

- Nama perusahaan
- Alamat perusahaan
- Kontak perusahaan
- Deskripsi perusahaan
- Daftar proyek perusahaan (dengan ringkasan progress dan status)

Super Admin juga dapat mengedit identitas perusahaan tersebut.

Monitoring Proyek Perusahaan

Pada halaman detail perusahaan, Super Admin dapat melihat monitoring proyek yang ada pada perusahaan tersebut.

Monitoring proyek menampilkan:

- Daftar proyek milik perusahaan
- Data Plan
- Data Actual
- Data Progress
- Status perkembangan proyek

Dengan fitur ini, Super Admin dapat memantau perkembangan setiap proyek yang dijalankan oleh perusahaan tersebut.

3. Laporan

Super Admin dapat melihat laporan proyek dari seluruh perusahaan.

Fungsinya:

- Melihat laporan proyek
- Mengekspor laporan ke PDF
- Mencetak laporan

4. Dashboard

Halaman dashboard menampilkan ringkasan data sistem seperti:

- Total perusahaan
- Total proyek
- Grafik progress proyek
- Grafik perbandingan Plan vs Actual

Alur Penggunaan Sistem oleh Super Admin

1. Login Sistem

    Proses penggunaan dimulai ketika Super Admin membuka halaman login aplikasi.
    - Pada halaman login, Super Admin diminta memasukkan:
        - Email atau Username
        - Password
    - Setelah mengirimkan form, sistem memverifikasi data.
    - Jika data benar, Super Admin diarahkan ke Dashboard.
    - Jika data salah, sistem menampilkan pesan kesalahan dan meminta input yang benar.

2. Dashboard Super Admin

    Setelah login berhasil, Super Admin melihat halaman Dashboard.

    Pada dashboard ditampilkan ringkasan informasi sistem, antara lain:
    - Jumlah perusahaan yang terdaftar
    - Jumlah proyek yang sedang berjalan
    - Jumlah pegawai
    - Grafik perkembangan proyek
    - Grafik perbandingan Plan dan Actual

    Dashboard membantu Super Admin mendapatkan gambaran umum kondisi sistem secara cepat.

3. Manajemen User

    Super Admin membuka menu **Manajemen User** untuk mengelola seluruh pengguna.

    Pada fitur ini tersedia:
    - Melihat daftar seluruh user
    - Melihat akun Admin Operator yang melakukan registrasi
    - Menyetujui (approve) atau mengaktifkan akun Admin Operator
    - Mengedit data user
    - Menghapus user

    Proses ini diperlukan karena akun Admin Operator harus disetujui Super Admin terlebih dahulu sebelum dapat login.

4. Manajemen Perusahaan

    Super Admin membuka menu **Manajemen Perusahaan** untuk melihat dan mengelola perusahaan.

    Di halaman ini, sistem menampilkan daftar perusahaan dalam bentuk tabel.

    Aktivitas yang dapat dilakukan:

    a. Melihat Daftar Perusahaan
    - Melihat tabel yang berisi nama, alamat, kontak, dan status perusahaan.

    b. Menambahkan Perusahaan Baru
    - Super Admin dapat membuat perusahaan baru dengan mengisi:
        - Nama perusahaan
        - Alamat perusahaan
        - Kontak perusahaan
        - Deskripsi perusahaan

    c. Mengedit Data Perusahaan
    - Jika ada perubahan, Super Admin dapat memperbarui informasi perusahaan.

    d. Menghapus Perusahaan
    - Jika perusahaan sudah tidak digunakan, Super Admin dapat menghapusnya.

    e. Melihat Detail Perusahaan
    - Jika mengklik salah satu perusahaan, sistem menampilkan halaman detail.
    - Di halaman detail ditampilkan:
        - Nama perusahaan
        - Alamat perusahaan
        - Kontak perusahaan
        - Deskripsi perusahaan
        - Data pegawai perusahaan
        - **Daftar Proyek** (dengan tombol klik untuk melihat detail setiap proyek)

    f. Monitoring Proyek Perusahaan
    - Saat Super Admin mengklik salah satu proyek di halaman detail perusahaan, sistem menampilkan halaman detail proyek.
    - Pada halaman detail proyek ditampilkan informasi lengkap:
        - Nama proyek
        - Lokasi proyek
        - Status proyek
        - Tanggal mulai dan tanggal berakhir
        - Data Plan (rencana pekerjaan, budget, unit rencana, dll)
        - Data Actual (realisasi pekerjaan, pengeluaran, penjualan, dll)
        - Data Progress (perkembangan pembangunan)
    - Fitur ini membantu Super Admin memantau perkembangan setiap proyek secara detail.

5. Laporan

    Di menu **Laporan**, Super Admin dapat:
    - Melihat laporan proyek dari seluruh perusahaan
    - Melihat perkembangan proyek berdasarkan data Plan, Actual, dan Progress
    - Mencetak laporan proyek
    - Mengunduh laporan dalam bentuk PDF

    Laporan digunakan sebagai bahan evaluasi dan dokumentasi perkembangan proyek perusahaan.
