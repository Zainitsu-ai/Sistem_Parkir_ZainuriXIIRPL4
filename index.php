<?php
if( !session_id() ) session_start();

// CONFIG & CORE
require_once 'app/config/config.php';
require_once 'app/core/Database.php';
require_once 'app/core/Controller.php';
require_once 'app/core/Auth.php';


// ROUTING
$url = isset($_GET['url']) ? explode('/', $_GET['url']) : [];

$controller = $url[0] ?? 'AuthController';
$method     = $url[1] ?? 'index';
$param      = $url[2] ?? null;

// LOAD CONTROLLER
$controllerFile = 'app/controllers/' . $controller . '.php';

if (!file_exists($controllerFile)) {
    die("Controller tidak ditemukan");
}

require_once $controllerFile;

$controller = new $controller;

if (method_exists($controller, $method)) {
    $controller->$method($param);
} else {
    die("Method tidak ditemukan");
}
