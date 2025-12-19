<?php
namespace App\Controllers;
use App\Models\User;

class UserController {
    private $pdo;
    private $userModel;

    public function __construct() {
        $this->pdo = \getDBConnection();
        $this->userModel = new User($this->pdo);
    }

    public function index() {
        $users = $this->userModel->all();
        require __DIR__ . '/../../resources/views/users.php';
    }

    public function store() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');

        $username = trim($_POST['username']);
        $role = $_POST['role'];

        // Validate Role
        $allowedRoles = ['admin', 'staff', 'customer'];
        if (!in_array($role, $allowedRoles)) {
            redirect('../../food-ordering-dashboard/public/users.php', 'Invalid role selected.', 'error');
        }
        
        // Basic check for duplicate username
        if ($this->userModel->findByUsername($username)) {
            redirect('../../food-ordering-dashboard/public/users.php', 'Username already taken.', 'error');
        }

        $data = [
            'name' => trim($_POST['name']),
            'username' => $username,
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'role' => $role
        ];

        try {
            $this->userModel->create($data);
            redirect('../../food-ordering-dashboard/public/users.php', 'User created successfully!');
        } catch (\Exception $e) {
            redirect('../../food-ordering-dashboard/public/users.php', 'Error: ' . $e->getMessage(), 'error');
        }
    }

    public function update() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');
        
        $id = (int)$_POST['id'];
        $role = $_POST['role'];

        // Validate Role
        $allowedRoles = ['admin', 'staff', 'customer'];
        if (!in_array($role, $allowedRoles)) {
            redirect('../../food-ordering-dashboard/public/users.php', 'Invalid role selected.', 'error');
        }
        
        $data = [
            'name' => trim($_POST['name']),
            'username' => trim($_POST['username']),
            'role' => $role,
            'password' => !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null
        ];

        try {
            $this->userModel->update($id, $data);
            
            // If updating self, update session name
            if ($_SESSION['user_id'] == $id) {
                $_SESSION['user_name'] = $data['name'];
                $_SESSION['user_role'] = $data['role'];
            }

            redirect('../../food-ordering-dashboard/public/users.php', 'User updated successfully!');
        } catch (\Exception $e) {
            redirect('../../food-ordering-dashboard/public/users.php', 'Update failed: ' . $e->getMessage(), 'error');
        }
    }

    public function delete() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');
        
        $id = (int)$_POST['id'];

        // Prevent self-deletion
        if ($id == $_SESSION['user_id']) {
            redirect('../../food-ordering-dashboard/public/users.php', 'You cannot delete your own account.', 'error');
        }

        $this->userModel->delete($id);
        redirect('../../food-ordering-dashboard/public/users.php', 'User deleted.');
    }
}