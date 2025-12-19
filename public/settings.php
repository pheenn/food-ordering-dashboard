<?php
require_once 'boot.php';
use App\Controllers\SettingsController;

$controller = new SettingsController();
$action = $_GET['action'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'updateProfile') $controller->updateProfile();
    elseif ($action === 'updatePassword') $controller->updatePassword();
} else {
    $controller->index();
}
?>