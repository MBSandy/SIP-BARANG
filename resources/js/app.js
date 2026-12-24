document.addEventListener('DOMContentLoaded', () => {
    // Modal triggers
    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('data-modal-open');
            const modal = document.getElementById(targetId);
            if (modal) {
                modal.classList.add('open');
                modal.setAttribute('aria-hidden', 'false');
            }
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((closeBtn) => {
        closeBtn.addEventListener('click', () => {
            const modal = closeBtn.closest('.modalback');
            if (modal) {
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
            }
        });
    });

    document.querySelectorAll('.modalback').forEach((backdrop) => {
        if (backdrop.getAttribute('data-open-on-load') === 'true') {
            backdrop.classList.add('open');
            backdrop.setAttribute('aria-hidden', 'false');
        }

        backdrop.addEventListener('click', (event) => {
            if (event.target === backdrop) {
                backdrop.classList.remove('open');
                backdrop.setAttribute('aria-hidden', 'true');
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modalback.open').forEach((modal) => {
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
            });
        }
    });

    // Client-side quick table filter
    document.querySelectorAll('[data-table-filter]').forEach((input) => {
        input.addEventListener('input', () => {
            const query = input.value.trim().toLowerCase();
            const panel = input.closest('.panel');
            if (!panel) {
                return;
            }
            panel.querySelectorAll('tbody tr[data-filter-row]').forEach((row) => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    });

    // Auto-hide toast notifications
    document.querySelectorAll('.toast[data-auto-hide]').forEach((toast) => {
        setTimeout(() => {
            toast.style.display = 'none';
        }, 3200);
    });

    // Prevent accidental double submissions
    document.querySelectorAll('form[data-disable-on-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton && !submitButton.disabled) {
                submitButton.disabled = true;
                submitButton.style.opacity = '0.7';
                submitButton.textContent = submitButton.getAttribute('data-submitting-text') || 'Menyimpan...';
            }
        });
    });
});
