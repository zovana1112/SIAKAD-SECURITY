SIAKAD SECURITY - PAKET SOURCE CODE
===================================

PERSYARATAN
- Windows 10/11
- XAMPP dengan PHP 8.2 atau lebih baru
- Composer 2
- VS Code
- Ekstensi PHP: pdo_mysql, mbstring, openssl, fileinfo, tokenizer, xml, ctype, json

CARA PASANG (IKUTI BERURUTAN)
1. Ekstrak folder SIAKAD_SECURITY ke:
   C:\xampp\htdocs\SIAKAD_SECURITY

2. Buka XAMPP Control Panel, klik Start pada Apache dan MySQL.

3. Buka phpMyAdmin:
   http://localhost/phpmyadmin
   Buat database baru bernama db_mahasiswa dengan collation utf8mb4_unicode_ci.
   (Database boleh kosong; tabel akan dibuat otomatis oleh migration.)

4. Buka folder SIAKAD_SECURITY di VS Code.
   Pilih Terminal > New Terminal.

5. Pastikan terminal berada di folder proyek, lalu jalankan:
   composer install

6. Salin file environment:
   copy .env.example .env

7. Buat APP_KEY:
   php artisan key:generate

8. Buat tabel database otomatis:
   php artisan migrate --seed

9. Buat tautan folder foto:
   php artisan storage:link

10. Jalankan aplikasi:
    php artisan serve

11. Buka browser:
    http://127.0.0.1:8000

LOGIN ADMIN AWAL
Email    : admin@siakad.test
Password : password

PENTING:
- Segera ubah password admin setelah login pertama sebelum aplikasi dipakai sungguhan.
- Jangan mengunggah file .env ke GitHub.
- Jangan gunakan APP_DEBUG=true pada server produksi.
- Aplikasi ini memakai CDN Bootstrap dan Google Fonts; tampilan CDN memerlukan internet.
- Password awal dibuat oleh seeder. Seeder dapat dijalankan ulang tanpa membuat akun admin ganda.

LIMA PERTAHANAN KEAMANAN SESUAI PDF
1. Strict Input Validation & Mass Assignment Guard:
   Form Request, regex NIM/nama, whitelist program studi, batas angkatan,
   validasi MIME/dimensi/ukuran foto, dan $fillable.
2. Mitigasi Stored XSS:
   Blade memakai {{ }} (auto-escaping), tidak memakai {!! !!} untuk input pengguna.
3. Proteksi SQL Injection:
   Pencarian memakai Eloquent where/LIKE dengan parameter binding.
4. Proteksi CSRF:
   Form POST/PUT/DELETE memakai @csrf dan @method; middleware CSRF Laravel aktif.
5. HTTP Security Headers:
   Middleware memasang X-Frame-Options, X-Content-Type-Options,
   Referrer-Policy, Permissions-Policy, CSP, serta HSTS saat HTTPS produksi.

CATATAN PENGUJIAN
Lakukan pengujian hanya pada aplikasi lokal milik sendiri.
- Stored XSS: masukkan <img src=x onerror=alert(document.cookie)> pada Catatan/Bio.
  Hasil aman: teks tampil sebagai teks, tidak muncul popup.
- SQL Injection: cari dengan ' UNION SELECT 1,2,3,4,5,6,7 -- -
  Hasil aman: dianggap kata pencarian biasa, tidak membocorkan data.
- CSRF Bypass: kirim DELETE tanpa token dari halaman uji eksternal.
  Hasil aman: Laravel menolak dengan HTTP 419.
- File Upload Spoofing: ubah shell.php menjadi shell.jpg dan coba unggah.
  Hasil aman: validasi gambar/MIME menolak.
- Header Inspection: F12 > Network > dokumen utama > Response Headers.
  Periksa X-Frame-Options, X-Content-Type-Options, Content-Security-Policy.

TROUBLESHOOTING
- Jika "composer is not recognized": instal Composer, lalu tutup dan buka ulang VS Code.
- Jika pdo_mysql tidak aktif: buka C:\xampp\php\php.ini, aktifkan extension=pdo_mysql
  (hapus tanda ; di depannya), restart Apache dan buka terminal baru.
- Jika database connection refused: pastikan MySQL XAMPP sudah Start.
- Jika tabel belum ada: jalankan php artisan migrate --seed.
- Jika foto tidak tampil: jalankan php artisan storage:link.
- Jika port 8000 dipakai: php artisan serve --port=8080 lalu buka http://127.0.0.1:8080.
