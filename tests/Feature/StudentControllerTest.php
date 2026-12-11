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

        $this->actingAs($editor)->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('Shared Student');

        $this->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonPath('students.0.name', 'Shared Student');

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

    public function test_student_page_returns_view_without_rendering_student_records(): void
    {
        $user = User::factory()->create();
        $this->createStudent('Fetch Only Student', 'fetch-only@example.com');

        $response = $this->actingAs($user)->get(route('students.index'));

        $response->assertOk()->assertViewIs('students.index');
        $response->assertDontSee('Fetch Only Student');
    }

    public function test_student_data_endpoint_paginates_results(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 12) as $number) {
            $this->createStudent("Student {$number}", "student{$number}@example.com");
        }

        $firstPage = $this->actingAs($user)->getJson(route('students.data', ['page' => 1]));
        $secondPage = $this->getJson(route('students.data', ['page' => 2]));

        $firstPage->assertOk()->assertJsonCount(10, 'students');
        $firstPage->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 2);
        $secondPage->assertOk()->assertJsonCount(2, 'students');
        $secondPage->assertJsonPath('current_page', 2)->assertJsonPath('last_page', 2);
    }

    public function test_student_data_endpoint_filters_search_results(): void
    {
        $user = User::factory()->create();
        $this->createStudent('Jane Example', 'jane@example.com');
        $this->createStudent('John Example', 'john@example.com');

        $response = $this->actingAs($user)->getJson(route('students.data', [
            'search' => 'jane',
            'page' => 1,
        ]));

        $response->assertOk()->assertJsonCount(1, 'students');
        $response->assertJsonPath('students.0.name', 'Jane Example');
        $response->assertJsonPath('current_page', 1)->assertJsonPath('last_page', 1);
    }

    public function test_student_data_endpoint_returns_empty_list_for_no_matches(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson(route('students.data', [
            'search' => 'nobody',
            'page' => 1,
        ]));

        $response->assertOk()->assertJsonCount(0, 'students');
        $response->assertJsonPath('last_page', 1);
    }

    private function createStudent(string $name, string $email): Student
    {
        return Student::create([
            'name' => $name,
            'email' => $email,
            'phone' => '555-1234',
            'address' => '1 Example Street',
            'date_of_birth' => '2000-01-01',
        ]);
    }
}
