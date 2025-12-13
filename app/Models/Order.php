<?php
namespace App\Models;
use PDO;

class Order {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        // Fetch orders with item count
        $sql = "SELECT o.*, 
                (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count 
                FROM orders o 
                ORDER BY o.created_at DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getItems($orderId) {
        $sql = "SELECT oi.*, p.name as product_name, p.sku 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = :order_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll();
    }

    // Transactional Create
    public function create($customerName, $status, $items) {
        try {
            $this->pdo->beginTransaction();

            // 1. Calculate Total & Validate Stock
            $totalAmount = 0;
            $orderItemsData = [];

            foreach ($items as $item) {
                $stmt = $this->pdo->prepare("SELECT price, stock FROM products WHERE id = :id");
                $stmt->execute([':id' => $item['product_id']]);
                $product = $stmt->fetch();

                if (!$product) throw new \Exception("Product ID {$item['product_id']} not found.");
                if ($product['stock'] < $item['quantity']) throw new \Exception("Insufficient stock for product ID {$item['product_id']}.");

                $lineTotal = $product['price'] * $item['quantity'];
                $totalAmount += $lineTotal;

                $orderItemsData[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $product['price']
                ];
            }

            // 2. Insert Order
            $sql = "INSERT INTO orders (customer_name, total_amount, status) VALUES (:name, :total, :status)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':name' => $customerName,
                ':total' => $totalAmount,
                ':status' => $status
            ]);
            $orderId = $this->pdo->lastInsertId();

            // 3. Insert Items & Deduct Stock
            $itemSql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (:oid, :pid, :qty, :price)";
            $stockSql = "UPDATE products SET stock = stock - :qty WHERE id = :id";
            
            $itemStmt = $this->pdo->prepare($itemSql);
            $stockStmt = $this->pdo->prepare($stockSql);

            foreach ($orderItemsData as $data) {
                // Insert Item
                $itemStmt->execute([
                    ':oid' => $orderId,
                    ':pid' => $data['product_id'],
                    ':qty' => $data['quantity'],
                    ':price' => $data['price']
                ]);

                // Update Stock
                $stockStmt->execute([
                    ':qty' => $data['quantity'],
                    ':id' => $data['product_id']
                ]);
            }

            $this->pdo->commit();
            return $orderId;

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function updateStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function delete($id) {
        // FK constraints handle item deletion (ON DELETE CASCADE)
        $stmt = $this->pdo->prepare("DELETE FROM orders WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Dashboard Helpers
    public function recent($limit = 5) {
        $stmt = $this->pdo->prepare("SELECT * FROM orders ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countLast30Days() {
        return $this->pdo->query("SELECT COUNT(*) FROM orders WHERE created_at >= NOW() - INTERVAL 30 DAY")->fetchColumn();
    }

    public function totalRevenue() {
        return $this->pdo->query("SELECT SUM(total_amount) FROM orders")->fetchColumn() ?: 0;
    }

    public function getSalesData7Days() {
        return $this->pdo->query("SELECT DATE(created_at) as date, SUM(total_amount) as total FROM orders WHERE created_at >= NOW() - INTERVAL 7 DAY GROUP BY DATE(created_at)")->fetchAll();
    }
}