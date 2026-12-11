// Front-end confirmation and form helpers (no inline JS in views).
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    var editorForm = document.getElementById('article-editor-form');
    if (editorForm) {
        editorForm.addEventListener('submit', function (e) {
            var title = document.getElementById('title').value.trim();
            var summary = document.getElementById('summary').value.trim();
            var body = document.getElementById('body').value.trim();
            var errBox = document.getElementById('client-form-error');
            var problems = [];

            if (title.length < 3) problems.push('Title must be at least 3 characters.');
            if (summary.length < 5) problems.push('Summary must be at least 5 characters.');
            if (body.length < 10) problems.push('Body must be at least 10 characters.');

            if (problems.length > 0) {
                e.preventDefault();
                errBox.textContent = problems.join(' ');
                errBox.classList.remove('nt-hidden');
            } else {
                errBox.classList.add('nt-hidden');
            }
        });
    }
});
