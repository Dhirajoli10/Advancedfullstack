<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_registration_authenticates_user_with_hashed_password_and_user_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Taylor User',
            'email' => 'taylor@example.com',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'taylor@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertNotSame('correct-horse-battery', $user->password);
        $this->assertTrue(Hash::check('correct-horse-battery', $user->password));
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'taylor@example.com']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Another User',
            'email' => 'taylor@example.com',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_mismatched_password_confirmation(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Taylor User',
            'email' => 'taylor@example.com',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'different-password',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_invalid_email_and_missing_fields(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_authenticates_user_and_regenerates_session(): void
    {
        User::factory()->create([
            'email' => 'taylor@example.com',
            'password' => 'correct-horse-battery',
        ]);
        $previousSessionId = session()->getId();

        $response = $this->post(route('login.store'), [
            'email' => 'taylor@example.com',
            'password' => 'correct-horse-battery',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_login_rejects_invalid_credentials_with_generic_error(): void
    {
        User::factory()->create([
            'email' => 'taylor@example.com',
            'password' => 'correct-horse-battery',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'taylor@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'These credentials do not match our records.',
        ]);
        $this->assertGuest();
    }

    public function test_logout_invalidates_authentication_and_protects_pages(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $previousToken = session()->token();

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotSame($previousToken, session()->token());
        $this->get(route('courses.index'))->assertRedirect(route('login'));
    }

    public function test_admin_seeder_creates_hashed_admin_account(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));
    }

    public function test_guest_can_view_login_and_registration_forms(): void
    {
        $this->get(route('login'))->assertOk()->assertViewIs('auth.login');
        $this->get(route('register'))->assertOk()->assertViewIs('auth.register');
    }

    public function test_guest_is_redirected_from_protected_course_and_student_routes(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
    }
}
