/**
 * Lurnixe Health — Phase 2 Public Interactions
 */
(function () {
    'use strict';

    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduced) document.documentElement.classList.add('lx2-js');

    function initReveals() {
        var els = document.querySelectorAll('.lx2-reveal');
        if (!els.length) return;
        if (reduced || !('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add('is-visible');
                    obs.unobserve(e.target);
                }
            });
        }, { threshold: 0.06, rootMargin: '0px 0px -20px 0px' });
        els.forEach(function (el) { obs.observe(el); });
        window.setTimeout(function () {
            els.forEach(function (el) { el.classList.add('is-visible'); });
        }, 1600);
    }

    function initCardFlips() {
        document.querySelectorAll('[data-lx2-flip-group]').forEach(function (group) {
            var wrap = group.querySelector('[data-lx2-flip-wrap]');
            var btns = group.querySelectorAll('[data-lx2-flip-btn]');
            if (!wrap || !btns.length) return;

            function setSide(side) {
                var back = side === 'back';
                wrap.classList.toggle('is-flipped', back);
                var f = wrap.querySelector('.lx2-card-face.is-front');
                var b = wrap.querySelector('.lx2-card-face.is-back');
                if (f) f.setAttribute('aria-hidden', back ? 'true' : 'false');
                if (b) b.setAttribute('aria-hidden', back ? 'false' : 'true');
                btns.forEach(function (btn) {
                    btn.setAttribute('aria-pressed', btn.getAttribute('data-lx2-flip-btn') === side ? 'true' : 'false');
                });
            }

            btns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    setSide(btn.getAttribute('data-lx2-flip-btn'));
                });
            });
            setSide('front');
        });
    }

    function initServiceFilter() {
        var input = document.getElementById('lx2SvcSearch');
        var chips = document.querySelectorAll('[data-lx2-cat]');
        var cards = document.querySelectorAll('[data-lx2-svc-cat]');
        var empty = document.getElementById('lx2SvcEmpty');
        var count = document.getElementById('lx2SvcCount');
        var reset = document.getElementById('lx2SvcReset');
        if (!cards.length || (!input && !chips.length)) return;

        var activeCat = 'all';
        function filter() {
            var q = input ? input.value.trim().toLowerCase() : '';
            var shown = 0;
            cards.forEach(function (card) {
                var c = (card.getAttribute('data-lx2-svc-cat') || '').toLowerCase();
                var t = (card.textContent || '').toLowerCase();
                var ok = (activeCat === 'all' || c === activeCat) && (q === '' || t.indexOf(q) !== -1);
                card.hidden = !ok;
                if (ok) shown++;
            });
            if (empty) empty.hidden = shown > 0;
            if (count) {
                count.textContent = shown === cards.length
                    ? 'Showing all ' + shown + ' services'
                    : 'Showing ' + shown + ' of ' + cards.length + ' services';
            }
        }
        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                activeCat = (chip.getAttribute('data-lx2-cat') || 'all').toLowerCase();
                chips.forEach(function (c) { c.setAttribute('aria-pressed', c === chip ? 'true' : 'false'); });
                filter();
            });
        });
        if (input) input.addEventListener('input', filter);
        if (reset) {
            reset.addEventListener('click', function () {
                activeCat = 'all';
                if (input) input.value = '';
                chips.forEach(function (c) { c.setAttribute('aria-pressed', c.getAttribute('data-lx2-cat') === 'all' ? 'true' : 'false'); });
                filter();
            });
        }
        filter();
    }

    function initContact() {
        var btns = document.querySelectorAll('[data-lx2-type]');
        var hidden = document.getElementById('request_type');
        var subj = document.getElementById('subject');
        var heading = document.getElementById('lx2FormHeading');
        var helper = document.getElementById('lx2FormHelper');

        var meta = {
            general: { h: 'Send a Message', s: 'General Inquiry', p: 'Share how our team can help you. Please avoid including private medical records or card numbers.' },
            card: { h: 'Health Card Enrollment', s: 'Health Card Enrollment Request', p: 'Let us know you would like to enroll for a Lurnixe Family Health Card. Our team will follow up with registration steps.' },
            appointment: { h: 'Request an Appointment', s: 'Appointment Request', p: 'Tell us your preferred clinic, date, and time window. Appointments are confirmed directly by our team.' },
            replacement: { h: 'Card Replacement Request', s: 'Health Card Replacement Request', p: 'Lost or damaged your card? Share your contact details and our team will assist with securing and replacing it.' },
            correction: { h: 'Profile Correction Request', s: 'Profile Information Correction', p: 'Let us know which member or family detail needs review without sharing sensitive medical notes.' },
            support: { h: 'Customer Support', s: 'Customer Support Request', p: 'Describe the issue you are experiencing with the website, QR scanner, or card access and we will assist you.' }
        };

        if (btns.length) {
            var known = Object.keys(meta).map(function (k) { return meta[k].s; });
            btns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var k = btn.getAttribute('data-lx2-type') || 'general';
                    var info = meta[k] || meta.general;
                    btns.forEach(function (b) {
                        var on = b === btn;
                        b.classList.toggle('is-selected', on);
                        b.setAttribute('aria-pressed', on ? 'true' : 'false');
                    });
                    if (hidden) hidden.value = k;
                    if (heading) heading.textContent = info.h;
                    if (helper) helper.innerHTML = '<i class="fa-solid fa-circle-info mt-1 flex-shrink-0" aria-hidden="true"></i><span>' + info.p + '</span>';
                    if (subj && (subj.value.trim() === '' || known.indexOf(subj.value.trim()) !== -1)) {
                        subj.value = info.s;
                    }
                });
            });
        }

        document.querySelectorAll('[data-lx2-copy]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var val = btn.getAttribute('data-lx2-copy') || '';
                if (!val) return;
                var orig = btn.textContent;
                function done() {
                    btn.classList.add('is-copied');
                    btn.textContent = 'Copied';
                    window.setTimeout(function () {
                        btn.classList.remove('is-copied');
                        btn.textContent = orig;
                    }, 1600);
                }
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(val).then(done).catch(function () {});
                } else {
                    var ta = document.createElement('textarea');
                    ta.value = val;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    try { document.execCommand('copy'); done(); } catch (e) {}
                    document.body.removeChild(ta);
                }
            });
        });

        var form = document.getElementById('lx2ContactForm');
        if (form) {
            var phone = document.getElementById('phone');
            if (phone) phone.addEventListener('input', function () { this.value = this.value.replace(/\D/g, '').slice(0, 10); });
            form.addEventListener('submit', function (e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                    form.classList.add('was-validated');
                    var inv = form.querySelector(':invalid');
                    if (inv) inv.focus();
                    return;
                }
                var b = form.querySelector('button[type="submit"]');
                if (b && b.dataset.sent === '1') { e.preventDefault(); return; }
                if (b) {
                    b.dataset.sent = '1';
                    b.disabled = true;
                    b.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sending...';
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        initReveals();
        initCardFlips();
        initServiceFilter();
        initContact();
    });
})();
