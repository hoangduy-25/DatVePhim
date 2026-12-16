<?php

namespace Tests\Feature;

use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_auth_pages(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/forgot-password')->assertOk();
    }

    public function test_user_can_register_and_login_and_logout(): void
    {
        $response = $this->post('/register', [
            'name' => 'Nguyen Van Test',
            'username' => 'testuser01',
            'email' => 'testuser01@example.com',
            'phone' => '0909123456',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'testuser01',
            'email' => 'testuser01@example.com',
            'role' => UserRole::Customer->value,
        ]);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post('/login', [
            'username' => 'testuser01',
            'password' => 'Password123!',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }

    public function test_locked_user_cannot_login(): void
    {
        User::factory()->create([
            'username' => 'lockeduser',
            'status' => UserStatus::Locked,
            'password' => 'Password123!',
        ]);

        $this->post('/login', [
            'username' => 'lockeduser',
            'password' => 'Password123!',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_forgot_password_with_security_question(): void
    {
        $user = User::factory()->create([
            'username' => 'forgotuser',
            'security_question' => 'Tên trường tiểu học đầu tiên của bạn là gì?',
            'security_answer_hash' => Hash::make('nguyen du'),
            'password' => 'OldPassword123!',
        ]);

        $this->postJson('/forgot-password/lookup', ['username' => 'forgotuser'])
            ->assertOk()
            ->assertJson(['question' => 'Tên trường tiểu học đầu tiên của bạn là gì?']);

        $this->post('/forgot-password', [
            'username' => 'forgotuser',
            'security_answer' => '  Nguyen Du ',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect(route('login'));

        $user->refresh();
        $this->assertTrue(Hash::check('NewPassword123!', $user->password));
    }

    public function test_authenticated_user_can_update_profile_security_question_and_password(): void
    {
        $user = User::factory()->create([
            'password' => 'Password123!',
        ]);

        $this->actingAs($user);

        $this->get('/profile')->assertOk();

        $this->put('/profile/info', [
            'name' => 'Updated Name',
            'email' => $user->email,
            'phone' => '0911222333',
            'date_of_birth' => '2000-01-15',
            'gender' => Gender::Female->value,
        ])->assertSessionHasNoErrors();

        $this->put('/profile/security-question', [
            'security_question' => 'Tên thú cưng đầu tiên của bạn?',
            'security_answer' => 'Milo',
            'current_password' => 'Password123!',
        ])->assertSessionHasNoErrors();

        $this->put('/profile/password', [
            'current_password' => 'Password123!',
            'password' => 'BrandNewPass123!',
            'password_confirmation' => 'BrandNewPass123!',
        ])->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('Updated Name', $user->name);
        $this->assertSame(Gender::Female, $user->gender);
        $this->assertTrue(Hash::check('milo', $user->security_answer_hash));
        $this->assertTrue(Hash::check('BrandNewPass123!', $user->password));
    }

    public function test_role_middleware_blocks_non_admin_and_allows_admin(): void
    {
        Route::middleware(['web', 'auth', 'role:admin'])->get('/_test-admin-only', fn () => 'ok');

        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($customer)->get('/_test-admin-only')->assertForbidden();
        $this->actingAs($admin)->get('/_test-admin-only')->assertOk();
    }

    public function test_database_seeder_populates_core_tables(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', ['username' => 'admin', 'role' => UserRole::Admin->value]);
        $this->assertDatabaseHas('users', ['username' => 'minhkhoi99', 'role' => UserRole::Customer->value]);
        $this->assertDatabaseCount('movies', 3);
        $this->assertDatabaseCount('cinemas', 1);
        $this->assertDatabaseCount('rooms', 1);
        $this->assertDatabaseCount('seats', 48);
        $this->assertDatabaseCount('showtimes', 1);
        $this->assertDatabaseCount('bookings', 1);
    }
}
