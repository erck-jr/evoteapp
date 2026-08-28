# Indeks Proyek & Peta Arsitektur: E-Vote App

Dokumen ini menyediakan indeks komprehensif dari aplikasi E-Vote, memetakan struktur database, route, controller, middleware, dan file view. Dokumen ini berfungsi sebagai referensi cepat untuk proses refactoring, perbaikan bug, atau pengembangan fitur di masa mendatang.

---

## 1. Peta Skema Database

| Nama Tabel | Primary Key | Kolom Kunci / Kolom Penting | Deskripsi | Model Terkait |
| :--- | :--- | :--- | :--- | :--- |
| **`users`** | `id` | `name`, `username` (format email), `password`, `role`, `nisn`, `remember_token`, `timestamps` | Akun Admin/Operator. | [User](file:///d:/Webproject/evote/app/Models/User.php) |
| **`siswa`** | `id` | `nisn` (unik), `nama`, `jenis_kelamin` (L/P), `id_kelas`, `otp_code`, `otp_expires_at`, `has_voted` | Database siswa beserta token OTP login dan status voting. | [Siswa](file:///d:/Webproject/evote/app/Models/Siswa.php) |
| **`kelas`** | `id` | `nama`, `tingkat` | Konfigurasi kelas (misal: X IPA 1, XII). | [Kelas](file:///d:/Webproject/evote/app/Models/Kelas.php) |
| **`periods`** | `id` | `tapel` (misal: 2025/2026), `is_active` (boolean) | Periode tahun pelajaran untuk sesi voting yang aktif. | [Period](file:///d:/Webproject/evote/app/Models/Period.php) |
| **`paslon`** | `id` | `no_urut`, `id_siswa_ketua`, `id_siswa_wakil`, `gambar_paslon`, `visi_misi`, `periode_paslon` | Pasangan calon ketua dan wakil ketua OSIS. | [Paslon](file:///d:/Webproject/evote/app/Models/Paslon.php) |
| **`vote`** | `id` | `nisn` (pemilih), `id_paslon` (pilihan), `id_period` | Surat suara terenkripsi/terkait secara anonim ke NISN dan periode pemilihan. | [Vote](file:///d:/Webproject/evote/app/Models/Vote.php) |
| **`berita_acara`**| `id` | `nomor`, `tanggal`, `waktu_mulai`, `waktu_selesai`, `tempat_pemilihan`, `nama_ttd`, `jabatan_ttd`, `nip_ttd`, `template` | Parameter berita acara dan nama file template dokumen Word. | [BeritaAcara](file:///d:/Webproject/evote/app/Models/BeritaAcara.php) |
| **`data_sekolah`**| `id` | `npsn`, `nama_sekolah`, `alamat`, `nama_kepsek`, `nip_kepsek`, `logo_sekolah`, `show_hasil`, `kota` | Pengaturan umum instansi sekolah dan konfigurasi aplikasi. | [DataSekolah](file:///d:/Webproject/evote/app/Models/DataSekolah.php) |

---

## 2. Peta Rute / Routing (`routes/web.php`)

Semua rute web didefinisikan dalam [`routes/web.php`](file:///d:/Webproject/evote/routes/web.php).

### Rute Publik
* **`GET /`** &rarr; `HomeController@index` (Halaman utama publik, penampilan grafik).
* **`GET /login`** &rarr; Menangani pengalihan halaman berdasarkan status login pengguna saat ini.

### Rute Autentikasi
* **Login Siswa:**
  * **`GET /login/siswa`** &rarr; `AuthController@showSiswaLoginForm` (`siswa.login`).
  * **`POST /login/siswa/verify-otp`** &rarr; `AuthController@verifyOtp` (`siswa.verify.otp`).
* **Login Admin:**
  * **`GET /login/admin`** &rarr; `AuthController@showAdminLoginForm` (`admin.login.form`).
  * **`POST /login/admin`** &rarr; `AuthController@loginAdmin` (`admin.login`).
* **Logout Bersama:**
  * **`POST /logout`** &rarr; `AuthController@logout` (`logout`).

### Panel Manajemen Admin (Awalan: `admin`, Middleware: `auth` & `AdminMiddleware`)
* **`GET /admin/dashboard`** &rarr; `DashboardController@home` (`admin.dashboard`).
* **`GET /admin/otp/{nisn}`** &rarr; `AuthController@getOtp` (`admin.getOTP`).
* **Resource Kelas:**
  * **`GET /admin/kelas`**, **`POST /admin/kelas`**, **`DELETE /admin/kelas/{id}`** &rarr; resource `KelasController`.
* **Resource Siswa:**
  * **`GET /admin/siswa`**, **`POST /admin/siswa`**, **`DELETE /admin/siswa/{id}`** &rarr; resource `SiswaController`.
  * **`GET /admin/siswa/template`** &rarr; `SiswaController@downloadTemplate` (`admin.siswa.template`).
  * **`POST /admin/siswa/import`** &rarr; `SiswaController@importBulkSiswa` (`admin.siswa.import`).
* **Resource Periode:**
  * **`GET /admin/periods`**, **`POST /admin/periods`**, **`DELETE /admin/periods/{id}`** &rarr; resource `PeriodController`.
* **Resource Paslon:**
  * **`GET/POST/PUT/DELETE /admin/paslon`** &rarr; resource `PaslonController`.
* **Pengaturan & Profil:**
  * **`GET /admin/pengaturan`** &rarr; `SettingController@index` (Pengaturan Profil Sekolah).
  * **`PUT /admin/pengaturan`** &rarr; `SettingController@update` (Simpan Perubahan Profil Sekolah).
  * **`GET /admin/user`** &rarr; `SettingController@user` (Pengaturan Kredensial Operator & Status Pengumuman).
  * **`PUT /admin/user`** &rarr; `SettingController@updateUser` (Update profil/password admin).
  * **`PUT /admin/user/pengumuman`** &rarr; `SettingController@setPengumuman` (Ubah status publikasi grafik hasil suara).
* **Hasil Pemilihan:**
  * **`GET /admin/votes`** &rarr; `VoteController@index` (Daftar pemilih, tombol generate OTP, dan grafik suara langsung).
* **Berita Acara (BA):**
  * **`GET /admin/ba`** &rarr; `BeritaAcaraController@index` (Lihat parameter berita acara).
  * **`PUT /admin/ba`** &rarr; `BeritaAcaraController@update` (Update parameter berita acara).
  * **`POST /admin/ba/template`** &rarr; `BeritaAcaraController@uploadTemplate` (Unggah template berita acara .docx).
  * **`GET /admin/ba/download/{id}`** &rarr; `BeritaAcaraController@downloadWord` (Menghasilkan dan mengunduh berita acara format Word).

### Area Siswa (Awalan: `siswa`, Middleware: `SiswaMiddleware`)
* **`GET /siswa/dashboard`** &rarr; `Siswa\DashboardController@home` (`siswa.dashboard`).
* **`GET /siswa/votes`** &rarr; `Siswa\DashboardController@startVote` (`siswa.votes`).
* **`POST /siswa/votes`** &rarr; `Siswa\DashboardController@saveVote` (`siswa.votes.save`).

---

## 3. Struktur Direktori Controller

Semua controller terletak di folder [`app/Http/Controllers`](file:///d:/Webproject/evote/app/Http/Controllers).

* [`AuthController.php`](file:///d:/Webproject/evote/app/Http/Controllers/AuthController.php): Mengontrol proses masuk (login) siswa & admin, pengalihan session, serta pembuatan OTP (AJAX).
* [`HomeController.php`](file:///d:/Webproject/evote/app/Http/Controllers/HomeController.php): Mengatur data statistik yang ditampilkan pada halaman beranda utama publik.
* **`Admin/`**
  * [`BeritaAcaraController.php`](file:///d:/Webproject/evote/app/Http/Controllers/Admin/BeritaAcaraController.php): Mengatur unggahan file template, parameter penandatanganan, dan kompilasi laporan Word berita acara.
  * [`DashboardController.php`](file:///d:/Webproject/evote/app/Http/Controllers/Admin/DashboardController.php): Mengumpulkan total siswa, persentase keikutsertaan, dan grafik perolehan untuk dashboard admin.
  * [`KelasController.php`](file:///d:/Webproject/evote/app/Http/Controllers/Admin/KelasController.php): Operasi tambah, update, dan hapus grup kelas.
  * [`PaslonController.php`](file:///d:/Webproject/evote/app/Http/Controllers/Admin/PaslonController.php): CRUD pasangan calon, validasi ketua-wakil ganda, serta unggahan foto paslon.
  * [`PeriodController.php`](file:///d:/Webproject/evote/app/Http/Controllers/Admin/PeriodController.php): Menentukan periode tahun pelajaran yang sedang aktif.
  * [`SettingController.php`](file:///d:/Webproject/evote/app/Http/Controllers/Admin/SettingController.php): Update identitas sekolah, logo sekolah, serta pengaturan visibilitas hasil suara publik.
  * [`SiswaController.php`](file:///d:/Webproject/evote/app/Http/Controllers/Admin/SiswaController.php): CRUD siswa secara manual, pembuatan spreadsheet template dengan dropdown otomatis, dan parsing file Excel untuk impor massal.
  * [`VoteController.php`](file:///d:/Webproject/evote/app/Http/Controllers/Admin/VoteController.php): Menampilkan detail log keikutsertaan siswa beserta modal waktu pemilihan.
* **`Siswa/`**
  * [`DashboardController.php`](file:///d:/Webproject/evote/app/Http/Controllers/Siswa/DashboardController.php): Mengatur alur pemilu bagi siswa yang sedang login dan penyimpanan pilihan secara aman.

---

## 4. Peta Middleware

* **`auth`**: Middleware autentikasi bawaan Laravel. Memastikan pengguna admin telah login.
* **[`AdminMiddleware.php`](file:///d:/Webproject/evote/app/Http/Middleware/AdminMiddleware.php)**: Middleware kustom untuk melakukan pemeriksaan `Auth::check()`.
* **[`SiswaMiddleware.php`](file:///d:/Webproject/evote/app/Http/Middleware/SiswaMiddleware.php)**: Middleware kustom untuk memastikan bahwa session pemilih berisi kunci `siswa_nisn` yang sah.

---

## 5. Peta File View (`resources/views`)

* **`layouts/`**
  * [`app.blade.php`](file:///d:/Webproject/evote/resources/views/layouts/app.blade.php): Layout pembungkus utama halaman dalam.
  * [`auth.blade.php`](file:///d:/Webproject/evote/resources/views/layouts/auth.blade.php): Layout pembungkus halaman login.
  * **`partials/`**
    * [`head.blade.php`](file:///d:/Webproject/evote/resources/views/layouts/partials/head.blade.php): Deklarasi tag head, metadata SEO, CDN pustaka CSS dan font.
    * [`navbar.blade.php`](file:///d:/Webproject/evote/resources/views/layouts/partials/navbar.blade.php): Menu navigasi atas yang responsif.
    * [`sidebar.blade.php`](file:///d:/Webproject/evote/resources/views/layouts/partials/sidebar.blade.php): Menu samping panel navigasi admin.
    * [`footer.blade.php`](file:///d:/Webproject/evote/resources/views/layouts/partials/footer.blade.php): Hak cipta footer halaman.
    * [`scripts.blade.php`](file:///d:/Webproject/evote/resources/views/layouts/partials/scripts.blade.php): Pemanggilan jQuery, SweetAlert2, DataTables, dan konfigurasi popup notifikasi global.
* **`auth/`**
  * [`login.blade.php`](file:///d:/Webproject/evote/resources/views/auth/login.blade.php): Form login untuk admin/operator sekolah.
  * [`siswa-login.blade.php`](file:///d:/Webproject/evote/resources/views/auth/siswa-login.blade.php): Form login siswa berbasis input NISN & OTP.
  * [`otp.blade.php`](file:///d:/Webproject/evote/resources/views/auth/otp.blade.php): Halaman draft verifikasi OTP (tidak digunakan).
* **`admin/`**
  * [`dashboard.blade.php`](file:///d:/Webproject/evote/resources/views/admin/dashboard.blade.php): Statistik cepat dan grafik sementara hasil pemilu.
  * **`ba/`** &rarr; [`index.blade.php`](file:///d:/Webproject/evote/resources/views/admin/ba/index.blade.php): Panel pengaturan data penandatanganan dan tombol unduh dokumen berita acara hasil suara.
  * **`kelas/`** &rarr; [`index.blade.php`](file:///d:/Webproject/evote/resources/views/admin/kelas/index.blade.php): Tabel master data kelas dan modal edit data kelas.
  * **`paslon/`**
    * [`index.blade.php`](file:///d:/Webproject/evote/resources/views/admin/paslon/index.blade.php): Tabel daftar pasangan calon ketua & wakil.
    * [`create.blade.php`](file:///d:/Webproject/evote/resources/views/admin/paslon/create.blade.php): Form penambahan pasangan calon baru.
    * [`edit.blade.php`](file:///d:/Webproject/evote/resources/views/admin/paslon/edit.blade.php): Form edit data pasangan calon.
    * [`form.blade.php`](file:///d:/Webproject/evote/resources/views/admin/paslon/form.blade.php): Template input data paslon yang dipakai bersama (reuse).
  * **`periods/`** &rarr; [`index.blade.php`](file:///d:/Webproject/evote/resources/views/admin/periods/index.blade.php): Tabel tahun pelajaran/periode pemilu dan kontrol pengaktifannya.
  * **`settings/`** &rarr; [`index.blade.php`](file:///d:/Webproject/evote/resources/views/admin/settings/index.blade.php): Form pengaturan profil sekolah dan unggah logo sekolah.
  * **`users/`** &rarr; [`index.blade.php`](file:///d:/Webproject/evote/resources/views/admin/users/index.blade.php): Form update profil admin (username/password) dan toggle saklar publikasi pengumuman hasil.
  * **`votes/`** &rarr; [`index.blade.php`](file:///d:/Webproject/evote/resources/views/admin/votes/index.blade.php): Tabel pemantauan status memilih siswa, AJAX generate OTP, dan grafik suara langsung.
* **`siswa/`**
  * [`dashboard.blade.php`](file:///d:/Webproject/evote/resources/views/siswa/dashboard.blade.php): Status keterpilihan siswa login beserta link mulai memilih.
  * **`votes/`** &rarr; [`index.blade.php`](file:///d:/Webproject/evote/resources/views/siswa/votes/index.blade.php): Tampilan kartu surat suara pemilu siswa untuk memilih calon paslon ketua/wakil.

---

## 6. Helpers Kustom

* [`app/Helpers/helpers.php`](file:///d:/Webproject/evote/app/Helpers/helpers.php): Berisi deklarasi fungsi pembantu global seperti `getDataSekolah($key)` dan `getSiswa($nisn)` yang dapat langsung dipanggil di controller atau view.
