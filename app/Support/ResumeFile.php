<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

/**
 * Stores the local-only custom resume PDF in the private storage folder.
 */
class ResumeFile
{
    public const DEFAULT_NAME = 'Aung-Zaw-Htet-CV.pdf';

    public static function path(): string
    {
        return self::directory().'/custom-resume.pdf';
    }

    public static function exists(): bool
    {
        $path = self::path();

        return is_file($path) && filesize($path) > 0;
    }

    /**
     * Save the uploaded PDF and remember its original file name.
     */
    public static function store(UploadedFile $file): void
    {
        $directory = self::directory();
        File::ensureDirectoryExists($directory);

        File::delete(self::path());
        $file->move($directory, 'custom-resume.pdf');

        $name = basename((string) $file->getClientOriginalName());
        $name = preg_replace('/[^\w\-. ()]+/u', '_', $name) ?: self::DEFAULT_NAME;

        if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'pdf') {
            $name = self::DEFAULT_NAME;
        }

        File::put(self::namePath(), $name);
    }

    public static function downloadName(): string
    {
        $path = self::namePath();

        if (is_file($path)) {
            $name = trim((string) file_get_contents($path));

            if ($name !== '') {
                return basename($name);
            }
        }

        return self::DEFAULT_NAME;
    }

    public static function delete(): void
    {
        File::delete(self::path());
        File::delete(self::namePath());
    }

    private static function directory(): string
    {
        return storage_path('app/private');
    }

    private static function namePath(): string
    {
        return self::directory().'/custom-resume-name.txt';
    }
}
