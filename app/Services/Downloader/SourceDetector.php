
<?php

namespace App\Services\Downloader;

class SourceDetector
{
    public function detect(string $url): array
    {
        $host = strtolower(
            parse_url($url, PHP_URL_HOST) ?? ''
        );

        $sources = [
            'youtube.com' => 'YouTube',
            'youtu.be' => 'YouTube',
            'vimeo.com' => 'Vimeo',
            'soundcloud.com' => 'SoundCloud',
            'facebook.com' => 'Facebook',
            'instagram.com' => 'Instagram',
            'tiktok.com' => 'TikTok',
            'nekopoi.care'=> 'nekopoi'
        ];

        foreach ($sources as $domain => $name) {
            if (
                $host === $domain ||
                str_ends_with($host, '.' . $domain)
            ) {
                return [
                    'supported' => true,
                    'name' => $name,
                    'domain' => $domain,
                ];
            }
        }

        return [
            'supported' => false,
            'name' => 'Unknown source',
            'domain' => $host,
        ];
    }
}
