# RANCANGAN PRAKTIK APLIKASI TERINTEGRASI – MODUL 13

## 1. Lembar Kebutuhan Pengguna

### A. Admin (Petugas Laboratorium)

| Aspek | Keterangan |
|---|---|
| Pengguna | Admin |
| Permasalahan | Daftar buku sulit ditelusuri ketika jumlah buku bertambah. |
| Kebutuhan | Admin membutuhkan fitur pencarian buku berdasarkan judul dan filter berdasarkan kategori. |
| Hak akses | Login, melihat daftar buku, mencari buku, memfilter kategori, menambah, mengubah, dan menghapus buku. |
| Hasil yang diharapkan | Admin dapat menemukan dan mengelola data buku dengan mudah. |

### B. Pembaca (Mahasiswa)

| Aspek | Keterangan |
|---|---|
| Pengguna | Pembaca |
| Permasalahan | Pembaca membutuhkan cara yang lebih cepat untuk menemukan buku yang dicari. |
| Kebutuhan | Pembaca membutuhkan fitur pencarian berdasarkan judul dan filter berdasarkan kategori. |
| Hak akses | Login, melihat daftar buku, mencari buku, dan memfilter kategori. |
| Hasil yang diharapkan | Pembaca dapat menemukan buku tanpa mengubah data katalog. |

## 2. Matriks Hak Akses

| Fitur | Admin | Pembaca |
|---|---|---|
| Login | Ya | Ya |
| Logout | Ya | Ya |
| Melihat daftar buku | Ya | Ya |
| Mencari buku berdasarkan judul | Ya | Ya |
| Filter berdasarkan kategori | Ya | Ya |
| Menambah buku | Ya | Tidak |
| Mengubah buku | Ya | Tidak |
| Menghapus buku | Ya | Tidak |

**Kriteria penerimaan hak akses:**
- Admin dapat melakukan pengelolaan data buku.
- Pembaca hanya dapat melihat dan mencari buku.
- Pembaca yang mencoba mengakses halaman pengelolaan buku secara langsung mendapatkan respons 403.

## 3. Skema Basis Data

Rancangan menggunakan tiga tabel yang sudah tersedia pada aplikasi Modul 12.

### A. Tabel users

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary Key |
| name | VARCHAR | Nama pengguna |
| email | VARCHAR | Email unik |
| password | VARCHAR | Password yang di-hash |
| role | VARCHAR | Peran admin atau pembaca |

### B. Tabel kategoris

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary Key |
| nama | VARCHAR | Nama kategori, harus unik |

### C. Tabel bukus

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id | BIGINT | Primary Key |
| kode | VARCHAR | Kode buku, harus unik |
| judul | VARCHAR | Judul buku |
| kategori_id | BIGINT | Foreign Key ke kategoris.id |

### Relasi Antar Tabel

- Satu kategori dapat memiliki banyak buku.
- Setiap buku terhubung dengan satu kategori melalui `kategori_id`.
- Tabel `users` menyimpan akun dan peran pengguna aplikasi.

## 4. Alur MVC Pencarian Buku

| No. | Tahapan | Komponen | Proses |
|---|---|---|---|
| 1 | Pengguna memasukkan kata kunci | Browser | Pembaca memasukkan kata kunci Laravel pada form pencarian. |
| 2 | Permintaan dikirim | Route GET `/buku` | Sistem menerima parameter `cari=Laravel`. |
| 3 | Permintaan diproses | `BukuController@index` | Controller menerima dan memvalidasi parameter pencarian. |
| 4 | Data dicari | Model Buku | Eloquent melakukan pencarian judul buku dan mengambil relasi kategori. |
| 5 | Hasil ditampilkan | `resources/views/buku/index.blade.php` | Sistem menampilkan hasil pencarian dalam tabel. |
| 6 | Hak akses diperiksa | Middleware dan Gate | Pembaca tidak diberikan akses ke halaman pengelolaan buku. |

### Contoh Skenario

- Pengguna membuka halaman `/buku`.
- Pengguna memasukkan kata kunci `Laravel`.
- Browser mengirim permintaan `GET /buku?cari=Laravel`.
- `BukuController@index` memproses permintaan.
- Model Buku mencari data yang sesuai.
- Sistem menampilkan hasil berupa BK002 – Belajar Laravel.

**Hasil yang diharapkan:** hanya buku BK002 yang ditampilkan dan pembaca tidak melihat kolom Aksi.

## 5. Use Case

| Aktor | Use Case |
|---|---|
| Admin | Login, logout, melihat buku, mencari buku, filter kategori, menambah buku, mengubah buku, dan menghapus buku. |
| Pembaca | Login, logout, melihat buku, mencari buku, dan filter kategori. |

