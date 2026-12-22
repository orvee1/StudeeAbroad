<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyResource extends Model
{
    public const TOPICS = [
        'destination' => 'Destination',
        'scholarship' => 'Scholarship',
        'budget' => 'Budget planning',
        'application' => 'Application process',
    ];

    public const KINDS = [
        'infographic' => 'Infographic',
        'video' => 'Short video',
        'animation' => 'Animated explainer',
    ];

    protected $fillable = [
        'topic',
        'kind',
        'title',
        'caption',
        'image_path',
        'video_url',
        'steps',
        'cta_label',
        'cta_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'steps' => 'array',
    ];

    public function videoEmbedUrl(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        $parts = parse_url($this->video_url);
        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $videoId = explode('/', $path)[0] ?? '';

            return preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) ? 'https://www.youtube-nocookie.com/embed/' . $videoId . '?cc_load_policy=1' : null;
        }

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $videoId = $query['v'] ?? (preg_match('~^(?:embed|shorts)/([A-Za-z0-9_-]{11})$~', $path, $matches) ? $matches[1] : '');

            return preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) ? 'https://www.youtube-nocookie.com/embed/' . $videoId . '?cc_load_policy=1' : null;
        }

        if (in_array($host, ['vimeo.com', 'www.vimeo.com'], true) && preg_match('~^(?:video/)?([0-9]+)$~', $path, $matches)) {
            return 'https://player.vimeo.com/video/' . $matches[1];
        }

        return null;
    }
}
