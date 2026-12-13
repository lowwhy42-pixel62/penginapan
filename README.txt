SISTEM INFORMASI PENGINAPAN (PHP Native + MySQL)

Cara menjalankan di XAMPP:
1. Jalankan Apache dan MySQL di XAMPP Control Panel.
2. Salin folder "sistem-penginapan" ke C:\xampp\htdocs\
3. Buka http://localhost/phpmyadmin -> tab Import -> pilih database.sql -> Go
   (database db_penginapan dibuat otomatis, sudah berisi data contoh)
4. Buka http://localhost/sistem-penginapan/
5. Login: admin / admin123   (atau resepsionis / resepsionis123)

Fitur:
- Dashboard: check-in/out, tingkat hunian, revenue, ringkasan booking, status kamar, grafik, aktivitas terbaru, filter periode
- Booking: buat booking (cek bentrok tanggal), konfirmasi, check-in, check-out, batal, hapus
- Kamar: tambah/ubah/hapus, harga, status (check-in otomatis jadi terisi, check-out jadi dibersihkan)
- Tamu: tambah/ubah/hapus/cari

Jika password MySQL root kamu tidak kosong, ubah di config.php.
