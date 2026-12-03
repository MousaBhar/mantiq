<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\CourseInvitation;
use App\Models\Lesson;
use App\Models\Role;
use App\Models\User;
use App\Notifications\CourseInvitationReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TeacherAndInvitationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function userWithRole(string $slug): User
    {
        $role = Role::updateOrCreate(['slug' => $slug], ['name' => ucfirst($slug)]);

        return User::factory()->create(['role_id' => $role->id]);
    }

    private function course(?User $instructor = null, string $title = 'Laravel'): Content
    {
        $course = Content::create([
            'type' => 'course', 'track' => 'tech', 'title' => $title, 'price' => 50,
            'status' => 'published', 'instructor_id' => $instructor?->id,
        ]);
        Lesson::create(['content_id' => $course->id, 'title' => 'L1', 'sort_order' => 1]);

        return $course;
    }

    public function test_students_cannot_open_the_teacher_area(): void
    {
        $student = $this->userWithRole('user');

        $this->actingAs($student)->get(route('teacher.courses.index'))->assertForbidden();
    }

    public function test_a_teacher_only_sees_and_manages_their_own_courses(): void
    {
        $teacher = $this->userWithRole('teacher');
        $mine = $this->course($teacher, 'My Course');
        $other = $this->course($this->userWithRole('teacher'), 'Other Course');

        $this->actingAs($teacher)->get(route('teacher.courses.index'))
            ->assertOk()->assertSee('My Course')->assertDontSee('Other Course');

        $this->actingAs($teacher)->get(route('teacher.courses.show', $mine))->assertOk();
        $this->actingAs($teacher)->get(route('teacher.courses.show', $other))->assertForbidden();
        $this->actingAs($teacher)->post(route('teacher.courses.invite', $other), ['emails' => 'a@example.com'])->assertForbidden();
    }

    public function test_teacher_sees_student_progress(): void
    {
        $teacher = $this->userWithRole('teacher');
        $course = $this->course($teacher);
        $student = User::factory()->create(['name' => 'Layla Student']);
        $student->courseEnrollments()->create(['content_id' => $course->id, 'enrolled_at' => now()]);

        $this->actingAs($teacher)->get(route('teacher.courses.show', $course))
            ->assertOk()->assertSee('Layla Student');
    }

    public function test_invitations_are_created_and_sent_to_new_and_existing_users(): void
    {
        Notification::fake();

        $teacher = $this->userWithRole('teacher');
        $course = $this->course($teacher);
        $existing = User::factory()->create(['email' => 'known@example.com']);

        $this->actingAs($teacher)->post(route('teacher.courses.invite', $course), [
            'emails' => "known@example.com, new@example.com\nnot-an-email",
        ])->assertRedirect();

        $this->assertDatabaseCount('course_invitations', 2);
        Notification::assertSentTo($existing, CourseInvitationReceived::class);
        Notification::assertSentOnDemand(CourseInvitationReceived::class);
    }

    public function test_accepting_an_invitation_enrolls_the_invited_user_even_in_a_paid_course(): void
    {
        $course = $this->course(null);
        $user = User::factory()->create(['email' => 'student@example.com']);
        $invitation = CourseInvitation::create([
            'content_id' => $course->id, 'email' => 'student@example.com',
            'token' => 'tok-abc', 'expires_at' => now()->addDay(),
        ]);

        $this->actingAs($user)->get(route('invitations.show', 'tok-abc'))
            ->assertRedirect(route('learning.show', $course->id));

        $this->assertDatabaseHas('course_enrollments', ['user_id' => $user->id, 'content_id' => $course->id]);
        $this->assertNotNull($invitation->fresh()->accepted_at);
    }

    public function test_invitation_cannot_be_used_by_another_email_or_after_expiry(): void
    {
        $course = $this->course(null);
        $stranger = User::factory()->create(['email' => 'stranger@example.com']);

        CourseInvitation::create(['content_id' => $course->id, 'email' => 'invited@example.com', 'token' => 't1', 'expires_at' => now()->addDay()]);
        CourseInvitation::create(['content_id' => $course->id, 'email' => 'old@example.com', 'token' => 't2', 'expires_at' => now()->subDay()]);

        $this->actingAs($stranger)->get(route('invitations.show', 't1'))->assertForbidden();
        $this->assertDatabaseMissing('course_enrollments', ['user_id' => $stranger->id]);

        $this->get(route('invitations.show', 't2'))->assertStatus(410);
        $this->get(route('invitations.show', 'nope'))->assertStatus(410);
    }

    public function test_guests_see_the_invitation_and_are_sent_back_after_signing_in(): void
    {
        $course = $this->course(null, 'Invited Course');
        CourseInvitation::create(['content_id' => $course->id, 'email' => 'g@example.com', 'token' => 'guest-tok', 'expires_at' => now()->addDay()]);

        $this->get(route('invitations.show', 'guest-tok'))
            ->assertOk()->assertSee('Invited Course')
            ->assertSessionHas('url.intended', route('invitations.show', 'guest-tok'));
    }

    public function test_admin_can_promote_a_user_to_teacher_but_not_change_admins(): void
    {
        $admin = $this->userWithRole('admin');
        $this->userWithRole('teacher');
        $user = $this->userWithRole('user');

        $this->actingAs($admin)->patch(route('admin.users.role', $user), ['role' => 'teacher'])->assertRedirect();
        $this->assertTrue($user->fresh()->isTeacher());

        $otherAdmin = $this->userWithRole('admin');
        $this->actingAs($admin)->patch(route('admin.users.role', $otherAdmin), ['role' => 'user'])->assertForbidden();
    }

    public function test_admin_can_add_quiz_questions_with_blank_options_ignored(): void
    {
        $admin = $this->userWithRole('admin');
        $course = $this->course();
        $lesson = $course->lessons()->first();

        $this->actingAs($admin)->post(route('admin.contents.lessons.questions.store', [$course, $lesson]), [
            'question' => 'Pick C',
            'options' => ['', 'B', 'C', 'D'],
            'correct_index' => 2,
        ])->assertRedirect();

        $q = $lesson->questions()->firstOrFail();
        $this->assertSame(['B', 'C', 'D'], $q->options);
        $this->assertSame(1, $q->correct_index);
    }
}
