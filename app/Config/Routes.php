<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Home::index');

$routes->get('admin/login', 'Auth::login');

$routes->post('admin/processLogin', 'Auth::processLogin');

$routes->get('admin/dashboard', 'Admin::dashboard');

$routes->get('admin/peta', 'Admin::peta');

$routes->get('admin/data-sekolah', 'Admin::dataSekolah');

$routes->get('admin/tambah-sekolah', 'Admin::tambahSekolah');

$routes->post('admin/simpan-sekolah', 'Admin::simpanSekolah');

$routes->get('admin/edit-sekolah/(:num)', 'Admin::editSekolah/$1');

$routes->post('admin/update-sekolah/(:num)', 'Admin::updateSekolah/$1');

$routes->get('admin/hapus-sekolah/(:num)', 'Admin::hapusSekolah/$1');

$routes->get('admin/laporan', 'Admin::laporan');

$routes->get('admin/pengaturan', 'Admin::pengaturan');
$routes->post('admin/update-profile', 'Admin::updateProfile');

$routes->get('/pengunjung', 'Home::pengunjung');
$routes->get('/peta-pengunjung', 'Home::peta');
$routes->get('/data-sekolah-publik', 'Home::dataSekolahPublik');
$routes->get('/detail-sekolah/(:num)', 'Home::detailSekolah/$1');


$routes->get('admin/logout', 'Auth::logout');