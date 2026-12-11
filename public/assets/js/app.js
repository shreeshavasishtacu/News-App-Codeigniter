$(function () {
    'use strict';

    const baseUrl = ($('body').data('base-url') || '').replace(/\/$/, '');
    const apiBase = baseUrl + '/api/v1';

    function escHtml(text) {
        return $('<div>').text(text == null ? '' : String(text)).html();
    }

    // Client-side validation convenience on article form
    $('#article-editor-form').on('submit', function (e) {
        const title = $.trim($('#title').val());
        const summary = $.trim($('#summary').val());
        const body = $.trim($('#body').val());
        const $err = $('#client-form-error');
        const problems = [];

        if (title.length < 3) problems.push('Title must be at least 3 characters.');
        if (summary.length < 5) problems.push('Summary must be at least 5 characters.');
        if (body.length < 10) problems.push('Body must be at least 10 characters.');

        if (problems.length > 0) {
            e.preventDefault();
            $err.html(problems.map(escHtml).join('<br>')).removeClass('d-none');
        } else {
            $err.addClass('d-none');
        }
    });

    const $liveApp = $('#nt-live-app');
    if ($liveApp.length === 0) return;

    const state = {
        page: 1,
        perPage: 4,
        category: '',
        search: '',
        token: sessionStorage.getItem('newstech_api_token') || '',
        user: JSON.parse(sessionStorage.getItem('newstech_api_user') || 'null'),
    };

    const $grid = $('#api-feed-grid');

    function updateAuthUI() {
        if (state.token && state.user) {
            $('#api-auth-status').text('Token active for ' + state.user.name + ' (' + state.user.role + ')');
            $('#api-logout-btn').removeClass('d-none');
        } else {
            $('#api-auth-status').text('Not authenticated.');
            $('#api-logout-btn').addClass('d-none');
        }
    }

    function renderCard(a) {
        const img = a.image
            ? '<img src="' + escHtml(baseUrl + '/uploads/' + a.image) + '" class="nt-card-img" alt="' + escHtml(a.title) + '">'
            : '';
        const date = a.published_at ? escHtml(a.published_at.slice(0, 10)) : '';
        const url = baseUrl + '/article/' + encodeURIComponent(a.slug);

        return (
            '<article class="nt-card">' +
                img +
                '<div class="nt-card-body">' +
                    '<div class="nt-bar small mb-1"><span class="text-uppercase">' + escHtml(a.category_name) + '</span><span>' + date + '</span></div>' +
                    '<h2 class="h5 mb-2"><a class="text-dark text-decoration-none" href="' + escHtml(url) + '">' + escHtml(a.title) + '</a></h2>' +
                    '<p class="small mb-2">' + escHtml(a.summary) + '</p>' +
                    '<div class="nt-card-preview small d-none mb-2">' + escHtml(a.body) + '</div>' +
                    '<div class="nt-card-foot">' +
                        '<button type="button" class="btn btn-link text-dark btn-sm p-0 nt-read-toggle">Preview</button>' +
                        '<a class="btn btn-outline-dark btn-sm" href="' + escHtml(url) + '">Read more</a>' +
                    '</div>' +
                '</div>' +
            '</article>'
        );
    }

    function loadArticles(append) {
        $('#api-error, #api-empty').addClass('d-none');
        $('#api-loading').removeClass('d-none');

        $.getJSON(apiBase + '/articles', {
            page: state.page,
            per_page: state.perPage,
            category: state.category,
            search: state.search,
        })
            .done(function (res) {
                const items = (res && res.data) || [];
                const meta = (res && res.meta) || {};
                if (!append) $grid.empty();

                if (items.length === 0 && !append) {
                    $('#api-empty').removeClass('d-none');
                } else {
                    items.forEach(function (item) {
                        $grid.append(renderCard(item));
                    });
                }
                $('#api-load-more').toggleClass('d-none', !meta.has_more);
            })
            .fail(function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Failed to load articles.';
                $('#api-error').text(msg).removeClass('d-none');
            })
            .always(function () {
                $('#api-loading').addClass('d-none');
            });
    }

    $grid.on('click', '.nt-read-toggle', function () {
        const $btn = $(this);
        const $prev = $btn.closest('.nt-card-body').find('.nt-card-preview');
        $prev.toggleClass('d-none');
        $btn.text($prev.hasClass('d-none') ? 'Preview' : 'Hide');
    });

    $('#api-category-tabs').on('click', 'button', function () {
        $('#api-category-tabs button').removeClass('btn-dark active').addClass('btn-outline-dark');
        $(this).removeClass('btn-outline-dark').addClass('btn-dark active');
        state.category = $(this).data('category') || '';
        state.page = 1;
        loadArticles(false);
    });

    let timer = null;
    $('#api-live-search').on('input', function () {
        clearTimeout(timer);
        const q = $.trim($(this).val());
        timer = setTimeout(function () {
            state.search = q;
            state.page = 1;
            loadArticles(false);
        }, 250);
    });

    $('#api-search-clear').on('click', function () {
        $('#api-live-search').val('');
        state.search = '';
        state.page = 1;
        loadArticles(false);
    });

    $('#api-load-more').on('click', function () {
        state.page += 1;
        loadArticles(true);
    });

    $('#api-login-form').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: apiBase + '/auth/login',
            method: 'POST',
            contentType: 'application/json',
            dataType: 'json',
            data: JSON.stringify({
                email: $('#api-email').val(),
                password: $('#api-password').val(),
            }),
        })
            .done(function (res) {
                state.token = res.data.token;
                state.user = res.data.user;
                sessionStorage.setItem('newstech_api_token', state.token);
                sessionStorage.setItem('newstech_api_user', JSON.stringify(state.user));
                updateAuthUI();
            })
            .fail(function (xhr) {
                $('#api-auth-status').text((xhr.responseJSON && xhr.responseJSON.message) || 'Login failed.');
            });
    });

    $('#api-logout-btn').on('click', function () {
        $.ajax({
            url: apiBase + '/auth/logout',
            method: 'POST',
            headers: { Authorization: 'Bearer ' + state.token },
        }).always(function () {
            state.token = '';
            state.user = null;
            sessionStorage.removeItem('newstech_api_token');
            sessionStorage.removeItem('newstech_api_user');
            updateAuthUI();
        });
    });

    $('#api-create-form').on('submit', function (e) {
        e.preventDefault();
        const $fb = $('#api-create-feedback').text('Sending...');
        $.ajax({
            url: apiBase + '/articles',
            method: 'POST',
            contentType: 'application/json',
            dataType: 'json',
            headers: state.token ? { Authorization: 'Bearer ' + state.token } : {},
            data: JSON.stringify({
                title: $('#api-art-title').val(),
                category_id: Number($('#api-art-category').val()),
                summary: $('#api-art-summary').val(),
                body: $('#api-art-body').val(),
                status: 'published',
            }),
        })
            .done(function (res) {
                $fb.text(res.message || 'Created.');
                $('#api-create-form')[0].reset();
                state.page = 1;
                loadArticles(false);
            })
            .fail(function (xhr) {
                const json = xhr.responseJSON || {};
                let msg = json.message || 'Error ' + xhr.status;
                if (xhr.status === 422 && json.errors) {
                    msg += ' ' + Object.values(json.errors).join(' ');
                }
                $fb.text(msg);
            });
    });

    updateAuthUI();
    loadArticles(false);
});
