# Website SMA IT Putri Abuhurairah Mataram 2027

## Paket
Website publik PHP responsif, database MySQL, koneksi PDO, setup admin pertama, login, panel berita dan agenda.

## Instalasi hosting
1. Buat database dan user database melalui panel hosting, lalu beri hak akses.
2. Pilih database tersebut di phpMyAdmin dan import `database.sql` (skrip tidak membuat database).
3. Salin `config.example.php` menjadi `config.php`, lalu isi host, nama database, username dan password database. Isi `base_url` jika dipasang di subfolder.
4. Unggah semua file/folder ke `public_html` atau folder domain.
5. Buka `/setup.php`, buat admin dengan password minimal 12 karakter.
6. Setelah berhasil, segera hapus `setup.php`. Login admin di `/admin/login.php`.

Panel admin mengelola berita dan agenda. Galeri masih berupa tabel database, halaman pengelolaan galeri belum termasuk paket ini. Pastikan konten, kontak, program, dan info PPDB telah diverifikasi sekolah sebelum tayang. Gunakan HTTPS dan backup rutin. Paket ini belum termasuk e-rapor, transaksi, atau PPDB dengan upload berkas.
