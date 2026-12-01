<?php

namespace LaveroAdmin\Admin\CKEditor;

use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetController extends Controller
{
    /**
     * Serve bundled CKEditor 5 static assets when public assets have not been published.
     *
     * @param string $path
     *
     * @return BinaryFileResponse
     */
    public function serve(string $path): BinaryFileResponse
    {
        $baseDir = realpath(__DIR__.'/../resources/assets');
        $target = $baseDir ? realpath($baseDir.DIRECTORY_SEPARATOR.str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path)) : false;

        if (!$baseDir || !$target || !str_starts_with($target, $baseDir.DIRECTORY_SEPARATOR) || !is_file($target)) {
            abort(404);
        }

        $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'js' => 'application/javascript; charset=UTF-8',
            'css' => 'text/css; charset=UTF-8',
            default => 'application/octet-stream',
        };

        return response()->file($target, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
