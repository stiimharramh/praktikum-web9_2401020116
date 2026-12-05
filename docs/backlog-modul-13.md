1. Backlog Praktik Modul 14
No.	Langkah praktik	Bukti selesai
1	Membuat validasi input cari maksimal 100 karakter dan memastikan kategori_id merupakan kategori yang tersedia.	Input salah ditolak dan input benar diterima.
2	Mengubah BukuController@index agar dapat memfilter buku berdasarkan judul menggunakan Eloquent.	Pencarian Laravel hanya menampilkan buku BK002.
3	Menambahkan form pencarian dan filter kategori pada halaman daftar buku di Blade.	Form pencarian tampil dan hasilnya sesuai kata kunci atau kategori.
4	Memastikan tampilan dan hak akses tetap dibedakan berdasarkan peran admin dan pembaca.	Admin melihat aksi pengelolaan buku, sedangkan pembaca tidak.
5	Melakukan pengujian, mencatat hasil, melakukan commit, dan menyusun laporan.	Matriks pengujian terisi, issue selesai, serta tersedia riwayat Git dan bukti browser asli.

2. Kriteria Penerimaan
No.	Skenario	Kriteria penerimaan
1	Pencarian judul oleh pembaca	Diberikan akun pembaca dan data buku BK001 serta BK002. Ketika pembaca membuka /buku?cari=Laravel, sistem hanya menampilkan BK002 dan tidak menampilkan kolom Aksi.
2	Filter kategori	Ketika pengguna memilih kategori Pemrograman, sistem menampilkan buku BK001 dan BK002 sesuai data pada modul.
3	Input pencarian kosong	Ketika pengguna membuka /buku tanpa mengisi kata kunci, sistem menampilkan daftar buku tanpa menerapkan filter judul.
4	Validasi input pencarian	Ketika pengguna memasukkan kata kunci lebih dari 100 karakter, sistem menolak input tersebut dan menampilkan pesan validasi.
5	Akses halaman tambah buku	Ketika pembaca mencoba membuka /buku/create, sistem menolak akses dan memberikan respons 403.
6	Akses fungsi pengelolaan buku	Ketika pembaca mencoba menjalankan tambah, ubah, atau hapus buku melalui URL secara langsung, sistem tetap menolak akses. Admin tetap dapat melakukan pengelolaan buku.

3. Rencana Repository
- Repository tetap menggunakan repository individu dari Modul 12.
- Branch utama dipertahankan dalam kondisi bekerja.
- Branch praktik/filter-buku dibuat pada Modul 14.
- Perubahan implementasi direncanakan pada BukuController@index, tampilan resources/views/buku/index.blade.php, pengujian, dan dokumentasi.