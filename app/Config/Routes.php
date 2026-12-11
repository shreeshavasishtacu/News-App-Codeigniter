<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public pages
$routes->get('/', 'HomeController::index');
$routes->get('category/(:segment)', 'HomeController::category/$1');
$routes->get('search', 'HomeController::search');
$routes->get('article/(:segment)', 'HomeController::article/$1');
$routes->get('live-feed', 'HomeController::liveFeed');
$routes->post('article/(:segment)/comment', 'CommentController::store/$1', ['filter' => 'auth']);

// Authentication
$routes->match(['GET', 'POST'], 'login', 'AuthController::login');
$routes->match(['GET', 'POST'], 'register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');

// Editorial / Admin Panel
$routes->group('admin', static function (RouteCollection $routes) {
    $routes->get('/', 'Admin\DashboardController::index', ['filter' => 'role:reporter,editor,admin']);

    $routes->get('articles', 'Admin\ArticleController::index', ['filter' => 'role:reporter,editor,admin']);
    $routes->match(['GET', 'POST'], 'articles/create', 'Admin\ArticleController::create', ['filter' => 'role:reporter,editor,admin']);
    $routes->match(['GET', 'POST'], 'articles/edit/(:num)', 'Admin\ArticleController::edit/$1', ['filter' => 'role:reporter,editor,admin']);
    $routes->post('articles/delete/(:num)', 'Admin\ArticleController::delete/$1', ['filter' => 'role:reporter,editor,admin']);
    $routes->post('articles/publish/(:num)', 'Admin\ArticleController::togglePublish/$1', ['filter' => 'role:editor,admin']);

    $routes->get('categories', 'Admin\CategoryController::index', ['filter' => 'role:editor,admin']);
    $routes->post('categories/store', 'Admin\CategoryController::store', ['filter' => 'role:editor,admin']);
    $routes->post('categories/delete/(:num)', 'Admin\CategoryController::delete/$1', ['filter' => 'role:editor,admin']);

    $routes->get('comments', 'Admin\CommentController::index', ['filter' => 'role:editor,admin']);
    $routes->post('comments/moderate/(:num)/(:alpha)', 'Admin\CommentController::moderate/$1/$2', ['filter' => 'role:editor,admin']);
    $routes->post('comments/delete/(:num)', 'Admin\CommentController::delete/$1', ['filter' => 'role:editor,admin']);

    $routes->get('users', 'Admin\UserController::index', ['filter' => 'role:admin']);
    $routes->post('users/role/(:num)', 'Admin\UserController::updateRole/$1', ['filter' => 'role:admin']);
});

// Versioned REST API v1
$routes->group('api/v1', static function (RouteCollection $routes) {
    $routes->options('(:any)', static fn () => service('response')->setStatusCode(204));

    $routes->post('auth/login', 'Api\V1\AuthController::login');
    $routes->get('auth/me', 'Api\V1\AuthController::me', ['filter' => 'apiauth']);
    $routes->post('auth/logout', 'Api\V1\AuthController::logout', ['filter' => 'apiauth']);

    $routes->get('articles', 'Api\V1\ArticleController::index');
    $routes->get('articles/(:segment)', 'Api\V1\ArticleController::show/$1');
    $routes->post('articles', 'Api\V1\ArticleController::create', ['filter' => 'apiauth:reporter,editor,admin']);
    $routes->put('articles/(:num)', 'Api\V1\ArticleController::update/$1', ['filter' => 'apiauth:reporter,editor,admin']);
    $routes->patch('articles/(:num)', 'Api\V1\ArticleController::update/$1', ['filter' => 'apiauth:reporter,editor,admin']);
    $routes->delete('articles/(:num)', 'Api\V1\ArticleController::delete/$1', ['filter' => 'apiauth:reporter,editor,admin']);

    $routes->get('categories', 'Api\V1\CategoryController::index');
    $routes->get('articles/(:segment)/comments', 'Api\V1\CommentController::index/$1');
    $routes->post('articles/(:segment)/comments', 'Api\V1\CommentController::create/$1', ['filter' => 'apiauth']);
});
