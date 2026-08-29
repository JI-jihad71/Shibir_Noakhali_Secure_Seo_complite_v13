<?php

if (! function_exists('storage_file_url')) {
    /**
     * Generate a route-based or asset-based URL for a file stored in storage/app/public/.
     *
     * This helper is the single source of truth for all uploaded file URLs across views,
     * Blade templates, and controllers. It always produces a working URL regardless of:
     *  - APP_URL misconfiguration (e.g. pointing to 127.0.0.1 while serving on localhost)
     *  - Schema mismatches (http vs https)
     *  - Whether a symlink/junction exists at public/storage or not
     *
     * It uses Laravel's route('storage.serve', ...) to generate URLs that go through
     * the route-based file server in routes/web.php, which reads directly from
     * storage/app/public/ — guaranteed to work on all hostings.
     *
     * Usage in Blade:  {{ storage_file_url($model->image_path) }}
     * Usage in PHP:    storage_file_url($model->file_path)
     *
     * @param  string|null  $path  Relative path within storage/app/public (e.g. "news/image.jpg")
     * @return string  Full URL to the file
     */
    function storage_file_url(?string $path): string
    {
        if (empty($path)) {
            return '';
        }

        $cleanPath = trim(str_replace(['../', '..\/', chr(0)], '', $path));
        $cleanPath = ltrim($cleanPath, '/\\');

        // Strip redundant leading "storage/" or "public/" if already passed in path
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        } elseif (str_starts_with($cleanPath, 'public/')) {
            $cleanPath = substr($cleanPath, 7);
        }

        $cleanPath = ltrim($cleanPath, '/\\');

        if (empty($cleanPath)) {
            return '';
        }

        // Return request-aware URL pointing to /storage/{path}
        return url('storage/' . $cleanPath);
    }
}
