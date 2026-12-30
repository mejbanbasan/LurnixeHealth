/**
 * Lurnixe Health — Public Website Redesign Interactions
 * Progressive enhancement: pages remain readable and functional without JS.
 */
(function () {
    'use strict';

    // Enable subtle reveal animations only when JS runs and motion is allowed
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReduced) {
        document.documentElement.classList.add('lx-js');
    }

    function initReveals() {
        var nodes = document.querySelectorAll('.lx-reveal');
        if (!nodes.length) return;

        if (prefersReduced || !('IntersectionObserver' in window)) {
            nodes.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

        nodes.forEach(function (el) { observer.observe(el); });

        // Safety fallback so nothing ever stays hidden
        window.setTimeout(function () {
            nodes.forEach(function (el) { el.classList.add('is-visible'); });
        }, 1800);
    }

    // Interactive Health Card Front/Back Flip
    function initCardFlip() {
        var viewport = document.querySelector('[data-lx-card-viewport]');
        var buttons = document.querySelectorAll('[data-lx-card-view]');
        if (!viewport || !buttons.length) return;

        function setView(view) {
            var showBack = view === 'back';
            viewport.classList.toggle('is-flipped', showBack);
            viewport.setAttribute('data-view', view);

            var frontFace = viewport.querySelector('.lx-flip-front');
            var backFace = viewport.querySelector('.lx-flip-back');
            if (frontFace) frontFace.setAttribute('aria-hidden', showBack ? 'true' : 'false');
            if (backFace) backFace.setAttribute('aria-hidden', showBack ? 'false' : 'true');

            buttons.forEach(function (btn) {
                var active = btn.getAttribute('data-lx-card-view') === view;
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                setView(btn.getAttribute('data-lx-card-view'));
            });
        });

        setView('front');
    }

    // Services search & category filter
    function initServiceFilter() {
        var searchInput = document.getElementById('lxServiceSearch');
        var chips = document.querySelectorAll('[data-lx-filter]');
        var cards = document.querySelectorAll('[data-lx-service-cat]');
        var emptyState = document.getElementById('lxServicesEmpty');
        var clearBtn = document.getElementById('lxClearFilters');
        var countEl = document.getElementById('lxServiceCount');

        if (!cards.length || (!searchInput && !chips.length)) return;

        var activeCat = 'all';

        function applyFilters() {
            var q = searchInput ? searchInput.value.trim().toLowerCase() : '';
            var visible = 0;

            cards.forEach(function (card) {
                var cat = card.getAttribute('data-lx-service-cat') || '';
                var text = (card.getAttribute('data-lx-keywords') || '') + ' ' + card.textContent.toLowerCase();
                var matchesCat = activeCat === 'all' || cat === activeCat;
                var matchesQuery = q === '' || text.indexOf(q) !== -1;
                var show = matchesCat && matchesQuery;
                card.hidden = !show;
                if (show) visible++;
            });

            if (emptyState) emptyState.hidden = visible > 0;
            if (countEl) {
                countEl.textContent = visible === cards.length
                    ? 'Showing all ' + visible + ' services'
                    : 'Showing ' + visible + ' of ' + cards.length + ' services';
            }
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                activeCat = chip.getAttribute('data-lx-filter') || 'all';
                chips.forEach(function (c) {
                    c.setAttribute('aria-pressed', c === chip ? 'true' : 'false');
                });
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                activeCat = 'all';
                if (searchInput) searchInput.value = '';
                chips.forEach(function (c) {
                    c.setAttribute('aria-pressed', c.getAttribute('data-lx-filter') === 'all' ? 'true' : 'false');
                });
                applyFilters();
                if (searchInput) searchInput.focus();
            });
        }

        applyFilters();
    }

    // Contact page: inquiry type selector, copy buttons, safe submit state
    function initContactPage() {
        var typeButtons = document.querySelectorAll('[data-lx-inquiry-type]');
        var hiddenType = document.getElementById('request_type');
        var subjectInput = document.getElementById('subject');
        var helperBox = document.getElementById('lxFormHelper');
        var formHeading = document.getElementById('lxFormHeading');

        var typeMeta = {
            general: {
                heading: 'Send a Message',
                subject: 'General Inquiry',
                helper: 'Share how our team can help you. Please avoid including private medical records or card numbers.'
            },
            card: {
                heading: 'Health Card Enrollment',
                subject: 'Health Card Enrollment Request',
                helper: 'Let us know you would like to enroll for a Lurnixe Family Health Card. Our team will follow up with registration steps.'
            },
            appointment: {
                heading: 'Request an Appointment',
                subject: 'Appointment Request',
                helper: 'Tell us your preferred clinic, date, and time window. Your appointment is a request until confirmed directly by our team.'
            },
            replacement: {
                heading: 'Card Replacement Request',
                subject: 'Health Card Replacement Request',
                helper: 'Lost or damaged your card? Share your contact details and our team will help verify and arrange a replacement.'
            },
            correction: {
                heading: 'Profile Correction Request',
                subject: 'Profile Information Correction',
                helper: 'Need to update your name, contact number, or family details? Tell us what needs review without sharing sensitive medical notes.'
            },
            support: {
                heading: 'Customer Support',
                subject: 'Customer Support Request',
                helper: 'Describe the issue you are experiencing with the website, QR scanner, or card access and we will gladly assist.'
            }
        };

        if (typeButtons.length) {
            typeButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var key = btn.getAttribute('data-lx-inquiry-type') || 'general';
                    var info = typeMeta[key] || typeMeta.general;

                    typeButtons.forEach(function (b) {
                        var selected = b === btn;
                        b.classList.toggle('is-selected', selected);
                        b.setAttribute('aria-pressed', selected ? 'true' : 'false');
                    });

                    if (hiddenType) hiddenType.value = key;
                    if (formHeading) formHeading.textContent = info.heading;
                    if (helperBox) helperBox.innerHTML = '<i class="fa-solid fa-circle-info mt-1 flex-shrink-0" aria-hidden="true"></i><span>' + info.helper + '</span>';
                    if (subjectInput) {
                        var current = subjectInput.value.trim();
                        var knownSubjects = Object.keys(typeMeta).map(function (k) { return typeMeta[k].subject; });
                        if (current === '' || knownSubjects.indexOf(current) !== -1) {
                            subjectInput.value = info.subject;
                        }
                    }
                });
            });
        }

        // Copy contact details buttons
        var copyButtons = document.querySelectorAll('[data-lx-copy]');
        copyButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var val = btn.getAttribute('data-lx-copy') || '';
                if (!val) return;
                var originalHtml = btn.innerHTML;

                function markCopied() {
                    btn.classList.add('is-copied');
                    btn.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i><span>Copied</span>';
                    window.setTimeout(function () {
                        btn.classList.remove('is-copied');
                        btn.innerHTML = originalHtml;
                    }, 1800);
                }

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(val).then(markCopied).catch(function () {
                        fallbackCopy(val, markCopied);
                    });
                } else {
                    fallbackCopy(val, markCopied);
                }
            });
        });

        function fallbackCopy(text, done) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); done(); } catch (e) {}
            document.body.removeChild(ta);
        }

        // Contact form validation & double-submit protection
        var contactForm = document.getElementById('lxContactForm');
        if (contactForm) {
            var phoneInput = document.getElementById('phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 10);
                });
            }

            contactForm.addEventListener('submit', function (event) {
                if (!contactForm.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    contactForm.classList.add('was-validated');
                    var firstInvalid = contactForm.querySelector(':invalid');
                    if (firstInvalid) firstInvalid.focus();
                    return;
                }

                var submitBtn = contactForm.querySelector('button[type="submit"]');
                if (submitBtn && submitBtn.dataset.submitted === '1') {
                    event.preventDefault();
                    return;
                }

                if (submitBtn) {
                    submitBtn.dataset.submitted = '1';
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sending Request...';
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        initReveals();
        initCardFlip();
        initServiceFilter();
        initContactPage();
    });
})();
