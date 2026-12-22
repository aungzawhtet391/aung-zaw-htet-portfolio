<div class="modal project-modal" id="project-dialog" role="dialog" aria-modal="true" aria-labelledby="project-dialog-title" hidden>
    <div class="modal-backdrop" data-close-dialog></div>

    <div class="modal-panel project-panel" role="document">
        <header class="project-modal-head">
            <div class="project-modal-meta">
                <span class="project-type" data-project-type></span>
                <span class="project-tag" data-project-tag></span>
                <span class="project-year" data-project-year></span>
            </div>
            <h2 id="project-dialog-title" data-project-title></h2>
            <p data-project-summary></p>
            <button type="button" class="icon-btn project-modal-close" data-close-dialog aria-label="Close project details" data-autofocus>
                <x-icon name="x" :size="20" />
            </button>
        </header>

        <div class="project-modal-body">
            <div class="project-modal-main">
                <section>
                    <h3><span>01</span> The challenge</h3>
                    <p data-project-problem></p>
                </section>
                <section>
                    <h3><span>02</span> My approach</h3>
                    <p data-project-solution></p>
                </section>
                <section>
                    <h3><span>03</span> What it does</h3>
                    <ul class="modal-feature-list" data-project-features></ul>
                </section>
            </div>

            <aside class="project-modal-side">
                <div class="modal-side-card">
                    <h3>Tech stack</h3>
                    <ul class="project-tech" data-project-tech></ul>
                </div>
                <div class="modal-side-card">
                    <h3>Project details</h3>
                    <dl class="modal-facts">
                        <div><dt>Type</dt><dd data-project-type-text></dd></div>
                        <div><dt>Year</dt><dd data-project-year-text></dd></div>
                        <div><dt>Context</dt><dd data-project-tag-text></dd></div>
                    </dl>
                </div>
                <div class="modal-side-links" data-project-links></div>
            </aside>
        </div>

        <footer class="project-modal-foot">
            <span>Built by {{ $portfolio['name'] }}</span>
            <button type="button" class="btn btn--ghost btn--sm" data-close-dialog>Close</button>
        </footer>
    </div>
</div>
