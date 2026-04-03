/* =============================================
   SNADA STUDIO — MAIN JS
   ============================================= */

(function() {
    'use strict';

    // =============================================
    // HEADER SCROLL EFFECT
    // =============================================
    const header = document.getElementById('site-header');
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 20) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }, { passive: true });
    }

    // =============================================
    // MOBILE NAV
    // =============================================
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const mobileNav = document.getElementById('mobile-nav');
    const mobileNavOverlay = document.getElementById('mobile-nav-overlay');
    const mobileNavClose = document.getElementById('mobile-nav-close');

    function openMobileNav() {
        if (!mobileNav) return;
        mobileNav.classList.add('active');
        mobileNavOverlay.classList.add('active');
        hamburgerBtn.classList.add('active');
        hamburgerBtn.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileNav() {
        if (!mobileNav) return;
        mobileNav.classList.remove('active');
        mobileNavOverlay.classList.remove('active');
        if (hamburgerBtn) {
            hamburgerBtn.classList.remove('active');
            hamburgerBtn.setAttribute('aria-expanded', 'false');
        }
        document.body.style.overflow = '';
    }

    if (hamburgerBtn) {
        hamburgerBtn.addEventListener('click', openMobileNav);
    }

    if (mobileNavClose) {
        mobileNavClose.addEventListener('click', closeMobileNav);
    }

    if (mobileNavOverlay) {
        mobileNavOverlay.addEventListener('click', closeMobileNav);
    }

    // Close mobile nav on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeMobileNav();
    });

    // =============================================
    // SCROLL REVEAL
    // =============================================
    const revealElements = document.querySelectorAll('.reveal');

    if (revealElements.length > 0 && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(function(el) {
            revealObserver.observe(el);
        });
    } else {
        // Fallback for browsers without IntersectionObserver
        revealElements.forEach(function(el) {
            el.classList.add('visible');
        });
    }

    // =============================================
    // FAQ ACCORDION
    // =============================================
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(function(item) {
        const question = item.querySelector('.faq-question');
        if (question) {
            question.addEventListener('click', function() {
                const isOpen = item.classList.contains('open');
                // Close all
                faqItems.forEach(function(i) { i.classList.remove('open'); });
                // Toggle current
                if (!isOpen) {
                    item.classList.add('open');
                }
            });
        }
    });

    // =============================================
    // PORTFOLIO FILTER
    // =============================================
    const filterBtns = document.querySelectorAll('.filter-btn[data-filter]');
    const filterItems = document.querySelectorAll('[data-category]');

    if (filterBtns.length > 0) {
        filterBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                const filter = btn.getAttribute('data-filter');

                // Update active state
                filterBtns.forEach(function(b) { b.classList.remove('active'); });
                btn.classList.add('active');

                // Show/hide items
                filterItems.forEach(function(item) {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = '';
                        setTimeout(function() { item.style.opacity = '1'; }, 10);
                    } else {
                        item.style.opacity = '0';
                        setTimeout(function() { item.style.display = 'none'; }, 200);
                    }
                });
            });
        });
    }

    // =============================================
    // PROGRESS BAR ANIMATION (Hero)
    // =============================================
    const progressFills = document.querySelectorAll('.hero-progress-fill[data-width]');
    if (progressFills.length > 0) {
        progressFills.forEach(function(bar) {
            const targetWidth = bar.getAttribute('data-width');
            bar.style.width = '0%';
            setTimeout(function() {
                bar.style.width = targetWidth;
            }, 600);
        });
    }

    // =============================================
    // SMOOTH SCROLL for anchor links
    // =============================================
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                const headerH = header ? header.offsetHeight : 68;
                const targetPos = target.getBoundingClientRect().top + window.pageYOffset - headerH - 16;
                window.scrollTo({ top: targetPos, behavior: 'smooth' });
                closeMobileNav();
            }
        });
    });

    // =============================================
    // FLASH MESSAGE AUTO-HIDE
    // =============================================
    const alerts = document.querySelectorAll('.alert[data-autohide]');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.4s ease';
            setTimeout(function() { alert.remove(); }, 400);
        }, 4000);
    });

    // =============================================
    // FORM VALIDATION FEEDBACK
    // =============================================
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            let valid = true;
            const required = form.querySelectorAll('[required]');
            required.forEach(function(field) {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = '#e74c3c';
                } else {
                    field.style.borderColor = '';
                }
            });
            if (!valid) {
                e.preventDefault();
            }
        });
    });

    // =============================================
    // COPY TO CLIPBOARD
    // =============================================
    document.querySelectorAll('[data-copy]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const text = btn.getAttribute('data-copy');
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(function() {
                    const original = btn.textContent;
                    btn.textContent = 'Tersalin!';
                    setTimeout(function() { btn.textContent = original; }, 2000);
                });
            }
        });
    });

})();
