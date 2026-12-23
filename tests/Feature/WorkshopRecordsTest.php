<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopRecordsTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_description_and_active_status_are_saved(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['name' => 'Design', 'duration' => '12', 'fee' => '15000', 'difficulty' => 'Medium'];

        $this->post('/courses', $data + ['description' => 'Intro', 'is_active' => '0'])
            ->assertSessionHasNoErrors()->assertRedirect('/courses');
        $course = Course::sole();
        $this->assertSame('Intro', $course->description);
        $this->assertFalse((bool) $course->is_active);

        $this->put("/courses/{$course->id}", $data + ['description' => 'Updated', 'is_active' => '1'])
            ->assertSessionHasNoErrors()->assertRedirect('/courses');
        $course->refresh();
        $this->assertSame('Updated', $course->description);
        $this->assertTrue((bool) $course->is_active);
    }

    public function test_student_address_and_birth_date_can_be_saved_changed_and_cleared(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['name' => 'Example', 'email' => 'test@example.com', 'phone' => '123'];

        $this->post('/students', $data + ['address' => 'Patan', 'date_of_birth' => '2001-03-01'])
            ->assertSessionHasNoErrors()->assertRedirect('/students');
        $student = Student::sole();
        $this->assertSame('Patan', $student->address);
        $this->assertSame('2001-03-01', $student->date_of_birth?->toDateString());

        foreach ([['Bhaktapur', '2002-04-02'], [null, null]] as [$address, $date]) {
            $this->put("/students/{$student->id}", $data + ['address' => $address, 'date_of_birth' => $date])
                ->assertSessionHasNoErrors()->assertRedirect('/students');
            $student->refresh();
            $this->assertSame($address, $student->address);
            $this->assertSame($date, $student->date_of_birth?->toDateString());
        }
    }

    public function test_students_with_identical_timestamps_have_stable_page_boundaries(): void
    {
        $this->actingAs(User::factory()->create());
        $this->freezeTime();
        $ids = [];
        for ($i = 1; $i <= 26; $i++) {
            $ids[] = Student::create([
                'name' => "Test $i", 'email' => "test$i@example.com", 'phone' => "555$i",
            ])->id;
        }

        foreach (array_chunk(array_reverse($ids), 10) as $index => $expected) {
            $page = $index + 1;
            $rows = $this->getJson("/students/data?page=$page")->assertOk()
                ->assertJsonPath('current_page', $page)->assertJsonPath('last_page', 3)
                ->json('students');
            $this->assertSame($expected, array_column($rows, 'id'));
        }
    }
}
