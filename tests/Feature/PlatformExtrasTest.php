<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformExtrasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_language_switch_sets_rtl_for_arabic(): void
    {
        $this->get('/lang/ar')->assertRedirect();
        $this->get(route('offline'))->assertOk()->assertSee('dir="rtl"', false)->assertSee('أنت غير متصل');
        $this->get('/lang/xx')->assertNotFound();
    }

    public function test_finishing_a_course_creates_a_notification_that_opens_the_certificate(): void
    {
        $user = User::factory()->create();
        $course = Content::create(['type' => 'course', 'track' => 'tech', 'title' => 'C', 'price' => 0, 'status' => 'published']);
        $lesson = Lesson::create(['content_id' => $course->id, 'title' => 'L', 'sort_order' => 1]);

        $this->actingAs($user)->post(route('learning.lessons.complete', $lesson));

        $this->assertSame(1, $user->unreadNotifications()->count());

        $notification = $user->notifications()->first();
        $this->actingAs($user)->get(route('notifications.open', $notification->id))
            ->assertRedirect(route('certificates.show', $user->certificates()->first(), false));

        $this->assertSame(0, $user->unreadNotifications()->count());
    }

    public function test_notifications_never_redirect_off_site(): void
    {
        $user = User::factory()->create();
        $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'x',
            'data' => ['title' => 't', 'message' => 'm', 'url' => '//evil.example/phish'],
        ]);

        $this->actingAs($user)->get(route('notifications.open', $user->notifications()->first()->id))
            ->assertRedirect(route('notifications.index'));
    }

    public function test_pwa_files_exist(): void
    {
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('site.webmanifest'));
    }

    public function test_learner_api_returns_reviews_and_notifications(): void
    {
        $user = User::factory()->create();

        \Laravel\Sanctum\Sanctum::actingAs($user);

        $this->getJson('/api/me/reviews')->assertOk()->assertExactJson([]);
        $this->getJson('/api/me/notifications')->assertOk()->assertJsonPath('unread', 0);
    }
}
