<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

/**
 * Reads the default resume content from config/portfolio.php and merges the
 * local-only edits saved from the resume page. The saved edits live in a
 * private JSON file, so the defaults never change.
 */
class ResumeData
{
    /**
     * Default portfolio content from config.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return config('portfolio');
    }

    /**
     * Saved local edits, or an empty array when there are none.
     *
     * @return array<string, mixed>
     */
    public static function overrides(): array
    {
        $path = self::storePath();

        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    public static function hasOverrides(): bool
    {
        return self::overrides() !== [];
    }

    /**
     * Portfolio content with the saved edits applied.
     *
     * @param  array<string, mixed>|null  $overrides
     * @return array<string, mixed>
     */
    public static function portfolio(?array $overrides = null): array
    {
        return self::apply(self::defaults(), $overrides ?? self::overrides());
    }

    /**
     * Selected resume projects in the configured order, using edited values.
     *
     * @param  array<string, mixed>|null  $portfolio
     * @return Collection<int, array<string, mixed>>
     */
    public static function resumeProjects(?array $portfolio = null): Collection
    {
        $portfolio ??= self::portfolio();
        $projectsBySlug = collect($portfolio['projects'] ?? [])->keyBy('slug');

        return collect($portfolio['resume']['project_slugs'] ?? [])
            ->map(fn (string $slug): mixed => $projectsBySlug->get($slug))
            ->filter()
            ->values();
    }

    /**
     * Values for the edit form, as plain strings and lists.
     *
     * @param  array<string, mixed>|null  $portfolio
     * @return array<string, mixed>
     */
    public static function formValues(?array $portfolio = null): array
    {
        $portfolio ??= self::portfolio();

        $projects = [];
        $projectsBySlug = collect($portfolio['projects'] ?? [])->keyBy('slug');

        foreach ($portfolio['resume']['project_slugs'] ?? [] as $slug) {
            $project = $projectsBySlug->get($slug);

            if ($project === null) {
                continue;
            }

            $projects[$slug] = [
                'title' => $project['title'],
                'type' => $project['type'],
                'summary' => $project['summary'],
                'tech' => implode(', ', $project['tech']),
            ];
        }

        return [
            'name' => $portfolio['name'],
            'role' => $portfolio['role'],
            'email' => $portfolio['email'],
            'phone' => $portfolio['phone'],
            'location' => $portfolio['location'],
            'school_short' => $portfolio['education']['school_short'],
            'summary' => $portfolio['resume']['summary'],
            'projects' => $projects,
            'education' => [
                'degree' => $portfolio['education']['degree'],
                'school' => $portfolio['education']['school'],
                'status' => $portfolio['education']['status'],
                'coursework' => implode(', ', $portfolio['resume']['coursework']),
            ],
            'skills' => array_map(fn (array $group): array => [
                'title' => $group['title'],
                'skills' => implode(', ', $group['skills']),
            ], $portfolio['skill_groups']),
            'strengths' => implode("\n", $portfolio['resume']['strengths']),
            'languages' => array_map(fn (array $language): array => [
                'name' => $language['name'],
                'level' => $language['level'],
            ], $portfolio['resume']['languages']),
            'availability' => $portfolio['resume']['availability'],
        ];
    }

    /**
     * Normalise and save the edit form input as local overrides.
     *
     * @param  array<string, mixed>  $input
     */
    public static function save(array $input): void
    {
        $defaults = self::defaults();
        $form = self::formValues($defaults);
        $education = $input['education'] ?? [];

        $projects = [];

        foreach ($form['projects'] as $slug => $defaultProject) {
            $item = $input['projects'][$slug] ?? [];

            $projects[$slug] = [
                'title' => self::text($item['title'] ?? null, $defaultProject['title']),
                'type' => self::text($item['type'] ?? null, $defaultProject['type']),
                'summary' => self::text($item['summary'] ?? null, $defaultProject['summary']),
                'tech' => self::splitList($item['tech'] ?? null, $defaultProject['tech']),
            ];
        }

        $skills = [];

        foreach (array_keys($form['skills']) as $index) {
            $defaultGroup = $defaults['skill_groups'][$index] ?? ['title' => '', 'skills' => []];
            $item = $input['skills'][$index] ?? [];

            $skills[] = [
                'title' => self::text($item['title'] ?? null, $defaultGroup['title']),
                'skills' => self::splitList($item['skills'] ?? null, $defaultGroup['skills']),
            ];
        }

        $languages = [];

        foreach (array_keys($form['languages']) as $index) {
            $defaultLanguage = $defaults['resume']['languages'][$index] ?? ['name' => '', 'level' => ''];
            $item = $input['languages'][$index] ?? [];

            $languages[] = [
                'name' => self::text($item['name'] ?? null, $defaultLanguage['name']),
                'level' => self::text($item['level'] ?? null, $defaultLanguage['level']),
            ];
        }

        $location = self::text($input['location'] ?? null, $defaults['location']);

        $overrides = [
            'name' => self::text($input['name'] ?? null, $defaults['name']),
            'role' => self::text($input['role'] ?? null, $defaults['role']),
            'email' => self::text($input['email'] ?? null, $defaults['email']),
            'phone' => self::text($input['phone'] ?? null, $defaults['phone']),
            'location' => $location,
            'location_short' => $location,
            'education' => [
                'degree' => self::text($education['degree'] ?? null, $defaults['education']['degree']),
                'school' => self::text($education['school'] ?? null, $defaults['education']['school']),
                'school_short' => self::text($input['school_short'] ?? null, $defaults['education']['school_short']),
                'status' => self::text($education['status'] ?? null, $defaults['education']['status']),
            ],
            'resume' => [
                'summary' => self::text($input['summary'] ?? null, $defaults['resume']['summary']),
                'coursework' => self::splitList($education['coursework'] ?? null, $defaults['resume']['coursework']),
                'strengths' => self::splitLines($input['strengths'] ?? null, $defaults['resume']['strengths']),
                'languages' => $languages,
                'availability' => self::text($input['availability'] ?? null, $defaults['resume']['availability']),
            ],
            'skill_groups' => $skills,
            'projects' => $projects,
        ];

        File::ensureDirectoryExists(dirname(self::storePath()));
        File::put(
            self::storePath(),
            json_encode($overrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );
    }

    /**
     * Remove the saved edits and return to the default resume text.
     */
    public static function reset(): void
    {
        File::delete(self::storePath());
    }

    /**
     * Merge saved overrides into the default content.
     *
     * @param  array<string, mixed>  $portfolio
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private static function apply(array $portfolio, array $overrides): array
    {
        foreach (['name', 'role', 'email', 'phone', 'location', 'location_short'] as $key) {
            if (isset($overrides[$key]) && is_string($overrides[$key])) {
                $portfolio[$key] = $overrides[$key];
            }
        }

        if (isset($overrides['education']) && is_array($overrides['education'])) {
            $portfolio['education'] = array_merge(
                $portfolio['education'],
                array_intersect_key($overrides['education'], $portfolio['education'])
            );
        }

        if (isset($overrides['resume']) && is_array($overrides['resume'])) {
            $portfolio['resume'] = array_merge(
                $portfolio['resume'],
                array_intersect_key($overrides['resume'], $portfolio['resume'])
            );
        }

        if (isset($overrides['skill_groups']) && is_array($overrides['skill_groups'])) {
            foreach ($portfolio['skill_groups'] as $index => $group) {
                $saved = $overrides['skill_groups'][$index] ?? null;

                if (is_array($saved)) {
                    $portfolio['skill_groups'][$index]['title'] = $saved['title'] ?? $group['title'];
                    $portfolio['skill_groups'][$index]['skills'] = $saved['skills'] ?? $group['skills'];
                }
            }
        }

        if (isset($overrides['projects']) && is_array($overrides['projects'])) {
            foreach ($portfolio['projects'] as $index => $project) {
                $slug = $project['slug'] ?? null;
                $saved = $slug !== null ? ($overrides['projects'][$slug] ?? null) : null;

                if (is_array($saved)) {
                    $portfolio['projects'][$index] = array_merge($project, $saved);
                }
            }
        }

        return $portfolio;
    }

    private static function storePath(): string
    {
        return storage_path('app/private/resume-overrides.json');
    }

    private static function text(mixed $value, string $fallback): string
    {
        $value = trim((string) ($value ?? ''));

        return $value !== '' ? $value : $fallback;
    }

    /**
     * Split comma or newline separated input into a list, with a fallback.
     *
     * @param  list<string>|string  $fallback
     * @return list<string>
     */
    private static function splitList(mixed $value, array|string $fallback): array
    {
        $parts = self::cleanParts($value);

        if ($parts === []) {
            $parts = self::cleanParts($fallback);
        }

        return $parts;
    }

    /**
     * Split one-item-per-line input into a list, with a fallback.
     *
     * @param  list<string>  $fallback
     * @return list<string>
     */
    private static function splitLines(mixed $value, array $fallback): array
    {
        $parts = is_string($value) ? self::cleanParts($value, '/\R/u') : [];

        return $parts !== [] ? $parts : array_values($fallback);
    }

    /**
     * @return list<string>
     */
    private static function cleanParts(mixed $value, string $pattern = '/[\r\n,]+/'): array
    {
        if (is_array($value)) {
            $parts = array_map(fn (mixed $part): string => trim((string) $part), $value);
        } elseif (is_string($value)) {
            $parts = preg_split($pattern, $value) ?: [];
            $parts = array_map(fn (string $part): string => trim($part), $parts);
        } else {
            $parts = [];
        }

        return array_values(array_filter($parts, fn (string $part): bool => $part !== ''));
    }
}
