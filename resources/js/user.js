/**
 * Itihasa User Portal Enhancements
 * - Double-submit protection & loading indicator on POST/PUT/DELETE forms
 * - Clipboard copy helper for invoice codes and promos
 */

document.addEventListener('DOMContentLoaded', () => {
    // 0. AJAX wishlist toggle (stay on current page, spinner-only, red heart)
    document.querySelectorAll('form[data-wishlist-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) {
                return;
            }

            const prevHtml = btn.innerHTML;
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-wait');
            btn.innerHTML = `
                <svg class="w-4 h-4 animate-spin shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
            `;

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(form),
                });

                if (!res.ok) {
                    throw new Error('Request failed');
                }

                const data = await res.json();
                const activeClasses = (btn.dataset.activeClass || '').split(' ').filter(Boolean);
                const inactiveClasses = (btn.dataset.inactiveClass || '').split(' ').filter(Boolean);

                if (data.wishlisted) {
                    btn.innerHTML = '♥';
                    btn.classList.remove(...inactiveClasses);
                    btn.classList.add(...activeClasses);
                } else {
                    btn.innerHTML = '♡';
                    btn.classList.remove(...activeClasses);
                    btn.classList.add(...inactiveClasses);
                }
            } catch (err) {
                btn.innerHTML = prevHtml;
                form.removeAttribute('data-wishlist-form');
                form.submit();
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-wait');
            }
        });
    });

    // 1. Global submit loading state & double-click prevention
    document.querySelectorAll('form').forEach((form) => {
        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET' || form.hasAttribute('data-no-loading') || form.hasAttribute('data-wishlist-form')) {
            return;
        }

        form.addEventListener('submit', (event) => {
            // Delay slightly so custom submit handlers (e.g. SweetAlert2) can call preventDefault()
            setTimeout(() => {
                if (event.defaultPrevented) {
                    return;
                }

                const submitBtn =
                    event.submitter ||
                    form.querySelector('button[type="submit"], button:not([type])');

                if (!submitBtn || submitBtn.disabled) {
                    return;
                }

                submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-75', 'cursor-wait');

                if (submitBtn.hasAttribute('data-loading-icon-only')) {
                    submitBtn.innerHTML = `
                        <svg class="w-4 h-4 animate-spin shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                    `;
                } else {
                    const loadingText = submitBtn.dataset.loadingText || 'Memproses...';
                    submitBtn.innerHTML = `
                        <span class="inline-flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 animate-spin shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span>${loadingText}</span>
                        </span>
                    `;
                }
            }, 0);
        });
    });

    // Restore buttons if user navigates back via browser bfcache
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) {
            return;
        }

        document.querySelectorAll('button[data-original-html]').forEach((btn) => {
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-wait');
            btn.innerHTML = btn.dataset.originalHtml;
        });
    });

    // 2. Real-time password strength indicator
    document.querySelectorAll('input[data-password-strength]').forEach((input) => {
        const containerId = input.getAttribute('data-password-strength');
        const container = document.getElementById(containerId);
        if (!container) {
            return;
        }

        const bar = container.querySelector('[data-pw-bar]');
        const label = container.querySelector('[data-pw-label]');
        const ruleLength = container.querySelector('[data-pw-rule="length"]');
        const ruleLetter = container.querySelector('[data-pw-rule="letter"]');
        const ruleNumber = container.querySelector('[data-pw-rule="number"]');

        const updateRule = (el, ok, text) => {
            if (!el) return;
            el.textContent = (ok ? '✓ ' : '○ ') + text;
            el.classList.toggle('text-emerald-700', ok);
            el.classList.toggle('font-medium', ok);
        };

        input.addEventListener('input', () => {
            const val = input.value || '';
            if (val.length === 0) {
                container.classList.add('hidden');
                return;
            }
            container.classList.remove('hidden');

            const hasLen = val.length >= 8;
            const hasLetter = /[A-Za-z]/.test(val);
            const hasNumber = /\d/.test(val);
            const hasExtra = val.length >= 12 || /[^A-Za-z0-9]/.test(val);

            updateRule(ruleLength, hasLen, 'Min. 8 karakter');
            updateRule(ruleLetter, hasLetter, 'Huruf');
            updateRule(ruleNumber, hasNumber, 'Angka');

            const score = (hasLen ? 1 : 0) + (hasLetter ? 1 : 0) + (hasNumber ? 1 : 0) + (hasLen && hasLetter && hasNumber && hasExtra ? 1 : 0);

            if (bar && label) {
                bar.classList.remove('bg-rose-500', 'bg-amber-500', 'bg-emerald-600');
                if (score <= 1) {
                    bar.style.width = '30%';
                    bar.classList.add('bg-rose-500');
                    label.textContent = 'Lemah';
                    label.className = 'text-[11px] font-semibold text-rose-700';
                } else if (score === 2) {
                    bar.style.width = '60%';
                    bar.classList.add('bg-amber-500');
                    label.textContent = 'Cukup';
                    label.className = 'text-[11px] font-semibold text-amber-700';
                } else {
                    bar.style.width = '100%';
                    bar.classList.add('bg-emerald-600');
                    label.textContent = score === 4 ? 'Sangat Kuat' : 'Kuat';
                    label.className = 'text-[11px] font-semibold text-emerald-700';
                }
            }
        });
    });
});

window.itihasaCopyText = async function (text, buttonEl, copiedLabel = 'Tersalin!') {
    if (!text) {
        return;
    }

    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
        } else {
            const temp = document.createElement('textarea');
            temp.value = text;
            temp.style.position = 'fixed';
            temp.style.opacity = '0';
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
        }

        if (buttonEl) {
            const original = buttonEl.dataset.originalLabel || buttonEl.innerHTML;
            buttonEl.dataset.originalLabel = original;
            buttonEl.innerHTML = `<span>✓ ${copiedLabel}</span>`;
            buttonEl.classList.add('border-emerald-300', 'text-emerald-800', 'bg-emerald-50');

            setTimeout(() => {
                buttonEl.innerHTML = original;
                buttonEl.classList.remove('border-emerald-300', 'text-emerald-800', 'bg-emerald-50');
            }, 2000);
        }
    } catch (e) {
        console.error('Gagal menyalin teks:', e);
    }
};
