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
            redirect('../../food-ordering-dashboard/public/index.php');
        }
        require __DIR__ . '/../../resources/views/login.php';
    }

    public function login() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');

        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $user = $this->userModel->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            
            redirect('../../food-ordering-dashboard/public/index.php', 'Welcome back, ' . $user['name'] . '!');
        } else {
            redirect('../../food-ordering-dashboard/public/login.php', 'Invalid credentials.', 'error');
        }
    }

    public function logout() {
        session_destroy();
        redirect('../../food-ordering-dashboard/public/login.php', 'Logged out successfully');
    }
}
?>