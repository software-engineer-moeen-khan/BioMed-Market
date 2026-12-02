<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\PathTraversalDetected;

Route::get('/', function () {
    return view('welcome');
});

// With files on disk the public/storage link serves them; with FILES_IN_DATABASE this route does.
if (config('filesystems.disks.public.driver') === 'database') {
    Route::get('/storage/{path}', function (string $path) {
        $disk = Storage::disk('public');
        try {
            abort_unless($disk->exists($path), 404);
        } catch (PathTraversalDetected) {
            abort(404);
        }

        // Stored names are unique per upload, so a file never changes behind its URL.
        return $disk->response($path, null, ['Cache-Control' => 'public, max-age=31536000, immutable']);
    })->where('path', '.*');
}
