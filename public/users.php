<?php
require_once 'boot.php';
use App\Controllers\UserController;

$controller = new UserController();
$action = $_GET['action'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'store') $controller->store();
    elseif ($action === 'update') $controller->update();
    elseif ($action === 'delete') $controller->delete();
} else {
    $controller->index();
}
?>