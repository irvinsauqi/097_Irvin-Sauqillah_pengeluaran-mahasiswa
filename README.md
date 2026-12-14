# Aplikasi Pencatatan Pengeluaran Mahasiswa

UAS Pemrograman CMS — Program Studi Pendidikan Informatika, Universitas Trunojoyo Madura.
Irvin Sauqillah (NIM 240631100097), Kelas 5C.

Aplikasi web sederhana untuk mencatat pengeluaran mahasiswa dalam satu program studi
(Pendidikan Informatika). Data tersusun berjenjang:

```
angkatan -> kelas -> mahasiswa -> pengeluaran
```

Setiap pengeluaran mencatat **tanggal, kategori, keterangan, dan nominal**.
Kategori: Makan, Transportasi, Kuliah, Kos, Hiburan, Lainnya.
Seluruh nama dan NIM pada data awal adalah **data contoh (dummy/fiktif)**,
bukan data pribadi orang lain.

## Teknologi

- CodeIgniter 3 (PHP, pola Model–View–Controller)
- MySQL/MariaDB
- HTML, CSS, dan Bootstrap 5.3.3 (dibundel lokal di `assets/`, jadi tetap jalan tanpa internet)

## Cara Menjalankan (Laragon)

1. Salin folder `pengeluaran-mahasiswa` ke `C:\laragon\www\pengeluaran-mahasiswa`.
2. Nyalakan Laragon (Apache dan MySQL).
3. Impor `database.sql`:
   - **phpMyAdmin**: buka phpMyAdmin, pilih menu *Import*, pilih berkas `database.sql`,
     lalu klik *Import*. Database `pengeluaran_mahasiswa` akan dibuat otomatis
     (berkas SQL sudah berisi `CREATE DATABASE`), jadi tidak perlu membuat database dulu.
   - **Baris perintah**: `mysql -u root < database.sql`
4. Buka `http://localhost/pengeluaran-mahasiswa/`.

## Konfigurasi Database

Ada di `application/config/database.php`. Nilai bawaan untuk Laragon:

- hostname: `localhost`
- username: `root`
- password: kosong
- database: `pengeluaran_mahasiswa`
- dbdriver: `mysqli`

Bila folder aplikasi atau alamatnya berbeda, ubah `base_url`
di `application/config/config.php`.

## Struktur Tabel

| Tabel | Kolom | Keterangan |
|---|---|---|
| `angkatan` | `id` (PK), `tahun` (unik) | Tahun angkatan |
| `kelas` | `id` (PK), `angkatan_id` (FK), `nama_kelas` | Kelas di dalam satu angkatan |
| `mahasiswa` | `id` (PK), `kelas_id` (FK), `nim` (unik), `nama` | Mahasiswa di dalam satu kelas |
| `pengeluaran` | `id` (PK), `mahasiswa_id` (FK), `tanggal`, `kategori`, `keterangan`, `nominal` | Catatan pengeluaran |

Foreign key memakai `ON DELETE CASCADE`, jadi menghapus angkatan ikut menghapus
kelas, mahasiswa, dan pengeluaran di bawahnya.

## Alur MVC (untuk penjelasan saat demonstrasi)

- **Controller** (`application/controllers/`) menerima permintaan dari URL, memeriksa
  validasi form, memanggil model, lalu memilih view. Berkasnya: `Beranda.php`,
  `Angkatan.php`, `Kelas.php`, `Mahasiswa.php`, `Pengeluaran.php`.
  Tiap controller data mengikuti pola proyek Perpustakaan di kelas: `index()` (daftar),
  `tambah()` (form kosong), `simpan()`, `edit($id)`, `update($id)`, `hapus($id)`,
  serta `_data_form()` untuk mengambil isi form dan `_aturan()` untuk validasi.
- **Model** (`application/models/`) adalah satu-satunya bagian yang berbicara dengan
  database MySQL lewat Query Builder CodeIgniter. Berkasnya: `Angkatan_model.php`,
  `Kelas_model.php`, `Mahasiswa_model.php`, `Pengeluaran_model.php`.
  Daftar mahasiswa dan pengeluaran memakai `join()` supaya kelas dan angkatannya
  ikut tampil; total pengeluaran dihitung dengan `select_sum('nominal')`.
- **View** (`application/views/`) hanya menampilkan HTML Bootstrap dari data yang
  dikirim controller: `beranda.php`, `templates/header.php`, `templates/footer.php`,
  serta `index.php` dan `form.php` di dalam folder `angkatan/`, `kelas/`,
  `mahasiswa/`, dan `pengeluaran/`.

Contoh alur menambah pengeluaran: pengguna membuka `pengeluaran/tambah` →
`Pengeluaran::tambah()` menampilkan `views/pengeluaran/form.php` → form dikirim →
`Pengeluaran::simpan()` memeriksa aturan `form_validation` (semua kolom wajib, nominal
angka lebih dari 0) → bila lolos, `Pengeluaran_model::insert()` menyimpan ke tabel
`pengeluaran` → pengguna diarahkan ke daftar pengeluaran dengan pesan
"Data pengeluaran berhasil ditambahkan."

Fitur opsional seperti pencarian, filter, pagination, unggah gambar, dan login
administrator sengaja tidak dibuat agar aplikasi tetap sederhana dan fokus pada
CRUD yang diwajibkan.

## Template Proyek

Skeleton dan pola kodenya disalin dari proyek **Perpustakaan** yang dibuat di kelas
Pemrograman CMS (`C:\laragon\www\perpustakaan`): `system/` dan `index.php`
CodeIgniter 3.1.13 yang sama (termasuk penyesuaian PHP 8.2+ di kelas), konfigurasi
dasar yang sama, controller yang langsung mewarisi `CI_Controller`, model dengan
method `get_all()`, `get()`, `insert()`, `update()`, `delete()`, view daftar dan form
per data dengan `templates/header.php` dan `templates/footer.php`, serta pesan
`flashdata('pesan')`. Yang disesuaikan hanya `base_url`, nama database, controller
awal, dan helper `rupiah`. Kode dan data Perpustakaan (buku, anggota, peminjaman,
login) tidak ikut disalin. Karena proyek Perpustakaan tampilannya polos sedangkan
soal UAS mewajibkan Bootstrap, Bootstrap 5.3.3 ditambahkan lokal di `assets/`.

## Bantuan AI, Template, dan Sumber

Sesuai ketentuan integritas akademik pada soal UAS, bantuan dan sumber yang
dipakai dalam aplikasi ini saya sebutkan secara terbuka:

- **Template**: skeleton dan pola kode disalin dari proyek Perpustakaan yang
  dibuat di kelas Pemrograman CMS, sebagaimana dijelaskan pada bagian
  "Template Proyek" di atas. Kode buku, anggota, peminjaman, dan login dari
  proyek itu tidak dipakai.
- **Pustaka**: CodeIgniter 3.1.13 (lisensi MIT, lihat `license.txt`) sebagai
  framework PHP dan Bootstrap 5.3.3 (lisensi MIT) untuk antarmuka. Keduanya
  dipakai apa adanya, tanpa mengubah kode intinya.
- **Bantuan AI**: kode aplikasi (controller, model, view, helper, dan
  `database.sql`) disusun dengan bantuan AI, yaitu Muse, asisten AI dari Meta.
  Bantuan itu berupa penyusunan kode berdasarkan tema dan struktur
  angkatan–kelas–mahasiswa–pengeluaran yang saya tentukan, panduan pemasangan
  manual langkah demi langkah, serta bantuan penelusuran error saat pengujian
  (file helper `rupiah_helper.php` yang belum ada dan nama file CSS Bootstrap
  yang salah ketik).
- **Pekerjaan saya sendiri**: saya memilih tema, menentukan struktur data dan
  penyederhanaan fitur, memasang aplikasi secara manual di Laragon dari
  template framework kelas, mengimpor database, dan menguji aplikasi
  (tampil, tambah, ubah, hapus, dan validasi).

Saya memahami kode yang digunakan, terutama alur MVC yang dijelaskan di atas,
dan siap menjelaskan bagian utama aplikasi saat demonstrasi.
