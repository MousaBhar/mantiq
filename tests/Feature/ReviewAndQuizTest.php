<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\Lesson;
use App\Models\LessonReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewAndQuizTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function lesson(float $price = 0, bool $withQuestions = false): Lesson
    {
        $course = Content::create([
            'type' => 'course', 'track' => 'tech', 'title' => 'Git Course',
            'price' => $price, 'status' => 'published',
        ]);

        $lesson = Lesson::create(['content_id' => $course->id, 'title' => 'Branches', 'sort_order' => 1]);

        if ($withQuestions) {
            $lesson->questions()->create(['question' => 'Q1', 'options' => ['a', 'b'], 'correct_index' => 0, 'sort_order' => 1]);
            $lesson->questions()->create(['question' => 'Q2', 'options' => ['a', 'b'], 'correct_index' => 1, 'sort_order' => 2]);
        }

        return $lesson;
    }

    public function test_completing_a_lesson_schedules_its_first_review_for_tomorrow(): void
    {
        $user = User::factory()->create();
        $lesson = $this->lesson();

        $this->actingAs($user)->post(route('learning.lessons.complete', $lesson));

        $review = LessonReview::where('user_id', $user->id)->where('lesson_id', $lesson->id)->firstOrFail();
        $this->assertSame(0, $review->stage);
        $this->assertTrue($review->due_at->isFuture());
    }

    public function test_due_reviews_are_listed_and_answers_move_the_schedule(): void
    {
        $user = User::factory()->create();
        $lesson = $this->lesson();
        $review = LessonReview::create(['user_id' => $user->id, 'lesson_id' => $lesson->id, 'stage' => 0, 'due_at' => now()->subHour()]);

        $this->actingAs($user)->get(route('review.index'))->assertOk()->assertSee('Branches');

        $this->actingAs($user)->post(route('review.answer', $review->id), ['remembered' => 1]);
        $review->refresh();
        $this->assertSame(1, $review->stage);
        $this->assertTrue($review->due_at->greaterThan(now()->addDays(2)));

        $this->actingAs($user)->post(route('review.answer', $review->id), ['remembered' => 0]);
        $this->assertSame(0, $review->fresh()->stage);
    }

    public function test_a_user_cannot_answer_someone_elses_review(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $review = LessonReview::create(['user_id' => $owner->id, 'lesson_id' => $this->lesson()->id, 'stage' => 0, 'due_at' => now()]);

        $this->actingAs($other)->post(route('review.answer', $review->id), ['remembered' => 1])->assertNotFound();
    }

    public function test_quiz_is_scored_out_of_20(): void
    {
        $user = User::factory()->create();
        $lesson = $this->lesson(0, true);
        $questions = $lesson->questions;

        $this->actingAs($user)->get(route('quiz.show', $lesson))->assertOk()->assertSee('Q1');

        // One of two correct => 10/20 (a pass).
        $response = $this->actingAs($user)->post(route('quiz.submit', $lesson), [
            'answers' => [$questions[0]->id => 0, $questions[1]->id => 0],
        ]);

        $attempt = $user->quizAttempts()->firstOrFail();
        $this->assertSame(1, $attempt->correct);
        $this->assertEquals(10.0, $attempt->score);
        $this->assertTrue($attempt->passed());
        $response->assertRedirect(route('quiz.attempt', $attempt));

        $this->actingAs($user)->get(route('quiz.attempt', $attempt))->assertOk()->assertSee('10/20');

        // Both correct => 20/20.
        $this->actingAs($user)->post(route('quiz.submit', $lesson), [
            'answers' => [$questions[0]->id => 0, $questions[1]->id => 1],
        ]);
        $this->assertEquals(20.0, $user->quizAttempts()->latest('id')->first()->score);
    }

    public function test_quiz_requires_access_and_attempts_are_private(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $paid = $this->lesson(100, true);
        $this->actingAs($user)->get(route('quiz.show', $paid))->assertForbidden();

        $free = Lesson::create(['content_id' => Content::create([
            'type' => 'course', 'track' => 'tech', 'title' => 'Free', 'price' => 0, 'status' => 'published',
        ])->id, 'title' => 'L', 'sort_order' => 1]);
        $free->questions()->create(['question' => 'Q', 'options' => ['a', 'b'], 'correct_index' => 0, 'sort_order' => 1]);

        $this->actingAs($user)->post(route('quiz.submit', $free), ['answers' => [$free->questions[0]->id => 0]]);
        $attempt = $user->quizAttempts()->firstOrFail();

        $this->actingAs($other)->get(route('quiz.attempt', $attempt))->assertNotFound();
    }
}
