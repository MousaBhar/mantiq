<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Content;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $published = fn () => Content::where('status', 'published')->where('type', 'course');

        $featured = $published()->with('category')->withCount('lessons')
            ->orderByDesc('is_featured')->orderByDesc('published_at')->limit(6)->get();

        $stats = Cache::remember('home.stats', 300, fn () => [
            'courses' => Content::where('status', 'published')->where('type', 'course')->count(),
            'lessons' => Lesson::whereHas('content', fn ($q) => $q->where('status', 'published'))->count(),
            'learners' => User::count(),
        ]);

        return view('home', [
            'featured' => $featured,
            'stats' => $stats,
            'techCategories' => Category::where('track', 'tech')->where('is_active', true)->orderBy('sort_order')->limit(8)->get(),
            'businessCategories' => Category::where('track', 'business')->where('is_active', true)->orderBy('sort_order')->limit(8)->get(),
        ]);
    }

    public function page(string $page): View
    {
        abort_unless(in_array($page, ['about', 'terms', 'privacy', 'contact'], true), 404);

        return view('pages.' . $page);
    }
}
