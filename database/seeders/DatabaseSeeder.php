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
        $admin = User::create([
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
        $katSleeping = Kategori::create(['nama_kategori' => 'Sleeping Gear']);
        $katMasak = Kategori::create(['nama_kategori' => 'Alat Masak & Logistik']);
        $katLampu = Kategori::create(['nama_kategori' => 'Penerangan & Navigasi']);

        $tenda4p = AlatOutdoor::create([
            'id_kategori' => $katTenda->id_kategori,
            'nama_alat' => 'Tenda Dome Waterproof Kapasitas 4 Orang',
            'harga_per_hari' => 55000,
            'stok' => 6,
            'status' => 'Tersedia',
        ]);

        $tenda2p = AlatOutdoor::create([
            'id_kategori' => $katTenda->id_kategori,
            'nama_alat' => 'Tenda Ultralight Double Layer 2P',
            'harga_per_hari' => 40000,
            'stok' => 5,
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

        AlatOutdoor::create([
            'id_kategori' => $katCarrier->id_kategori,
            'nama_alat' => 'Daypack Summit 25L Waterproof',
            'harga_per_hari' => 20000,
            'stok' => 10,
            'status' => 'Tersedia',
        ]);

        $sleepingBag = AlatOutdoor::create([
            'id_kategori' => $katSleeping->id_kategori,
            'nama_alat' => 'Sleeping Bag Polar Bulu Hangat',
            'harga_per_hari' => 18000,
            'stok' => 12,
            'status' => 'Tersedia',
        ]);

        AlatOutdoor::create([
            'id_kategori' => $katSleeping->id_kategori,
            'nama_alat' => 'Matras Foil Aluminium Thermal',
            'harga_per_hari' => 8000,
            'stok' => 15,
            'status' => 'Tersedia',
        ]);

        AlatOutdoor::create([
            'id_kategori' => $katSleeping->id_kategori,
            'nama_alat' => 'Hammock Double + Tali Webbing',
            'harga_per_hari' => 15000,
            'stok' => 0,
            'status' => 'Habis',
        ]);

        $kompor = AlatOutdoor::create([
            'id_kategori' => $katMasak->id_kategori,
            'nama_alat' => 'Kompor Portable Mini Windproof',
            'harga_per_hari' => 15000,
            'stok' => 9,
            'status' => 'Tersedia',
        ]);

        AlatOutdoor::create([
            'id_kategori' => $katMasak->id_kategori,
            'nama_alat' => 'Nesting Cooking Set 3 Susun',
            'harga_per_hari' => 15000,
            'stok' => 8,
            'status' => 'Tersedia',
        ]);

        AlatOutdoor::create([
            'id_kategori' => $katLampu->id_kategori,
            'nama_alat' => 'Headlamp LED Rechargeable 800 Lumens',
            'harga_per_hari' => 12000,
            'stok' => 14,
            'status' => 'Tersedia',
        ]);

        AlatOutdoor::create([
            'id_kategori' => $katLampu->id_kategori,
            'nama_alat' => 'Lampu Tenda Camping Solar & USB',
            'harga_per_hari' => 10000,
            'stok' => 11,
            'status' => 'Tersedia',
        ]);

        // Contoh 1: Penyewaan yang sudah Selesai (tercatat hingga Pengembalian)
        $sewa1 = Penyewaan::create([
            'id_user' => $pelanggan1->id_user,
            'tgl_sewa' => now()->subDays(7)->toDateString(),
            'tgl_kembali' => now()->subDays(5)->toDateString(),
            'total_harga' => (55000 + 35000 + 18000) * 2,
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
        DetailPenyewaan::create([
            'id_sewa' => $sewa1->id_sewa,
            'id_alat' => $sleepingBag->id_alat,
            'jumlah' => 1,
            'subtotal' => 18000 * 2,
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
            'total_harga' => (40000 + 15000) * 2,
            'foto_ktp' => 'ktp/sample-ktp.svg',
            'status_sewa' => 'Menunggu Verifikasi',
        ]);

        DetailPenyewaan::create([
            'id_sewa' => $sewa2->id_sewa,
            'id_alat' => $tenda2p->id_alat,
            'jumlah' => 1,
            'subtotal' => 40000 * 2,
        ]);
        DetailPenyewaan::create([
            'id_sewa' => $sewa2->id_sewa,
            'id_alat' => $kompor->id_alat,
            'jumlah' => 1,
            'subtotal' => 15000 * 2,
        ]);

        Pembayaran::create([
            'id_sewa' => $sewa2->id_sewa,
            'metode_bayar' => 'QRIS',
            'bukti_bayar' => 'bukti_bayar/sample-bukti.svg',
            'status_bayar' => 'Menunggu Verifikasi',
        ]);
    }
}
