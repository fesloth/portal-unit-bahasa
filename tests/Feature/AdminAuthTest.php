<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_login_page_is_accessible(): void
    {
        $this->get('/login')->assertOk()->assertSee('_token', false);
    }

    public function test_login_with_wrong_credentials_fails(): void
    {
        User::factory()->create(['email' => 'admin@test.test', 'password' => 'secret-password', 'is_admin' => true]);

        $this->post('/login', ['email' => 'admin@test.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        User::factory()->create([
            'email' => 'admin@test.test',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->post('/login', ['email' => 'admin@test.test', 'password' => 'secret-password'])
            ->assertRedirect('/admin');

        $this->get('/admin')->assertOk()->assertSee('Dashboard Administrator');
    }

    public function test_non_admin_user_cannot_access_admin_area(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_logout_ends_session(): void
    {
        User::factory()->create([
            'email' => 'admin@test.test',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->post('/login', ['email' => 'admin@test.test', 'password' => 'secret-password']);
        $this->post('/logout')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_seeder_uses_env_credentials_and_hashes_password(): void
    {
        $this->seed(AdminSeeder::class);

        $email = env('ADMIN_EMAIL', 'admin@linguacenter.test');
        $password = env('ADMIN_PASSWORD', 'password-admin');

        $admin = User::where('email', $email)->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
        $this->assertNotSame($password, $admin->password);
        $this->assertTrue(Hash::check($password, $admin->password));
    }
}
