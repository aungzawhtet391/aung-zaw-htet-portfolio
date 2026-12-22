<?php

namespace App\Http\Controllers;

use App\Support\ResumeData;
use App\Support\ResumeFile;
use App\Support\ResumePhoto;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ResumeController extends Controller
{
    /**
     * Display the full-page resume.
     */
    public function show(): View
    {
        return view('resume.show');
    }

    /**
     * Download the resume as a PDF file. A local custom PDF takes priority.
     */
    public function download(): Response
    {
        if ($this->isLocal() && ResumeFile::exists()) {
            return response()->download(ResumeFile::path(), ResumeFile::downloadName(), [
                'Content-Type' => 'application/pdf',
            ]);
        }

        $portfolio = ResumeData::portfolio();
        $resumeProjects = ResumeData::resumeProjects($portfolio);

        $photoFile = ResumePhoto::existingPath();
        $photoData = null;

        if ($photoFile !== null) {
            $mime = mime_content_type($photoFile) ?: 'image/png';
            $photoData = 'data:'.$mime.';base64,'.base64_encode((string) file_get_contents($photoFile));
        }

        $pdf = Pdf::loadView('resume.pdf', [
            'portfolio' => $portfolio,
            'resumeProjects' => $resumeProjects,
            'photoData' => $photoData,
        ])->setPaper('a4');

        return $pdf->download(ResumeFile::DEFAULT_NAME);
    }

    /**
     * Store an uploaded resume photo. Only enabled in the local environment.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        abort_unless($this->isLocal(), 404);

        $request->validate([
            'photo' => ['required', 'file', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ], [
            'photo.required' => 'Please choose a photo first.',
            'photo.file' => 'Please choose a photo first.',
            'photo.image' => 'The photo must be a PNG or JPG image.',
            'photo.mimes' => 'The photo must be a PNG or JPG image.',
            'photo.max' => 'The photo must be 2 MB or smaller.',
            'photo.uploaded' => 'The photo could not be uploaded. It must be 2 MB or smaller.',
        ]);

        /** @var UploadedFile $file */
        $file = $request->file('photo');

        $dimensions = @getimagesize($file->getRealPath());

        if ($dimensions === false || $dimensions[0] < 1 || $dimensions[1] < 1 || $dimensions[0] * $dimensions[1] > 24_000_000) {
            throw ValidationException::withMessages([
                'photo' => 'The photo must be a valid PNG or JPG image.',
            ]);
        }

        $this->storePhoto($file);

        // Relative URL, so it also works behind the preview proxy.
        return $this->backToResume('Photo updated');
    }

    /**
     * Save the local-only resume text edits.
     */
    public function updateContent(Request $request): RedirectResponse
    {
        abort_unless($this->isLocal(), 404);

        $form = ResumeData::formValues(ResumeData::defaults());

        $rules = [
            'resume.name' => ['required', 'string', 'max:120'],
            'resume.role' => ['required', 'string', 'max:120'],
            'resume.email' => ['required', 'email', 'max:190'],
            'resume.phone' => ['required', 'string', 'max:60'],
            'resume.location' => ['required', 'string', 'max:120'],
            'resume.school_short' => ['required', 'string', 'max:120'],
            'resume.summary' => ['required', 'string', 'max:3000'],
            'resume.education.degree' => ['required', 'string', 'max:150'],
            'resume.education.school' => ['required', 'string', 'max:150'],
            'resume.education.status' => ['required', 'string', 'max:120'],
            'resume.education.coursework' => ['required', 'string', 'max:1000'],
            'resume.strengths' => ['required', 'string', 'max:1000'],
            'resume.availability' => ['required', 'string', 'max:500'],
        ];

        foreach (array_keys($form['projects']) as $slug) {
            $rules["resume.projects.$slug.title"] = ['required', 'string', 'max:150'];
            $rules["resume.projects.$slug.type"] = ['required', 'string', 'max:80'];
            $rules["resume.projects.$slug.summary"] = ['required', 'string', 'max:1000'];
            $rules["resume.projects.$slug.tech"] = ['required', 'string', 'max:500'];
        }

        foreach (array_keys($form['skills']) as $index) {
            $rules["resume.skills.$index.title"] = ['required', 'string', 'max:80'];
            $rules["resume.skills.$index.skills"] = ['required', 'string', 'max:500'];
        }

        foreach (array_keys($form['languages']) as $index) {
            $rules["resume.languages.$index.name"] = ['required', 'string', 'max:80'];
            $rules["resume.languages.$index.level"] = ['required', 'string', 'max:80'];
        }

        $request->validate($rules, [
            'resume.email.email' => 'Enter a valid email address.',
        ]);

        ResumeData::save($request->input('resume', []));

        return $this->backToResume('Resume updated');
    }

    /**
     * Remove the local resume text edits and go back to the default text.
     */
    public function resetContent(): RedirectResponse
    {
        abort_unless($this->isLocal(), 404);

        ResumeData::reset();

        return $this->backToResume('Resume reset to default');
    }

    /**
     * Store a local-only custom resume PDF (max 5 MB).
     */
    public function updateFile(Request $request): RedirectResponse
    {
        abort_unless($this->isLocal(), 404);

        $request->validate([
            'resume_pdf' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'resume_pdf.required' => 'Please choose a PDF file first.',
            'resume_pdf.file' => 'Please choose a PDF file first.',
            'resume_pdf.mimes' => 'The resume must be a PDF file.',
            'resume_pdf.max' => 'The resume must be 5 MB or smaller.',
            'resume_pdf.uploaded' => 'The resume could not be uploaded. It must be a PDF up to 5 MB.',
        ]);

        /** @var UploadedFile $file */
        $file = $request->file('resume_pdf');
        $realPath = $file->getRealPath();
        $header = is_file($realPath) ? (string) file_get_contents($realPath, false, null, 0, 5) : '';

        if ($header !== '%PDF-' || $file->getSize() > 5 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'resume_pdf' => 'The resume must be a valid PDF file up to 5 MB.',
            ]);
        }

        ResumeFile::store($file);

        return $this->backToResume('Resume PDF updated');
    }

    /**
     * Remove the custom resume PDF and return to the generated PDF.
     */
    public function destroyFile(): RedirectResponse
    {
        abort_unless($this->isLocal(), 404);

        ResumeFile::delete();

        return $this->backToResume('Custom resume removed');
    }

    private function isLocal(): bool
    {
        return config('app.env') === 'local';
    }

    private function backToResume(string $status): RedirectResponse
    {
        // Relative URL, so it also works behind the preview proxy.
        return redirect()->away(route('resume.show', absolute: false))->with('status', $status);
    }

    /**
     * Save the upload as the resume photo, converting it to PNG when possible.
     */
    private function storePhoto(UploadedFile $file): void
    {
        $directory = public_path('images');
        File::ensureDirectoryExists($directory);

        $pngTarget = public_path(config('portfolio.photo'));
        $jpgTarget = public_path(config('portfolio.photo_fallback'));
        $source = (string) $file->getRealPath();
        $mime = (string) $file->getMimeType();

        if ($this->convertToPng($source, $pngTarget)) {
            File::delete($jpgTarget);

            return;
        }

        // No GD or Imagick: keep PNG as PNG, otherwise save a JPG fallback.
        if ($mime === 'image/png') {
            File::delete($jpgTarget);
            $file->move($directory, basename($pngTarget));

            return;
        }

        File::delete($pngTarget);
        $file->move($directory, basename($jpgTarget));
    }

    /**
     * Convert an image file to PNG using GD or Imagick.
     */
    private function convertToPng(string $source, string $target): bool
    {
        $temporary = $target.'.tmp';

        if (function_exists('imagecreatefromstring') && function_exists('imagepng')) {
            $image = @imagecreatefromstring((string) file_get_contents($source));

            if ($image !== false) {
                imagealphablending($image, false);
                imagesavealpha($image, true);

                $written = @imagepng($image, $temporary);

                if ($written && @rename($temporary, $target)) {
                    return true;
                }

                @unlink($temporary);
            }
        }

        if (class_exists(\Imagick::class)) {
            try {
                $imagick = new \Imagick($source);
                $imagick->setImageFormat('png');
                $written = $imagick->writeImage($temporary);
                $imagick->clear();

                if ($written && @rename($temporary, $target)) {
                    return true;
                }
            } catch (\Throwable) {
                // Fall through to the plain file save.
            }

            @unlink($temporary);
        }

        return false;
    }
}
