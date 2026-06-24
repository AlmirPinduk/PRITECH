// Global helpers shared across pages.
window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

window.fetchJSON = function (url, options = {}) {
    return fetch(url, {
        ...options,
        headers: {
            'X-CSRF-TOKEN': window.csrfToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            ...(options.headers || {}),
        },
    }).then(async (response) => {
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            const error = new Error('Request failed');
            error.status = response.status;
            error.data = data;
            throw error;
        }
        return data;
    });
};
