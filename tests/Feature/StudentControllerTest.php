<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_authenticated_users_share_student_records(): void
    {
        $creator = User::factory()->create();
        $editor = User::factory()->create();
        $this->actingAs($creator)->post(route('students.store'), [
            'name' => 'Shared Student',
            'email' => 'student@example.com',
            'phone' => '555-1234',
            'address' => '1 Example Street',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect(route('students.index'));
        $student = Student::where('email', 'student@example.com')->firstOrFail();

        $response = $this->actingAs($editor)->get(route('students.index'));

        $response->assertOk()->assertSee('Shared Student');

        $this->put(route('students.update', $student), [
            'name' => 'Updated Shared Student',
            'email' => 'student@example.com',
            'phone' => '555-1234',
            'address' => '1 Example Street',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Updated Shared Student']);

        $this->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_guest_cannot_create_student(): void
    {
        $this->post(route('students.store'), [
            'name' => 'Unauthorized Student',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('students', 0);
    }
}
