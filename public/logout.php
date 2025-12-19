<?php
require_once 'boot.php';
use App\Controllers\AuthController;

$controller = new AuthController();
$controller->logout();
?>