<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Downloader\MetadataService;
use App\Services\Downloader\SourceDetector;
use App\Services\Downloader\FormatService;

class DownloaderController extends Controller
{
    public function analyze(
        Request $request,
        MetadataService $metadataService,
        SourceDetector $sourceDetector,
        FormatService $formatService
    ) {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        $url = $validated['url'];

        $metadata = $metadataService->analyze($url);
        $source = $sourceDetector->detect($url);
        $formats = $formatService->getAvailableFormats();

        return back()->with('analysis', [
            'metadata' => $metadata,
            'source' => $source,
            'formats' => $formats,
        ]);
    }
}
