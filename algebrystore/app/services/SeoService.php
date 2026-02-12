<?php

declare(strict_types=1);

namespace App\Services;

final class SeoService
{
    public function __construct(private readonly string $appUrl)
    {
    }

    public function meta(string $title, string $description, string $path): array
    {
        $url = rtrim($this->appUrl, '/') . '/' . ltrim($path, '/');
        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $url,
            'og' => ['title' => $title, 'description' => $description, 'url' => $url],
            'twitter' => ['card' => 'summary_large_image', 'title' => $title],
        ];
    }
}
