<?php
namespace App\Controllers;
use App\Models\User;

class SettingsController {
    private $pdo;
    private $userModel;

    public function __construct() {
        $this->pdo = \getDBConnection();
        $this->userModel = new User($this->pdo);
    }

    public function index() {
        // Fetch fresh data for the logged-in user
        $user = $this->userModel->find($_SESSION['user_id']);
        require __DIR__ . '/../../resources/views/settings.php';
    }

    public function updateProfile() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');

        $id = $_SESSION['user_id'];
        $name = trim($_POST['name']);
        $username = trim($_POST['username']);

        // Basic duplicate username check (excluding self)
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE username = :username AND id != :id");
        $stmt->execute([':username' => $username, ':id' => $id]);
        if ($stmt->fetch()) {
            redirect('../../food-ordering-dashboard/public/settings.php', 'Username already taken.', 'error');
        }

        $currentUser = $this->userModel->find($id);

        $data = [
            'name' => $name,
            'username' => $username,
            'role' => $currentUser['role'], 
            'password' => null 
        ];

        try {
            $this->userModel->update($id, $data);
            
            // Update Session
            $_SESSION['user_name'] = $name;
            
            redirect('../../food-ordering-dashboard/public/settings.php', 'Profile updated successfully!');
        } catch (\Exception $e) {
            redirect('../../food-ordering-dashboard/public/settings.php', 'Error: ' . $e->getMessage(), 'error');
        }
    }

    public function updatePassword() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');

        $id = $_SESSION['user_id'];
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        if ($newPassword !== $confirmPassword) {
            redirect('../../food-ordering-dashboard/public/settings.php', 'New passwords do not match.', 'error');
        }

        // Verify current password
        $user = $this->userModel->find($id);
        if (!password_verify($currentPassword, $user['password'])) {
            redirect('../../food-ordering-dashboard/public/settings.php', 'Current password is incorrect.', 'error');
        }

        // Prepare data for update
        $data = [
            'name' => $user['name'],
            'username' => $user['username'],
            'role' => $user['role'],
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ];

        try {
            $this->userModel->update($id, $data);
            redirect('../../food-ordering-dashboard/public/settings.php', 'Password changed successfully!');
        } catch (\Exception $e) {
            redirect('../../food-ordering-dashboard/public/settings.php', 'Error: ' . $e->getMessage(), 'error');
        }
    }
}