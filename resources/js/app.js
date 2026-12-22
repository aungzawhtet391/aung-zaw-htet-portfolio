const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* --------------------------------------------------------------------------
   Mobile menu
   -------------------------------------------------------------------------- */
function initMobileMenu() {
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');

    if (!toggle || !menu) {
        return { close: () => {} };
    }

    const setOpen = (isOpen) => {
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
        menu.classList.toggle('is-open', isOpen);
        document.body.classList.toggle('menu-open', isOpen);
    };

    const close = () => setOpen(false);

    toggle.addEventListener('click', () => {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', close);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            close();
            toggle.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 980) {
            close();
        }
    });

    return { close };
}

/* --------------------------------------------------------------------------
   Header state, scroll progress, active navigation
   -------------------------------------------------------------------------- */
function initScrollUi() {
    const header = document.getElementById('site-header');
    const progress = document.getElementById('scroll-progress');
    const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
    const sections = navLinks
        .map((link) => document.getElementById(link.dataset.navLink))
        .filter(Boolean);

    const update = () => {
        const scrollY = window.scrollY || window.pageYOffset;

        if (header) {
            header.classList.toggle('is-scrolled', scrollY > 24);
        }

        if (progress) {
            const scrollable = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = scrollable > 0 ? Math.min(1, Math.max(0, scrollY / scrollable)) : 0;
            progress.style.width = `${ratio * 100}%`;
        }

        if (!sections.length) {
            return;
        }

        let currentSection = '';
        const marker = scrollY + window.innerHeight * 0.34;

        sections.forEach((section) => {
            const top = section.getBoundingClientRect().top + scrollY;
            if (top <= marker) {
                currentSection = section.id;
            }
        });

        const atBottom = window.innerHeight + scrollY >= document.documentElement.scrollHeight - 4;
        if (atBottom) {
            currentSection = sections[sections.length - 1].id;
        }

        navLinks.forEach((link) => {
            link.classList.toggle('is-active', link.dataset.navLink === currentSection);
        });
    };

    let ticking = false;
    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    update();
                    ticking = false;
                });
                ticking = true;
            }
        },
        { passive: true },
    );

    window.addEventListener('resize', update, { passive: true });
    update();
}

/* --------------------------------------------------------------------------
   Reveal on scroll
   -------------------------------------------------------------------------- */
function initReveal() {
    const elements = Array.from(document.querySelectorAll('[data-reveal]'));

    if (!elements.length) {
        return;
    }

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        elements.forEach((element) => element.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -5% 0px' },
    );

    elements.forEach((element) => observer.observe(element));
}

/* --------------------------------------------------------------------------
   Subtle pointer tilt for the hero card
   -------------------------------------------------------------------------- */
function initHeroTilt() {
    const hero = document.querySelector('.hero');
    const stage = document.getElementById('hero-stage');

    if (!hero || !stage || prefersReducedMotion) {
        return;
    }

    const card = stage.querySelector('.id-card');
    const code = stage.querySelector('.code-window');

    if (!card || !code) {
        return;
    }

    hero.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'touch') {
            return;
        }

        const rect = hero.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width - 0.5;
        const y = (event.clientY - rect.top) / rect.height - 0.5;

        stage.classList.add('is-tilting');
        card.style.transform = `translateX(-50%) translateY(${y * 8}px) rotate(${-3 + x * 5}deg)`;
        code.style.transform = `rotate(${2 - x * 3.5}deg) translateY(${y * -6}px)`;
    });

    hero.addEventListener('pointerleave', () => {
        stage.classList.remove('is-tilting');
        card.style.transform = '';
        code.style.transform = '';
    });
}

/* --------------------------------------------------------------------------
   Project filters
   -------------------------------------------------------------------------- */
function initProjectFilters() {
    const buttons = Array.from(document.querySelectorAll('[data-filter]'));
    const cards = Array.from(document.querySelectorAll('[data-project-card]'));
    const status = document.getElementById('project-filter-status');

    if (!buttons.length || !cards.length) {
        return;
    }

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.filter;

            buttons.forEach((item) => {
                const active = item === button;
                item.classList.toggle('is-active', active);
                item.setAttribute('aria-pressed', String(active));
            });

            let visible = 0;

            cards.forEach((card) => {
                const matches = filter === 'All' || card.dataset.category === filter;
                card.hidden = !matches;
                card.classList.remove('is-filtering');

                if (!matches) {
                    return;
                }

                visible += 1;
                card.classList.add('is-visible');

                // Restart the entrance animation for cards that reappear.
                void card.offsetWidth;
                card.classList.add('is-filtering');
            });

            if (status) {
                status.textContent =
                    filter === 'All'
                        ? `Showing all ${visible} projects.`
                        : `Showing ${visible} ${filter} ${visible === 1 ? 'project' : 'projects'}.`;
            }
        });
    });
}

/* --------------------------------------------------------------------------
   Accessible dialog manager (focus trap, scroll lock, Escape, backdrop)
   -------------------------------------------------------------------------- */
function createDialogManager() {
    const focusableSelector = [
        'a[href]',
        'area[href]',
        'button:not([disabled])',
        'input:not([disabled]):not([type="hidden"])',
        'select:not([disabled])',
        'textarea:not([disabled])',
        'iframe',
        '[tabindex]:not([tabindex="-1"])',
    ].join(',');

    let activeDialog = null;
    let lastFocused = null;

    const getFocusable = (dialog) =>
        Array.from(dialog.querySelectorAll(focusableSelector)).filter(
            (element) => element.offsetParent !== null && !element.closest('[hidden]') && !element.hasAttribute('disabled'),
        );

    const open = (dialog, trigger) => {
        if (!dialog) {
            return;
        }

        if (activeDialog && activeDialog !== dialog) {
            close(activeDialog, false);
        }

        lastFocused = trigger || document.activeElement;
        activeDialog = dialog;

        const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        document.body.classList.add('modal-open');
        if (scrollbarWidth > 0) {
            document.body.style.paddingRight = `${scrollbarWidth}px`;
        }

        dialog.querySelector('.modal-panel')?.setAttribute('tabindex', '-1');
        dialog.hidden = false;

        // Force a reflow so the opening transition runs.
        void dialog.offsetWidth;
        dialog.classList.add('is-open');

        const focusTarget =
            dialog.querySelector('[data-autofocus]') ||
            getFocusable(dialog)[0] ||
            dialog.querySelector('.modal-panel');

        window.setTimeout(() => {
            if (activeDialog === dialog) {
                focusTarget?.focus({ preventScroll: true });
            }
        }, 70);
    };

    const close = (dialog = activeDialog, restoreFocus = true) => {
        if (!dialog) {
            return;
        }

        dialog.classList.remove('is-open');

        const finish = () => {
            dialog.hidden = true;

            if (activeDialog === dialog) {
                activeDialog = null;
                document.body.classList.remove('modal-open');
                document.body.style.paddingRight = '';

                if (restoreFocus && lastFocused && typeof lastFocused.focus === 'function') {
                    lastFocused.focus({ preventScroll: true });
                }
            }

            dialog.dispatchEvent(new CustomEvent('dialogclosed'));
        };

        if (prefersReducedMotion) {
            finish();
        } else {
            window.setTimeout(finish, 280);
        }
    };

    document.addEventListener('keydown', (event) => {
        if (!activeDialog) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            close(activeDialog);
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = getFocusable(activeDialog);

        if (!focusable.length) {
            event.preventDefault();
            activeDialog.querySelector('.modal-panel')?.focus();
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        const focusInside = activeDialog.contains(document.activeElement);

        if (event.shiftKey && (document.activeElement === first || !focusInside)) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && (document.activeElement === last || !focusInside)) {
            event.preventDefault();
            first.focus();
        }
    });

    return {
        open,
        close,
        isOpen: (dialog) => activeDialog === dialog,
    };
}

/* --------------------------------------------------------------------------
   Resume viewer
   -------------------------------------------------------------------------- */
function initResumeDialog(dialogs, closeMenu) {
    const dialog = document.getElementById('resume-dialog');

    if (!dialog) {
        return;
    }

    const triggers = Array.from(document.querySelectorAll('[data-open-resume]'));
    const fallbackTrigger = document.querySelector('.nav-resume-btn[data-open-resume]') || triggers[0] || null;

    const openResume = (trigger) => {
        closeMenu();
        dialogs.open(dialog, trigger);

        if (window.location.hash !== '#resume') {
            window.history.replaceState(null, '', '#resume');
        }
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            // Keep normal link behaviour for new-tab clicks and modified clicks.
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
                return;
            }

            event.preventDefault();
            openResume(trigger);
        });
    });

    dialog.querySelectorAll('[data-close-dialog]').forEach((control) => {
        control.addEventListener('click', (event) => {
            event.preventDefault();
            dialogs.close(dialog, true);
        });
    });

    dialog.addEventListener('dialogclosed', () => {
        if (window.location.hash === '#resume') {
            window.history.replaceState(null, '', window.location.pathname + window.location.search);
        }
    });

    window.addEventListener('hashchange', () => {
        if (window.location.hash === '#resume') {
            if (!dialog.classList.contains('is-open')) {
                dialogs.open(dialog, fallbackTrigger);
            }
        } else if (dialog.classList.contains('is-open')) {
            dialogs.close(dialog, false);
        }
    });

    if (window.location.hash === '#resume') {
        window.setTimeout(() => dialogs.open(dialog, fallbackTrigger), 150);
    }
}

/* --------------------------------------------------------------------------
   Project case-study dialog
   -------------------------------------------------------------------------- */
function initProjectDialog(dialogs) {
    const dialog = document.getElementById('project-dialog');
    const dataElement = document.getElementById('projects-data');

    if (!dialog || !dataElement) {
        return;
    }

    let projects = [];

    try {
        projects = JSON.parse(dataElement.textContent || '[]');
    } catch {
        return;
    }

    const projectsBySlug = new Map(projects.map((project) => [project.slug, project]));

    const setText = (selector, value) => {
        const element = dialog.querySelector(selector);
        if (element) {
            element.textContent = value ?? '';
        }
    };

    const fillList = (selector, items) => {
        const list = dialog.querySelector(selector);
        if (!list) {
            return;
        }

        list.replaceChildren();
        (items || []).forEach((item) => {
            const li = document.createElement('li');
            li.textContent = item;
            list.appendChild(li);
        });
    };

    const openProject = (slug, trigger) => {
        const project = projectsBySlug.get(slug);

        if (!project) {
            return;
        }

        dialog.style.setProperty('--accent', project.accent || '#c9f76f');

        setText('[data-project-title]', project.title);
        setText('[data-project-summary]', project.summary);
        setText('[data-project-problem]', project.problem);
        setText('[data-project-solution]', project.solution);
        setText('[data-project-type]', project.type);
        setText('[data-project-tag]', project.tag);
        setText('[data-project-year]', project.year || '');
        setText('[data-project-type-text]', project.type);
        setText('[data-project-year-text]', project.year || '—');
        setText('[data-project-tag-text]', project.tag);

        fillList('[data-project-features]', project.features);
        fillList('[data-project-tech]', project.tech);

        const links = dialog.querySelector('[data-project-links]');

        if (links) {
            links.replaceChildren();

            const addLink = (url, label, variant) => {
                const anchor = document.createElement('a');
                anchor.href = url;
                anchor.target = '_blank';
                anchor.rel = 'noopener noreferrer';
                anchor.className = `btn ${variant} btn--sm`;
                anchor.textContent = label;
                links.appendChild(anchor);
            };

            if (project.demo_url) {
                addLink(project.demo_url, 'View live demo ↗', 'btn--primary');
            }

            if (project.repo_url) {
                addLink(project.repo_url, 'View source code ↗', 'btn--ghost');
            }

            if (!project.demo_url && !project.repo_url) {
                const note = document.createElement('p');
                note.className = 'modal-side-note';
                note.textContent = 'Case study from my portfolio. A code walkthrough is available on request.';
                links.appendChild(note);
            }
        }

        dialogs.open(dialog, trigger);
    };

    document.querySelectorAll('[data-project-open]').forEach((button) => {
        button.addEventListener('click', () => openProject(button.dataset.projectOpen, button));
    });

    dialog.querySelectorAll('[data-close-dialog]').forEach((control) => {
        control.addEventListener('click', (event) => {
            event.preventDefault();
            dialogs.close(dialog, true);
        });
    });
}

/* --------------------------------------------------------------------------
   CV download feedback
   -------------------------------------------------------------------------- */
function initDownloadFeedback() {
    document.querySelectorAll('[data-download-cv]').forEach((link) => {
        link.addEventListener('click', () => {
            link.classList.add('is-downloading');
            link.setAttribute('aria-busy', 'true');

            window.setTimeout(() => {
                link.classList.remove('is-downloading');
                link.removeAttribute('aria-busy');
            }, 2800);
        });
    });
}

/* --------------------------------------------------------------------------
   Copy email
   -------------------------------------------------------------------------- */
function initCopyEmail() {
    const buttons = Array.from(document.querySelectorAll('[data-copy-email]'));

    if (!buttons.length) {
        return;
    }

    const feedback = document.querySelector('[data-copy-feedback]');

    const copyText = async (text) => {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
        }

        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        const copied = document.execCommand('copy');
        textarea.remove();

        if (!copied) {
            throw new Error('Copy command failed');
        }
    };

    buttons.forEach((button) => {
        button.addEventListener('click', async () => {
            const email = button.dataset.copyEmail || '';
            const label = button.querySelector('[data-copy-label]');

            try {
                await copyText(email);

                if (label) {
                    label.textContent = 'Copied!';
                }

                if (feedback) {
                    feedback.textContent = `${email} copied to clipboard.`;
                }

                window.setTimeout(() => {
                    if (label) {
                        label.textContent = 'Copy email';
                    }
                    if (feedback) {
                        feedback.textContent = '';
                    }
                }, 2600);
            } catch {
                if (feedback) {
                    feedback.textContent = `Could not copy automatically. Email: ${email}`;
                }
            }
        });
    });
}

/* --------------------------------------------------------------------------
   Resume photo upload
   -------------------------------------------------------------------------- */
function initResumePhotoForm() {
    document.querySelectorAll('[data-photo-input]').forEach((input) => {
        input.addEventListener('change', () => {
            if (input.files && input.files.length > 0 && input.form) {
                input.form.submit();
            }
        });
    });
}

/* --------------------------------------------------------------------------
   Resume PDF upload
   -------------------------------------------------------------------------- */
function initResumePdfForm() {
    document.querySelectorAll('[data-pdf-input]').forEach((input) => {
        input.addEventListener('change', () => {
            if (input.files && input.files.length > 0 && input.form) {
                input.form.submit();
            }
        });
    });
}

/* --------------------------------------------------------------------------
   Boot
   -------------------------------------------------------------------------- */
function initPortfolio() {
    const menu = initMobileMenu();
    const dialogs = createDialogManager();

    initScrollUi();
    initReveal();
    initHeroTilt();
    initProjectFilters();
    initResumeDialog(dialogs, menu.close);
    initProjectDialog(dialogs);
    initDownloadFeedback();
    initCopyEmail();
    initResumePhotoForm();
    initResumePdfForm();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPortfolio);
} else {
    initPortfolio();
}
