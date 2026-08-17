<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'LoginController::index');
$routes->get('login', 'LoginController::index');
$routes->post('login', 'LoginController::authenticate');

$routes->get('dashboard', 'Home::dashboard');
$routes->get('logout', 'LoginController::logout');

$routes->group('usuarios', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'UsuarioController::index');
    $routes->post('getData', 'UsuarioController::getData');
    $routes->post('crear', 'UsuarioController::crear');
    $routes->get('getUsuarioById/(:num)','UsuarioController::getUsuarioById/$1');
    $routes->post('editar/(:num)','UsuarioController::editar/$1');
    $routes->post('cambiarEstado/(:num)','UsuarioController::cambiarEstado/$1');
});

$routes->group('perfiles', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'PerfilController::index');
    $routes->post('getData', 'PerfilController::getData');
    $routes->post('crear', 'PerfilController::crear');
    $routes->get('getPerfilById/(:num)','PerfilController::getPerfilById/$1');
    $routes->post('editar/(:num)','PerfilController::editar/$1');
    $routes->post('cambiarEstado/(:num)','PerfilController::cambiarEstado/$1');
});

$routes->group('personas', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'PersonaController::index');
    $routes->post('getData', 'PersonaController::getData');
    $routes->post('crear', 'PersonaController::crear');
    $routes->get('getPersonaById/(:num)','PersonaController::getPersonaByID/$1');
    $routes->post('editar/(:num)','PersonaController::editar/$1');
    $routes->post('cambiarEstado/(:num)','PersonaController::cambiarEstado/$1');
});

$routes->group('categorias', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'CategoriaController::index');
    $routes->post('getData', 'CategoriaController::getData');
    $routes->post('crear', 'CategoriaController::crear');
    $routes->get('getCategoriaById/(:num)','CategoriaController::getCategoriaByID/$1');
    $routes->post('editar/(:num)','CategoriaController::editar/$1');
    $routes->post('cambiarEstado/(:num)','CategoriaController::cambiarEstado/$1');
});

$routes->group('unidades', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'UnidadController::index');
    $routes->post('getData', 'UnidadController::getData');
    $routes->post('crear', 'UnidadController::crear');
    $routes->get('getUnidadById/(:num)','UnidadController::getUnidadById/$1');
    $routes->post('editar/(:num)','UnidadController::editar/$1');
    $routes->post('cambiarEstado/(:num)','UnidadController::cambiarEstado/$1');
});

$routes->group('zonas', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'ZonaController::index');
    $routes->post('getData', 'ZonaController::getData');
    $routes->post('crear', 'ZonaController::crear');
    $routes->get('getZonaById/(:num)','ZonaController::getZonaById/$1');
    $routes->post('editar/(:num)','ZonaController::editar/$1');
    $routes->post('cambiarEstado/(:num)','ZonaController::cambiarEstado/$1');
});

$routes->group('ubicaciones', ['filter' => 'auth'], function($routes){
    $routes->post('getData', 'UbicacionController::getData');
    $routes->post('crear', 'UbicacionController::crear');
    $routes->get('getUbicacionById/(:num)','UbicacionController::getUbicacionById/$1');
    $routes->get('getUbicacionByZona/(:num)','UbicacionController::getUbicacionByZona/$1');
    $routes->post('editar/(:num)','UbicacionController::editar/$1');
    $routes->post('cambiarEstado/(:num)','UbicacionController::cambiarEstado/$1');
});

$routes->group('permisos', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'PermisosController::index');
    $routes->get('getPermisosByPerfil/(:num)','PermisosController::getPermisosByPerfil/$1');
    $routes->post('cambiarEstadoSubmodulo/(:num)/(:num)', 'PermisosController::cambiarEstadoSubmodulo/$1/$2');
});

$routes->group('medios-pago', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'MedioPagoController::index');
    $routes->post('getData', 'MedioPagoController::getData');
    $routes->post('crear', 'MedioPagoController::crear');
    $routes->get('getMedioPagoById/(:num)','MedioPagoController::getMedioPagoById/$1');
    $routes->post('editar/(:num)','MedioPagoController::editar/$1');
    $routes->post('cambiarEstado/(:num)','MedioPagoController::cambiarEstado/$1');
});

$routes->group('horarios', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'HorarioController::index');
    $routes->get('getHorarioByPeriodo/(:num)', 'HorarioController::getHorarioByPeriodo/$1');
    $routes->get('getHorarioById/(:num)', 'HorarioController::getHorarioById/$1');
    $routes->post('crear', 'HorarioController::crear');
    $routes->post('editar/(:num)', 'HorarioController::editar/$1');
});

$routes->group('periodos', ['filter' => 'auth'], function($routes){
    $routes->post('getData', 'PeriodoController::getData');
    $routes->post('crear', 'PeriodoController::crear');
    $routes->get('getPeriodoById/(:num)', 'PeriodoController::getPeriodoById/$1');
    $routes->post('editar/(:num)', 'PeriodoController::editar/$1');
});

$routes->group('incidencias', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'IncidenciaController::index');
    $routes->post('getData', 'IncidenciaController::getData');
    $routes->post('crear', 'IncidenciaController::crear');
    $routes->get('getIncidenciaById/(:num)', 'IncidenciaController::getIncidenciaById/$1');
    $routes->post('editar/(:num)', 'IncidenciaController::editar/$1');
    $routes->post('cambiarEstado/(:num)', 'IncidenciaController::cambiarEstado/$1');
});
