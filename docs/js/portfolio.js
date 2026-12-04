document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');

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
            { threshold: 0.1, rootMargin: '0px 0px -24px 0px' }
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
            { threshold: 0.35 }
        );
        sections.forEach((sec) => navObserver.observe(sec));
    }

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
    const modalTech = document.getElementById('modalProjectTech');
    const modalClose = document.getElementById('modalCloseBtn');

    const carouselTrack = document.getElementById('carouselTrack');
    const carouselDots = document.getElementById('carouselDots');
    const carouselCaption = document.getElementById('carouselCaption');
    const carouselCounter = document.getElementById('carouselCounter');
    const prevBtn = document.getElementById('carouselPrev');
    const nextBtn = document.getElementById('carouselNext');
    const carouselStage = document.getElementById('carouselStage');

    let activeSlides = [];
    let currentIndex = 0;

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

        if (carouselDots) {
            carouselDots.querySelectorAll('.carousel-dot').forEach((dot, idx) => {
                dot.classList.toggle('active', idx === currentIndex);
            });
        }

        const multiple = activeSlides.length > 1;
        if (prevBtn) prevBtn.style.display = multiple ? 'inline-flex' : 'none';
        if (nextBtn) nextBtn.style.display = multiple ? 'inline-flex' : 'none';
    };

    const goToSlide = (index) => {
        if (!activeSlides.length) return;
        currentIndex = (index + activeSlides.length) % activeSlides.length;
        updateSlideUI();
    };

    const openProjectModal = (project) => {
        if (!modal || !carouselTrack) return;

        modalTitle.textContent = project.name || '';
        modalSubtitle.textContent = `${project.company || ''} • ${project.timeline || ''}`;
        modalDesc.textContent = project.full_desc || project.short_desc || '';

        if (modalTech) {
            modalTech.innerHTML = (project.tech || [])
                .map((item) => `<span class="skill-pill skill-pill-accent">${escapeHtml(item)}</span>`)
                .join('');
        }

        activeSlides = Array.isArray(project.screenshots) && project.screenshots.length
            ? project.screenshots
            : [{ caption: project.name, has_image: false, url: null, path: project.slug }];

        carouselTrack.innerHTML = activeSlides
            .map((slide, idx) => {
                if (slide.has_image && slide.url) {
                    return `
                        <div class="carousel-slide">
                            <img src="${escapeHtml(slide.url)}" alt="${escapeHtml(project.name)} - ${escapeHtml(slide.caption || `Slide ${idx + 1}`)}">
                        </div>
                    `;
                }

                return `
                    <div class="carousel-slide">
                        <div class="shot-placeholder" style="height: 100%; width: 100%;">
                            <div class="shot-window-bar">
                                <div class="shot-dots" aria-hidden="true"><span></span><span></span><span></span></div>
                                <span class="shot-badge mono">Screenshot Coming Soon</span>
                            </div>
                            <div class="shot-center">
                                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                <span class="shot-center-title">${escapeHtml(slide.caption || `View ${idx + 1}`)}</span>
                                <span class="shot-center-sub">Slide ${idx + 1} of ${activeSlides.length} &bull; ${escapeHtml(project.name)}</span>
                            </div>
                            <div class="shot-footer mono">
                                <span>${escapeHtml(slide.path || project.slug)}</span>
                                <span>${escapeHtml(project.timeline || '')}</span>
                            </div>
                        </div>
                    </div>
                `;
            })
            .join('');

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
    };

    const closeProjectModal = () => {
        if (!modal) return;
        modal.classList.remove('open');
        document.body.classList.remove('modal-open');
    };

    document.querySelectorAll('[data-project-json]').forEach((card) => {
        card.addEventListener('click', () => {
            try {
                const project = JSON.parse(card.getAttribute('data-project-json') || '{}');
                openProjectModal(project);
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

    // Touch swipe support on carousel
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

    document.addEventListener('keydown', (event) => {
        if (!modal || !modal.classList.contains('open')) return;
        if (event.key === 'Escape') closeProjectModal();
        if (event.key === 'ArrowLeft') goToSlide(currentIndex - 1);
        if (event.key === 'ArrowRight') goToSlide(currentIndex + 1);
    });
});
