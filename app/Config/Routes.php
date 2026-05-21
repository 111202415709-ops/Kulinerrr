<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public routes
$routes->get('/', 'Home::index');
$routes->get('browse', 'Home::browse');
$routes->get('search', 'Home::search');
$routes->get('detail/(:segment)', 'Home::detail/$1');

// Auth routes
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');

// Shared Dashboard Redirect
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// ==========================================
// ADMIN ROUTES
// ==========================================
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('moderation', 'AdminController::moderation');
    $routes->post('approve/(:num)', 'AdminController::approve/$1');
    $routes->post('reject/(:num)', 'AdminController::reject/$1');
    
    $routes->get('categories', 'Admin\Categories::index');
    $routes->post('categories/store', 'Admin\Categories::store');
    $routes->get('categories/edit/(:num)', 'Admin\Categories::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\Categories::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\Categories::delete/$1');

    $routes->get('tags', 'Admin\Tags::index');
    $routes->post('tags/store', 'Admin\Tags::store');

    $routes->get('places', 'Admin\Places::index');
    $routes->get('places/create', 'Admin\Places::create');
    $routes->post('places/store', 'Admin\Places::store');
    $routes->get('places/edit/(:num)', 'Admin\Places::edit/$1');
    $routes->post('places/update/(:num)', 'Admin\Places::update/$1');
    $routes->post('places/delete/(:num)', 'Admin\Places::delete/$1');
    $routes->post('places/approve/(:num)', 'Admin\Places::approve/$1');
    $routes->post('places/reject/(:num)', 'Admin\Places::reject/$1');

    $routes->get('reviews', 'AdminController::indexReview');
    $routes->post('reviews/delete/(:num)', 'AdminController::deleteReview/$1');
});

// ==========================================
// CONTRIBUTOR ROUTES
// ==========================================
$routes->group('contributor', ['filter' => 'role:contributor'], static function ($routes) {
    $routes->get('dashboard', 'ContributorController::dashboard');
    $routes->get('favorites', 'ContributorController::favorites');
    $routes->post('favorites/toggle/(:num)', 'ContributorController::toggleFavorite/$1');
    $routes->get('reviews', 'ContributorController::myOwnReviews');
    $routes->get('customer-reviews', 'ContributorController::customerReviews');
    
    // FIX FINAL: RUTE MANAJEMEN TEMPAT (PASTIKAN POST AKTIF)
    $routes->get('places/add', 'ContributorController::addPlace');
    $routes->post('places/store', 'ContributorController::storePlace');
    $routes->get('places/edit/(:num)', 'ContributorController::editPlace/$1');
    $routes->post('places/update/(:num)', 'ContributorController::updatePlace/$1');
});

// Helpers
$routes->post('reviews/store/(:num)', 'Reviews::store/$1', ['filter' => 'auth']);

// API Routes
$routes->group('api', ['filter' => 'api_auth'], static function ($routes) {
    $routes->get('places', 'Api::index');
    $routes->get('places/(:num)', 'Api::show/$1');
    $routes->post('places', 'Api::create');
    $routes->put('places/(:num)', 'Api::update/$1');
    $routes->delete('places/(:num)', 'Api::delete/$1');
});
$routes->get('api/public/kuliner', 'Api::getKuliner'); // Keep this public as requested before?
