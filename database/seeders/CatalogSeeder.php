<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Content;
use App\Models\Lesson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Launch catalog: bilingual (Arabic / English) courses with embedded YouTube
 * videos, written notes and quizzes. Idempotent — safe to run repeatedly.
 *
 * Enabled by default; set MANTIQ_SEED_CATALOG=false to skip it.
 * Videos are embedded from their owners' YouTube channels (never re-hosted);
 * run `php artisan mantiq:check-videos` to confirm every link is available.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->call([CategorySeeder::class, RoleSeeder::class]);

            $courses = array_merge(
                require __DIR__ . '/data/catalog_tech.php',
                require __DIR__ . '/data/catalog_business.php'
            );

            foreach ($courses as $i => $course) {
                $this->seedCourse($course, $i);
            }

            foreach (require __DIR__ . '/data/catalog_podcasts.php' as $p) {
                Content::updateOrCreate(
                    ['type' => 'podcast', 'title' => $p['title']],
                    [
                        'track' => null,
                        'title_ar' => $p['title_ar'],
                        'description' => $p['description'],
                        'description_ar' => $p['description_ar'],
                        'media_url' => $p['url'],
                        'duration_minutes' => $p['min'],
                        'price' => 0,
                        'status' => 'published',
                        'published_at' => now(),
                    ]
                );
            }
        });
    }

    private function seedCourse(array $c, int $index): void
    {
        $categoryId = Category::where('track', $c['track'])->where('name', $c['category'])->value('id');

        $content = Content::updateOrCreate(
            ['type' => 'course', 'title' => $c['title']],
            [
                'track' => $c['track'],
                'category_id' => $categoryId,
                'title_ar' => $c['title_ar'],
                'description' => $c['description'],
                'description_ar' => $c['description_ar'],
                'cover' => 'https://img.youtube.com/vi/' . $c['cover'] . '/hqdefault.jpg',
                'price' => $c['price'] ?? 0,
                'status' => 'published',
                'level' => $c['level'],
                'is_featured' => $c['featured'] ?? false,
                'duration_minutes' => collect($c['lessons'])->sum('min') ?: null,
                'published_at' => now()->subDays(count(require __DIR__ . '/data/catalog_tech.php') + 5 - $index),
            ]
        );

        $kept = [];
        foreach ($c['lessons'] as $order => $l) {
            $lesson = Lesson::updateOrCreate(
                ['content_id' => $content->id, 'title' => $l['title']],
                [
                    'title_ar' => $l['title_ar'],
                    'description' => $l['description'],
                    'description_ar' => $l['description_ar'],
                    'body' => $l['notes'],
                    'body_ar' => $l['notes_ar'],
                    'video_url' => $l['video'],
                    'duration_minutes' => $l['min'] ?: null,
                    'is_preview' => $l['preview'] ?? false,
                    'sort_order' => $order + 1,
                ]
            );
            $kept[] = $lesson->id;

            $lesson->questions()->delete();
            foreach ($l['quiz'] as $q => [$qEn, $qAr, $oEn, $oAr, $correct, $eEn, $eAr]) {
                $lesson->questions()->create([
                    'question' => $qEn, 'question_ar' => $qAr,
                    'options' => $oEn, 'options_ar' => $oAr,
                    'correct_index' => $correct,
                    'explanation' => $eEn, 'explanation_ar' => $eAr,
                    'sort_order' => $q + 1,
                ]);
            }
        }

        // Drop lessons that were removed from the catalog definition.
        $content->lessons()->whereNotIn('id', $kept)->delete();
    }
}
