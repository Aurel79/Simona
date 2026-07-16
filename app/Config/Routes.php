<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('buat-aduan', function () {
    return view('landing/buat_aduan');
});

$routes->get('konfirmasi-aduan', function () {
    return view('landing/konfirmasi_aduan');
});

$routes->get('lacak-aduan', function () {
    return view('landing/lacak_aduan');
});

$routes->get('konfirmasi-pelacakan', function () {
    $kodeAduan = service('request')->getGet('kode_aduan');

    if (!$kodeAduan) {
        return redirect()->to(base_url('lacak-aduan'));
    }

    return view('landing/konfirmasi_pelacakan', [
        'kodeAduan' => $kodeAduan
    ]);
});

$routes->get('login', function () {
    return view('landing/login_admin');
});

$routes->get('dashboard-admin', function () {
    return view('admin/dashboard');
});

$routes->get('admin/semua-aduan', function () {
    return view('admin/semua_aduan');
});

$routes->get('admin/pending', function () {
    return view('admin/pending_aduan');
});

$routes->get('admin/detail-aduan/(:any)', function ($kodeAduan) {
    return view('admin/detail_aduan', [
        'kodeAduan' => $kodeAduan
    ]);
});

$routes->get('admin/diproses', function () {
    return view('admin/diproses_aduan');
});

$routes->get('admin/selesai', function () {
    return view('admin/selesai_aduan');
});

$routes->get('admin/ditolak', function () {
    return view('admin/ditolak_aduan');
});

$routes->get('admin/laporan', function () {
    return view('admin/laporan');
});

$routes->get('admin/kategori', function () {
    return view('admin/kategori');
});