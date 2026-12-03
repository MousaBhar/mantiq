<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\LessonQuestionController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CourseEnrollmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\LessonProgressController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'page'])->defaults('page', 'about')->name('pages.about');
Route::get('/terms', [HomeController::class, 'page'])->defaults('page', 'terms')->name('pages.terms');
Route::get('/privacy', [HomeController::class, 'page'])->defaults('page', 'privacy')->name('pages.privacy');
Route::get('/contact', [HomeController::class, 'page'])->defaults('page', 'contact')->name('pages.contact');
Route::get('/offline', fn () => view('offline'))->name('offline');
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::get('/learn/{track}', [LearningController::class, 'index'])
    ->whereIn('track', ['tech', 'business'])
    ->name('learning.index');
Route::get('/podcasts', [LearningController::class, 'podcasts'])->name('learning.podcasts');
Route::get('/courses/{content}', [LearningController::class, 'show'])->name('learning.show');

Route::get('/verify', fn () => view('certificates.lookup'))->name('certificates.lookup');
Route::post('/verify', [CertificateController::class, 'lookup'])->middleware('throttle:20,1')->name('certificates.lookup.submit');
Route::get('/verify/{code}', [CertificateController::class, 'verify'])->middleware('throttle:60,1')->name('certificates.verify');

Route::get('/invitations/{token}', [InvitationController::class, 'show'])->name('invitations.show');

/*
|--------------------------------------------------------------------------
| Guests
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');

    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'form'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:5,1')->name('password.update');

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

/*
|--------------------------------------------------------------------------
| Authenticated learners
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    // Enrolment, lessons, quizzes
    Route::post('/courses/{content}/enroll', [CourseEnrollmentController::class, 'enroll'])->name('learning.enroll');
    Route::get('/lessons/{lesson}', [LearningController::class, 'lesson'])->name('learning.lessons.show');
    Route::post('/lessons/{lesson}/complete', [LessonProgressController::class, 'complete'])->name('learning.lessons.complete');
    Route::get('/lessons/{lesson}/quiz', [QuizController::class, 'show'])->name('quiz.show');
    Route::post('/lessons/{lesson}/quiz', [QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/quiz/attempts/{attempt}', [QuizController::class, 'attempt'])->name('quiz.attempt');

    // Spaced review
    Route::get('/review', [ReviewController::class, 'index'])->name('review.index');
    Route::post('/review/{review}', [ReviewController::class, 'answer'])->name('review.answer');

    // Certificates
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/pdf', [CertificateController::class, 'download'])->name('certificates.pdf');

    // Payments
    Route::get('/checkout/{content}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{content}', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
    Route::get('/orders', [CheckoutController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [CheckoutController::class, 'order'])->name('orders.show');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');

    // AI mentor
    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant.index');
    Route::middleware('throttle:assistant')->post('/assistant/send', [AssistantController::class, 'send'])->name('assistant.send');
    Route::get('/assistant/conversations', [AssistantController::class, 'conversations'])->name('assistant.conversations');
    Route::get('/assistant/conversations/{conversation}', [AssistantController::class, 'show'])->name('assistant.show');
    Route::delete('/assistant/conversations/{conversation}', [AssistantController::class, 'destroy'])->name('assistant.destroy');
});

/*
|--------------------------------------------------------------------------
| Teachers
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:teacher,admin'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/', [TeacherCourseController::class, 'index'])->name('index');
        Route::get('/courses/{content}', [TeacherCourseController::class, 'show'])->name('show');
        Route::post('/courses/{content}/invite', [TeacherCourseController::class, 'invite'])->name('invite');
    });

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class);

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');

        Route::resource('contents', ContentController::class);
        Route::resource('contents.lessons', LessonController::class);

        Route::post('/contents/{content}/lessons/{lesson}/questions', [LessonQuestionController::class, 'store'])
            ->name('lessons.questions.store');
        Route::delete('/contents/{content}/lessons/{lesson}/questions/{question}', [LessonQuestionController::class, 'destroy'])
            ->name('lessons.questions.destroy');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/receipt', [AdminOrderController::class, 'receipt'])->name('orders.receipt');
        Route::post('/orders/{order}/approve', [AdminOrderController::class, 'approve'])->name('orders.approve');
        Route::post('/orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');
    });
