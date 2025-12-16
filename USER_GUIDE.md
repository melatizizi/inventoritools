# Panduan Pengguna Aplikasi InventoryTools

## Pengenalan Aplikasi

InventoryTools adalah aplikasi web untuk manajemen inventaris tanpa kode yang memungkinkan Anda memantau dan mengelola alat, bahan, dan device secara real-time. Aplikasi ini dirancang untuk kemudahan penggunaan dengan antarmuka yang intuitif dan responsif.

### Fitur Utama
- **Pantau Inventaris Publik**: Lihat daftar barang, cari berdasarkan nama atau kategori, dan pantau ketersediaan.
- **Manajemen Admin**: Kelola inventaris, catat peminjaman dan pengembalian, kelola device rusak, buat laporan, dan ubah pengaturan akun.
- **Laporan**: Pantau perubahan inventaris harian, bulanan, dan tahunan, serta laporan khusus device rusak.
- **Transaksi**: Catat peminjaman dan pengembalian barang dengan detail lengkap.

## Mengakses Aplikasi

1. Buka browser web (Chrome, Firefox, Edge, dll.).
2. Kunjungi URL aplikasi (misalnya: `http://localhost:8000` jika dijalankan secara lokal, atau URL produksi yang diberikan).
3. Halaman utama akan menampilkan tampilan inventaris publik.

## Fitur untuk Pengguna Umum

Pengguna umum dapat melihat inventaris tanpa perlu login. Ini berguna untuk memeriksa ketersediaan barang sebelum meminjam.

### Melihat Inventaris Publik

1. Pada halaman utama (`/`), Anda akan melihat:
   - Statistik ringkas: Total Barang, Total Tersedia, Total Dipinjam.
   - Tabel daftar barang dengan kolom: Nama Barang, Tipe, Deskripsi, Kategori, Total Awal, Dipinjam, Tersedia.

2. **Mencari Barang**:
   - Gunakan kolom pencarian untuk mencari berdasarkan nama barang.
   - Pilih kategori dari dropdown untuk memfilter berdasarkan kategori (Perkakas, Bahan Baku, Device, dll.).
   - Klik tombol "Cari" untuk menerapkan filter.

3. **Memahami Status Barang**:
   - **Total Awal**: Jumlah total barang yang tersedia di inventaris.
   - **Dipinjam**: Jumlah barang yang sedang dipinjam (ditampilkan dengan badge kuning jika > 0).
   - **Tersedia**: Jumlah barang yang tersedia untuk dipinjam (badge hijau jika > 0, merah jika 0).
   - Barang dengan kategori "Device Rusak" ditampilkan terpisah di bagian bawah dengan tabel merah.

4. **Kategori Barang**:
   - **Perkakas**: Alat-alat kerja (badge biru).
   - **Bahan Baku**: Bahan untuk produksi (badge kuning).
   - **Device**: Perangkat elektronik (badge biru muda).
   - **Device Rusak**: Barang yang rusak (badge merah).

## Cara Login dan Logout

Untuk mengakses fitur admin, Anda perlu login dengan akun admin.

### Login

1. Klik link "Login" di navigasi atas atau kunjungi `/login`.
2. Masukkan email dan password Anda.
3. Klik tombol "Login".
4. Jika berhasil, Anda akan diarahkan ke dashboard admin (`/admin`).
5. Jika gagal, pesan error akan muncul (misalnya: "Email atau password salah.").

### Reset Password

Jika lupa password:

1. Di halaman login, klik link "Lupa Password?" atau kunjungi `/password/reset`.
2. Masukkan email Anda.
3. Klik tombol "Kirim Link Reset Password".
4. Periksa email Anda untuk link reset.
5. Ikuti instruksi di email untuk mengatur password baru.

### Logout

1. Saat login sebagai admin, klik tombol "Logout" di navigasi atas.
2. Anda akan diarahkan kembali ke halaman inventaris publik (`/inventory`).

## Fitur Admin

Setelah login, Anda akan di dashboard admin dengan menu utama untuk berbagai fungsi.

### Dashboard Admin

- Halaman utama admin dengan kartu menu untuk:
  - Kelola Inventaris
  - Laporan Perubahan
  - Catat Peminjaman
  - Catat Pengembalian
  - Kelola Device Rusak
  - Laporan Device Rusak

Klik kartu untuk masuk ke fitur terkait.

### Kelola Inventaris

Kelola data barang inventaris (tambah, lihat, edit, hapus).

#### Melihat Daftar Inventaris

1. Dari dashboard, klik "Kelola Inventaris" atau kunjungi `/admin/inventory`.
2. Tabel menampilkan: Nama Barang, Tipe, Kategori, Total, Dipinjam, Tersedia, Aksi.
3. Gunakan pencarian untuk filter nama barang atau kategori.

#### Menambah Barang Baru

1. Klik tombol "Tambah Barang" atau kunjungi `/admin/inventory/create`.
2. Isi form:
   - Nama Barang
   - Tipe
   - Deskripsi
   - Kategori (Perkakas, Bahan Baku, Device, dll.)
   - Total (jumlah awal)
   - Kondisi (Baik, Rusak, Hilang)
   - Nama Pemilik
   - No Tiket
   - Departemen
   - Kelengkapan (Lengkap, Tidak Lengkap)
   - Catatan Kelengkapan
   - Tanggal Diterima
   - Tanggal Keluar
   - Foto (upload gambar)
3. Klik "Simpan".

#### Mengedit Barang

1. Di daftar inventaris, klik tombol "Edit" pada baris barang.
2. Ubah data sesuai kebutuhan.
3. Klik "Simpan Perubahan".

#### Menghapus Barang

1. Di daftar inventaris, klik tombol "Hapus" pada baris barang.
2. Konfirmasi penghapusan.

#### Melihat Detail Barang

1. Klik nama barang di daftar untuk melihat detail lengkap.

### Catat Peminjaman

1. Dari dashboard, klik "Catat Peminjaman" atau kunjungi `/admin/transactions/borrow`.
2. Pilih barang dari dropdown (hanya yang tersedia).
3. Isi form:
   - Nama Peminjam
   - Departemen
   - Jumlah
   - Tanggal Pinjam
   - Tanggal Kembali yang Diharapkan
   - Catatan
   - Kondisi Saat Pinjam
   - Kelengkapan Saat Pinjam
   - Catatan Kelengkapan Saat Pinjam
4. Klik "Simpan Peminjaman".
5. Sistem akan mengurangi jumlah tersedia dan menambah jumlah dipinjam.

### Catat Pengembalian

1. Dari dashboard, klik "Catat Pengembalian" atau kunjungi `/admin/transactions/return`.
2. Pilih transaksi peminjaman yang belum dikembalikan dari dropdown.
3. Isi form:
   - Tanggal Kembali
   - Kondisi Saat Kembali
   - Kelengkapan Saat Kembali
   - Catatan Kelengkapan Saat Kembali
   - Catatan Tambahan
4. Klik "Simpan Pengembalian".
5. Sistem akan menambah jumlah tersedia dan mengurangi jumlah dipinjam.

### Kelola Transaksi

1. Kunjungi `/admin/transactions` untuk melihat daftar semua transaksi.
2. Filter berdasarkan status (Dipinjam, Dikembalikan).
3. Klik "Lihat" untuk detail transaksi.
4. Klik "Edit" untuk mengubah data transaksi.
5. Klik "Hapus" untuk menghapus transaksi.

### Kelola Device Rusak

Device rusak adalah kategori khusus untuk barang yang rusak.

#### Melihat Daftar Device Rusak

1. Dari dashboard, klik "Kelola Device Rusak" atau kunjungi `/admin/device-rusak`.
2. Tabel menampilkan barang dengan kategori "device rusak".

#### Menambah Device Rusak

1. Klik "Tambah Device Rusak" atau kunjungi `/admin/device-rusak/tambah`.
2. Isi form serupa dengan tambah inventaris, dengan tambahan:
   - Foto kerusakan (upload gambar)
3. Klik "Simpan".

#### Mengedit Device Rusak

1. Klik "Edit" pada baris device rusak.
2. Ubah data, termasuk mengganti foto jika perlu.
3. Klik "Simpan".

#### Menghapus Foto Device Rusak

1. Di detail device rusak, klik tombol "Hapus Foto" jika ada.

### Laporan Perubahan Inventaris

1. Dari dashboard, klik "Laporan Perubahan" atau kunjungi `/admin/laporan`.
2. Lihat laporan harian, bulanan, tahunan berdasarkan log perubahan.
3. Export ke PDF, Print, atau Excel.

### Laporan Device Rusak

1. Dari dashboard, klik "Laporan Device Rusak" atau kunjungi `/admin/laporan/device-rusak`.
2. Lihat laporan device rusak.
3. Filter berdasarkan tanggal/bulan/tahun.
4. Export ke PDF, Print, atau Excel.

### Pengaturan

#### Mengubah Password

1. Kunjungi `/admin/settings/change-password`.
2. Masukkan password lama, password baru, konfirmasi password baru.
3. Klik "Ubah Password".

#### Melihat Profil

1. Kunjungi `/admin/settings/profile`.
2. Lihat informasi akun Anda.

## Tips Penggunaan

- Selalu periksa ketersediaan barang sebelum mencatat peminjaman.
- Gunakan deskripsi dan catatan untuk detail tambahan.
- Backup data secara berkala jika diperlukan.
- Jika ada masalah, hubungi administrator sistem.

## Troubleshooting

- **Tidak bisa login**: Pastikan email dan password benar. Gunakan fitur reset password jika lupa.
- **Barang tidak muncul di pencarian**: Periksa filter kategori atau ejaan nama barang.
- **Error saat upload foto**: Pastikan file gambar valid (JPG, PNG) dan ukuran tidak terlalu besar.
- **Data tidak tersimpan**: Periksa koneksi internet dan coba lagi.

## Dukungan

Jika Anda mengalami kesulitan atau memiliki pertanyaan, hubungi tim IT atau administrator aplikasi.

---

*Panduan ini dibuat untuk memudahkan penggunaan aplikasi InventoryTools tanpa memerlukan pengetahuan coding.*
