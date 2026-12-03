<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Content;
use App\Models\Lesson;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CategorySeeder::class, RoleSeeder::class]);
    }

    private function user(string $role = 'user'): User
    {
        static $n = 0;
        $n++;

        return $this->saved((new User)->forceFill([
            'name' => "Test User {$n}",
            'email' => "user{$n}@example.test",
            'password' => bcrypt('password-123'),
            'role_id' => Role::where('slug', $role)->value('id'),
        ]));
    }

    private function saved(User $u): User
    {
        $u->save();

        return $u;
    }

    private function course(float $price = 0, int $lessons = 2): Content
    {
        $course = Content::create([
            'title' => 'Test course', 'title_ar' => 'دورة تجريبية', 'description' => 'Desc',
            'type' => 'course', 'track' => 'tech', 'status' => 'published', 'price' => $price,
            'category_id' => Category::where('track', 'tech')->value('id'), 'published_at' => now(),
            'level' => 'beginner',
        ]);

        foreach (range(1, $lessons) as $i) {
            Lesson::create([
                'content_id' => $course->id, 'title' => "Lesson $i", 'title_ar' => "درس $i",
                'sort_order' => $i, 'is_preview' => $i === 1,
            ]);
        }

        return $course;
    }

    public function test_public_pages_render_in_both_languages(): void
    {
        $this->course();

        foreach (['/', '/learn/tech', '/learn/business', '/podcasts', '/about', '/terms', '/privacy', '/contact', '/login', '/register', '/verify'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/locale/en')->assertRedirect();
        $this->get('/')->assertSee('dir="ltr"', false);
        $this->get('/locale/ar');
        $this->get('/')->assertSee('dir="rtl"', false);
    }

    public function test_registration_and_login(): void
    {
        $this->post('/register', [
            'name' => 'Sara', 'email' => 'sara@example.com',
            'password' => 'secret-pass-1', 'password_confirmation' => 'secret-pass-1',
        ])->assertRedirect();

        $this->assertAuthenticated();
        $this->post('/logout');
        $this->post('/login', ['email' => 'sara@example.com', 'password' => 'wrong'])->assertSessionHasErrors();
        $this->post('/login', ['email' => 'sara@example.com', 'password' => 'secret-pass-1'])->assertRedirect();
    }

    public function test_guests_cannot_open_private_areas(): void
    {
        foreach (['/dashboard', '/certificates', '/orders', '/admin', '/teacher'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_students_cannot_open_admin_or_teacher_areas(): void
    {
        $this->actingAs($this->user())->get('/admin')->assertForbidden();
        $this->actingAs($this->user())->get('/teacher')->assertForbidden();
    }

    public function test_completing_all_lessons_issues_a_certificate_with_pdf_and_verification(): void
    {
        $student = $this->user();
        $course = $this->course();

        $this->actingAs($student)->post("/courses/{$course->id}/enroll")->assertRedirect();

        foreach ($course->lessons as $lesson) {
            $this->actingAs($student)->post("/lessons/{$lesson->id}/complete")->assertRedirect();
        }

        $certificate = Certificate::where('user_id', $student->id)->firstOrFail();
        $this->assertMatchesRegularExpression('/^MNQ-[A-Z0-9]{4}-[A-Z0-9]{4}$/', $certificate->code);

        foreach (['ar', 'en'] as $lang) {
            $response = $this->actingAs($student)->get("/certificates/{$certificate->id}/pdf?lang={$lang}");
            $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $response->getContent());
        }

        // Another student cannot download it.
        $this->actingAs($this->user())->get("/certificates/{$certificate->id}/pdf")->assertForbidden();

        // Public verification works for guests (and via the API used by the QR code).
        auth()->logout();
        $this->get("/verify/{$certificate->code}")->assertOk()->assertSee($student->name);
        $this->getJson("/api/certificates/verify/{$certificate->code}")->assertOk()->assertJson(['valid' => true]);
        $this->get('/verify/MNQ-FAKE-CODE')->assertOk();
    }

    public function test_paid_course_requires_payment_approval(): void
    {
        config(['payments.methods.jawwal_pay.account' => '0599000000']);

        $student = $this->user();
        $admin = $this->user('admin');
        $course = $this->course(price: 49);

        $this->actingAs($student)->post("/courses/{$course->id}/enroll")->assertForbidden();

        $this->actingAs($student)->post("/checkout/{$course->id}", [
            'method' => 'jawwal_pay', 'payer_name' => 'Sara', 'payer_phone' => '0599111222', 'transaction_ref' => 'TX-1',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(Order::PENDING, $order->status);
        $this->assertFalse($student->courseEnrollments()->where('content_id', $course->id)->exists());

        $this->actingAs($admin)->post("/admin/orders/{$order->id}/approve")->assertRedirect();

        $this->assertSame(Order::PAID, $order->fresh()->status);
        $this->assertTrue($student->courseEnrollments()->where('content_id', $course->id)->exists());
    }

    public function test_checkout_requires_a_reference_or_receipt(): void
    {
        config(['payments.methods.palpay.account' => '0599000000']);
        $course = $this->course(price: 20);

        $this->actingAs($this->user())->post("/checkout/{$course->id}", [
            'method' => 'palpay', 'payer_name' => 'Sara', 'payer_phone' => '0599111222',
        ])->assertSessionHasErrors('transaction_ref');
    }

    public function test_admin_panel_pages_render(): void
    {
        $admin = $this->user('admin');
        $course = $this->course();

        foreach (['/admin', '/admin/categories', '/admin/users', '/admin/contents', '/admin/orders',
                  "/admin/contents/{$course->id}", "/admin/contents/{$course->id}/lessons", '/admin/contents/create'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_arabic_translation_file_is_valid_and_complete_for_core_strings(): void
    {
        $ar = json_decode(file_get_contents(lang_path('ar.json')), true, 512, JSON_THROW_ON_ERROR);

        foreach (['Log in', 'Sign up', 'Certificate of Completion', 'My Certificates', 'Home'] as $key) {
            $this->assertArrayHasKey($key, $ar);
            $this->assertNotSame($key, $ar[$key]);
        }
    }
}
