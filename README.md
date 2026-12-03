# RioRentalOutdoor — Sistem Toko Online Penyewaan Alat Outdoor

Aplikasi web **RioRentalOutdoor** dibangun dengan **Laravel 11** dan terhubung ke database **MySQL (`toko_online`)** sesuai rancangan ERD dan Flowchart sistem penyewaan alat outdoor.

## Diagram Rancangan Sistem

### 1. Entity Relationship Diagram (ERD)
![ERD RioRentalOutdoor](docs/erd-riorentaloutdoor.jpg)

Struktur tabel di MySQL `toko_online`:
- `users` (`id_user`, `nama`, `email`, `password`, `no_hp`, `role` [`admin` / `pelanggan`])
- `kategori` (`id_kategori`, `nama_kategori`)
- `alat_outdoor` (`id_alat`, `id_kategori`, `nama_alat`, `harga_per_hari`, `stok`, `status`)
- `penyewaan` (`id_sewa`, `id_user`, `tgl_sewa`, `tgl_kembali`, `total_harga`, `foto_ktp`, `status_sewa`)
- `detail_penyewaan` (`id_detail`, `id_sewa`, `id_alat`, `jumlah`, `subtotal`)
- `pembayaran` (`id_bayar`, `id_sewa`, `metode_bayar`, `bukti_bayar`, `status_bayar`)
- `pengembalian` (`id_kembali`, `id_sewa`, `tgl_dikembalikan`, `kondisi_alat`, `denda`)

### 2. Flowchart Alur Sistem
![Flowchart RioRentalOutdoor](docs/flowchart-riorentaloutdoor.png)

Alur utama yang diimplementasikan:
1. **Autentikasi & Role**: Registrasi akun pelanggan (`/register`), Login (`/login`), lalu redirect sesuai role (`pelanggan` ke Katalog Alat, `admin` ke Dashboard Admin).
2. **Alur Pelanggan**:
   - Melihat katalog alat outdoor & memilih tanggal sewa (`/katalog`).
   - Cek ketersediaan stok (`Stok Tersedia?`), tambah ke keranjang (`/keranjang`).
   - Checkout & unggah foto jaminan KTP (`/checkout`).
   - Bayar & unggah bukti transfer (`/pembayaran/{id_sewa}`).
   - Memantau status penyewaan & unggah ulang apabila pesanan ditolak (`/penyewaan/{id_sewa}`).
3. **Alur Admin**:
   - Dashboard ringkasan (`/admin/dashboard`).
   - Kelola data kategori (`/admin/kategori`) dan alat outdoor (`/admin/alat`).
   - Verifikasi bukti bayar & foto KTP (`/admin/penyewaan/{id_sewa}` — Setujui / Tolak).
   - Catat pengambilan alat (`Sedang Disewa`).
   - Proses pengembalian alat, cek kondisi & keterlambatan, hitung denda, dan pulihkan stok alat secara otomatis (`Status: Selesai & Stok Kembali`).

## Akun Demo (Hasil Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@riorental.com` | `password` |
| Pelanggan 1 | `rio@riorental.com` | `password` |
| Pelanggan 2 | `siti@riorental.com` | `password` |

## Instalasi Lokal (Laragon / XAMPP)

1. Clone repositori dan masuk ke folder proyek:
   ```bash
   git clone https://github.com/rioo1611/RentalRioOutdoor.git
   cd RentalRioOutdoor
   ```
2. Install dependensi PHP & salin `.env`:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Buat database MySQL bernama `toko_online`, lalu jalankan migrasi & seeder (atau impor `database/toko_online.sql` lewat phpMyAdmin):
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
4. Jalankan server lokal atau akses via Laragon (`http://localhost/TokoRioOutdoor/public`):
   ```bash
   php artisan serve
   ```

## Pengujian Otomatis

```bash
php artisan test
```
