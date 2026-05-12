# e-PJLP (Sistem Informasi Kinerja Penyedia Jasa Lainnya Perorangan)

e-PJLP adalah sistem informasi berbasis web yang dikembangkan menggunakan **CodeIgniter 4** untuk memfasilitasi pelaporan, pemantauan, dan verifikasi kinerja harian/bulanan dari pegawai Penyedia Jasa Lainnya Perorangan (PJLP). 

Aplikasi ini menyederhanakan alur birokrasi dalam pembuatan Laporan Kinerja, serta memudahkan verifikator dalam memeriksa dan menyetujui laporan secara digital.

## 🚀 Fitur Utama

- **Manajemen Laporan Kinerja**: Pegawai dapat mencatat kinerja harian beserta unggahan bukti dukung (gambar).
- **Kompresi Gambar Otomatis**: Bukti dukung berupa gambar (JPG/PNG) akan dikompresi dan dikonversi secara otomatis ke format WebP di sisi server untuk menghemat ruang penyimpanan server.
- **Cetak Laporan Kinerja (PDF)**: Laporan kinerja bulanan dapat diekspor ke dalam format PDF yang rapi (menggunakan DomPDF), dilengkapi dengan fitur filter rentang waktu berdasarkan tanggal, bulan, dan tahun.
- **Tanda Tangan Digital**: Laporan yang telah diverifikasi dan disetujui oleh atasan (verifikator) secara otomatis akan membubuhkan paraf / tanda tangan digital pada hasil cetak PDF.
- **Manajemen Dispensasi / Izin**: Pengajuan dan rekapitulasi riwayat dispensasi atau izin pegawai.
- **Dashboard Pemantauan**: Ringkasan visual data kinerja pegawai dan status persetujuan laporan.
- **Manajemen Pengguna & Hak Akses**: Pengelolaan akun secara dinamis dengan pembagian peran (Admin, Verifikator, Pegawai).

## 🛠️ Teknologi yang Digunakan

- **Framework Backend**: [CodeIgniter 4](https://codeigniter.com/) (PHP 8.1+)
- **Database**: MySQL / MariaDB
- **Library PDF**: [DomPDF](https://github.com/dompdf/dompdf)
- **Frontend**: HTML5, CSS3, JavaScript

## 📦 Persyaratan Server (Server Requirements)

Pastikan server (hosting/VPS/localhost) Anda memenuhi persyaratan minimum berikut:
- PHP versi 8.1 atau lebih baru.
- Ekstensi PHP yang wajib diaktifkan:
  - `intl`
  - `mbstring`
  - `json`
  - `mysqlnd`
  - `libcurl`
  - `gd` atau `imagick` (wajib untuk fitur pemrosesan gambar dan konversi WebP)

## ⚙️ Cara Instalasi (Setup & Installation)

1. **Clone atau Ekstrak** repositori/source code ini ke dalam direktori server lokal Anda (misalnya `htdocs` untuk XAMPP, atau `www` untuk Laragon).
2. Buka terminal/command prompt pada direktori proyek tersebut, lalu jalankan perintah instalasi dependensi Composer:
   ```bash
   composer install
   ```
3. Ubah nama file `env` bawaan menjadi `.env`.
4. Buka file `.env` menggunakan *code editor* dan sesuaikan konfigurasi berikut:
   - Aktifkan mode *development* untuk mempermudah *debugging* (opsional):
     ```env
     CI_ENVIRONMENT = development
     ```
   - Atur URL aplikasi Anda:
     ```env
     app.baseURL = 'http://localhost/codeigniter/e-pjlp/public/' 
     # Atau http://localhost:8080 jika menggunakan php spark serve
     ```
   - Atur koneksi *Database*:
     ```env
     database.default.hostname = localhost
     database.default.database = nama_database_epjlp
     database.default.username = root
     database.default.password = 
     database.default.DBDriver = MySQLi
     ```
5. **Jalankan Migrasi Database** (jika skema disediakan melalui migrasi CI4):
   ```bash
   php spark migrate
   ```
6. **Jalankan Aplikasi**:
   Jika menggunakan server *development* bawaan CI4, ketikkan perintah berikut di terminal:
   ```bash
   php spark serve
   ```
   Aplikasi siap diakses melalui browser pada alamat `http://localhost:8080`.

## 🔒 Standar Keamanan

Aplikasi ini mengimplementasikan lapisan keamanan yang dianjurkan oleh CodeIgniter 4:
- **CSRF Protection**: Melindungi seluruh form dari serangan *Cross-Site Request Forgery*.
- **XSS Filtering**: Pembersihan input otomatis pada tampilan data untuk mencegah injeksi skrip berbahaya (*Cross-Site Scripting*).
- **Query Builder**: Semua kueri database menggunakan parameter *binding* yang aman terhadap eksploitasi *SQL Injection*.
- **Validasi Input**: Validasi ketat di sisi server untuk setiap file unggahan (ukuran, format, dan ekstensi file gambar).

## 📄 Lisensi

Sistem ini bersifat eksklusif dikembangkan untuk kebutuhan internal instansi dalam rangka pengelolaan evaluasi kinerja PJLP. Penggunaan, modifikasi, dan distribusi tunduk pada kebijakan hak cipta yang berlaku di instansi terkait.
creted by Rahmad Diva
# E-Pjlp
