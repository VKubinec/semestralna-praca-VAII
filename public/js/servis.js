document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('service-form');
    if (!form) {
        return;
    }
    const error = document.getElementById('service-error');
    const button = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (button.disabled || !form.reportValidity()) {
            return;
        }
        const data = new FormData(form);
        button.disabled = true;
        error.hidden = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: data
            });
            if (response.redirected) {
                window.location.assign(response.url);
                return;
            }
            if (!response.headers.get('Content-Type')?.includes('application/json')) {
                throw new Error('Uloženie sa nepodarilo. Skús to znova.');
            }
            const result = await response.json();
            if (!response.ok || !result.ok) {
                throw new Error(result.error || 'Uloženie sa nepodarilo.');
            }
            window.location.assign(result.redirect);
        } catch (exception) {
            error.textContent = exception.message;
            error.hidden = false;
        } finally {
            button.disabled = false;
        }
    });
});
