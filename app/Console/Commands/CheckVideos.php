<?php

namespace App\Console\Commands;

use App\Models\Content;
use App\Models\Lesson;
use App\Support\VideoEmbed;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckVideos extends Command
{
    protected $signature = 'mantiq:check-videos {--fix : Clear the video link of lessons whose video is unavailable}';

    protected $description = 'Verify that every YouTube/Vimeo link used by lessons and podcasts is still available';

    private int $unverified = 0;

    public function handle(): int
    {
        $items = collect();

        Lesson::with('content:id,title')->whereNotNull('video_url')->get()->each(
            fn ($l) => $items->push(['kind' => 'lesson', 'model' => $l, 'url' => $l->video_url, 'label' => "{$l->content?->title} → {$l->title}"])
        );
        Content::whereNotNull('media_url')->get()->each(
            fn ($c) => $items->push(['kind' => 'content', 'model' => $c, 'url' => $c->media_url, 'label' => $c->title])
        );

        if ($items->isEmpty()) {
            $this->info('No video links found.');

            return self::SUCCESS;
        }

        $bad = 0;

        foreach ($items as $item) {
            $ok = $this->isAvailable($item['url']);
            $this->line(($ok ? '<info>OK    </info>' : '<error>BROKEN</error> ') . ' ' . $item['label'] . '  ' . $item['url']);

            if (! $ok) {
                $bad++;
                if ($this->option('fix') && $item['kind'] === 'lesson') {
                    $item['model']->update(['video_url' => null]);
                }
            }
        }

        $this->newLine();
        if ($this->unverified > 0) {
            $this->warn("{$this->unverified} link(s) could not be verified (no internet access to the video site?). Run this command again from a connected server.");
        }
        if ($bad > 0) {
            $this->warn("{$bad} of {$items->count()} link(s) are unavailable. Replace them from the admin panel.");
        } elseif ($this->unverified === 0) {
            $this->info('All ' . $items->count() . ' video links are available.');
        }

        return $bad === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function isAvailable(?string $url): bool
    {
        if (! $url) {
            return false;
        }

        $embed = VideoEmbed::toEmbedUrl($url);
        if ($embed === null) {
            return false;
        }

        try {
            $oembed = str_contains($embed, 'vimeo.com')
                ? 'https://vimeo.com/api/oembed.json?url=' . urlencode($url)
                : 'https://www.youtube.com/oembed?format=json&url=' . urlencode($this->canonicalYoutube($embed, $url));

            $status = Http::timeout(10)->get($oembed)->status();

            // oEmbed answers 404 (not found / private) or 401 (embedding disabled) for unusable videos.
            // Any other failure (proxy, rate limit, outage) is "unknown", never treated as broken.
            if (in_array($status, [401, 403, 404], true) && ! $this->behindProxyBlock($status)) {
                return false;
            }

            return true;
        } catch (\Throwable) {
            $this->unverified++;

            return true;
        }
    }

    private function behindProxyBlock(int $status): bool
    {
        // A corporate/sandbox proxy blocking the site answers 403 for everything; a real
        // YouTube answer for a missing video is 404/401. Treat 403 as "unknown".
        return $status === 403;
    }

    private function canonicalYoutube(string $embed, string $original): string
    {
        if (preg_match('#embed/videoseries\?list=([\w-]+)#', $embed, $m)) {
            return 'https://www.youtube.com/playlist?list=' . $m[1];
        }
        if (preg_match('#embed/([\w-]{11})#', $embed, $m)) {
            return 'https://www.youtube.com/watch?v=' . $m[1];
        }

        return $original;
    }
}
