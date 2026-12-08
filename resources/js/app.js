const emailInput = document.querySelector('#email');
const passwordInput = document.querySelector('#password');
const passwordToggle = document.querySelector('[data-password-toggle]');
const loginForm = document.querySelector('#login-form');

const setPasswordVisibility = (isVisible) => {
    if (!(passwordInput instanceof HTMLInputElement) || !(passwordToggle instanceof HTMLButtonElement)) {
        return;
    }

    passwordInput.type = isVisible ? 'text' : 'password';
    passwordToggle.setAttribute('aria-label', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    passwordToggle.setAttribute('aria-pressed', String(isVisible));
    passwordToggle.querySelector('[data-password-visible]')?.classList.toggle('hidden', isVisible);
    passwordToggle.querySelector('[data-password-hidden]')?.classList.toggle('hidden', !isVisible);
};

if (passwordToggle instanceof HTMLButtonElement && passwordInput instanceof HTMLInputElement) {
    passwordToggle.addEventListener('click', () => {
        setPasswordVisibility(passwordInput.type === 'password');
    });
}

if (loginForm instanceof HTMLFormElement) {
    loginForm.addEventListener('submit', () => {
        const submitButton = loginForm.querySelector('[data-login-submit]');
        const submitLabel = submitButton?.querySelector('[data-login-label]');
        const submitIcon = submitButton?.querySelector('[data-login-icon]');
        const submitSpinner = submitButton?.querySelector('[data-login-spinner]');

        if (!(submitButton instanceof HTMLButtonElement)) {
            return;
        }

        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
        if (submitLabel instanceof HTMLElement) {
            submitLabel.textContent = 'Memproses...';
        }
        submitIcon?.classList.add('hidden');
        submitSpinner?.classList.remove('hidden');
    });
}

document.querySelectorAll('[data-login-email]').forEach((button) => {
    button.addEventListener('click', () => {
        if (!(emailInput instanceof HTMLInputElement) || !(passwordInput instanceof HTMLInputElement)) {
            return;
        }

        emailInput.value = button.getAttribute('data-login-email') ?? '';
        passwordInput.value = 'password';
        setPasswordVisibility(false);
    });
});

const drawerRoot = document.querySelector('[data-assistant-drawer-root]');

if (drawerRoot instanceof HTMLElement) {
    const toggleBtn = drawerRoot.querySelector('[data-assistant-toggle]');
    const closeBtn = drawerRoot.querySelector('[data-assistant-close]');
    const resetBtn = drawerRoot.querySelector('[data-assistant-reset]');
    const panel = drawerRoot.querySelector('[data-assistant-panel]');
    const messagesContainer = drawerRoot.querySelector('[data-assistant-messages]');
    const drawerForm = drawerRoot.querySelector('[data-assistant-drawer-form]');
    const drawerInput = drawerRoot.querySelector('[data-drawer-input]');
    const drawerSubmit = drawerRoot.querySelector('[data-drawer-submit]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    const historyUrl = drawerRoot.dataset.historyUrl ?? '';
    const storeUrl = drawerRoot.dataset.storeUrl ?? '';
    const confirmUrl = drawerRoot.dataset.confirmUrl ?? '';
    const resetUrl = drawerRoot.dataset.resetUrl ?? '';
    const isConfigured = drawerRoot.dataset.configured === '1';

    let historyLoaded = false;

    const scrollToBottom = () => {
        if (messagesContainer instanceof HTMLElement) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    };

    const appendBubble = (role, text) => {
        if (!(messagesContainer instanceof HTMLElement)) {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = role === 'user' ? 'flex justify-end' : 'flex justify-start';

        const bubble = document.createElement('div');
        bubble.className = role === 'user'
            ? 'max-w-[85%] whitespace-pre-wrap break-words rounded-2xl rounded-br-sm bg-ems-forest px-3.5 py-2.5 text-xs leading-5 text-white shadow-sm'
            : 'max-w-[90%] whitespace-pre-wrap break-words rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-3.5 py-2.5 text-xs leading-5 text-slate-800 shadow-sm';
        bubble.textContent = text;

        wrapper.appendChild(bubble);
        messagesContainer.appendChild(wrapper);
        scrollToBottom();
    };

    const appendErrorBubble = (text) => {
        if (!(messagesContainer instanceof HTMLElement)) {
            return;
        }

        const box = document.createElement('div');
        box.setAttribute('role', 'alert');
        box.className = 'rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-800';
        box.textContent = text;
        messagesContainer.appendChild(box);
        scrollToBottom();
    };

    const appendPendingActionCard = (action) => {
        if (!(messagesContainer instanceof HTMLElement) || !action?.action_token) {
            return;
        }

        const card = document.createElement('div');
        card.className = 'rounded-xl border border-amber-300 bg-amber-50 p-3 text-xs text-slate-800 shadow-sm';

        const title = document.createElement('p');
        title.className = 'font-bold text-ems-ink';
        title.textContent = action.title ?? 'Konfirmasi Aksi';
        card.appendChild(title);

        if (action.summary) {
            const summary = document.createElement('p');
            summary.className = 'mt-1 text-slate-700';
            summary.textContent = action.summary;
            card.appendChild(summary);
        }

        if (Array.isArray(action.details) && action.details.length > 0) {
            const list = document.createElement('ul');
            list.className = 'mt-2 space-y-0.5 border-t border-amber-200 pt-2 text-[11px] text-slate-700';
            action.details.forEach((detail) => {
                const item = document.createElement('li');
                item.textContent = String(detail);
                list.appendChild(item);
            });
            card.appendChild(list);
        }

        const actionsRow = document.createElement('div');
        actionsRow.className = 'mt-3 flex gap-2';

        const confirmBtn = document.createElement('button');
        confirmBtn.type = 'button';
        confirmBtn.className = 'inline-flex min-h-8 flex-1 items-center justify-center rounded-lg bg-emerald-600 px-3 text-xs font-semibold text-white hover:bg-emerald-700 disabled:bg-slate-400';
        confirmBtn.textContent = 'Konfirmasi & Jalankan';

        const cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.className = 'inline-flex min-h-8 items-center justify-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-700 hover:bg-slate-100 disabled:opacity-50';
        cancelBtn.textContent = 'Batalkan';

        const handleDecision = async (decision) => {
            confirmBtn.disabled = true;
            cancelBtn.disabled = true;

            try {
                const response = await fetch(confirmUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        action_token: action.action_token,
                        decision,
                    }),
                });

                const payload = await response.json();
                card.remove();

                if (!response.ok) {
                    appendErrorBubble(payload?.message ?? 'Gagal memproses konfirmasi aksi.');
                    return;
                }

                appendBubble('assistant', payload.message ?? 'Selesai.');
            } catch {
                confirmBtn.disabled = false;
                cancelBtn.disabled = false;
                appendErrorBubble('Koneksi gagal saat memproses konfirmasi.');
            }
        };

        confirmBtn.addEventListener('click', () => handleDecision('confirm'));
        cancelBtn.addEventListener('click', () => handleDecision('cancel'));

        actionsRow.appendChild(confirmBtn);
        actionsRow.appendChild(cancelBtn);
        card.appendChild(actionsRow);

        messagesContainer.appendChild(card);
        scrollToBottom();
    };

    const loadHistory = async () => {
        if (historyLoaded || !isConfigured || !historyUrl) {
            return;
        }
        historyLoaded = true;

        try {
            const response = await fetch(historyUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) {
                return;
            }
            const payload = await response.json();
            if (Array.isArray(payload.messages) && payload.messages.length > 0 && messagesContainer instanceof HTMLElement) {
                messagesContainer.querySelector('[data-assistant-welcome]')?.remove();
                payload.messages.forEach((msg) => appendBubble(msg.role, msg.text));
            }
            if (Array.isArray(payload.pending_actions)) {
                payload.pending_actions.forEach((action) => appendPendingActionCard(action));
            }
        } catch {
            // Silent fallback to welcome state
        }
    };

    const openPanel = () => {
        if (!(panel instanceof HTMLElement) || !(toggleBtn instanceof HTMLButtonElement)) {
            return;
        }
        panel.hidden = false;
        toggleBtn.setAttribute('aria-expanded', 'true');
        loadHistory();
        if (drawerInput instanceof HTMLTextAreaElement) {
            drawerInput.focus();
        }
    };

    const closePanel = () => {
        if (!(panel instanceof HTMLElement) || !(toggleBtn instanceof HTMLButtonElement)) {
            return;
        }
        panel.hidden = true;
        toggleBtn.setAttribute('aria-expanded', 'false');
    };

    toggleBtn?.addEventListener('click', () => {
        if (panel instanceof HTMLElement && panel.hidden) {
            openPanel();
        } else {
            closePanel();
        }
    });

    closeBtn?.addEventListener('click', closePanel);

    document.querySelectorAll('[data-assistant-open-drawer]').forEach((btn) => {
        btn.addEventListener('click', openPanel);
    });

    drawerRoot.querySelectorAll('[data-drawer-suggestion]').forEach((button) => {
        button.addEventListener('click', () => {
            if (drawerInput instanceof HTMLTextAreaElement) {
                drawerInput.value = button.getAttribute('data-drawer-suggestion') ?? '';
                drawerInput.focus();
            }
        });
    });

    resetBtn?.addEventListener('click', async () => {
        if (!resetUrl) {
            return;
        }
        await fetch(resetUrl, {
            method: 'POST',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
        });
        if (messagesContainer instanceof HTMLElement) {
            messagesContainer.replaceChildren();
            const info = document.createElement('div');
            info.className = 'rounded-xl border border-slate-200 bg-white p-3.5 text-xs leading-5 text-slate-600';
            info.textContent = 'Percakapan direset. Silakan ajukan pertanyaan atau perintah baru.';
            messagesContainer.appendChild(info);
        }
    });

    if (drawerInput instanceof HTMLTextAreaElement && drawerForm instanceof HTMLFormElement) {
        drawerInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                drawerForm.requestSubmit();
            }
        });
    }

    if (drawerForm instanceof HTMLFormElement) {
        drawerForm.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (
                !(drawerInput instanceof HTMLTextAreaElement)
                || !(drawerSubmit instanceof HTMLButtonElement)
                || !(messagesContainer instanceof HTMLElement)
            ) {
                return;
            }

            const message = drawerInput.value.trim();
            if (!message) {
                drawerInput.focus();
                return;
            }

            messagesContainer.querySelector('[data-assistant-welcome]')?.remove();
            appendBubble('user', message);
            drawerInput.value = '';
            drawerSubmit.disabled = true;
            drawerSubmit.textContent = '...';

            const loadingEl = document.createElement('div');
            loadingEl.className = 'text-xs font-medium text-ems-forest';
            loadingEl.textContent = 'Asisten sedang menganalisis data...';
            messagesContainer.appendChild(loadingEl);
            scrollToBottom();

            try {
                const response = await fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ message }),
                });

                const payload = await response.json();
                loadingEl.remove();

                if (!response.ok) {
                    appendErrorBubble(payload?.message ?? 'Asisten gagal memproses permintaan.');
                    return;
                }

                if (typeof payload.answer === 'string' && payload.answer.trim() !== '') {
                    appendBubble('assistant', payload.answer);
                }

                if (Array.isArray(payload.pending_actions)) {
                    payload.pending_actions.forEach((action) => appendPendingActionCard(action));
                }
            } catch {
                loadingEl.remove();
                appendErrorBubble('Koneksi ke asisten AI gagal. Periksa jaringan, lalu coba lagi.');
            } finally {
                drawerSubmit.disabled = false;
                drawerSubmit.textContent = 'Kirim';
            }
        });
    }
}
