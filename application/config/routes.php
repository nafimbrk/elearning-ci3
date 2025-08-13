<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


// login/logout global route
$route['logout'] = 'auth/logout';
$route['login'] = 'auth/login';
$route['register'] = 'auth/register';
$route['password-hash'] = 'auth/pw_hash';
$route['upload/image'] = 'home/upload_image_froala';

$route['admin'] = 'admin/index';
$route['admin/settings'] = 'admin/settings';
$route['admin/mata-kuliah'] = 'admin/mata_kuliah';


$route['prodi'] = 'prodi/index';
$route['prodi/settings'] = 'prodi/settings';
$route['prodi/mata-kuliah'] = 'prodi/mata_kuliah';
$route['dosen/mhs/(:num)'] = 'dosen/mhs/$1';
