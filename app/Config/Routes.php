<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::index');
$routes->get('katalog', static fn () => redirect()->to(site_url('user/katalog')));
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');
$routes->get('dokumentasi', 'UserController::documentation');
$routes->get('akun', 'AuthController::account', ['filter' => 'auth']);
$routes->get('akun/simpan', static fn () => redirect()->to(site_url('akun')));
$routes->post('akun/simpan', 'AuthController::saveAccount', ['filter' => 'auth']);

$routes->group('notif', ['filter' => 'auth'], static function ($routes) {
    $routes->get('poll', 'NotificationController::poll');
    $routes->post('baca/(:num)', 'NotificationController::markRead/$1');
    $routes->post('baca-semua', 'NotificationController::markAllRead');
});

// Storefront Publik & Keranjang (Guest + Customer)
$routes->group('user', ['filter' => 'guest_or_customer'], static function ($routes) {
    $routes->get('katalog', 'UserController::catalog');
    $routes->post('keranjang/tambah', 'UserController::addToCart');
    $routes->post('keranjang/update', 'UserController::updateCart');
    $routes->post('keranjang/hapus', 'UserController::removeCart');
    $routes->post('keranjang/kosongkan', 'UserController::clearCart');
    $routes->get('ulasan', 'UserController::reviews');
    $routes->get('dokumentasi', 'UserController::documentation');
    $routes->get('promo', 'UserController::promos');
});

// Portal Member (Wajib Login Customer)
$routes->group('user', ['filter' => ['auth', 'role:customer']], static function ($routes) {
    $routes->get('checkout', 'UserController::checkout');
    $routes->post('checkout/cek-promo', 'UserController::checkPromo');
    $routes->post('checkout/proses', 'UserController::processCheckout');

    $routes->get('pesanan', 'UserController::orders');
    $routes->get('pesanan/data', 'UserController::ordersData');
    $routes->get('pesanan/status/(:num)', 'UserController::orderStatusData/$1');
    $routes->get('pesanan/(:num)', 'UserController::orderDetail/$1');
    $routes->post('pesanan/bukti/(:num)', 'UserController::uploadPaymentProof/$1');
    $routes->post('pesanan/terima/(:num)', 'UserController::confirmReceived/$1');
    $routes->post('pesanan/rating/(:num)', 'UserController::submitRating/$1');
    $routes->get('pesanan/struk/(:num)', 'UserController::printInvoice/$1');

    $routes->get('profil', 'UserController::profile');
    $routes->post('profil/simpan', 'UserController::saveProfile');
});

// Panel Admin Operasional & Kasir POS
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('dashboard/data', 'AdminController::dashboardData');
    $routes->get('kasir', 'AdminController::pos');
    $routes->post('kasir/proses', 'AdminController::processPos');

    $routes->get('transaksi', 'AdminController::orders');
    $routes->get('transaksi/data', 'AdminController::ordersData');
    $routes->get('transaksi/(:num)', 'AdminController::orderDetail/$1');
    $routes->post('transaksi/status/(:num)', 'AdminController::updateOrderStatus/$1');
    $routes->get('transaksi/struk/(:num)', 'AdminController::printInvoice/$1');

    $routes->get('layanan', 'AdminController::services');
    $routes->post('layanan/simpan', 'AdminController::saveService');
    $routes->post('layanan/update/(:num)', 'AdminController::updateService/$1');
    $routes->post('layanan/hapus/(:num)', 'AdminController::deleteService/$1');

    $routes->get('pelanggan', 'AdminController::customers');
    $routes->get('pelanggan/(:num)', 'AdminController::customerDetail/$1');
    $routes->post('pelanggan/tambah', 'AdminController::addCustomer');
    $routes->post('pelanggan/update/(:num)', 'AdminController::updateCustomer/$1');

    $routes->get('keranjang', 'AdminController::carts');
    $routes->get('keranjang/data', 'AdminController::cartsData');

    $routes->get('promo', 'AdminController::promotions');
    $routes->post('promo/simpan', 'AdminController::savePromo');
    $routes->post('promo/update/(:num)', 'AdminController::updatePromo/$1');
    $routes->post('promo/toggle/(:num)', 'AdminController::togglePromo/$1');
    $routes->post('promo/hapus/(:num)', 'AdminController::deletePromo/$1');

    $routes->get('ulasan', 'AdminController::reviews');
    $routes->post('ulasan/balas/(:num)', 'AdminController::replyReview/$1');
});

// Panel Analitik Owner, Laporan & Backup DB
$routes->group('owner', ['filter' => ['auth', 'role:owner']], static function ($routes) {
    $routes->get('dashboard', 'OwnerController::dashboard');
    $routes->get('rfm', 'OwnerController::rfm');
    $routes->get('pelanggan', 'OwnerController::customers');
    $routes->get('pelanggan/(:num)', 'OwnerController::customerDetail/$1');
    $routes->get('keranjang', 'OwnerController::carts');
    $routes->get('keranjang/data', 'OwnerController::cartsData');

    $routes->get('transaksi', 'OwnerController::orders');
    $routes->get('transaksi/data', 'OwnerController::ordersData');
    $routes->get('transaksi/(:num)', 'OwnerController::orderDetail/$1');
    $routes->get('transaksi/struk/(:num)', 'ReportController::printInvoice/$1');

    $routes->get('layanan', 'OwnerController::services');
    $routes->post('layanan/simpan', 'OwnerController::saveService');
    $routes->post('layanan/update/(:num)', 'OwnerController::updateService/$1');
    $routes->post('layanan/hapus/(:num)', 'OwnerController::deleteService/$1');

    $routes->get('promo', 'OwnerController::promotions');
    $routes->post('promo/simpan', 'OwnerController::savePromo');
    $routes->post('promo/update/(:num)', 'OwnerController::updatePromo/$1');
    $routes->post('promo/toggle/(:num)', 'OwnerController::togglePromo/$1');
    $routes->post('promo/hapus/(:num)', 'OwnerController::deletePromo/$1');

    $routes->get('ulasan', 'OwnerController::reviews');
    $routes->post('ulasan/balas/(:num)', 'OwnerController::replyReview/$1');

    $routes->get('profil', 'OwnerController::storeProfile');
    $routes->post('profil/simpan', 'OwnerController::saveStoreProfile');
    $routes->post('target/simpan', 'OwnerController::saveTarget');
    $routes->post('rfm-config/simpan', 'OwnerController::saveRfmConfig');
    $routes->get('backup-db', 'OwnerController::backupDb');

    $routes->get('laporan', 'ReportController::index');
    $routes->get('laporan/cetak', 'ReportController::printSales');
});
