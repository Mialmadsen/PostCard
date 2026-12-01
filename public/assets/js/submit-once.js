// Sends a form only once: a second click (or Enter) while the page is loading is ignored,
// so a slow upload or a double click cannot create the same group, post or comment twice.
// Only a convenience for the user: the server still checks everything (CSRF, rate limits).

// Listening on window, not on document or the form: the submit event reaches window LAST,
// after confirm.js (on the form) and likes.js (on document) have decided whether to stop it.
window.addEventListener('submit', (event) => {
    const form = event.target;

    // Another script stopped this submit (the "are you sure?" pop-up, a like sent without reload):
    // nothing is sent now, so the form must stay usable
    if (event.defaultPrevented) {
        return;
    }

    // Searches (method="get") change nothing, sending them twice does no harm
    if (form.method.toLowerCase() !== 'post') {
        return;
    }

    // Already on its way: stop the second one
    if (form.dataset.sending === 'yes') {
        event.preventDefault();
        return;
    }

    form.dataset.sending = 'yes';

    // aria-busy tells screen readers the form is working; the buttons are NOT disabled,
    // because a disabled button's name/value would be left out of what the form sends
    form.setAttribute('aria-busy', 'true');
});

// Back button: the browser may show the old page from its memory, with the form still marked as sending.
// "persisted" is true exactly then, so every form is made usable again.
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) {
        return;
    }

    document.querySelectorAll('form[data-sending]').forEach((form) => {
        delete form.dataset.sending;
        form.removeAttribute('aria-busy');
    });
});
