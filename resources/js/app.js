const CHECK_ICON = `<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>`;
const SPINNER_ICON = `<svg class="w-4 h-4 shrink-0 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="9" class="opacity-25"/><path d="M21 12a9 9 0 0 0-9-9" stroke-linecap="round"/></svg>`;
const ERROR_ICON = `<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>`;

function replayAnimation(element, className) {
    if (!element) return;
    element.classList.remove(className);
    void element.offsetWidth;
    element.classList.add(className);
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

async function postFormJson(form, submitter = null) {
    const formData = new FormData(form);
    if (submitter && submitter.name) {
        formData.set(submitter.name, submitter.value);
    }

    const csrfToken = getCsrfToken();
    const response = await fetch(form.action, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
        },
    });

    let payload = null;
    try {
        payload = await response.json();
    } catch {
        payload = null;
    }

    return { response, payload };
}

function extractErrorMessage(payload, fallback) {
    return payload?.message
        || (payload?.errors ? Object.values(payload.errors).flat()[0] : null)
        || fallback;
}

function initFloatingCart() {
    const root = document.querySelector('[data-floating-cart-root]');
    const dock = document.querySelector('[data-floating-cart-dock]');
    const badge = document.querySelector('[data-floating-cart-badge]');
    const summary = document.querySelector('[data-floating-cart-summary]');
    const totalEl = document.querySelector('[data-floating-cart-total]');
    const toast = document.querySelector('[data-cart-toast]');
    const toastIcon = document.querySelector('[data-cart-toast-icon]');
    const toastMessage = document.querySelector('[data-cart-toast-message]');
    const toastLink = document.querySelector('[data-cart-toast-link]');
    const toastClose = document.querySelector('[data-cart-toast-close]');

    let toastTimer = null;

    const hideToast = () => {
        if (!toast) return;
        toast.hidden = true;
        if (toastTimer) {
            clearTimeout(toastTimer);
            toastTimer = null;
        }
    };

    if (toastClose) {
        toastClose.addEventListener('click', hideToast);
    }

    const showToast = (message, variant = 'success') => {
        if (!toast || !toastMessage || !toastIcon) return;

        const isError = variant === 'error';
        toast.classList.toggle('border-green-200', !isError);
        toast.classList.toggle('border-red-200', isError);

        toastIcon.className = isError
            ? 'w-7 h-7 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0 mt-0.5'
            : 'w-7 h-7 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0 mt-0.5';
        toastIcon.innerHTML = isError ? ERROR_ICON : CHECK_ICON;

        toastMessage.textContent = message;

        if (toastLink) {
            toastLink.classList.toggle('hidden', isError);
        }

        toast.hidden = false;
        replayAnimation(toast, 'animate-cart-toast-in');

        if (toastTimer) {
            clearTimeout(toastTimer);
        }
        toastTimer = window.setTimeout(hideToast, isError ? 4200 : 3200);
    };

    const updateFloatingDock = (count, formattedTotal) => {
        const numericCount = Number(count) || 0;

        if (badge) {
            badge.textContent = numericCount > 99 ? '99+' : String(numericCount);
            if (numericCount > 0) {
                badge.classList.remove('hidden');
                badge.classList.add('flex');
                replayAnimation(badge, 'animate-cart-badge-pop');
            } else {
                badge.classList.add('hidden');
                badge.classList.remove('flex');
            }
        }

        if (summary && totalEl) {
            if (formattedTotal) {
                totalEl.textContent = formattedTotal;
            }
            summary.classList.toggle('sm:flex', numericCount > 0);
        }

        if (dock) {
            dock.setAttribute('aria-label', `Keranjang Belanja (${numericCount} item)`);
            dock.classList.toggle('sm:pr-4', numericCount > 0);
            dock.classList.toggle('sm:gap-3', numericCount > 0);
            replayAnimation(dock, 'animate-cart-dock-bump');
        }
    };

    const setButtonState = (button, state) => {
        if (!button) return;

        if (!button.dataset.originalHtml) {
            button.dataset.originalHtml = button.innerHTML;
        }
        if (!button.dataset.originalClass) {
            button.dataset.originalClass = button.className;
        }

        if (button._resetTimer) {
            clearTimeout(button._resetTimer);
            button._resetTimer = null;
        }

        const isFull = button.dataset.cartBtn === 'full';

        if (state === 'loading') {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.innerHTML = isFull ? `${SPINNER_ICON}<span>Menambahkan...</span>` : SPINNER_ICON;
            return;
        }

        if (state === 'added') {
            button.disabled = false;
            button.removeAttribute('aria-busy');
            if (isFull) {
                button.classList.remove('bg-green-50', 'text-green-700', 'border-green-200');
                button.classList.add('bg-green-600', 'text-white', 'border-green-600');
                button.innerHTML = `${CHECK_ICON}<span>Ditambahkan</span>`;
            } else {
                button.innerHTML = CHECK_ICON;
            }

            button._resetTimer = window.setTimeout(() => {
                setButtonState(button, 'idle');
            }, 1100);
            return;
        }

        button.disabled = false;
        button.removeAttribute('aria-busy');
        button.className = button.dataset.originalClass;
        button.innerHTML = button.dataset.originalHtml;
    };

    document.addEventListener('submit', async (event) => {
        const form = event.target instanceof HTMLFormElement
            ? event.target.closest('form[data-cart-add]')
            : null;

        if (!form) return;

        event.preventDefault();

        if (form.dataset.submitting === 'true') return;
        form.dataset.submitting = 'true';

        const submitButton = form.querySelector('button[type="submit"]');
        setButtonState(submitButton, 'loading');

        try {
            const { response, payload } = await postFormJson(form, event.submitter);

            if (response.status === 401) {
                const loginUrl = root?.dataset.loginUrl || '/login';
                window.location.href = loginUrl;
                return;
            }

            if (response.status === 419) {
                window.location.reload();
                return;
            }

            if (!response.ok) {
                setButtonState(submitButton, 'idle');
                showToast(
                    extractErrorMessage(payload, 'Gagal menambahkan buah ke keranjang. Coba lagi.'),
                    'error'
                );
                return;
            }

            updateFloatingDock(payload?.cart_count ?? 0, payload?.cart_total_formatted);
            setButtonState(submitButton, 'added');

            const fallbackName = form.dataset.productName
                ? `"${form.dataset.productName}" ditambahkan ke keranjang.`
                : 'Buah ditambahkan ke keranjang.';
            showToast(payload?.message || fallbackName, 'success');
        } catch {
            setButtonState(submitButton, 'idle');
            showToast('Koneksi terputus. Periksa jaringan lalu coba lagi.', 'error');
        } finally {
            delete form.dataset.submitting;
        }
    });
}

function initCartPage() {
    const cartPage = document.querySelector('[data-cart-page]');
    if (!cartPage) return;

    const layout = cartPage.querySelector('[data-cart-layout]');
    const itemsList = cartPage.querySelector('[data-cart-items-list]');
    const emptyState = cartPage.querySelector('[data-cart-empty]');
    const clearForm = cartPage.querySelector('[data-cart-clear-form]');
    const summaryTypes = cartPage.querySelector('[data-cart-summary-types]');
    const summaryQty = cartPage.querySelector('[data-cart-summary-qty]');
    const summaryTotal = cartPage.querySelector('[data-cart-summary-total]');
    const stockIssueBlock = cartPage.querySelector('[data-cart-stock-issue-block]');
    const checkoutBlock = cartPage.querySelector('[data-cart-checkout-block]');

    const toast = cartPage.querySelector('[data-cart-page-toast]');
    const toastIcon = cartPage.querySelector('[data-cart-page-toast-icon]');
    const toastMessage = cartPage.querySelector('[data-cart-page-toast-message]');
    const toastClose = cartPage.querySelector('[data-cart-page-toast-close]');

    let toastTimer = null;

    const hideToast = () => {
        if (!toast) return;
        toast.hidden = true;
        if (toastTimer) {
            clearTimeout(toastTimer);
            toastTimer = null;
        }
    };

    if (toastClose) {
        toastClose.addEventListener('click', hideToast);
    }

    const showToast = (message, variant = 'success') => {
        if (!toast || !toastMessage || !toastIcon) return;

        const isError = variant === 'error';
        toast.classList.toggle('border-green-200', !isError);
        toast.classList.toggle('border-red-200', isError);
        toastIcon.className = isError
            ? 'w-7 h-7 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0 mt-0.5'
            : 'w-7 h-7 rounded-xl bg-green-50 text-green-600 flex items-center justify-center shrink-0 mt-0.5';
        toastIcon.innerHTML = isError ? ERROR_ICON : CHECK_ICON;
        toastMessage.textContent = message;

        toast.hidden = false;
        replayAnimation(toast, 'animate-cart-toast-in');

        if (toastTimer) {
            clearTimeout(toastTimer);
        }
        toastTimer = window.setTimeout(hideToast, isError ? 4200 : 2800);
    };

    const syncSummary = (payload) => {
        if (!payload) return;

        if (payload.is_empty) {
            if (layout) layout.hidden = true;
            if (clearForm) clearForm.hidden = true;
            if (emptyState) emptyState.hidden = false;
            return;
        }

        if (summaryTypes) {
            summaryTypes.textContent = `${payload.product_types} jenis`;
        }
        if (summaryQty) {
            summaryQty.textContent = `${payload.total_quantity} unit`;
        }
        if (summaryTotal && payload.total_amount_formatted) {
            summaryTotal.textContent = payload.total_amount_formatted;
            replayAnimation(summaryTotal, 'animate-cart-value-flash');
        }
        if (stockIssueBlock && checkoutBlock) {
            const hasIssue = Boolean(payload.has_stock_issue);
            stockIssueBlock.hidden = !hasIssue;
            checkoutBlock.hidden = hasIssue;
        }
    };

    const removeItemCard = (card) => {
        if (!card) return;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reducedMotion) {
            card.remove();
            return;
        }

        card.classList.add('opacity-0', 'scale-[0.98]');
        window.setTimeout(() => {
            card.remove();
        }, 180);
    };

    cartPage.addEventListener('submit', async (event) => {
        const form = event.target instanceof HTMLFormElement ? event.target : null;
        if (!form) return;

        const isUpdate = form.matches('[data-cart-update-form]');
        const isDelete = form.matches('[data-cart-delete-form]');
        const isClear = form.matches('[data-cart-clear-form]');

        if (!isUpdate && !isDelete && !isClear) return;

        event.preventDefault();

        if (form.dataset.submitting === 'true') return;
        form.dataset.submitting = 'true';

        const card = form.closest('[data-cart-item]');
        const buttons = Array.from(form.querySelectorAll('button[type="submit"]'));
        const prevDisabled = buttons.map((btn) => btn.disabled);
        buttons.forEach((btn) => {
            btn.disabled = true;
        });

        try {
            const { response, payload } = await postFormJson(form, event.submitter);

            if (response.status === 401) {
                window.location.href = '/login';
                return;
            }

            if (response.status === 419) {
                window.location.reload();
                return;
            }

            if (!response.ok) {
                buttons.forEach((btn, idx) => {
                    btn.disabled = prevDisabled[idx];
                });
                showToast(
                    extractErrorMessage(payload, 'Gagal memperbarui keranjang. Coba lagi.'),
                    'error'
                );
                return;
            }

            if (isUpdate && card && payload?.item) {
                const { quantity, stock, subtotal_formatted, insufficient_stock } = payload.item;
                const qtyDisplay = form.querySelector('[data-cart-qty-display]');
                const decBtn = form.querySelector('[data-cart-qty-dec]');
                const incBtn = form.querySelector('[data-cart-qty-inc]');
                const subtotalEl = card.querySelector('[data-cart-item-subtotal]');
                const warningEl = card.querySelector('[data-cart-item-warning]');

                if (qtyDisplay) qtyDisplay.value = String(quantity);
                if (decBtn) {
                    decBtn.value = String(Math.max(1, quantity - 1));
                    decBtn.disabled = quantity <= 1;
                }
                if (incBtn) {
                    incBtn.value = String(quantity + 1);
                    incBtn.disabled = quantity >= stock;
                }
                if (subtotalEl && subtotal_formatted) {
                    subtotalEl.textContent = subtotal_formatted;
                    replayAnimation(subtotalEl, 'animate-cart-value-flash');
                }

                card.classList.toggle('border-red-300', Boolean(insufficient_stock));
                card.classList.toggle('border-gray-200', !insufficient_stock);
                if (warningEl && !insufficient_stock) {
                    warningEl.remove();
                }

                syncSummary(payload);
                return;
            }

            if (isDelete) {
                removeItemCard(card);
                syncSummary(payload);
                if (payload?.message) {
                    showToast(payload.message, 'success');
                }
                return;
            }

            if (isClear) {
                if (itemsList) itemsList.innerHTML = '';
                syncSummary(payload);
                if (payload?.message) {
                    showToast(payload.message, 'success');
                }
            }
        } catch {
            buttons.forEach((btn, idx) => {
                btn.disabled = prevDisabled[idx];
            });
            showToast('Koneksi terputus. Periksa jaringan lalu coba lagi.', 'error');
        } finally {
            delete form.dataset.submitting;
        }
    });
}

function initApp() {
    initFloatingCart();
    initCartPage();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
