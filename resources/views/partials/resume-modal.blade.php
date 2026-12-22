<div class="modal resume-modal" id="resume-dialog" role="dialog" aria-modal="true" aria-labelledby="resume-dialog-title" hidden>
    <div class="modal-backdrop" data-close-dialog></div>

    <div class="modal-panel resume-panel" role="document">
        <header class="resume-toolbar">
            <div class="resume-toolbar-title">
                <span class="toolbar-kicker">Resume preview</span>
                <h2 id="resume-dialog-title">{{ $resumeProfile['name'] }}</h2>
            </div>
            <div class="resume-toolbar-actions">
                <a href="{{ route('resume.download', absolute: false) }}" class="btn btn--primary btn--sm" data-download-cv aria-label="Download CV">
                    <x-icon name="download" :size="17" />
                    <span>Download CV</span>
                </a>
                <button type="button" class="icon-btn" data-close-dialog aria-label="Close resume preview" data-autofocus>
                    <x-icon name="x" :size="20" />
                </button>
            </div>
        </header>

        <div class="resume-scroll" tabindex="0" aria-label="Resume content">
            @include('partials.resume-content')
        </div>

        <footer class="resume-modal-foot">
            <span><kbd>Esc</kbd> to close</span>
            <a href="{{ route('resume.show', absolute: false) }}" class="text-link">Open full resume page <x-icon name="arrow-up-right" :size="15" /></a>
        </footer>
    </div>
</div>
