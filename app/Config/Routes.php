<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===================== PUBLIC =====================
$routes->get('/', 'Customer\HomeController::index');

// Auth
$routes->group('auth', function ($routes) {
    $routes->get('login',     'Auth\AuthController::login');
    $routes->post('login',    'Auth\AuthController::loginProcess');
    $routes->get('register',  'Auth\AuthController::register');
    $routes->post('register', 'Auth\AuthController::registerProcess');
    $routes->get('logout',    'Auth\AuthController::logout');
});

// ===================== PUBLIC API =====================
// Cek ketersediaan slot (diakses customer & admin, tidak perlu auth)
$routes->get('api/check-availability', 'ApiController::checkAvailability');

// ===================== CUSTOMER =====================
$routes->group('customer', ['filter' => 'auth:customer'], function ($routes) {
    $routes->get('dashboard',          'Customer\DashboardController::index');
    $routes->get('booking',            'Customer\BookingController::index');
    $routes->post('booking/check',     'Customer\BookingController::check');
    $routes->post('booking/store',     'Customer\BookingController::store');
    $routes->get('booking/history',    'Customer\BookingController::history');
    $routes->get('booking/detail/(:num)', 'Customer\BookingController::detail/$1');
    $routes->post('booking/cancel/(:num)', 'Customer\BookingController::cancel/$1');
    $routes->get('booking/edit/(:num)',    'Customer\BookingController::edit/$1');
    $routes->post('booking/editstore/(:num)', 'Customer\BookingController::editStore/$1');
    $routes->post('payment/upload/(:num)', 'Customer\BookingController::uploadPayment/$1');
    $routes->get('scheduler',          'Customer\SchedulerController::index');
    $routes->get('scheduler/events',   'Customer\SchedulerController::events');
    $routes->get('profile',            'Customer\ProfileController::index');
    $routes->post('profile/update',    'Customer\ProfileController::update');
    $routes->post('profile/avatar',    'Customer\ProfileController::uploadAvatar');
});

// ===================== ADMIN =====================
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    // Dashboard
    $routes->get('dashboard',              'Admin\DashboardController::index');
    $routes->get('dashboard/stats',        'Admin\DashboardController::stats');
    $routes->get('dashboard/chart',        'Admin\DashboardController::chart');

    // Fields
    $routes->get('fields',                 'Admin\FieldController::index');
    $routes->get('fields/create',          'Admin\FieldController::create');
    $routes->post('fields/store',          'Admin\FieldController::store');
    $routes->get('fields/edit/(:num)',     'Admin\FieldController::edit/$1');
    $routes->post('fields/update/(:num)',  'Admin\FieldController::update/$1');
    $routes->post('fields/delete/(:num)',  'Admin\FieldController::delete/$1');
    $routes->post('fields/toggle/(:num)',  'Admin\FieldController::toggle/$1');

    // Bookings
    $routes->get('bookings',               'Admin\BookingController::index');
    $routes->get('bookings/create',        'Admin\BookingController::create');
    $routes->post('bookings/store',        'Admin\BookingController::store');
    $routes->get('bookings/detail/(:num)', 'Admin\BookingController::detail/$1');
    $routes->post('bookings/checkin/(:num)',  'Admin\BookingController::checkin/$1');
    $routes->post('bookings/checkout/(:num)', 'Admin\BookingController::checkout/$1');
    $routes->post('bookings/cancel/(:num)',   'Admin\BookingController::cancel/$1');
    $routes->post('bookings/noshow/(:num)',   'Admin\BookingController::noshow/$1');
    $routes->get('bookings/check-availability',   'Admin\BookingController::checkAvailability');
    $routes->get('bookings/whatsapp/(:num)', 'Admin\BookingController::whatsapp/$1');

    // Payments
    $routes->get('payments',               'Admin\PaymentController::index');
    $routes->post('payments/verify/(:num)',  'Admin\PaymentController::verify/$1');
    $routes->post('payments/reject/(:num)', 'Admin\PaymentController::reject/$1');

    // Scheduler
    $routes->get('scheduler',              'Admin\SchedulerController::index');
    $routes->get('scheduler/events',       'Admin\SchedulerController::events');

    // Users
    $routes->get('users',                  'Admin\UserController::index');
    $routes->get('users/create',           'Admin\UserController::create');
    $routes->post('users/store',           'Admin\UserController::store');
    $routes->post('users/toggle/(:num)',   'Admin\UserController::toggle/$1');
    $routes->post('users/delete/(:num)',   'Admin\UserController::delete/$1');

    // Admin Profile
    $routes->get('profile',               'Admin\ProfileController::index');
    $routes->post('profile/update',       'Admin\ProfileController::update');

    // Reports
    $routes->get('reports',                'Admin\ReportController::index');
    $routes->get('reports/export',         'Admin\ReportController::export');

    // Logs
    $routes->get('logs',                   'Admin\LogController::index');

    // Settings
    $routes->get('settings',               'Admin\SettingController::index');
    $routes->post('settings/update',       'Admin\SettingController::update');

    // WhatsApp Reminder
    $routes->get('whatsapp/reminders',     'Admin\WhatsAppController::reminders');
    $routes->get('whatsapp/send/(:num)',   'Admin\WhatsAppController::send/$1');
    $routes->get('whatsapp/confirm/(:num)','Admin\WhatsAppController::confirm/$1');
    $routes->get('whatsapp/check-reminders', 'Admin\WhatsAppController::checkReminders');
});
