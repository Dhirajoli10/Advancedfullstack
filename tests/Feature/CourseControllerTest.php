<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_creates_course_with_authenticated_owner_not_submitted_owner(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($user)->post(route('courses.store'), [
            ...$this->courseData('Secure Course'),
            'user_id' => $otherUser->id,
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', [
            'name' => 'Secure Course',
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseMissing('courses', [
            'name' => 'Secure Course',
            'user_id' => $otherUser->id,
        ]);
    }

    public function test_user_sees_only_owned_courses(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $this->createCourse($user, 'My Course');
        $this->createCourse($otherUser, 'Other Course');

        $response = $this->actingAs($user)->get(route('courses.index'));

        $response->assertOk()->assertSee('My Course')->assertDontSee('Other Course');
    }

    public function test_user_cannot_access_another_users_course_operations(): void
    {
        $owner = User::factory()->create();
        $visitor = User::factory()->create();
        $course = $this->createCourse($owner, 'Private Course');

        $this->actingAs($visitor)
            ->get(route('courses.show', $course))
            ->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), $this->courseData('Changed Course'))
            ->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertModelExists($course);
    }

    public function test_owner_can_view_and_update_owned_course(): void
    {
        $owner = User::factory()->create();
        $course = $this->createCourse($owner, 'Owned Course');

        $this->actingAs($owner)->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), $this->courseData('Updated Course'))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course',
            'user_id' => $owner->id,
        ]);
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_admin_can_manage_any_users_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $course = $this->createCourse($owner, 'Admin Managed Course');

        $this->actingAs($admin)->get(route('courses.index'))->assertOk()->assertSee('Admin Managed Course');
        $this->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), $this->courseData('Updated By Admin'))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated By Admin',
        ]);
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_manage_course_gate_allows_admin_and_owner_only(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $otherUser = User::factory()->create();
        $course = $this->createCourse($owner, 'Gate Course');

        $this->assertTrue(Gate::forUser($owner)->allows('manage-course', $course));
        $this->assertTrue(Gate::forUser($admin)->allows('manage-course', $course));
        $this->assertFalse(Gate::forUser($otherUser)->allows('manage-course', $course));
    }

    public function test_course_search_returns_only_matching_courses_owned_by_normal_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $this->createCourse($user, 'Laravel Fundamentals');
        $this->createCourse($user, 'PHP Basics');
        $this->createCourse($otherUser, 'Laravel Administration');

        $response = $this->actingAs($user)->getJson(route('courses.search', ['search' => 'rave']));

        $response->assertOk()->assertJsonCount(1);
        $response->assertJsonFragment(['name' => 'Laravel Fundamentals']);
        $response->assertJsonMissing(['name' => 'Laravel Administration']);
    }

    public function test_admin_course_search_includes_matching_courses_from_all_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $firstOwner = User::factory()->create();
        $secondOwner = User::factory()->create();
        $this->createCourse($firstOwner, 'Laravel Fundamentals');
        $this->createCourse($secondOwner, 'Advanced Laravel');

        $response = $this->actingAs($admin)->getJson(route('courses.search', ['search' => 'Laravel']));

        $response->assertOk()->assertJsonCount(2);
        $response->assertJsonFragment(['name' => 'Laravel Fundamentals']);
        $response->assertJsonFragment(['name' => 'Advanced Laravel']);
    }

    public function test_course_search_returns_empty_array_when_no_course_matches(): void
    {
        $user = User::factory()->create();
        $this->createCourse($user, 'PHP Basics');

        $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => 'No matching course']))
            ->assertOk()
            ->assertExactJson([]);
    }

    private function createCourse(User $owner, string $name): Course
    {
        return $owner->courses()->create($this->courseData($name));
    }

    private function courseData(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'A course description.',
            'duration' => 8,
            'fee' => 120.00,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];
    }
}
