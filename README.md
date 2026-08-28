# Aplikasi E-Vote (Aplikasi Pemilihan OSIS Online)

Aplikasi e-voting berbasis web yang aman, modern, dan responsif yang dirancang untuk pemilihan OSIS (Organisasi Siswa Intra Sekolah). Aplikasi ini memungkinkan siswa untuk memberikan suara mereka secara aman menggunakan kata sandi satu kali (OTP) yang dihasilkan oleh panitia sekolah, sehingga menjamin integritas dan transparansi pemilihan.

---

## 🚀 Fitur Utama

### 👨‍🎓 Fitur Siswa
* **Autentikasi Aman dengan OTP:** Siswa masuk secara aman menggunakan Nomor Induk Siswa Nasional (NISN) dan token OTP 6 digit sementara yang dibuat oleh admin/operator.
* **Interaksi Surat Suara yang Sederhana:** Tampilan kartu pasangan calon (Paslon) yang bersih, menampilkan foto paslon, nama calon ketua & wakil ketua, serta saklar pilihan.
* **Konfirmasi Pilihan:** Prompt konfirmasi yang terintegrasi (melalui SweetAlert2) untuk mencegah salah klik/pemilihan yang tidak disengaja.
* **Visualisasi Hasil:** Grafik interaktif yang menampilkan hasil perolehan suara setelah panitia mempublikasikan hasilnya.

### 👑 Fitur Administrator / Panitia
* **Manajemen Data Siswa:** Mengelola siswa, kelas, dan tahun akademik.
* **Template Spreadsheet & Impor Massal:** Mengunduh template Excel dinamis yang dilengkapi dropdown kelas otomatis, dan mengimpor ribuan data siswa secara instan.
* **Manajemen Pasangan Calon (Paslon):** Mendaftarkan pasangan calon, mengatur profil, mengunggah foto, dan memperbarui informasi detail paslon.
* **Pembuat Kode OTP:** Menghasilkan kode OTP 6 digit sementara secara instan untuk masing-masing siswa yang belum memilih.
* **Ekspor Berita Acara (DOCX):** Mengonfigurasi parameter laporan dan mengunduh berita acara hasil pemilihan dalam format Microsoft Word (.docx) secara otomatis menggunakan pemroses template.
* **Kontrol Pemilihan Aktif:** Beralih di antara periode pemilihan yang aktif dan mengatur visibilitas grafik hasil suara pada halaman publik.

---

## 🛠 Stack Teknologi

### Backend & Framework
* **Laravel Framework:** Untuk menangani logika backend, perutean (routing), validasi permintaan, dan ORM Eloquent.
* **PHP:** Kompatibel dengan versi 8.2 ke atas.
* **Paket Composer:**
  * `phpoffice/phpspreadsheet` - Digunakan untuk menghasilkan lembar Excel template dan parsing data impor massal siswa.
  * `phpoffice/phpword` - Digunakan untuk memproses template dokumen Word (.docx) dan mengekspor berita acara.

### Database
* **MySQL / MariaDB:** Menyimpan data sekolah, siswa, kelas, paslon, periode akademik, dan surat suara yang bersifat anonim.

### Frontend & Tampilan
* **Template AdminKit:** Kerangka antarmuka yang bersih untuk konsol administrator.
* **Bootstrap 5 & Vanilla CSS:** Desain komponen modular dan penataan gaya kustom.
* **Chart.js:** Pembuatan grafik perolehan suara secara real-time (Pie, Bar, dan Doughnut).
* **SweetAlert2:** Dialog validasi interaktif, konfirmasi pilihan, dan notifikasi popup.
* **DataTables:** Tabel daftar siswa dan kelas yang responsif, dilengkapi pencarian dan penomoran halaman otomatis.

---

## 📂 Peta Struktur Proyek

Silakan merujuk pada dokumen [project_index.md](file:///d:/Webproject/evote/project_index.md) untuk melihat pemetaan rinci file models, views, controllers, dan migrasi database.

---

## 💻 Instalasi & Setup Lokal

### 1. Prasyarat
Pastikan Anda sudah menginstal:
* PHP >= 8.2
* Composer
* Node.js & npm
* MySQL

### 2. Konfigurasi Database & Environment
Salin konfigurasi file environment:
```bash
copy .env.example .env
```
Buka file `.env` dan sesuaikan kredensial koneksi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_evote
DB_USERNAME=root
DB_PASSWORD=password_kamu
```

### 3. Instal Dependensi
```bash
composer install
npm install
```

### 4. Jalankan Migrasi dan Seeder
Jalankan perintah migrasi untuk membuat tabel-tabel di database sekaligus mengisi data pengaturan awal dan data simulasi (termasuk kredensial admin bawaan):
```bash
php artisan migrate:fresh --seed
```

### 5. Hubungkan Storage Publik
Buat tautan simbolis (symlink) folder penyimpanan untuk mengaktifkan pemuatan foto paslon dan template berita acara:
```bash
php artisan storage:link
```

### 6. Jalankan Server Lokal
```bash
npm run dev
```
Secara default, aplikasi akan dapat diakses melalui `http://localhost:8000`.

---

## 🔑 Login Default Admin / Operator
* **URL:** `http://localhost:8000/login/admin`
* **Email/Username:** `admin@smpn9ambon.sch.id`
* **Password:** `password`
