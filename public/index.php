<?php

/**
 * نقطه ورود اصلی پروژه (Front Controller)
 * تمام درخواست‌ها از این فایل عبور می‌کنند
 */

require __DIR__ . '/../config/autoload.php';

use App\Core\Router;

$router = new Router();

// مسیر اصلی -> هدایت به لیست دانشجویان
$router->get('/', 'StudentController@index');

// عملیات CRUD دانشجویان
$router->get('/students', 'StudentController@index');
$router->get('/students/create', 'StudentController@create');
$router->post('/students/store', 'StudentController@store');
$router->get('/students/edit/{id}', 'StudentController@edit');
$router->post('/students/update/{id}', 'StudentController@update');
$router->post('/students/delete/{id}', 'StudentController@delete');

$router->dispatch();
