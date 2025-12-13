<?php
namespace App\Models;
use PDO;

class Product {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM products ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO products (sku, name, category, price, stock, image_url) VALUES (:sku, :name, :category, :price, :stock, :image_url)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':sku' => $data['sku'],
            ':name' => $data['name'],
            ':category' => $data['category'],
            ':price' => $data['price'],
            ':stock' => $data['stock'],
            ':image_url' => $data['image_url']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE products SET sku = :sku, name = :name, category = :category, price = :price, stock = :stock, image_url = :image_url WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':sku' => $data['sku'],
            ':name' => $data['name'],
            ':category' => $data['category'],
            ':price' => $data['price'],
            ':stock' => $data['stock'],
            ':image_url' => $data['image_url']
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function count() {
        return $this->pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }
    
    public function lowStockCount() {
        return $this->pdo->query("SELECT COUNT(*) FROM products WHERE stock < 10")->fetchColumn();
    }
}