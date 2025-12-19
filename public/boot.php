<?php
// 1. Force a local session path (Fixes the "Writable? NO" issue)
$sessionPath = __DIR__ . '/sessions';
if (!file_exists($sessionPath)) {
    mkdir($sessionPath, 0777, true);
}
session_save_path($sessionPath);

// 2. Start Session
session_start();

// 3. Autoloader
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

// 4. Helper for redirection (With session save fix)
function redirect($url, $message = null, $type = 'success') {
    if ($message) $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    
    // CRITICAL: Write session data before redirecting to prevent data loss
    session_write_close(); 
    
    header("Location: " . $url);
    exit;
}

// 5. Global CSRF Token
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// 6. Auth Middleware
$publicPages = ['login.php', 'reset_password.php', 'check_session.php'];
$currentPage = basename($_SERVER['PHP_SELF']);

// If user is NOT logged in AND current page is NOT public -> Redirect to Login
if (!isset($_SESSION['user_id']) && !in_array($currentPage, $publicPages)) {
    header("Location: ../../food-ordering-dashboard/public/login.php");
    exit;
}
?>