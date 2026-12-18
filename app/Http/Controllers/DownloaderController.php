
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Downloader\MetadataService;
use App\Services\Downloader\SourceDetector;

class DownloaderController extends Controller
{
    public function analyze(
        Request $request,
        MetadataService $metadataService,
        SourceDetector $sourceDetector
    ) {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        $url = $validated['url'];

        $metadata = $metadataService->analyze($url);
        $source = $sourceDetector->detect($url);

        return back()->with('analysis', [
            'metadata' => $metadata,
            'source' => $source,
        ]);
    }
}
