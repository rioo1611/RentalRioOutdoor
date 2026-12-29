<?php

namespace Database\Seeders;

use App\Models\AlatOutdoor;
use App\Models\DetailPenyewaan;
use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pengembalian;
use App\Models\Penyewaan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin RioRental',
            'email' => 'admin@riorental.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567890',
            'role' => 'admin',
        ]);

        $pelanggan1 = User::create([
            'nama' => 'Rio Saputra',
            'email' => 'rio@riorental.com',
            'password' => Hash::make('password'),
            'no_hp' => '081298765432',
            'role' => 'pelanggan',
        ]);

        $pelanggan2 = User::create([
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti@riorental.com',
            'password' => Hash::make('password'),
            'no_hp' => '085611223344',
            'role' => 'pelanggan',
        ]);

        $katTenda = Kategori::create(['nama_kategori' => 'Tenda & Shelter']);
        $katCarrier = Kategori::create(['nama_kategori' => 'Tas Carrier & Daypack']);
        $katSepatu = Kategori::create(['nama_kategori' => 'Sepatu Gunung']);
        $katTracking = Kategori::create(['nama_kategori' => 'Tracking Pole']);
        $katJaket = Kategori::create(['nama_kategori' => 'Jaket Gunung']);

        $tenda4p = AlatOutdoor::create([
            'id_kategori' => $katTenda->id_kategori,
            'nama_alat' => 'Tenda Dome Waterproof Kapasitas 4 Orang',
            'harga_per_hari' => 55000,
            'stok' => 11,
            'status' => 'Tersedia',
        ]);

        AlatOutdoor::create([
            'id_kategori' => $katTenda->id_kategori,
            'nama_alat' => 'Flysheet Anti UV 3x4 Meter + Tiang',
            'harga_per_hari' => 25000,
            'stok' => 8,
            'status' => 'Tersedia',
        ]);

        $carrier60 = AlatOutdoor::create([
            'id_kategori' => $katCarrier->id_kategori,
            'nama_alat' => 'Carrier Arei Montana 60L + Raincover',
            'harga_per_hari' => 35000,
            'stok' => 7,
            'status' => 'Tersedia',
        ]);

        $daypack = AlatOutdoor::create([
            'id_kategori' => $katCarrier->id_kategori,
            'nama_alat' => 'Daypack Summit 25L Waterproof',
            'harga_per_hari' => 20000,
            'stok' => 10,
            'status' => 'Tersedia',
        ]);

        AlatOutdoor::create([
            'id_kategori' => $katSepatu->id_kategori,
            'nama_alat' => 'Sepatu Gunung Pria Bourderis Arei Outdoorgear',
            'harga_per_hari' => 40000,
            'stok' => 9,
            'status' => 'Tersedia',
        ]);

        AlatOutdoor::create([
            'id_kategori' => $katTracking->id_kategori,
            'nama_alat' => 'Tracking Pole Gunung Adjustable',
            'harga_per_hari' => 15000,
            'stok' => 12,
            'status' => 'Tersedia',
        ]);

        AlatOutdoor::create([
            'id_kategori' => $katJaket->id_kategori,
            'nama_alat' => 'Jaket Gunung Gorpcore Credifox',
            'harga_per_hari' => 30000,
            'stok' => 10,
            'status' => 'Tersedia',
        ]);

        // Contoh 1: Penyewaan yang sudah Selesai (tercatat hingga Pengembalian)
        $sewa1 = Penyewaan::create([
            'id_user' => $pelanggan1->id_user,
            'tgl_sewa' => now()->subDays(7)->toDateString(),
            'tgl_kembali' => now()->subDays(5)->toDateString(),
            'total_harga' => (55000 + 35000) * 2,
            'foto_ktp' => 'ktp/sample-ktp.svg',
            'status_sewa' => 'Selesai',
        ]);

        DetailPenyewaan::create([
            'id_sewa' => $sewa1->id_sewa,
            'id_alat' => $tenda4p->id_alat,
            'jumlah' => 1,
            'subtotal' => 55000 * 2,
        ]);
        DetailPenyewaan::create([
            'id_sewa' => $sewa1->id_sewa,
            'id_alat' => $carrier60->id_alat,
            'jumlah' => 1,
            'subtotal' => 35000 * 2,
        ]);

        Pembayaran::create([
            'id_sewa' => $sewa1->id_sewa,
            'metode_bayar' => 'Transfer Bank BCA',
            'bukti_bayar' => 'bukti_bayar/sample-bukti.svg',
            'status_bayar' => 'Terverifikasi',
        ]);

        Pengembalian::create([
            'id_sewa' => $sewa1->id_sewa,
            'tgl_dikembalikan' => now()->subDays(5)->toDateString(),
            'kondisi_alat' => 'Aman & Tepat Waktu',
            'denda' => 0,
        ]);

        // Contoh 2: Penyewaan yang Menunggu Verifikasi Admin (untuk uji alur Admin Verifikasi Bayar & KTP)
        $sewa2 = Penyewaan::create([
            'id_user' => $pelanggan2->id_user,
            'tgl_sewa' => now()->addDays(1)->toDateString(),
            'tgl_kembali' => now()->addDays(3)->toDateString(),
            'total_harga' => (55000 + 20000) * 2,
            'foto_ktp' => 'ktp/sample-ktp.svg',
            'status_sewa' => 'Menunggu Verifikasi',
        ]);

        DetailPenyewaan::create([
            'id_sewa' => $sewa2->id_sewa,
            'id_alat' => $tenda4p->id_alat,
            'jumlah' => 1,
            'subtotal' => 55000 * 2,
        ]);
        DetailPenyewaan::create([
            'id_sewa' => $sewa2->id_sewa,
            'id_alat' => $daypack->id_alat,
            'jumlah' => 1,
            'subtotal' => 20000 * 2,
        ]);

        Pembayaran::create([
            'id_sewa' => $sewa2->id_sewa,
            'metode_bayar' => 'QRIS',
            'bukti_bayar' => 'bukti_bayar/sample-bukti.svg',
            'status_bayar' => 'Menunggu Verifikasi',
        ]);
    }
}
