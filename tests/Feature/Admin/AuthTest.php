<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    }

    public function test_guest_accessing_admin_dashboard_is_redirected_to_login(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_login_successful_for_active_user(): void
    {
        $user = User::factory()->create([
            'email' => 'active@example.com',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this->post(route('admin.login'), [
            'email' => 'active@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_for_wrong_password_with_generic_message(): void
    {
        User::factory()->create([
            'email' => 'active@example.com',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login'), [
            'email' => 'active@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors([
            'email' => 'Email atau password salah.',
        ]);
        $this->assertGuest();
    }

    public function test_inactive_user_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => false,
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login'), [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors([
            'email' => 'Email atau password salah.',
        ]);
        $this->assertGuest();
        $this->assertStringNotContainsString('dinonaktifkan', session('errors')->first('email'));
    }

    public function test_inactive_user_failed_attempts_are_throttled(): void
    {
        User::factory()->create([
            'email' => 'inactive-throttle@example.com',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => false,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $response = $this->post(route('admin.login'), [
                'email' => 'inactive-throttle@example.com',
                'password' => 'password123',
            ]);
            $response->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        }

        $response = $this->post(route('admin.login'), [
            'email' => 'inactive-throttle@example.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', $errors[0]);
    }

    public function test_active_user_deactivated_during_session_is_redirected_to_login_and_logged_out(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($user);

        $user->update(['is_active' => false]);

        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_sixth_failed_attempt_is_throttled(): void
    {
        $email = 'bruteforce@example.com';

        for ($i = 0; $i < 5; $i++) {
            $response = $this->post(route('admin.login'), [
                'email' => $email,
                'password' => 'wrongpassword',
            ]);
            $response->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        }

        $response = $this->post(route('admin.login'), [
            'email' => $email,
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', $errors[0]);
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_non_admin_role_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'editor@example.test',
            'password' => 'password123',
            'role' => User::ROLE_EDITOR,
            'is_active' => true,
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login'), [
            'email' => 'editor@example.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        $this->assertGuest();
    }

    public function test_logged_in_non_admin_gets_403_on_dashboard(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);
        $this->actingAs($editor)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_logout_with_post_ends_session_and_get_to_logout_fails(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        // GET ke logout tidak berfungsi (405 Method Not Allowed)
        $this->actingAs($user)
            ->get(route('admin.logout'))
            ->assertStatus(405);

        // POST logout mengakhiri sesi
        $response = $this->actingAs($user)
            ->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_public_pages_remain_200(): void
    {
        $this->get('/')->assertOk();
        $this->get('/galeri')->assertOk();
        $this->get('/capaian-kinerja')->assertOk();
    }

    public function test_admin_pages_send_no_store_headers(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
        
        $login = $this->get(route('admin.login'));
        $this->assertStringContainsString('no-store', $login->headers->get('Cache-Control'));
        
        $dashboard = $this->actingAs($admin)->get(route('admin.dashboard'));
        $this->assertStringContainsString('no-store', $dashboard->headers->get('Cache-Control'));
        }
}
