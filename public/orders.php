<?php
require_once 'boot.php';
use App\Controllers\OrderController;

$controller = new OrderController();
$action = $_GET['action'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'store') $controller->store();
    elseif ($action === 'updateStatus') $controller->updateStatus();
    elseif ($action === 'delete') $controller->delete();
} else {
    $controller->index();
}
?>