# Website PPDB SMK PGRI 2 Ponorogo

Aplikasi pendaftaran peserta didik baru berbasis PHP Native, MySQL, Bootstrap 5, dan JavaScript. Dibuat mengikuti Jobsheet Asesmen Akhir Semester Ganjil MPKK RPL.

## Fitur
- Halaman utama dengan informasi PPDB dan pilihan jurusan RPL/TKJ.
- Form pendaftaran sesuai kolom pada jobsheet.
- Validasi sisi browser (JavaScript) dan sisi server (PHP).
- NISN tepat 10 digit dan unik; nomor HP hanya angka.
- Modal konfirmasi ringkasan data sebelum dikirim.
- Penyimpanan menggunakan PDO prepared statement ke MySQL.
- Halaman hasil pendaftaran.
- Admin: login, dashboard statistik, daftar pendaftar, detail identitas, edit, hapus dengan konfirmasi, pencarian nama/NISN, filter jurusan, statistik RPL/TKJ, unduh CSV yang dapat dibuka Excel, cetak laporan / simpan PDF melalui dialog cetak browser, dan logout.

## Struktur folder
```text
ppdb_sekolah/
├── admin/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   └── pendaftaran.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/
│   ├── app.php
│   └── database.php
├── database/db_ppdb.sql
├── docs/\n│   ├── use-case-diagram.mmd\n│   ├── activity-diagram.mmd\n│   └── flowchart.mmd\n├── includes/
│   ├── footer.php
│   └── header.php
├── proses/daftar.php
├── daftar.php
├── hasil.php
└── index.php
```

## Instalasi di XAMPP
1. Ekstrak folder `ppdb_sekolah` ke `C:\\xampp\\htdocs\\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database/db_ppdb.sql`. Database `db_ppdb` dan tabel akan dibuat otomatis.
5. Periksa `config/database.php`. Pengaturan default XAMPP: host `localhost`, user `root`, password kosong.
6. Buka `http://localhost/ppdb_sekolah/`.

## Login admin
- URL: `http://localhost/ppdb_sekolah/admin/login.php`
- Username: `admin`
- Password: `admin123`

Ganti password default setelah instalasi sebelum aplikasi dipakai sungguhan. Bootstrap dan font menggunakan CDN sehingga koneksi internet dibutuhkan agar tampilannya termuat penuh.

## Pengujian sesuai jobsheet
1. Buka halaman utama.
2. Kirim formulir lengkap dengan NISN 10 digit.
3. Kosongkan nama dan coba kirim; browser menolak.
4. Masukkan NISN bukan 10 digit; browser/server menolak.
5. Pilih jurusan RPL atau TKJ.
6. Tekan tombol konfirmasi; modal ringkasan muncul.
7. Setujui pengiriman; data tersimpan di tabel `pendaftaran`.
8. Coba kirim NISN yang sama; sistem menolak duplikasi.
9. Login admin dan cek data di menu Data Pendaftar.

## Catatan
- Framework Laravel/CodeIgniter tidak digunakan; seluruh backend memakai PHP Native.
- Nama database dan tabel utama mengikuti jobsheet: `db_ppdb` dan `pendaftaran`.
- Admin adalah tambahan di luar fitur minimum jobsheet.

## Dokumen perancangan
Folder `docs/` berisi diagram Use Case, Activity, dan Flowchart dalam format Mermaid (`.mmd`). File dapat dibuka melalui editor yang mendukung Mermaid atau ditempelkan ke Mermaid Live Editor untuk diekspor sebagai gambar.


## Pengaturan sekolah dan program keahlian

- Admin dapat membuka **Kelola Jurusan** untuk menambah, mengubah, mengaktifkan, atau menonaktifkan program keahlian. Jurusan yang sudah dipakai pendaftar tidak dapat dihapus, tetapi dapat dinonaktifkan.
- Admin dapat membuka **Identitas Sekolah** untuk mengganti nama sekolah dan mengunggah logo PNG/JPG/WEBP (maksimal 2 MB).
- Jurusan awal: RPL, TKJ, dan DKV (Desain Komunikasi Visual).
- Tabel `jurusan` dan `pengaturan` dibuat otomatis saat aplikasi terhubung ke database. Database lama tidak perlu dihapus atau diimpor ulang.
