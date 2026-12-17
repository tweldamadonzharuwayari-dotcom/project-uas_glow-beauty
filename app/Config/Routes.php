<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 *
 * Filter 'auth' & 'role' didaftarkan otomatis oleh app/Config/Registrar.php
 *
 * Hak akses:
 *   semua role yang login : dashboard, lihat produk, transaksi (kasir: milik sendiri), akun saya
 *   admin + manajer       : CRUD produk & toko, batalkan transaksi, laporan & export Excel
 *   admin                 : kelola pengguna, log aktivitas
 */
$routes->group('', ['filter' => 'csrf'], static function ($routes) {
    // ---- Publik ----
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attempt');

    // ---- Wajib login ----
    $routes->group('', ['filter' => 'auth'], static function ($routes) {
        $routes->post('logout', 'Auth::logout');
        $routes->get('akun', 'Auth::akun');
        $routes->post('akun/password', 'Auth::ubahPassword');

        $routes->get('/', 'Dashboard::index');

        // Produk (lihat)
        $routes->get('produk', 'Produk::index');

        // Transaksi (kasir, manajer, admin)
        $routes->get('transaksi', 'Transaksi::index');
        $routes->get('transaksi/create', 'Transaksi::create');
        $routes->post('transaksi/store', 'Transaksi::store');
        $routes->get('transaksi/show/(:segment)', 'Transaksi::show/$1');

        // ---- Admin + Manajer ----
        $routes->group('', ['filter' => 'role:admin,manajer'], static function ($routes) {
            $routes->get('produk/create', 'Produk::create');
            $routes->post('produk/store', 'Produk::store');
            $routes->get('produk/edit/(:segment)', 'Produk::edit/$1');
            $routes->post('produk/update/(:segment)', 'Produk::update/$1');
            $routes->post('produk/delete/(:segment)', 'Produk::delete/$1');

            $routes->get('toko', 'Toko::index');
            $routes->get('toko/create', 'Toko::create');
            $routes->post('toko/store', 'Toko::store');
            $routes->get('toko/edit/(:segment)', 'Toko::edit/$1');
            $routes->post('toko/update/(:segment)', 'Toko::update/$1');
            $routes->post('toko/delete/(:segment)', 'Toko::delete/$1');

            $routes->post('transaksi/delete/(:segment)', 'Transaksi::delete/$1');

            $routes->get('laporan', 'Laporan::index');
            $routes->get('laporan/excel', 'Laporan::excel');
            $routes->get('laporan/stok-excel', 'Laporan::stokExcel');
        });

        // ---- Admin ----
        $routes->group('', ['filter' => 'role:admin'], static function ($routes) {
            $routes->get('users', 'Users::index');
            $routes->get('users/create', 'Users::create');
            $routes->post('users/store', 'Users::store');
            $routes->get('users/edit/(:num)', 'Users::edit/$1');
            $routes->post('users/update/(:num)', 'Users::update/$1');
            $routes->post('users/delete/(:num)', 'Users::delete/$1');

            $routes->get('log', 'LogAktivitas::index');
        });
    });
});
