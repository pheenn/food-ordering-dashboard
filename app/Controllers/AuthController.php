<?php
namespace App\Controllers;
use App\Models\User;

class AuthController {
    private $pdo;
    private $userModel;

    public function __construct() {
        $this->pdo = \getDBConnection();
        $this->userModel = new User($this->pdo);
    }

    public function loginForm() {
        if (isset($_SESSION['user_id'])) {
            redirect('/?route=/');
        }
        require __DIR__ . '/../../resources/views/login.php';
    }

    public function login() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');

        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $user = $this->userModel->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            // Success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            
            redirect('/?route=/', 'Welcome back, ' . $user['name'] . '!');
        } else {
            // Failure
            redirect('/?route=login', 'Invalid credentials.', 'error');
        }
    }

    public function logout() {
        session_destroy();
        // Determine base URL dynamically or hardcode for local
        header("Location: /?route=login");
        exit;
    }
}