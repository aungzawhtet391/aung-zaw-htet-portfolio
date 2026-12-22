<?php

namespace Tests\Feature;

use App\Support\ResumeData;
use App\Support\ResumeFile;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_home_page_shows_portfolio_and_resume_controls(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Aung Zaw Htet');
        $response->assertSee('View Resume');
        $response->assertSee('Download CV');
        $response->assertSee('data-open-resume', false);
        $response->assertSee('href="/resume/download"', false);
        $response->assertSee('href="/resume"', false);
        $response->assertSee('Point of Sale (POS) System');
        $response->assertSee('EIR Method Application');
        $response->assertSee('aungzawhtetaungzawhtet391@gmail.com');
        $response->assertSee('09899113839');
    }

    public function test_resume_page_shows_the_full_resume(): void
    {
        $response = $this->get(route('resume.show'));

        $response->assertOk();
        $response->assertSee('University of Computer Studies, Pathein');
        $response->assertSee('Selected projects');
        $response->assertSee('href="/resume/download"', false);
        $response->assertSee('href="/"', false);
    }

    public function test_cv_download_returns_a_pdf_file(): void
    {
        $response = $this->get(route('resume.download'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $response->assertDownload('Aung-Zaw-Htet-CV.pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_resume_photo_upload_is_disabled_outside_local_environment(): void
    {
        $page = $this->get(route('resume.show'));

        $page->assertOk();
        $page->assertDontSee('Change photo');
        $page->assertDontSee('/resume/photo', false);

        $response = $this->post(route('resume.photo.update'), [
            'photo' => UploadedFile::fake()->image('photo.png', 100, 130),
        ]);

        $response->assertNotFound();
    }

    public function test_resume_photo_upload_stores_png_and_shows_it(): void
    {
        config(['app.env' => 'local']);

        $this->withPhotoBackup(function (): void {
            $png = public_path(config('portfolio.photo'));

            $this->get(route('resume.show'))
                ->assertOk()
                ->assertSee('Change photo');

            $response = $this->post(route('resume.photo.update'), [
                'photo' => UploadedFile::fake()->image('photo.png', 451, 587),
            ]);

            $response->assertRedirect(route('resume.show', absolute: false));
            $response->assertSessionHas('status', 'Photo updated');
            $this->assertFileExists($png);
            $this->assertSame('image/png', mime_content_type($png));

            $this->get(route('resume.show'))
                ->assertOk()
                ->assertSee('Photo updated')
                ->assertSee('/images/profile.png?v=', false);

            $pdf = $this->get(route('resume.download'));
            $pdf->assertOk();
            $this->assertMatchesRegularExpression('/\/Subtype\s*\/Image/', $pdf->getContent());
        });
    }

    public function test_resume_photo_upload_converts_jpg_to_png(): void
    {
        config(['app.env' => 'local']);

        $this->withPhotoBackup(function (): void {
            $png = public_path(config('portfolio.photo'));
            $jpg = public_path(config('portfolio.photo_fallback'));

            $response = $this->post(route('resume.photo.update'), [
                'photo' => UploadedFile::fake()->image('photo.jpg', 200, 260),
            ]);

            $response->assertRedirect(route('resume.show', absolute: false));
            $this->assertFileExists($png);
            $this->assertFileDoesNotExist($jpg);
            $this->assertSame('image/png', mime_content_type($png));
        });
    }

    public function test_resume_photo_upload_rejects_non_images_and_large_files(): void
    {
        config(['app.env' => 'local']);

        $this->withPhotoBackup(function (): void {
            $png = public_path(config('portfolio.photo'));
            $before = is_file($png) ? hash_file('sha256', $png) : null;

            $this->post(route('resume.photo.update'), [
                'photo' => UploadedFile::fake()->create('notes.txt', 1, 'text/plain'),
            ])->assertSessionHasErrors('photo');

            $this->post(route('resume.photo.update'), [
                'photo' => UploadedFile::fake()->image('big.png', 100, 100)->size(2049),
            ])->assertSessionHasErrors('photo');

            $this->post(route('resume.photo.update'), [])
                ->assertSessionHasErrors('photo');

            $after = is_file($png) ? hash_file('sha256', $png) : null;
            $this->assertSame($before, $after);
        });
    }

    public function test_resume_pdf_and_text_tools_are_hidden_outside_local_environment(): void
    {
        $page = $this->get(route('resume.show'));

        $page->assertOk();
        $page->assertDontSee('Upload resume (PDF)');
        $page->assertDontSee('Edit resume text');
        $page->assertDontSee('Reset to default');
        $page->assertDontSee('/resume/content', false);
        $page->assertDontSee('/resume/file', false);

        $fake = UploadedFile::fake()->createWithContent('resume.pdf', "%PDF-1.4\n%%EOF");

        $this->post(route('resume.file.update'), ['resume_pdf' => $fake])->assertNotFound();
        $this->delete(route('resume.file.destroy'))->assertNotFound();
        $this->post(route('resume.content.update'), ['resume' => ResumeData::formValues()])->assertNotFound();
        $this->post(route('resume.content.reset'))->assertNotFound();
    }

    public function test_local_custom_resume_pdf_upload_replace_and_remove(): void
    {
        config(['app.env' => 'local']);

        $this->withResumeBackup(function (): void {
            $this->get(route('resume.show'))
                ->assertOk()
                ->assertSee('Upload resume (PDF)');

            $generated = $this->get(route('resume.download'));
            $generated->assertOk();
            $this->assertStringStartsWith('%PDF', $this->downloadedContent($generated));

            $custom = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n";

            $upload = $this->post(route('resume.file.update'), [
                'resume_pdf' => UploadedFile::fake()->createWithContent('my-resume.pdf', $custom),
            ]);

            $upload->assertRedirect(route('resume.show', absolute: false));
            $upload->assertSessionHas('status', 'Resume PDF updated');
            $this->assertFileExists(ResumeFile::path());

            $this->get(route('resume.show'))
                ->assertOk()
                ->assertSee('Resume PDF updated')
                ->assertSee('Custom resume is active')
                ->assertSee('my-resume.pdf')
                ->assertSee('Remove');

            $download = $this->get(route('resume.download'));
            $download->assertOk();
            $download->assertDownload('my-resume.pdf');
            $download->assertHeader('content-type', 'application/pdf');
            $this->assertSame($custom, $this->downloadedContent($download));

            $remove = $this->delete(route('resume.file.destroy'));
            $remove->assertRedirect(route('resume.show', absolute: false));
            $remove->assertSessionHas('status', 'Custom resume removed');
            $this->assertFileDoesNotExist(ResumeFile::path());

            $this->get(route('resume.show'))
                ->assertOk()
                ->assertSee('Custom resume removed')
                ->assertDontSee('Custom resume is active');

            $after = $this->get(route('resume.download'));
            $after->assertOk();
            $after->assertDownload('Aung-Zaw-Htet-CV.pdf');
            $this->assertStringStartsWith('%PDF', $this->downloadedContent($after));
        });
    }

    public function test_local_custom_resume_pdf_rejects_wrong_type_and_large_files(): void
    {
        config(['app.env' => 'local']);

        $this->withResumeBackup(function (): void {
            $this->post(route('resume.file.update'), [
                'resume_pdf' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])->assertSessionHasErrors('resume_pdf');

            $this->post(route('resume.file.update'), [
                'resume_pdf' => UploadedFile::fake()->create('big.pdf', 5121, 'application/pdf'),
            ])->assertSessionHasErrors('resume_pdf');

            $notPdf = UploadedFile::fake()->createWithContent('fake.pdf', 'this is not a pdf file');
            $this->post(route('resume.file.update'), ['resume_pdf' => $notPdf])
                ->assertSessionHasErrors('resume_pdf');

            $this->post(route('resume.file.update'), [])
                ->assertSessionHasErrors('resume_pdf');

            $this->assertFileDoesNotExist(ResumeFile::path());
        });
    }

    public function test_local_resume_text_edit_updates_page_popup_pdf_and_reset(): void
    {
        config(['app.env' => 'local']);

        $this->withResumeBackup(function (): void {
            $this->get(route('resume.show'))
                ->assertOk()
                ->assertSee('Edit resume text')
                ->assertSee('Reset to default');

            $form = ResumeData::formValues();
            $form['name'] = 'Aung Zaw Htet Edited';
            $form['role'] = 'Junior Web Developer';
            $form['summary'] = 'Edited profile summary for testing.';
            $form['email'] = 'edited@example.com';
            $form['projects']['pos-system']['title'] = 'Edited POS Title';
            $form['projects']['pos-system']['tech'] = 'PHP, Laravel';
            $form['skills'][0]['skills'] = 'HTML, CSS, Vue.js';
            $form['strengths'] = "Edited strength one\nEdited strength two";
            $form['availability'] = 'Edited availability line.';

            $save = $this->post(route('resume.content.update'), ['resume' => $form]);
            $save->assertRedirect(route('resume.show', absolute: false));
            $save->assertSessionHas('status', 'Resume updated');
            $this->assertFileExists(storage_path('app/private/resume-overrides.json'));

            $page = $this->get(route('resume.show'));
            $page->assertOk();
            $page->assertSee('Resume updated');
            $page->assertSee('Aung Zaw Htet Edited');
            $page->assertSee('Junior Web Developer');
            $page->assertSee('Edited profile summary for testing.');
            $page->assertSee('edited@example.com');
            $page->assertSee('Edited POS Title');
            $page->assertSee('PHP · Laravel');
            $page->assertSee('HTML, CSS, Vue.js');
            $page->assertSee('Edited strength one');
            $page->assertSee('Edited availability line.');
            $page->assertSee('Edited');

            $home = $this->get(route('home'));
            $home->assertOk();
            $home->assertSee('Aung Zaw Htet Edited');
            $home->assertSee('Edited profile summary for testing.');
            $home->assertSee('Edited POS Title');
            $home->assertSee('Edited strength one');

            $pdfHtml = view('resume.pdf', [
                'portfolio' => ResumeData::portfolio(),
                'resumeProjects' => ResumeData::resumeProjects(),
                'photoData' => null,
            ])->render();
            $this->assertStringContainsString('Aung Zaw Htet Edited', $pdfHtml);
            $this->assertStringContainsString('Edited profile summary for testing.', $pdfHtml);
            $this->assertStringContainsString('Edited POS Title', $pdfHtml);
            $this->assertStringContainsString('PHP · Laravel', $pdfHtml);

            $pdf = $this->get(route('resume.download'));
            $pdf->assertOk();
            $pdf->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $pdf->getContent());

            $reset = $this->post(route('resume.content.reset'));
            $reset->assertRedirect(route('resume.show', absolute: false));
            $reset->assertSessionHas('status', 'Resume reset to default');
            $this->assertFileDoesNotExist(storage_path('app/private/resume-overrides.json'));

            $this->get(route('resume.show'))
                ->assertOk()
                ->assertSee('Resume reset to default')
                ->assertSee('Aung Zaw Htet')
                ->assertDontSee('Aung Zaw Htet Edited')
                ->assertSee('Computer Science student with hands-on academic');

            $this->get(route('home'))
                ->assertOk()
                ->assertDontSee('Aung Zaw Htet Edited')
                ->assertDontSee('Edited profile summary for testing.');
        });
    }

    public function test_local_resume_text_edit_rejects_invalid_input(): void
    {
        config(['app.env' => 'local']);

        $this->withResumeBackup(function (): void {
            $form = ResumeData::formValues();
            $form['name'] = '';
            $form['email'] = 'not-an-email';

            $this->post(route('resume.content.update'), ['resume' => $form])
                ->assertSessionHasErrors(['resume.name', 'resume.email']);

            $this->assertFileDoesNotExist(storage_path('app/private/resume-overrides.json'));
        });
    }

    private function downloadedContent($response): string
    {
        $base = $response->baseResponse;

        if ($base instanceof BinaryFileResponse) {
            return (string) $base->getFile()->getContent();
        }

        return (string) $response->getContent();
    }

    /**
     * Keep any existing resume edits and custom PDF safe while a test runs.
     */
    private function withResumeBackup(callable $callback): void
    {
        $paths = [
            ResumeFile::path(),
            storage_path('app/private/custom-resume-name.txt'),
            storage_path('app/private/resume-overrides.json'),
        ];
        $backup = [];

        foreach ($paths as $path) {
            if (is_file($path)) {
                $backup[$path] = (string) file_get_contents($path);
            }
        }

        try {
            $callback();
        } finally {
            foreach ($paths as $path) {
                if (array_key_exists($path, $backup)) {
                    file_put_contents($path, $backup[$path]);
                } else {
                    @unlink($path);
                }
            }
        }
    }

    /**
     * Keep any existing resume photo safe while a test runs.
     */
    private function withPhotoBackup(callable $callback): void
    {
        $paths = [
            public_path(config('portfolio.photo')),
            public_path(config('portfolio.photo_fallback')),
        ];
        $backup = [];

        foreach ($paths as $path) {
            if (is_file($path)) {
                $backup[$path] = (string) file_get_contents($path);
            }
        }

        try {
            $callback();
        } finally {
            foreach ($paths as $path) {
                if (array_key_exists($path, $backup)) {
                    file_put_contents($path, $backup[$path]);
                } else {
                    @unlink($path);
                }
            }

            $directory = public_path('images');

            if (is_dir($directory) && count(scandir($directory)) === 2) {
                @rmdir($directory);
            }
        }
    }
}
