document.addEventListener('DOMContentLoaded', () => {
    const htmlEl = document.documentElement;
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    const themeToggle = document.getElementById('themeToggle');
    const scrollProgress = document.getElementById('scrollProgress');
    const backToTop = document.getElementById('backToTop');

    // Theme toggle (Dark / Light)
    const updateThemeLabel = (theme) => {
        if (!themeToggle) return;
        themeToggle.setAttribute(
            'aria-label',
            theme === 'light' ? 'Switch to dark mode' : 'Switch to light mode'
        );
    };

    updateThemeLabel(htmlEl.getAttribute('data-theme') || 'dark');

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = htmlEl.getAttribute('data-theme') || 'dark';
            const next = current === 'light' ? 'dark' : 'light';
            htmlEl.setAttribute('data-theme', next);
            try {
                localStorage.setItem('portfolio-theme', next);
            } catch {
                // Ignore storage restrictions
            }
            updateThemeLabel(next);
        });
    }

    // Mobile nav drawer
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            const expanded = navLinks.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });

        navLinks.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Scroll progress bar + Back-to-Top button
    const handleScrollUI = () => {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        if (scrollProgress) {
            const percent = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
            scrollProgress.style.width = `${percent}%`;
        }
        if (backToTop) {
            backToTop.classList.toggle('visible', scrollTop > 360);
        }
    };

    window.addEventListener('scroll', handleScrollUI, { passive: true });
    handleScrollUI();

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Scroll reveal for dynamic entrance
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -20px 0px' }
        );
        revealEls.forEach((el) => revealObserver.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // Active nav link on scroll
    const sections = document.querySelectorAll('main section[id]');
    const navAnchors = document.querySelectorAll('.nav-links a[href^="#"]');
    if ('IntersectionObserver' in window && sections.length && navAnchors.length) {
        const navObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const id = entry.target.getAttribute('id');
                    navAnchors.forEach((a) => {
                        a.classList.toggle('active', a.getAttribute('href') === `#${id}`);
                    });
                });
            },
            { threshold: 0.3 }
        );
        sections.forEach((sec) => navObserver.observe(sec));
    }

    // Work Experience collapse/expand toggle
    const expToggleBtn = document.getElementById('expToggleBtn');
    const extraExperiences = document.querySelectorAll('.timeline-item-extra');
    if (expToggleBtn && extraExperiences.length) {
        const totalCount = expToggleBtn.getAttribute('data-total-count') || '';
        let expanded = false;
        expToggleBtn.addEventListener('click', () => {
            expanded = !expanded;
            extraExperiences.forEach((item) => item.classList.toggle('is-collapsed', !expanded));
            expToggleBtn.textContent = expanded ? 'Show Less' : `Show All Experience (${totalCount})`;
            expToggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    }

    // Project Category Filters
    const filterButtons = document.querySelectorAll('[data-filter-category]');
    const projectCards = document.querySelectorAll('.project-card[data-category]');

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const selected = btn.getAttribute('data-filter-category') || 'all';
            filterButtons.forEach((b) => {
                const isActive = b === btn;
                b.classList.toggle('active', isActive);
                b.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });

            projectCards.forEach((card) => {
                const cat = card.getAttribute('data-category');
                const visible = selected === 'all' || cat === selected;
                card.classList.toggle('is-filtered-out', !visible);
                if (visible) card.classList.add('is-visible');
            });
        });
    });

    // Copy to clipboard helper
    const toast = document.getElementById('copyToast');
    let toastTimer = null;

    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2200);
    };

    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async (event) => {
            event.preventDefault();
            event.stopPropagation();
            const value = button.getAttribute('data-copy');
            if (!value) return;

            try {
                await navigator.clipboard.writeText(value);
                showToast(`Copied: ${value}`);
            } catch {
                showToast(value);
            }
        });
    });

    // Project Detail Modal + Multi-Screenshot Slider
    const modal = document.getElementById('projectModal');
    const modalTitle = document.getElementById('modalProjectTitle');
    const modalSubtitle = document.getElementById('modalProjectSubtitle');
    const modalDesc = document.getElementById('modalProjectDesc');
    const modalImpact = document.getElementById('modalProjectImpact');
    const modalTech = document.getElementById('modalProjectTech');
    const modalLinks = document.getElementById('modalProjectLinks');
    const modalClose = document.getElementById('modalCloseBtn');

    const carouselTrack = document.getElementById('carouselTrack');
    const carouselDots = document.getElementById('carouselDots');
    const carouselCaption = document.getElementById('carouselCaption');
    const carouselCounter = document.getElementById('carouselCounter');
    const carouselZoomHint = document.getElementById('carouselZoomHint');
    const prevBtn = document.getElementById('carouselPrev');
    const nextBtn = document.getElementById('carouselNext');
    const carouselStage = document.getElementById('carouselStage');

    // Fullscreen Image Lightbox
    const fullscreenModal = document.getElementById('imageFullscreen');
    const fullscreenImg = document.getElementById('fullscreenImg');
    const fullscreenCaption = document.getElementById('fullscreenCaption');
    const fullscreenCounter = document.getElementById('fullscreenCounter');
    const fullscreenClose = document.getElementById('fullscreenClose');
    const fullscreenPrev = document.getElementById('fullscreenPrev');
    const fullscreenNext = document.getElementById('fullscreenNext');
    const fullscreenStage = document.getElementById('fullscreenStage');

    let activeSlides = [];
    let currentIndex = 0;
    let lastFocusedElement = null;
    let lastModalTrigger = null;

    const escapeHtml = (str) =>
        String(str).replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[ch]));

    const updateSlideUI = () => {
        if (!carouselTrack || !activeSlides.length) return;
        carouselTrack.style.transform = `translateX(-${currentIndex * 100}%)`;

        const current = activeSlides[currentIndex];
        if (carouselCaption) carouselCaption.textContent = current.caption || 'Project Preview';
        if (carouselCounter) carouselCounter.textContent = `${currentIndex + 1} / ${activeSlides.length}`;
        if (carouselZoomHint) {
            carouselZoomHint.classList.toggle('visible', Boolean(current.has_image && current.url));
        }

        if (carouselDots) {
            carouselDots.querySelectorAll('.carousel-dot').forEach((dot, idx) => {
                dot.classList.toggle('active', idx === currentIndex);
            });
        }

        const multiple = activeSlides.length > 1;
        if (prevBtn) prevBtn.style.display = multiple ? 'inline-flex' : 'none';
        if (nextBtn) nextBtn.style.display = multiple ? 'inline-flex' : 'none';
    };

    const getImageSlideIndices = () =>
        activeSlides.reduce((acc, slide, idx) => {
            if (slide.has_image && slide.url) acc.push(idx);
            return acc;
        }, []);

    const updateFullscreenUI = () => {
        if (!fullscreenModal || !fullscreenImg || !activeSlides.length) return;
        const current = activeSlides[currentIndex];
        if (!current || !current.has_image || !current.url) return;

        fullscreenImg.src = current.url;
        fullscreenImg.alt = `${modalTitle ? modalTitle.textContent : 'Project'} - ${current.caption || 'Screenshot'}`;
        if (fullscreenCaption) fullscreenCaption.textContent = current.caption || 'Project Screenshot';

        const imageIndices = getImageSlideIndices();
        const pos = Math.max(0, imageIndices.indexOf(currentIndex));
        if (fullscreenCounter) fullscreenCounter.textContent = `${pos + 1} / ${imageIndices.length}`;

        const hasMultipleImages = imageIndices.length > 1;
        if (fullscreenPrev) fullscreenPrev.style.display = hasMultipleImages ? 'inline-flex' : 'none';
        if (fullscreenNext) fullscreenNext.style.display = hasMultipleImages ? 'inline-flex' : 'none';
    };

    const openFullscreen = (index, triggerEl) => {
        const targetIndex = typeof index === 'number' ? index : currentIndex;
        const slide = activeSlides[targetIndex];
        if (!fullscreenModal || !slide || !slide.has_image || !slide.url) return;

        lastModalTrigger = triggerEl || document.activeElement;
        currentIndex = targetIndex;
        updateSlideUI();
        updateFullscreenUI();
        fullscreenModal.classList.add('open');
        if (fullscreenClose) fullscreenClose.focus();
    };

    const closeFullscreen = () => {
        if (!fullscreenModal) return;
        fullscreenModal.classList.remove('open');
        if (lastModalTrigger && typeof lastModalTrigger.focus === 'function') {
            lastModalTrigger.focus();
        }
    };

    const stepFullscreen = (delta) => {
        const imageIndices = getImageSlideIndices();
        if (imageIndices.length <= 1) return;
        const pos = Math.max(0, imageIndices.indexOf(currentIndex));
        const nextPos = (pos + delta + imageIndices.length) % imageIndices.length;
        currentIndex = imageIndices[nextPos];
        updateSlideUI();
        updateFullscreenUI();
    };

    const goToSlide = (index) => {
        if (!activeSlides.length) return;
        currentIndex = (index + activeSlides.length) % activeSlides.length;
        updateSlideUI();
    };

    const buildSlideContent = (project, slide, idx, total) => {
        if (slide.has_image && slide.url) {
            return `<img src="${escapeHtml(slide.url)}" alt="${escapeHtml(project.name)} - ${escapeHtml(slide.caption || `Slide ${idx + 1}`)}" class="carousel-img-zoomable" data-zoom-index="${idx}" tabindex="0" role="button" aria-label="View ${escapeHtml(slide.caption || `Slide ${idx + 1}`)} in fullscreen" decoding="async">`;
        }

        return `
            <div class="shot-placeholder" style="height: 100%; width: 100%;">
                <div class="shot-window-bar">
                    <div class="shot-dots" aria-hidden="true"><span></span><span></span><span></span></div>
                    <span class="shot-badge mono">Screenshot Coming Soon</span>
                </div>
                <div class="shot-center">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <span class="shot-center-title">${escapeHtml(slide.caption || `View ${idx + 1}`)}</span>
                    <span class="shot-center-sub">Slide ${idx + 1} of ${total} &bull; ${escapeHtml(project.name)}</span>
                </div>
                <div class="shot-footer mono">
                    <span>${escapeHtml(slide.path || project.slug)}</span>
                    <span>${escapeHtml(project.timeline || '')}</span>
                </div>
            </div>
        `;
    };

    const openProjectModal = (project, triggerEl) => {
        if (!modal || !carouselTrack) return;
        lastFocusedElement = triggerEl || document.activeElement;

        modalTitle.textContent = project.name || '';
        modalSubtitle.textContent = `${project.company || ''} • ${project.timeline || ''}`;
        modalDesc.textContent = project.full_desc || project.short_desc || '';

        if (modalImpact) {
            const impacts = Array.isArray(project.impact) ? project.impact : [];
            modalImpact.style.display = impacts.length ? 'flex' : 'none';
            modalImpact.innerHTML = impacts
                .map((item) => `<span class="impact-pill">${escapeHtml(item)}</span>`)
                .join('');
        }

        if (modalTech) {
            modalTech.innerHTML = (project.tech || [])
                .map((item) => `<span class="skill-pill skill-pill-accent">${escapeHtml(item)}</span>`)
                .join('');
        }

        if (modalLinks) {
            const links = Array.isArray(project.links) ? project.links : [];
            modalLinks.style.display = links.length ? 'flex' : 'none';
            modalLinks.innerHTML = links
                .map((lnk) => `<a href="${escapeHtml(lnk.url)}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">${escapeHtml(lnk.label)}</a>`)
                .join('');
        }

        activeSlides = Array.isArray(project.screenshots) && project.screenshots.length
            ? project.screenshots
            : [{ caption: project.name, has_image: false, url: null, path: project.slug }];

        const isMobileLayout = project.layout === 'mobile';

        carouselTrack.innerHTML = activeSlides
            .map((slide, idx) => {
                const inner = buildSlideContent(project, slide, idx, activeSlides.length);
                if (isMobileLayout) {
                    return `
                        <div class="carousel-slide carousel-slide-mobile">
                            <div class="mobile-device-frame">${inner}</div>
                        </div>
                    `;
                }
                return `<div class="carousel-slide">${inner}</div>`;
            })
            .join('');

        carouselTrack.querySelectorAll('[data-zoom-index]').forEach((imgEl) => {
            const idx = Number(imgEl.getAttribute('data-zoom-index'));
            imgEl.addEventListener('click', () => openFullscreen(idx, imgEl));
            imgEl.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openFullscreen(idx, imgEl);
                }
            });
        });

        if (carouselDots) {
            carouselDots.innerHTML = activeSlides
                .map((_, idx) => `<button type="button" class="carousel-dot" aria-label="Go to slide ${idx + 1}" data-slide-index="${idx}"></button>`)
                .join('');

            carouselDots.querySelectorAll('.carousel-dot').forEach((dot) => {
                dot.addEventListener('click', () => {
                    const idx = Number(dot.getAttribute('data-slide-index'));
                    goToSlide(idx);
                });
            });
        }

        currentIndex = 0;
        updateSlideUI();
        modal.classList.add('open');
        document.body.classList.add('modal-open');
        if (modalClose) modalClose.focus();
    };

    const closeProjectModal = () => {
        if (!modal) return;
        if (fullscreenModal && fullscreenModal.classList.contains('open')) {
            fullscreenModal.classList.remove('open');
        }
        modal.classList.remove('open');
        document.body.classList.remove('modal-open');
        if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
            lastFocusedElement.focus();
        }
    };

    document.querySelectorAll('[data-project-json]').forEach((card) => {
        card.addEventListener('click', () => {
            try {
                const project = JSON.parse(card.getAttribute('data-project-json') || '{}');
                openProjectModal(project, card);
            } catch {
                // Ignore malformed payload
            }
        });
    });

    if (prevBtn) prevBtn.addEventListener('click', () => goToSlide(currentIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => goToSlide(currentIndex + 1));
    if (modalClose) modalClose.addEventListener('click', closeProjectModal);

    if (modal) {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) closeProjectModal();
        });
    }

    if (fullscreenClose) fullscreenClose.addEventListener('click', closeFullscreen);
    if (fullscreenPrev) fullscreenPrev.addEventListener('click', () => stepFullscreen(-1));
    if (fullscreenNext) fullscreenNext.addEventListener('click', () => stepFullscreen(1));

    if (fullscreenModal) {
        fullscreenModal.addEventListener('click', (event) => {
            if (event.target === fullscreenModal || event.target === fullscreenStage) {
                closeFullscreen();
            }
        });
    }

    // Touch swipe support on carousel and fullscreen viewer
    if (carouselStage) {
        let touchStartX = 0;
        carouselStage.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].clientX;
        }, { passive: true });

        carouselStage.addEventListener('touchend', (e) => {
            const deltaX = e.changedTouches[0].clientX - touchStartX;
            if (Math.abs(deltaX) > 40) {
                goToSlide(deltaX < 0 ? currentIndex + 1 : currentIndex - 1);
            }
        }, { passive: true });
    }

    if (fullscreenStage) {
        let fsTouchStartX = 0;
        fullscreenStage.addEventListener('touchstart', (e) => {
            fsTouchStartX = e.changedTouches[0].clientX;
        }, { passive: true });

        fullscreenStage.addEventListener('touchend', (e) => {
            const deltaX = e.changedTouches[0].clientX - fsTouchStartX;
            if (Math.abs(deltaX) > 40) {
                stepFullscreen(deltaX < 0 ? 1 : -1);
            }
        }, { passive: true });
    }

    document.addEventListener('keydown', (event) => {
        if (fullscreenModal && fullscreenModal.classList.contains('open')) {
            if (event.key === 'Escape') closeFullscreen();
            if (event.key === 'ArrowLeft') stepFullscreen(-1);
            if (event.key === 'ArrowRight') stepFullscreen(1);
            return;
        }
        if (!modal || !modal.classList.contains('open')) return;
        if (event.key === 'Escape') closeProjectModal();
        if (event.key === 'ArrowLeft') goToSlide(currentIndex - 1);
        if (event.key === 'ArrowRight') goToSlide(currentIndex + 1);
    });
});
