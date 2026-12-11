<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public pages
$routes->get('/', 'HomeController::index');
$routes->get('category/(:segment)', 'HomeController::category/$1');
$routes->get('search', 'HomeController::search');
$routes->get('article/(:segment)', 'HomeController::article/$1');
$routes->post('article/(:segment)/comment', 'HomeController::postComment/$1', ['filter' => 'auth']);

// Authentication
$routes->match(['GET', 'POST'], 'login', 'AuthController::login');
$routes->match(['GET', 'POST'], 'register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');

// Newsroom / Admin
$routes->group('admin', static function (RouteCollection $routes) {
    $routes->get('/', 'AdminController::articles', ['filter' => 'role:reporter,editor,admin']);
    $routes->get('articles', 'AdminController::articles', ['filter' => 'role:reporter,editor,admin']);
    $routes->match(['GET', 'POST'], 'articles/create', 'AdminController::createArticle', ['filter' => 'role:reporter,editor,admin']);
    $routes->match(['GET', 'POST'], 'articles/edit/(:num)', 'AdminController::editArticle/$1', ['filter' => 'role:reporter,editor,admin']);
    $routes->post('articles/delete/(:num)', 'AdminController::deleteArticle/$1', ['filter' => 'role:reporter,editor,admin']);
    $routes->post('articles/publish/(:num)', 'AdminController::togglePublish/$1', ['filter' => 'role:editor,admin']);

    $routes->get('categories', 'AdminController::categories', ['filter' => 'role:editor,admin']);
    $routes->post('categories/store', 'AdminController::storeCategory', ['filter' => 'role:editor,admin']);
    $routes->post('categories/update/(:num)', 'AdminController::updateCategory/$1', ['filter' => 'role:editor,admin']);
    $routes->post('categories/delete/(:num)', 'AdminController::deleteCategory/$1', ['filter' => 'role:editor,admin']);

    $routes->get('comments', 'AdminController::comments', ['filter' => 'role:editor,admin']);
    $routes->post('comments/moderate/(:num)/(:alpha)', 'AdminController::moderateComment/$1/$2', ['filter' => 'role:editor,admin']);
    $routes->post('comments/delete/(:num)', 'AdminController::deleteComment/$1', ['filter' => 'role:editor,admin']);

    $routes->get('users', 'AdminController::users', ['filter' => 'role:admin']);
    $routes->post('users/role/(:num)', 'AdminController::updateRole/$1', ['filter' => 'role:admin']);
});
