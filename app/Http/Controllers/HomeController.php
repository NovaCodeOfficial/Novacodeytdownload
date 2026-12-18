
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DownloaderController extends Controller
{
    public function analyze(Request $request)
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ]);

        return back()->with(
            'success',
            'URL berhasil divalidasi!'
        );
    }
}
