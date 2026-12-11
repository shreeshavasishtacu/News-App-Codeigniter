$(function () {
    'use strict';

    const baseUrl = ($('body').data('base-url') || '').replace(/\/$/, '');
    const apiBase = baseUrl + '/api/v1';

    function escapeHtml(text) {
        return $('<div>').text(text == null ? '' : String(text)).html();
    }

    // Client-side convenience validation on the editorial article form
    $('#article-editor-form').on('submit', function (e) {
        const title = $.trim($('#title').val());
        const summary = $.trim($('#summary').val());
        const body = $.trim($('#body').val());
        const $err = $('#client-form-error');

        const problems = [];
        if (title.length < 3) problems.push('Title must be at least 3 characters.');
        if (summary.length < 5) problems.push('Summary must be at least 5 characters.');
        if (body.length < 10) problems.push('Article body must be at least 10 characters.');

        if (problems.length > 0) {
            e.preventDefault();
            $err.html(problems.map(escapeHtml).join('<br>')).removeClass('d-none');
        } else {
            $err.addClass('d-none');
        }
    });

    // Interactive Live REST API Feed
    const $liveApp = $('#nt-live-app');
    if ($liveApp.length === 0) {
        return;
    }

    const state = {
        page: 1,
        perPage: 4,
        category: '',
        search: '',
        token: sessionStorage.getItem('newstech_api_token') || '',
        user: JSON.parse(sessionStorage.getItem('newstech_api_user') || 'null'),
    };

    const $grid = $('#api-feed-grid');
    const $loading = $('#api-loading');
    const $error = $('#api-error');
    const $empty = $('#api-empty');
    const $loadMore = $('#api-load-more');

    function updateAuthUI() {
        if (state.token && state.user) {
            $('#api-auth-status')
                .removeClass('text-muted text-danger')
                .addClass('text-success')
                .html('Authenticated as <strong>' + escapeHtml(state.user.name) + '</strong> (<code>' + escapeHtml(state.user.role) + '</code>)');
            $('#api-logout-btn').removeClass('d-none');
        } else {
            $('#api-auth-status')
                .removeClass('text-success text-danger')
                .addClass('text-muted')
                .text('Not authenticated with API token.');
            $('#api-logout-btn').addClass('d-none');
        }
    }

    function renderArticleCard(a) {
        const imgHtml = a.image
            ? '<img src="' + escapeHtml(baseUrl + '/uploads/' + a.image) + '" class="card-img-top nt-card-img" alt="' + escapeHtml(a.title) + '">'
            : '';
        const dateText = a.published_at ? escapeHtml(a.published_at.slice(0, 10)) : 'Draft';
        const articleUrl = baseUrl + '/article/' + encodeURIComponent(a.slug);

        return (
            '<article class="nt-article-card card h-100">' +
                imgHtml +
                '<div class="card-body d-flex flex-column">' +
                    '<div class="nt-card-meta">' +
                        '<span class="nt-cat-badge">' + escapeHtml(a.category_name) + '</span>' +
                        '<span class="nt-date">' + dateText + '</span>' +
                    '</div>' +
                    '<h3 class="nt-card-title h5"><a href="' + escapeHtml(articleUrl) + '">' + escapeHtml(a.title) + '</a></h3>' +
                    '<p class="nt-card-summary flex-grow-1">' + escapeHtml(a.summary) + '</p>' +
                    '<div class="nt-card-preview small text-secondary d-none mb-2">' + escapeHtml(a.body) + '</div>' +
                    '<div class="nt-card-footer">' +
                        '<button type="button" class="btn btn-link btn-sm p-0 nt-read-toggle">Quick preview</button>' +
                        '<a class="btn btn-outline-primary btn-sm" href="' + escapeHtml(articleUrl) + '">Open</a>' +
                    '</div>' +
                '</div>' +
            '</article>'
        );
    }

    function fetchArticles(append) {
        $error.addClass('d-none');
        $empty.addClass('d-none');
        $loading.removeClass('d-none');

        $.ajax({
            url: apiBase + '/articles',
            method: 'GET',
            dataType: 'json',
            data: {
                page: state.page,
                per_page: state.perPage,
                category: state.category,
                search: state.search,
            },
        })
            .done(function (res) {
                const items = (res && res.data) || [];
                const meta = (res && res.meta) || {};

                if (!append) {
                    $grid.empty();
                }

                if (items.length === 0 && !append) {
                    $empty.removeClass('d-none');
                } else {
                    items.forEach(function (item) {
                        $grid.append(renderArticleCard(item));
                    });
                }

                if (meta.has_more) {
                    $loadMore.removeClass('d-none');
                } else {
                    $loadMore.addClass('d-none');
                }
            })
            .fail(function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Failed to load articles from API.';
                $error.text(msg).removeClass('d-none');
            })
            .always(function () {
                $loading.addClass('d-none');
            });
    }

    // Event delegation for "Quick preview" toggle
    $grid.on('click', '.nt-read-toggle', function () {
        const $btn = $(this);
        const $preview = $btn.closest('.card-body').find('.nt-card-preview');
        $preview.toggleClass('d-none');
        $btn.text($preview.hasClass('d-none') ? 'Quick preview' : 'Hide preview');
    });

    // Category filter tabs
    $('#api-category-tabs').on('click', 'button', function () {
        const $btn = $(this);
        $('#api-category-tabs button').removeClass('btn-primary active').addClass('btn-outline-primary');
        $btn.removeClass('btn-outline-primary').addClass('btn-primary active');

        state.category = $btn.data('category') || '';
        state.page = 1;
        fetchArticles(false);
    });

    // Debounced live search
    let searchTimer = null;
    $('#api-live-search').on('input', function () {
        clearTimeout(searchTimer);
        const val = $.trim($(this).val());
        searchTimer = setTimeout(function () {
            state.search = val;
            state.page = 1;
            fetchArticles(false);
        }, 250);
    });

    $('#api-search-clear').on('click', function () {
        $('#api-live-search').val('');
        state.search = '';
        state.page = 1;
        fetchArticles(false);
    });

    // Load more pagination
    $loadMore.on('click', function () {
        state.page += 1;
        fetchArticles(true);
    });

    // Bearer Token Login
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
                device: 'jquery-live-feed',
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
                const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Login failed.';
                $('#api-auth-status').removeClass('text-success text-muted').addClass('text-danger').text(msg);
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

    // Protected Create Article via REST API
    $('#api-create-form').on('submit', function (e) {
        e.preventDefault();
        const $fb = $('#api-create-feedback').removeClass('text-danger text-success').text('Submitting...');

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
                status: $('#api-art-status').val(),
            }),
        })
            .done(function (res) {
                $fb.addClass('text-success').text(res.message || 'Article created.');
                $('#api-create-form')[0].reset();
                state.page = 1;
                fetchArticles(false);
            })
            .fail(function (xhr) {
                const json = xhr.responseJSON || {};
                let msg = json.message || 'Request failed (' + xhr.status + ').';
                if (xhr.status === 422 && json.errors) {
                    msg += ' ' + Object.values(json.errors).join(' ');
                }
                $fb.addClass('text-danger').text(msg);
            });
    });

    updateAuthUI();
    fetchArticles(false);
});
