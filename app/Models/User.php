<?php
namespace App\Models;
use PDO;

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    // --- NEW METHOD ---
    public function getByRole($role) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE role = :role ORDER BY name ASC");
        $stmt->execute([':role' => $role]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO users (name, username, password, role) VALUES (:name, :username, :password, :role)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':name' => $data['name'],
            ':username' => $data['username'],
            ':password' => $data['password'],
            ':role' => $data['role']
        ]);
    }

    public function update($id, $data) {
        $fields = "name = :name, username = :username, role = :role";
        $params = [
            ':id' => $id,
            ':name' => $data['name'],
            ':username' => $data['username'],
            ':role' => $data['role']
        ];

        if (!empty($data['password'])) {
            $fields .= ", password = :password";
            $params[':password'] = $data['password'];
        }

        $sql = "UPDATE users SET $fields WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    public function count() {
        return $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }
}