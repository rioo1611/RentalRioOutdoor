<?php

namespace Tests\Feature;

use App\Models\AlatOutdoor;
use App\Models\Kategori;
use App\Models\Penyewaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RentalFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_and_katalog_accessible(): void
    {
        $kat = Kategori::create(['nama_kategori' => 'Tenda']);
        AlatOutdoor::create([
            'id_kategori' => $kat->id_kategori,
            'nama_alat' => 'Tenda Dome 4P',
            'harga_per_hari' => 50000,
            'stok' => 3,
            'status' => 'Tersedia',
        ]);

        $this->get('/')->assertOk()->assertSee('RioRentalOutdoor');
        $this->get('/katalog')->assertOk()->assertSee('Tenda Dome 4P')->assertSee('Hijau Olive')->assertSee('Putih Abu')->assertSee('Oranye Biru');
    }

    public function test_registration_login_and_role_redirects(): void
    {
        $this->post('/register', [
            'nama' => 'Pendaki Baru',
            'email' => 'pendaki@test.com',
            'no_hp' => '081122334455',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'pendaki@test.com',
            'role' => 'pelanggan',
        ]);

        $this->post('/login', [
            'email' => 'pendaki@test.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('katalog.index'));

        $this->get('/admin/dashboard')->assertRedirect(route('katalog.index'));

        $this->post('/logout')->assertRedirect(route('home'));

        User::create([
            'nama' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('rahasia123'),
            'no_hp' => '081200000000',
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_complete_rental_flow_and_rejection_reupload(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'admin@flow.test',
            'password' => Hash::make('secret123'),
            'no_hp' => '08111111111',
            'role' => 'admin',
        ]);

        $pelanggan = User::create([
            'nama' => 'Pelanggan',
            'email' => 'user@flow.test',
            'password' => Hash::make('secret123'),
            'no_hp' => '08222222222',
            'role' => 'pelanggan',
        ]);

        $kat = Kategori::create(['nama_kategori' => 'Carrier']);
        $alatHabis = AlatOutdoor::create([
            'id_kategori' => $kat->id_kategori,
            'nama_alat' => 'Hammock Kosong',
            'harga_per_hari' => 15000,
            'stok' => 0,
            'status' => 'Habis',
        ]);
        $alatReady = AlatOutdoor::create([
            'id_kategori' => $kat->id_kategori,
            'nama_alat' => 'Carrier 60L',
            'harga_per_hari' => 35000,
            'stok' => 4,
            'status' => 'Tersedia',
        ]);

        $this->actingAs($pelanggan);

        // 1. Stok habis tidak bisa masuk keranjang
        $this->post('/keranjang/tambah', [
            'id_alat' => $alatHabis->id_alat,
            'jumlah' => 1,
        ])->assertRedirect(route('katalog.index'))->assertSessionHas('error');

        // 2. Stok tersedia masuk keranjang
        $tglSewa = now()->addDay()->toDateString();
        $tglKembali = now()->addDays(3)->toDateString();

        $this->post('/keranjang/tambah', [
            'id_alat' => $alatReady->id_alat,
            'jumlah' => 2,
            'warna' => 'Tosca',
            'tgl_sewa' => $tglSewa,
            'tgl_kembali' => $tglKembali,
        ])->assertRedirect(route('keranjang.index'));

        $this->get('/keranjang')->assertOk()->assertSee('Tosca');
        $this->get('/katalog?kategori=' . $kat->id_kategori)->assertOk()->assertSee('Carrier 60L')->assertSee('Kuning')->assertSee('Dark Tosca');

        // 3. Checkout & upload KTP (2 hari x 2 unit x 35000 = 140000)
        $ktpFile = UploadedFile::fake()->image('ktp.jpg');
        $checkoutRes = $this->post('/checkout', [
            'tgl_sewa' => $tglSewa,
            'tgl_kembali' => $tglKembali,
            'foto_ktp' => $ktpFile,
        ]);

        $sewa = Penyewaan::first();
        $this->assertNotNull($sewa);
        $this->assertEquals(140000, $sewa->total_harga);
        $this->assertEquals('Menunggu Pembayaran', $sewa->status_sewa);
        $checkoutRes->assertRedirect(route('pembayaran.form', $sewa->id_sewa));

        $alatReady->refresh();
        $this->assertEquals(2, $alatReady->stok);

        // 4. Bayar & upload bukti transfer
        $this->post("/pembayaran/{$sewa->id_sewa}", [
            'metode_bayar' => 'Transfer Bank BCA',
            'bukti_bayar' => UploadedFile::fake()->image('bukti1.png'),
        ])->assertRedirect(route('penyewaan.show', $sewa->id_sewa));

        $this->assertDatabaseHas('pembayaran', [
            'id_sewa' => $sewa->id_sewa,
            'status_bayar' => 'Menunggu Verifikasi',
        ]);

        // 5. Admin Tolak -> Pelanggan Upload Ulang
        $this->actingAs($admin);
        $this->post("/admin/penyewaan/{$sewa->id_sewa}/verifikasi", ['aksi' => 'tolak'])
            ->assertRedirect(route('admin.penyewaan.show', $sewa->id_sewa));

        $this->assertDatabaseHas('penyewaan', [
            'id_sewa' => $sewa->id_sewa,
            'status_sewa' => 'Ditolak',
        ]);

        $this->actingAs($pelanggan);
        $this->post("/pembayaran/{$sewa->id_sewa}", [
            'metode_bayar' => 'QRIS',
            'bukti_bayar' => UploadedFile::fake()->image('bukti2.png'),
        ])->assertRedirect(route('penyewaan.show', $sewa->id_sewa));

        $this->assertDatabaseHas('penyewaan', [
            'id_sewa' => $sewa->id_sewa,
            'status_sewa' => 'Menunggu Verifikasi',
        ]);

        // 6. Admin Setujui -> Ambil Alat -> Pengembalian + Denda & Stok Kembali
        $this->actingAs($admin);
        $this->post("/admin/penyewaan/{$sewa->id_sewa}/verifikasi", ['aksi' => 'setujui'])
            ->assertRedirect(route('admin.penyewaan.show', $sewa->id_sewa));

        $this->assertDatabaseHas('penyewaan', [
            'id_sewa' => $sewa->id_sewa,
            'status_sewa' => 'Disetujui',
        ]);

        $this->post("/admin/penyewaan/{$sewa->id_sewa}/ambil")
            ->assertRedirect(route('admin.penyewaan.show', $sewa->id_sewa));

        $this->assertDatabaseHas('penyewaan', [
            'id_sewa' => $sewa->id_sewa,
            'status_sewa' => 'Sedang Disewa',
        ]);

        $this->post("/admin/penyewaan/{$sewa->id_sewa}/pengembalian", [
            'tgl_dikembalikan' => now()->addDays(4)->toDateString(),
            'kondisi_alat' => 'Telat',
            'denda' => 70000,
        ])->assertRedirect(route('admin.penyewaan.show', $sewa->id_sewa));

        $this->assertDatabaseHas('penyewaan', [
            'id_sewa' => $sewa->id_sewa,
            'status_sewa' => 'Selesai',
        ]);
        $this->assertDatabaseHas('pengembalian', [
            'id_sewa' => $sewa->id_sewa,
            'kondisi_alat' => 'Telat',
            'denda' => 70000,
        ]);

        $alatReady->refresh();
        $this->assertEquals(4, $alatReady->stok);
        $this->assertEquals('Tersedia', $alatReady->status);
    }

    public function test_admin_crud_kategori_and_alat(): void
    {
        $admin = User::create([
            'nama' => 'Admin CRUD',
            'email' => 'crud@flow.test',
            'password' => Hash::make('secret123'),
            'no_hp' => '08111111111',
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $this->post('/admin/kategori', ['nama_kategori' => 'Sepatu Gunung'])
            ->assertRedirect(route('admin.kategori.index'));

        $kat = Kategori::where('nama_kategori', 'Sepatu Gunung')->firstOrFail();

        $this->post('/admin/alat', [
            'id_kategori' => $kat->id_kategori,
            'nama_alat' => 'Sepatu Tracking Waterproof',
            'harga_per_hari' => 45000,
            'stok' => 5,
            'status' => 'Tersedia',
        ])->assertRedirect(route('admin.alat.index'));

        $this->assertDatabaseHas('alat_outdoor', [
            'nama_alat' => 'Sepatu Tracking Waterproof',
            'stok' => 5,
        ]);

        $this->get('/katalog?kategori=' . $kat->id_kategori)
            ->assertOk()
            ->assertSee('Sepatu Tracking Waterproof')
            ->assertSee('Khaky')
            ->assertSee('Brown')
            ->assertSee('Grey');

        $katPole = Kategori::create(['nama_kategori' => 'Tracking Pole']);
        AlatOutdoor::create([
            'id_kategori' => $katPole->id_kategori,
            'nama_alat' => 'Tracking Pole Gunung Adjustable',
            'harga_per_hari' => 15000,
            'stok' => 12,
            'status' => 'Tersedia',
        ]);

        $this->get('/katalog?kategori=' . $katPole->id_kategori)
            ->assertOk()
            ->assertSee('Tracking Pole Gunung Adjustable')
            ->assertSee('Kuning Biru')
            ->assertSee('Hitam')
            ->assertSee('Abu Merah');

        $katJaket = Kategori::create(['nama_kategori' => 'Jaket Gunung']);
        AlatOutdoor::create([
            'id_kategori' => $katJaket->id_kategori,
            'nama_alat' => 'Jaket Gunung Gorpcore Credifox',
            'harga_per_hari' => 30000,
            'stok' => 10,
            'status' => 'Tersedia',
        ]);

        $this->get('/katalog?kategori=' . $katJaket->id_kategori)
            ->assertOk()
            ->assertSee('Jaket Gunung Gorpcore Credifox')
            ->assertSee('Hitam')
            ->assertSee('Navy')
            ->assertSee('Tosca')
            ->assertSee('Olive Coklat')
            ->assertSee('Abu Slate');
    }
}
