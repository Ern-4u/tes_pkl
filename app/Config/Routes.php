<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->group('admin', ['namespace' => 'App\Controllers\Backend'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'AdminController::index');

    //guru
    $routes->get('guru', 'Guru::index');
    $routes->get('guru/input', 'Guru::input');
    $routes->post('guru/insertdata', 'Guru::insert');
    $routes->get('guru/edit/(:num)', 'Guru::edit/$1');
    $routes->post('guru/update/(:num)', 'Guru::update/$1');
    $routes->get('guru/delete/(:num)', 'Guru::delete/$1');
    $routes->get('guru/detail/(:num)', 'Guru::detail/$1');
    $routes->post('guru/import', 'Guru::import');

    //user
    $routes->get('user', 'User::index');
    $routes->get('user/input', 'User::input');
    $routes->post('user/insert', 'User::insert');
    $routes->get('user/edit/(:num)', 'User::edit/$1');
    $routes->post('user/update/(:num)', 'User::update/$1');
    $routes->get('user/delete/(:num)', 'User::delete/$1');


    //siswa
    $routes->get('siswa', 'SiswaController::index');
    $routes->get('siswa/input', 'SiswaController::input');
    $routes->post('siswa/insertdata', 'SiswaController::InsertData');
    $routes->get('siswa/edit/(:num)', 'SiswaController::edit/$1');
    $routes->post('siswa/update/(:num)', 'SiswaController::UpdateData/$1');
    $routes->get('siswa/delete/(:num)', 'SiswaController::DeleteData/$1');
    $routes->get('siswa/detail/(:num)', 'SiswaController::DetailData/$1');



    //kelas
    $routes->get('kelas', 'Kelas::index');
    $routes->get('kelas/input', 'Kelas::input');
    $routes->post('kelas/insert', 'Kelas::insert');
    $routes->get('kelas/edit/(:num)', 'Kelas::edit/$1');
    $routes->post('kelas/update/(:num)', 'Kelas::update/$1');
    $routes->get('kelas/delete/(:num)', 'Kelas::delete/$1');
    
});