document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('service-form');
    if (!form) return;

    const errorBox = document.getElementById('service-error');
    const submitBtn = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', async e => {
        e.preventDefault();
        if (submitBtn.disabled || !form.reportValidity()) return;

        const body = new FormData(form);
        submitBtn.disabled = true;
        errorBox.hidden = true;

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'},
                body
            });

            if (res.redirected) {
                location.assign(res.url);
                return;
            }

            const type = res.headers.get('Content-Type');
            if (!type?.includes('application/json')) {
                throw new Error('Uloženie sa nepodarilo. Skús to znova.');
            }

            const json = await res.json();
            if (!res.ok || !json.ok) {
                throw new Error(json.error || 'Uloženie sa nepodarilo.');
            }

            location.assign(json.redirect);
        } catch (err) {
            errorBox.textContent = err.message;
            errorBox.hidden = false;
        } finally {
            submitBtn.disabled = false;
        }
    });
});