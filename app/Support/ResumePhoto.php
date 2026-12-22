<?php

namespace App\Support;

class ResumePhoto
{
    /**
     * Photo file names, relative to the public folder, in order of preference.
     *
     * @return list<string>
     */
    public static function candidates(): array
    {
        return array_values(array_unique(array_filter([
            config('portfolio.photo'),
            config('portfolio.photo_fallback'),
        ])));
    }

    /**
     * Full path of the current resume photo, or null when none exists.
     */
    public static function existingPath(): ?string
    {
        foreach (self::candidates() as $relative) {
            $path = public_path($relative);

            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Public URL of the current resume photo, or null when none exists.
     */
    public static function url(): ?string
    {
        foreach (self::candidates() as $relative) {
            $path = public_path($relative);

            if (is_file($path)) {
                return '/'.ltrim($relative, '/').'?v='.filemtime($path);
            }
        }

        return null;
    }
}
