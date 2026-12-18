<?php

namespace App\Services\Downloader;

class MetadataService
{
    public function analyze(string $url): array
    {
        $parsed = parse_url($url);

        if (!$parsed || empty($parsed['host'])) {
            return [
                'success' => false,
                'message' => 'URL tidak valid.',
            ];
        }

        $host = strtolower($parsed['host']);

        return [
            'success' => true,
            'url' => $url,
            'host' => $host,
            'scheme' => $parsed['scheme'] ?? null,
            'path' => $parsed['path'] ?? '/',
            'message' => 'URL berhasil dianalisis.',
        ];
    }
}
