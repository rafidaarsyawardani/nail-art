<?php
namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndRoleTest extends TestCase
{
    use RefreshDatabase;

    // Membuat akun dengan role tertentu
    private function buatAkun(string $role): User
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => $role . '@test.com',
            'password' => 'Password12345',
        ]);

        $roleData = Role::create([
            'nama_role' => $role,
        ]);

        UserRole::create([
            'user_id' => $user->id,
            'role_id' => $roleData->id,
        ]);

        return $user;
    }

    // 1. Login dengan akun yang benar
    public function test_customer_dapat_login_dengan_benar(): void
    {
        $user = $this->buatAkun('customer');

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password12345',
        ]);

        $response->assertRedirect('/home');

        $this->assertAuthenticatedAs($user);

        $this->assertEquals(
            'customer',
            session('user_role')
        );
    }

    // 2. Login dengan password yang salah
    public function test_login_ditolak_jika_password_salah(): void
    {
        $user = $this->buatAkun('customer');

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password_salah',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // 3. Password harus tersimpan dalam bentuk hash
    public function test_password_tersimpan_dalam_bentuk_hash(): void
    {
        $user = $this->buatAkun('customer');

        $user->refresh();

        $this->assertNotEquals(
            'Password12345',
            $user->password
        );

        $this->assertTrue(
            Hash::check('Password12345', $user->password)
        );
    }

    // 4. Pengguna dapat logout
    public function test_pengguna_dapat_logout(): void
    {
        $user = $this->buatAkun('customer');

        $response = $this->actingAs($user)
            ->post('/logout');

        $response->assertRedirect('/login');

        $this->assertGuest();
    }

    // 5. Pengunjung harus login untuk mengakses halaman admin
    public function test_guest_tidak_dapat_mengakses_halaman_admin(): void
    {
        $response = $this->get('/pembayaran');

        $response->assertRedirect('/login');
    }

    // 6. Customer tidak boleh mengakses halaman admin
    public function test_customer_ditolak_mengakses_halaman_admin(): void
    {
        $user = $this->buatAkun('customer');

        $response = $this->actingAs($user)
            ->get('/pembayaran');

        $response->assertForbidden();
    }
}
