<?php
session_start();

$koneksi = new mysqli("localhost", "root", "", "konter_cr7");

$controller = $_GET['c'] ?? 'dashboard';
$method     = $_GET['m'] ?? 'index';

$file = "../app/Controllers/" . ucfirst($controller) . "Controller.php";

if (!file_exists($file)) {
    die("Controller tidak ditemukan: $file");
}

require_once $file;

$controllerName = ucfirst($controller) . "Controller";

$ctrl = new $controllerName($koneksi);   // ← WAJIB ADA $koneksi

if (!method_exists($ctrl, $method)) {
    die("Method $method tidak ditemukan di controller $controllerName");
}

$ctrl->$method();
