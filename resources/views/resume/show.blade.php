@extends('layouts.app')

@section('title', 'Resume — '.$resumeProfile['name'])
@section('description', 'View and download the resume of '.$resumeProfile['name'].', a web developer intern and final-year Computer Science student at UCS Pathein.')

@section('content')
    @php
        $isLocal = config('app.env') === 'local';
        $resumeForm = $isLocal ? \App\Support\ResumeData::formValues() : [];
        $resumeHasEdits = $isLocal && \App\Support\ResumeData::hasOverrides();
        $customResume = $isLocal && \App\Support\ResumeFile::exists();
        $resumePdfName = $customResume ? \App\Support\ResumeFile::downloadName() : \App\Support\ResumeFile::DEFAULT_NAME;
    @endphp

    <section class="resume-page">
        <div class="resume-page-glow" aria-hidden="true"></div>
        <div class="container resume-page-inner">
            @if (session('status'))
                <div class="resume-photo-flash" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->has('photo'))
                <div class="resume-photo-flash resume-photo-flash--error" role="alert">{{ $errors->first('photo') }}</div>
            @endif

            <div class="resume-page-bar" data-reveal>
                <div class="resume-page-copy">
                    <span class="section-label"><span class="section-index">CV</span> Resume</span>
                    <h1>My resume, <em>ready to view.</em></h1>
                    <p>Read it here, or download a PDF copy to share with your team.</p>
                </div>
                <div class="resume-page-actions">
                    @php($resumePhoto = \App\Support\ResumePhoto::url())
                    @if ($isLocal)
                        <div class="resume-photo-tools">
                            @if ($resumePhoto)
                                <img class="resume-photo-thumb" src="{{ $resumePhoto }}" alt="Current resume photo">
                            @else
                                <span class="resume-photo-empty">No photo yet</span>
                            @endif
                            <form method="POST" action="{{ route('resume.photo.update', absolute: false) }}" enctype="multipart/form-data" class="resume-photo-form">
                                @csrf
                                <label class="btn btn--ghost btn--sm resume-photo-pick">
                                    <x-icon name="camera" :size="16" />
                                    <span>Change photo</span>
                                    <input type="file" name="photo" accept="image/png,image/jpeg,.png,.jpg,.jpeg" class="resume-photo-input" data-photo-input>
                                </label>
                            </form>
                        </div>
                    @endif
                    <a href="{{ route('home', absolute: false) }}" class="btn btn--ghost btn--sm">
                        <x-icon name="arrow-up" :size="16" class="icon-back" />
                        <span>Back to portfolio</span>
                    </a>
                    <a href="{{ route('resume.download', absolute: false) }}" class="btn btn--primary btn--sm" data-download-cv>
                        <x-icon name="download" :size="16" />
                        <span>Download CV</span>
                    </a>
                </div>
            </div>

            @if ($isLocal)
                <div class="resume-owner-panel" data-reveal>
                    <div class="resume-owner-row">
                        <div class="resume-owner-copy">
                            <strong>Upload your own resume PDF</strong>
                            <span>PDF only, up to 5 MB. Download CV will give this file.</span>
                        </div>
                        <form method="POST" action="{{ route('resume.file.update', absolute: false) }}" enctype="multipart/form-data" class="resume-pdf-form">
                            @csrf
                            <label class="btn btn--ghost btn--sm resume-photo-pick">
                                <x-icon name="file-text" :size="16" />
                                <span>Upload resume (PDF)</span>
                                <input type="file" name="resume_pdf" accept="application/pdf,.pdf" class="resume-photo-input" data-pdf-input>
                            </label>
                        </form>
                    </div>

                    @if ($errors->has('resume_pdf'))
                        <div class="resume-photo-flash resume-photo-flash--error" role="alert">{{ $errors->first('resume_pdf') }}</div>
                    @endif

                    @if ($customResume)
                        <div class="resume-owner-active">
                            <span><strong>Custom resume is active.</strong> Download CV gives {{ $resumePdfName }}.</span>
                            <form method="POST" action="{{ route('resume.file.destroy', absolute: false) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn--ghost btn--sm">Remove</button>
                            </form>
                        </div>
                    @endif
                </div>

                <details class="resume-editor" id="resume-editor" data-reveal @if (old('_form') === 'resume-content') open @endif>
                    <summary>
                        <span>Edit resume text</span>
                        @if ($resumeHasEdits)
                            <span class="resume-editor-badge">Edited</span>
                        @endif
                    </summary>
                    <div class="resume-editor-body">
                        <p class="resume-editor-hint">Saved changes show on this page, the resume popup, and the generated PDF.</p>

                        @if (old('_form') === 'resume-content' && $errors->any())
                            <div class="resume-photo-flash resume-photo-flash--error" role="alert">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('resume.content.update', absolute: false) }}" class="resume-editor-form">
                            @csrf
                            <input type="hidden" name="_form" value="resume-content">

                            <fieldset>
                                <legend>Basics and contact</legend>
                                <div class="resume-editor-grid">
                                    <label class="resume-field">
                                        <span>Full name</span>
                                        <input type="text" name="resume[name]" value="{{ old('resume.name', $resumeForm['name']) }}" maxlength="120" required>
                                    </label>
                                    <label class="resume-field">
                                        <span>Job title</span>
                                        <input type="text" name="resume[role]" value="{{ old('resume.role', $resumeForm['role']) }}" maxlength="120" required>
                                    </label>
                                    <label class="resume-field">
                                        <span>Email</span>
                                        <input type="email" name="resume[email]" value="{{ old('resume.email', $resumeForm['email']) }}" maxlength="190" required>
                                    </label>
                                    <label class="resume-field">
                                        <span>Phone</span>
                                        <input type="text" name="resume[phone]" value="{{ old('resume.phone', $resumeForm['phone']) }}" maxlength="60" required>
                                    </label>
                                    <label class="resume-field">
                                        <span>Location</span>
                                        <input type="text" name="resume[location]" value="{{ old('resume.location', $resumeForm['location']) }}" maxlength="120" required>
                                    </label>
                                    <label class="resume-field">
                                        <span>School short name (contact line)</span>
                                        <input type="text" name="resume[school_short]" value="{{ old('resume.school_short', $resumeForm['school_short']) }}" maxlength="120" required>
                                    </label>
                                    <label class="resume-field resume-field--wide">
                                        <span>Profile summary</span>
                                        <textarea name="resume[summary]" rows="4" maxlength="3000" required>{{ old('resume.summary', $resumeForm['summary']) }}</textarea>
                                    </label>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend>Selected projects</legend>
                                <div class="resume-editor-grid">
                                    @foreach ($resumeForm['projects'] as $slug => $projectForm)
                                        <div class="resume-editor-block">
                                            <span class="resume-editor-block-title">Project {{ $loop->iteration }}</span>
                                            <div class="resume-editor-grid">
                                                <label class="resume-field">
                                                    <span>Title</span>
                                                    <input type="text" name="resume[projects][{{ $slug }}][title]" value="{{ old('resume.projects.'.$slug.'.title', $projectForm['title']) }}" maxlength="150" required>
                                                </label>
                                                <label class="resume-field">
                                                    <span>Type</span>
                                                    <input type="text" name="resume[projects][{{ $slug }}][type]" value="{{ old('resume.projects.'.$slug.'.type', $projectForm['type']) }}" maxlength="80" required>
                                                </label>
                                                <label class="resume-field resume-field--wide">
                                                    <span>Short description</span>
                                                    <textarea name="resume[projects][{{ $slug }}][summary]" rows="3" maxlength="1000" required>{{ old('resume.projects.'.$slug.'.summary', $projectForm['summary']) }}</textarea>
                                                </label>
                                                <label class="resume-field resume-field--wide">
                                                    <span>Tech (separate with commas)</span>
                                                    <input type="text" name="resume[projects][{{ $slug }}][tech]" value="{{ old('resume.projects.'.$slug.'.tech', $projectForm['tech']) }}" maxlength="500" required>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend>Education</legend>
                                <div class="resume-editor-grid">
                                    <label class="resume-field">
                                        <span>Degree</span>
                                        <input type="text" name="resume[education][degree]" value="{{ old('resume.education.degree', $resumeForm['education']['degree']) }}" maxlength="150" required>
                                    </label>
                                    <label class="resume-field">
                                        <span>Status</span>
                                        <input type="text" name="resume[education][status]" value="{{ old('resume.education.status', $resumeForm['education']['status']) }}" maxlength="120" required>
                                    </label>
                                    <label class="resume-field resume-field--wide">
                                        <span>School</span>
                                        <input type="text" name="resume[education][school]" value="{{ old('resume.education.school', $resumeForm['education']['school']) }}" maxlength="150" required>
                                    </label>
                                    <label class="resume-field resume-field--wide">
                                        <span>Relevant coursework (separate with commas)</span>
                                        <textarea name="resume[education][coursework]" rows="3" maxlength="1000" required>{{ old('resume.education.coursework', $resumeForm['education']['coursework']) }}</textarea>
                                    </label>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend>Technical skills</legend>
                                <div class="resume-editor-grid">
                                    @foreach ($resumeForm['skills'] as $index => $skillForm)
                                        <label class="resume-field">
                                            <span>Skill group {{ $loop->iteration }} name</span>
                                            <input type="text" name="resume[skills][{{ $index }}][title]" value="{{ old('resume.skills.'.$index.'.title', $skillForm['title']) }}" maxlength="80" required>
                                        </label>
                                        <label class="resume-field">
                                            <span>Skills (separate with commas)</span>
                                            <input type="text" name="resume[skills][{{ $index }}][skills]" value="{{ old('resume.skills.'.$index.'.skills', $skillForm['skills']) }}" maxlength="500" required>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend>Strengths, languages, and availability</legend>
                                <div class="resume-editor-grid">
                                    <label class="resume-field resume-field--wide">
                                        <span>Strengths (one per line)</span>
                                        <textarea name="resume[strengths]" rows="5" maxlength="1000" required>{{ old('resume.strengths', $resumeForm['strengths']) }}</textarea>
                                    </label>
                                    @foreach ($resumeForm['languages'] as $index => $languageForm)
                                        <label class="resume-field">
                                            <span>Language {{ $loop->iteration }}</span>
                                            <input type="text" name="resume[languages][{{ $index }}][name]" value="{{ old('resume.languages.'.$index.'.name', $languageForm['name']) }}" maxlength="80" required>
                                        </label>
                                        <label class="resume-field">
                                            <span>Level</span>
                                            <input type="text" name="resume[languages][{{ $index }}][level]" value="{{ old('resume.languages.'.$index.'.level', $languageForm['level']) }}" maxlength="80" required>
                                        </label>
                                    @endforeach
                                    <label class="resume-field resume-field--wide">
                                        <span>Availability</span>
                                        <textarea name="resume[availability]" rows="2" maxlength="500" required>{{ old('resume.availability', $resumeForm['availability']) }}</textarea>
                                    </label>
                                </div>
                            </fieldset>

                            <div class="resume-editor-actions">
                                <button type="submit" class="btn btn--primary btn--sm">Save resume text</button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('resume.content.reset', absolute: false) }}" class="resume-editor-reset">
                            @csrf
                            <button type="submit" class="btn btn--ghost btn--sm">Reset to default</button>
                            <span>Go back to the original resume text.</span>
                        </form>
                    </div>
                </details>
            @endif

            <div class="resume-page-paper" data-reveal style="--reveal-delay: 120ms">
                @include('partials.resume-content')
            </div>

            <p class="resume-page-note">
                <x-icon name="sparkles" :size="16" />
                Prefer a PDF? <a href="{{ route('resume.download', absolute: false) }}" data-download-cv>Download {{ $resumePdfName }}</a>
            </p>
        </div>
    </section>
@endsection
