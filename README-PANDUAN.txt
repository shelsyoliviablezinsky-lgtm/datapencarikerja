PANDUAN SIAP KERJA - VERSI PERBAIKAN

Project tetap menggunakan Laravel 13 dan struktur folder datapencarikerja/laravel13awal.

PENTING:
1. ZIP ini tidak menyertakan .env demi keamanan. Setelah ekstrak, salin .env milik project lama ke folder Laravel hasil ekstrak atau atur ulang koneksi database MySQL pada .env.
2. Jangan jalankan migrate:fresh karena akan menghapus data.
3. Backup database sebelum menjalankan migration.

LANGKAH:
1. Ekstrak ZIP.
2. Buka folder datapencarikerja/laravel13awal di VS Code.
3. Pastikan .env mengarah ke database datapencarikerja.
4. Jalankan PowerShell di folder yang memiliki file artisan.
5. Jalankan:
   php artisan optimize:clear
   php artisan migrate
   php artisan storage:link
   php artisan db:seed
   php artisan serve --port=8000

ALUR USER:
Beranda -> Cek NIK -> Buat akun -> Login otomatis -> Isi formulir -> Bukti pendaftaran -> Cetak/Simpan PDF -> tanda tangan Kepala Dusun secara langsung.

ALUR PETUGAS:
Login -> Dashboard Petugas -> Data Pendaftar -> Detail -> Periksa dokumen -> Perbarui status administrasi.

AKUN PETUGAS SEED:
Username: petugas
Password: petugas123
Segera ubah password setelah login pertama kali.

CATATAN:
- Pilihan pelatihan dalam aplikasi merupakan pilihan contoh awal. Cocokkan dengan daftar program resmi yang benar-benar dibuka Disnakertrans.
- Sistem hanya menyediakan ruang tanda tangan pada formulir cetak. Aplikasi tidak membuat atau meniru tanda tangan Kepala Dusun.
- Setelah pemohon mengumpulkan formulir yang telah ditandatangani langsung, petugas memeriksa dokumen dan memperbarui statusnya.
- Fitur Cetak / Simpan PDF menggunakan dialog cetak browser. Pilih printer "Save as PDF" untuk menyimpan sebagai PDF.
