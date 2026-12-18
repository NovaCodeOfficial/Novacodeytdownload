
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Downloader\MetadataService;

class DownloaderController extends Controller
{
    public function analyze(
        Request $request,
        MetadataService $metadataService
    ) {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        $result = $metadataService->analyze(
            $validated['url']
        );

        return back()->with('analysis', $result);
    }
}
