<?php
session_start();

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

require_once __DIR__ . '/../app/Config/database.php';

function redirect($url, $message = null, $type = 'success') {
    if ($message) $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    header("Location: " . $url);
    exit;
}

if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$route = $_GET['route'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'];

// --- Auth Middleware ---
$publicRoutes = ['login', 'auth/login'];
if (!isset($_SESSION['user_id']) && !in_array($route, $publicRoutes)) {
    redirect('?route=login');
}

use App\Controllers\DashboardController;
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\OrderController;
use App\Controllers\SettingsController; 

$dashboardController = new DashboardController();
$authController = new AuthController();
$userController = new UserController();
$orderController = new OrderController();
$settingsController = new SettingsController(); 

switch ($route) {
    // Auth
    case 'login': $authController->loginForm(); break;
    case 'auth/login': if ($method === 'POST') $authController->login(); break;
    case 'logout': $authController->logout(); break;
    
    // Dashboard
    case '/': $dashboardController->index(); break;
    
    // Products
    case 'products': $dashboardController->products(); break;
    case 'product/store': if ($method === 'POST') $dashboardController->store(); break;
    case 'product/update': if ($method === 'POST') $dashboardController->update(); break;
    case 'product/delete': if ($method === 'POST') $dashboardController->delete(); break;

    // Users
    case 'users': $userController->index(); break;
    case 'user/store': if ($method === 'POST') $userController->store(); break;
    case 'user/update': if ($method === 'POST') $userController->update(); break;
    case 'user/delete': if ($method === 'POST') $userController->delete(); break;

    // Orders
    case 'orders': $orderController->index(); break;
    case 'order/store': if ($method === 'POST') $orderController->store(); break;
    case 'order/updateStatus': if ($method === 'POST') $orderController->updateStatus(); break;
    case 'order/delete': if ($method === 'POST') $orderController->delete(); break;

    // Settings
    case 'settings': $settingsController->index(); break;
    case 'settings/updateProfile': if ($method === 'POST') $settingsController->updateProfile(); break;
    case 'settings/updatePassword': if ($method === 'POST') $settingsController->updatePassword(); break;

    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}