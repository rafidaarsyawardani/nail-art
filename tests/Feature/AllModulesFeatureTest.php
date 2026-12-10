<?php

namespace Tests\Feature;

use App\Models\DetailReservasi;
use App\Models\JadwalNailist;
use App\Models\KategoriLayanan;
use App\Models\Konsultasi;
use App\Models\Layanan;
use App\Models\Nailist;
use App\Models\Pembatalan;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AllModulesFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role, ?string $email = null): User
    {
        $user = User::create([
            'name' => ucfirst($role) . ' Test',
            'email' => $email ?? $role . '@dearnails.test',
            'password' => 'Password12345',
        ]);

        $roleModel = Role::firstOrCreate(['nama_role' => $role]);

        UserRole::create([
            'user_id' => $user->id,
            'role_id' => $roleModel->id,
        ]);

        return $user;
    }

    private function nailistAktif(): array
    {
        $user = $this->akun('nailist', 'nailist' . uniqid() . '@dearnails.test');

        $nailist = Nailist::create([
            'user_id' => $user->id,
            'nama_nailist' => 'Alicia Test',
            'spesialisasi' => 'Custom Nail Art',
            'status_aktif' => true,
        ]);

        return [$user, $nailist];
    }

    private function kategori(string $kode = 'press_on'): KategoriLayanan
    {
        return KategoriLayanan::create([
            'kode_kategori' => $kode,
            'nama_kategori' => ucfirst(str_replace('_', ' ', $kode)),
        ]);
    }

    private function layanan(KategoriLayanan $kategori, array $override = []): Layanan
    {
        return Layanan::create(array_merge([
            'kategori_id' => $kategori->id,
            'nama_layanan' => 'Nail Art Polos',
            'model' => in_array($kategori->kode_kategori, ['press_on', 'kuku_asli'], true) ? 'polos' : null,
            'harga' => 50000,
            'durasi' => 45,
            'deskripsi' => 'Layanan pengujian',
            'status_aktif' => true,
        ], $override));
    }

    private function jadwal(Nailist $nailist, array $override = []): JadwalNailist
    {
        return JadwalNailist::create(array_merge([
            'nailist_id' => $nailist->id,
            'mulai' => now()->addDays(2)->setTime(10, 0),
            'selesai' => now()->addDays(2)->setTime(12, 0),
            'status' => 'tersedia',
        ], $override));
    }

    private function reservasi(User $customer, Nailist $nailist, JadwalNailist $jadwal, array $override = []): Reservasi
    {
        return Reservasi::create(array_merge([
            'user_id' => $customer->id,
            'nailist_id' => $nailist->id,
            'jadwal_id' => $jadwal->id,
            'total_harga' => 50000,
            'total_durasi' => 45,
            'status' => 'pending',
            'status_pembayaran' => 'belum_bayar',
            'total_dibayar' => 0,
        ], $override));
    }

    private function pembayaranDp(Reservasi $reservasi, string $status = 'terverifikasi'): Pembayaran
    {
        return Pembayaran::create([
            'reservasi_id' => $reservasi->id,
            'user_id' => $reservasi->user_id,
            'nominal' => (int) ceil($reservasi->total_harga * 0.5),
            'jenis_pembayaran' => 'dp',
            'bukti_pembayaran' => 'bukti-pembayaran/test.jpg',
            'status' => $status,
            'metode_pembayaran' => 'qris',
        ]);
    }

    public function test_admin_dapat_mengelola_kategori_dan_kategori_bawaan_dilindungi(): void
    {
        $admin = $this->akun('admin');

        $this->actingAs($admin)->post('/kategori-layanan', [
            'kode_kategori' => 'nail_care_test',
            'nama_kategori' => 'Nail Care Test',
        ])->assertRedirect(route('kategori-layanan.index'));

        $kategori = KategoriLayanan::where('kode_kategori', 'nail_care_test')->firstOrFail();

        $this->actingAs($admin)->put('/kategori-layanan/' . $kategori->id, [
            'kode_kategori' => 'nail_care_test',
            'nama_kategori' => 'Nail Care Updated',
        ])->assertRedirect(route('kategori-layanan.index'));

        $this->assertDatabaseHas('kategori_layanan', [
            'id' => $kategori->id,
            'nama_kategori' => 'Nail Care Updated',
        ]);

        $this->actingAs($admin)->delete('/kategori-layanan/' . $kategori->id)
            ->assertRedirect(route('kategori-layanan.index'));

        $bawaan = $this->kategori('press_on');
        $this->actingAs($admin)->delete('/kategori-layanan/' . $bawaan->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kategori_layanan', ['id' => $bawaan->id]);
    }

    public function test_kategori_menolak_kode_duplikat_dan_kode_tidak_valid(): void
    {
        $admin = $this->akun('admin');
        $this->kategori('press_on');

        $this->actingAs($admin)->post('/kategori-layanan', [
            'kode_kategori' => 'press_on',
            'nama_kategori' => 'Kategori Duplikat',
        ])->assertSessionHasErrors('kode_kategori');

        $this->actingAs($admin)->post('/kategori-layanan', [
            'kode_kategori' => 'Kode Tidak Valid!',
            'nama_kategori' => 'Kategori Baru',
        ])->assertSessionHasErrors('kode_kategori');
    }

    public function test_admin_dapat_membuat_layanan_dan_model_wajib_untuk_paket_nail_art(): void
    {
        $admin = $this->akun('admin');
        $kategori = $this->kategori('press_on');

        $this->actingAs($admin)->post('/layanan', [
            'kategori_id' => $kategori->id,
            'nama_layanan' => 'Press On Custom Test',
            'model' => 'custom',
            'harga' => 100000,
            'durasi' => 90,
            'deskripsi' => 'Deskripsi layanan',
            'status_aktif' => 1,
        ])->assertRedirect(route('layanan.index'));

        $this->assertDatabaseHas('layanan', [
            'nama_layanan' => 'Press On Custom Test',
            'model' => 'custom',
            'harga' => 100000,
        ]);

        $this->actingAs($admin)->post('/layanan', [
            'kategori_id' => $kategori->id,
            'nama_layanan' => 'Press On Tanpa Model',
            'harga' => 50000,
            'durasi' => 45,
            'status_aktif' => 1,
        ])->assertSessionHasErrors('model');
    }

    public function test_layanan_menolak_harga_negatif_dan_kategori_tidak_valid(): void
    {
        $admin = $this->akun('admin');
        $kategori = $this->kategori('manicure');

        $this->actingAs($admin)->post('/layanan', [
            'kategori_id' => $kategori->id,
            'nama_layanan' => 'Basic Manicure',
            'harga' => -100,
            'durasi' => 30,
            'status_aktif' => 1,
        ])->assertSessionHasErrors('harga');

        $this->actingAs($admin)->post('/layanan', [
            'kategori_id' => 99999,
            'nama_layanan' => 'Basic Manicure',
            'harga' => 30000,
            'durasi' => 30,
            'status_aktif' => 1,
        ])->assertSessionHasErrors('kategori_id');
    }

    public function test_admin_membuat_nailist_sekaligus_akun_dengan_password_hash(): void
    {
        $admin = $this->akun('admin');
        Role::firstOrCreate(['nama_role' => 'nailist']);

        $this->actingAs($admin)->post('/nailist', [
            'nama_nailist' => 'Bella Test',
            'spesialisasi' => 'Custom Nail Art',
            'deskripsi' => 'Nailist untuk pengujian',
            'status_aktif' => 1,
            'email' => 'bella.test@dearnails.test',
            'password' => 'Password12345',
            'password_confirmation' => 'Password12345',
        ])->assertRedirect(route('nailist.index'));

        $user = User::where('email', 'bella.test@dearnails.test')->firstOrFail();

        $this->assertTrue(Hash::check('Password12345', $user->password));
        $this->assertDatabaseHas('nailist', [
            'user_id' => $user->id,
            'nama_nailist' => 'Bella Test',
        ]);
        $this->assertDatabaseHas('roles', ['nama_role' => 'nailist']);
        $this->assertDatabaseHas('user_roles', ['user_id' => $user->id]);
    }

    public function test_nailist_menolak_email_duplikat_dan_spesialisasi_tidak_valid(): void
    {
        $admin = $this->akun('admin');
        $existing = $this->akun('nailist', 'existing@dearnails.test');

        $this->actingAs($admin)->post('/nailist', [
            'nama_nailist' => 'Nailist Baru',
            'spesialisasi' => 'Tidak Ada Dalam Daftar',
            'status_aktif' => 1,
            'email' => $existing->email,
            'password' => 'Password12345',
            'password_confirmation' => 'Password12345',
        ])->assertSessionHasErrors(['email', 'spesialisasi']);
    }

    public function test_admin_dapat_membuat_jadwal_dan_sistem_menolak_jadwal_bentrok(): void
    {
        $admin = $this->akun('admin');
        [, $nailist] = $this->nailistAktif();

        $mulai = now()->addDays(3)->setTime(10, 0);
        $selesai = now()->addDays(3)->setTime(12, 0);

        $this->actingAs($admin)->post('/jadwal-nailist', [
            'nailist_id' => $nailist->id,
            'mulai' => $mulai->format('Y-m-d H:i:s'),
            'selesai' => $selesai->format('Y-m-d H:i:s'),
            'status' => 'tersedia',
        ])->assertRedirect(route('jadwal-nailist.index'));

        $this->assertDatabaseHas('jadwal_nailist', [
            'nailist_id' => $nailist->id,
            'status' => 'tersedia',
        ]);

        $this->actingAs($admin)->post('/jadwal-nailist', [
            'nailist_id' => $nailist->id,
            'mulai' => $mulai->copy()->addMinutes(30)->format('Y-m-d H:i:s'),
            'selesai' => $selesai->copy()->addHour()->format('Y-m-d H:i:s'),
            'status' => 'tersedia',
        ])->assertSessionHasErrors('mulai');
    }

    public function test_jadwal_menolak_waktu_selesai_sebelum_waktu_mulai(): void
    {
        $admin = $this->akun('admin');
        [, $nailist] = $this->nailistAktif();

        $this->actingAs($admin)->post('/jadwal-nailist', [
            'nailist_id' => $nailist->id,
            'mulai' => now()->addDays(2)->setTime(12, 0)->format('Y-m-d H:i:s'),
            'selesai' => now()->addDays(2)->setTime(10, 0)->format('Y-m-d H:i:s'),
            'status' => 'tersedia',
        ])->assertSessionHasErrors('selesai');
    }

    public function test_customer_dapat_membuat_reservasi_dengan_total_harga_dari_database(): void
    {
        $customer = $this->akun('customer');
        [, $nailist] = $this->nailistAktif();
        $kategoriPaket = $this->kategori('press_on');
        $kategoriTambahan = $this->kategori('add_ons');
        $paket = $this->layanan($kategoriPaket, ['harga' => 75000, 'durasi' => 60]);
        $tambahan = $this->layanan($kategoriTambahan, [
            'nama_layanan' => 'Extra Accessories',
            'harga' => 15000,
            'durasi' => 15,
        ]);
        $jadwal = $this->jadwal($nailist, [
            'mulai' => now()->addDays(4)->setTime(10, 0),
            'selesai' => now()->addDays(4)->setTime(12, 0),
        ]);

        $this->actingAs($customer)->post('/reservasi', [
            'layanan_id' => $paket->id,
            'tambahan' => [$tambahan->id],
            'nailist_id' => $nailist->id,
            'jadwal_id' => $jadwal->id,
        ])->assertRedirect();

        $reservasi = Reservasi::firstOrFail();

        $this->assertSame(90000, (int) $reservasi->total_harga);
        $this->assertSame(75, (int) $reservasi->total_durasi);
        $this->assertSame(2, $reservasi->detail()->count());
        $this->assertSame('pending', $reservasi->status);
    }

    public function test_reservasi_menolak_paket_dari_kategori_tambahan(): void
    {
        $customer = $this->akun('customer');
        [, $nailist] = $this->nailistAktif();
        $kategoriTambahan = $this->kategori('add_ons');
        $tambahan = $this->layanan($kategoriTambahan);
        $jadwal = $this->jadwal($nailist);

        $this->actingAs($customer)->post('/reservasi', [
            'layanan_id' => $tambahan->id,
            'nailist_id' => $nailist->id,
            'jadwal_id' => $jadwal->id,
        ])->assertSessionHasErrors('layanan_id');

        $this->assertDatabaseCount('reservasi', 0);
    }

    public function test_admin_hanya_dapat_mengonfirmasi_reservasi_setelah_dp_terverifikasi(): void
    {
        $admin = $this->akun('admin');
        $customer = $this->akun('customer');
        [, $nailist] = $this->nailistAktif();
        $jadwal = $this->jadwal($nailist);
        $reservasi = $this->reservasi($customer, $nailist, $jadwal);

        $this->actingAs($admin)->patch('/reservasi/' . $reservasi->id . '/konfirmasi')
            ->assertSessionHasErrors('pembayaran');

        $this->pembayaranDp($reservasi);
        $reservasi->update([
            'status_pembayaran' => 'dp_terbayar',
            'total_dibayar' => 25000,
        ]);

        $this->actingAs($admin)->patch('/reservasi/' . $reservasi->id . '/konfirmasi')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reservasi', [
            'id' => $reservasi->id,
            'status' => 'confirmed',
        ]);
        $this->assertDatabaseHas('jadwal_nailist', [
            'id' => $jadwal->id,
            'status' => 'dipesan',
        ]);
    }

    public function test_admin_dapat_menolak_reservasi_dengan_alasan(): void
    {
        $admin = $this->akun('admin');
        $customer = $this->akun('customer');
        [, $nailist] = $this->nailistAktif();
        $jadwal = $this->jadwal($nailist);
        $reservasi = $this->reservasi($customer, $nailist, $jadwal);

        $this->actingAs($admin)->patch('/reservasi/' . $reservasi->id . '/tolak', [
            'alasan_penolakan' => 'Jadwal tidak dapat dipenuhi.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('reservasi', [
            'id' => $reservasi->id,
            'status' => 'rejected',
            'alasan_penolakan' => 'Jadwal tidak dapat dipenuhi.',
        ]);
    }

    public function test_customer_dapat_mengirim_bukti_dp_dan_admin_memverifikasinya(): void
    {
        Storage::fake('public');

        $admin = $this->akun('admin');
        $customer = $this->akun('customer');
        [, $nailist] = $this->nailistAktif();
        $jadwal = $this->jadwal($nailist);
        $reservasi = $this->reservasi($customer, $nailist, $jadwal, [
            'total_harga' => 100000,
        ]);

        $this->actingAs($customer)->post('/reservasi/' . $reservasi->id . '/pembayaran/dp', [
            'metode_pembayaran' => 'qris',
            'bukti_pembayaran' => UploadedFile::fake()->createWithContent(
                'bukti.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lXcAAAAASUVORK5CYII=')
            ),
        ])->assertRedirect(route('reservasi.show', $reservasi->id));

        $pembayaran = Pembayaran::where('reservasi_id', $reservasi->id)->firstOrFail();

        $this->assertSame(50000, (int) $pembayaran->nominal);
        $this->assertSame('menunggu', $pembayaran->status);
        Storage::disk('public')->assertExists($pembayaran->bukti_pembayaran);

        $this->actingAs($admin)->patch('/pembayaran/' . $pembayaran->id . '/verifikasi-dp')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pembayaran', [
            'id' => $pembayaran->id,
            'status' => 'terverifikasi',
            'diverifikasi_oleh' => $admin->id,
        ]);
        $this->assertDatabaseHas('reservasi', [
            'id' => $reservasi->id,
            'status_pembayaran' => 'dp_terbayar',
            'total_dibayar' => 50000,
        ]);
    }

    public function test_admin_dapat_mencatat_pelunasan_setelah_reservasi_selesai(): void
    {
        $admin = $this->akun('admin');
        $customer = $this->akun('customer');
        [, $nailist] = $this->nailistAktif();
        $jadwal = $this->jadwal($nailist, ['status' => 'dipesan']);
        $reservasi = $this->reservasi($customer, $nailist, $jadwal, [
            'status' => 'completed',
            'status_pembayaran' => 'dp_terbayar',
            'total_harga' => 100000,
            'total_dibayar' => 50000,
        ]);
        $this->pembayaranDp($reservasi);

        $this->actingAs($admin)->post('/reservasi/' . $reservasi->id . '/pelunasan', [
            'metode_pembayaran' => 'transfer_bank',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('pembayaran', [
            'reservasi_id' => $reservasi->id,
            'jenis_pembayaran' => 'pelunasan',
            'nominal' => 50000,
            'metode_pembayaran' => 'transfer_bank',
            'dicatat_oleh' => $admin->id,
        ]);
        $this->assertDatabaseHas('reservasi', [
            'id' => $reservasi->id,
            'status_pembayaran' => 'lunas',
            'total_dibayar' => 100000,
        ]);
    }

    public function test_customer_mengajukan_pembatalan_dan_admin_dapat_menyetujuinya(): void
    {
        $admin = $this->akun('admin');
        $customer = $this->akun('customer');
        [, $nailist] = $this->nailistAktif();
        $jadwal = $this->jadwal($nailist, ['status' => 'dipesan']);
        $reservasi = $this->reservasi($customer, $nailist, $jadwal, [
            'status' => 'confirmed',
        ]);

        $this->actingAs($customer)->post('/reservasi/' . $reservasi->id . '/pembatalan', [
            'alasan' => 'Ada keperluan mendadak.',
        ])->assertRedirect(route('reservasi.show', $reservasi->id));

        $pembatalan = Pembatalan::where('reservasi_id', $reservasi->id)->firstOrFail();

        $this->actingAs($admin)->post('/pembatalan/' . $pembatalan->id . '/approve')
            ->assertRedirect(route('pembatalan.show', $pembatalan->id));

        $this->assertDatabaseHas('pembatalan', [
            'id' => $pembatalan->id,
            'status' => 'approved',
            'confirmed_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('reservasi', [
            'id' => $reservasi->id,
            'status' => 'cancelled',
        ]);
        $this->assertDatabaseHas('jadwal_nailist', [
            'id' => $jadwal->id,
            'status' => 'tersedia',
        ]);
    }

    public function test_admin_dapat_menolak_pengajuan_pembatalan(): void
    {
        $admin = $this->akun('admin');
        $customer = $this->akun('customer');
        [, $nailist] = $this->nailistAktif();
        $jadwal = $this->jadwal($nailist);
        $reservasi = $this->reservasi($customer, $nailist, $jadwal);

        $pembatalan = Pembatalan::create([
            'reservasi_id' => $reservasi->id,
            'user_id' => $customer->id,
            'alasan' => 'Ada keperluan mendadak.',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->post('/pembatalan/' . $pembatalan->id . '/reject')
            ->assertRedirect(route('pembatalan.show', $pembatalan->id));

        $this->assertDatabaseHas('pembatalan', [
            'id' => $pembatalan->id,
            'status' => 'rejected',
            'confirmed_by' => $admin->id,
        ]);
    }

    public function test_customer_dapat_mengajukan_konsultasi_dan_nailist_memberikan_respons(): void
    {
        Storage::fake('local');

        $customer = $this->akun('customer');
        [$nailistUser, $nailist] = $this->nailistAktif();
        $kategori = $this->kategori('kuku_asli');
        $layanan = $this->layanan($kategori);

        $this->actingAs($customer)->post('/konsultasi', [
            'nailist_id' => $nailist->id,
            'kategori_id' => $kategori->id,
            'foto_kondisi' => UploadedFile::fake()->createWithContent(
                'kondisi.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lXcAAAAASUVORK5CYII=')
            ),
            'budget_min' => 50000,
            'budget_max' => 150000,
            'permintaan_khusus' => 'Ingin desain minimalis.',
        ])->assertRedirect();

        $konsultasi = Konsultasi::firstOrFail();

        $this->assertSame('pending', $konsultasi->status);
        Storage::disk('local')->assertExists($konsultasi->foto_kondisi);

        $this->actingAs($nailistUser)->patch('/konsultasi/' . $konsultasi->id . '/respond', [
            'layanan_id' => $layanan->id,
            'rekomendasi_desain' => 'Desain minimalis dengan warna nude.',
            'estimasi_harga' => 100000,
            'estimasi_durasi' => 60,
        ])->assertRedirect(route('konsultasi.show', $konsultasi->id));

        $this->assertDatabaseHas('konsultasi', [
            'id' => $konsultasi->id,
            'status' => 'responded',
            'responded_by' => $nailistUser->id,
            'layanan_id' => $layanan->id,
        ]);
    }

    public function test_customer_dapat_menyelesaikan_konsultasi_yang_sudah_direspons(): void
    {
        $customer = $this->akun('customer');
        [, $nailist] = $this->nailistAktif();
        $kategori = $this->kategori('press_on');

        $konsultasi = Konsultasi::create([
            'user_id' => $customer->id,
            'nailist_id' => $nailist->id,
            'kategori_id' => $kategori->id,
            'foto_kondisi' => 'konsultasi/kondisi/test.jpg',
            'budget_min' => 50000,
            'budget_max' => 100000,
            'status' => 'responded',
            'rekomendasi_desain' => 'Desain test',
            'estimasi_harga' => 75000,
            'estimasi_durasi' => 60,
        ]);

        $this->actingAs($customer)->patch('/konsultasi/' . $konsultasi->id . '/complete')
            ->assertRedirect(route('konsultasi.show', $konsultasi->id));

        $this->assertDatabaseHas('konsultasi', [
            'id' => $konsultasi->id,
            'status' => 'completed',
        ]);
    }

    public function test_admin_dapat_mengakses_laporan_dan_customer_ditolak(): void
    {
        $admin = $this->akun('admin');
        $customer = $this->akun('customer');

        $this->actingAs($admin)->get('/laporan/layanan-terlaris')
            ->assertOk();

        $this->actingAs($customer)->get('/laporan/layanan-terlaris')
            ->assertForbidden();
    }

    public function test_setiap_role_dibatasi_oleh_middleware(): void
    {
        $admin = $this->akun('admin');
        $customer = $this->akun('customer');
        [$nailistUser] = $this->nailistAktif();

        $this->actingAs($admin)->get('/uji-admin')->assertOk();
        $this->actingAs($customer)->get('/uji-customer')->assertOk();
        $this->actingAs($nailistUser)->get('/uji-nailist')->assertOk();

        $this->actingAs($customer)->get('/uji-admin')->assertForbidden();
        $this->actingAs($admin)->get('/uji-customer')->assertForbidden();
        $this->actingAs($customer)->get('/uji-nailist')->assertForbidden();
    }
}
