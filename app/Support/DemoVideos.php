<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DemoVideos
{
    /**
     * Video demo per role dari config/demo.php, siap dipakai view.
     *
     * @return Collection<string, array<string, mixed>>
     */
    public static function all(): Collection
    {
        $accounts = DemoAccounts::available();

        return collect(config('demo.videos', []))
            ->filter(fn ($video) => is_array($video) && ! empty($video['title']))
            ->map(function (array $video, string $key) use ($accounts) {
                $source = self::source($video['url'] ?? null);
                $duration = max(0, (int) ($video['duration'] ?? 0));

                return [
                    'key' => $key,
                    'title' => (string) $video['title'],
                    'summary' => (string) ($video['summary'] ?? ''),
                    'role' => (string) (config("demo.accounts.$key.label") ?? $key),
                    'kind' => $source['kind'],
                    'src' => $source['src'],
                    'youtubeId' => $source['youtubeId'],
                    'poster' => self::poster($video['poster'] ?? null, $source),
                    'duration' => $duration,
                    'durationLabel' => self::clock($duration),
                    'isoDuration' => 'PT'.intdiv($duration, 60).'M'.($duration % 60).'S',
                    'uploadedAt' => self::date($video['uploaded_at'] ?? null),
                    'chapters' => collect($video['chapters'] ?? [])
                        ->filter(fn ($chapter) => is_array($chapter) && count($chapter) >= 2)
                        ->map(fn ($chapter) => [
                            'seconds' => (int) $chapter[0],
                            'time' => self::clock((int) $chapter[0]),
                            'label' => (string) $chapter[1],
                        ])
                        ->values()
                        ->all(),
                    'account' => $accounts->get($key),
                ];
            });
    }

    /**
     * @return array{kind: ?string, src: ?string, youtubeId: ?string}
     */
    public static function source(?string $url): array
    {
        $url = trim((string) $url);
        $none = ['kind' => null, 'src' => null, 'youtubeId' => null];

        if ($url === '') {
            return $none;
        }

        if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $match)) {
            return [
                'kind' => 'youtube',
                'src' => 'https://www.youtube-nocookie.com/embed/'.$match[1],
                'youtubeId' => $match[1],
            ];
        }

        // File video langsung: hanya http(s) atau path relatif, bukan skema lain (javascript:, data:).
        if (preg_match('~^https?://~i', $url)) {
            return ['kind' => 'file', 'src' => $url, 'youtubeId' => null];
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return ['kind' => 'file', 'src' => url($url), 'youtubeId' => null];
        }

        return $none;
    }

    public static function clock(int $seconds): string
    {
        return intdiv($seconds, 60).':'.str_pad((string) ($seconds % 60), 2, '0', STR_PAD_LEFT);
    }

    /**
     * @param  array{kind: ?string, src: ?string, youtubeId: ?string}  $source
     */
    protected static function poster(?string $poster, array $source): ?string
    {
        $poster = trim((string) $poster);

        if ($poster !== '') {
            return self::source($poster)['kind'] === 'file' ? self::source($poster)['src'] : null;
        }

        return $source['youtubeId']
            ? 'https://i.ytimg.com/vi/'.$source['youtubeId'].'/hqdefault.jpg'
            : null;
    }

    protected static function date(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
