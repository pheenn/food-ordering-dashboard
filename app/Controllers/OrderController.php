<?php
namespace App\Controllers;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class OrderController {
    private $pdo;
    private $orderModel;
    private $productModel;
    private $userModel;

    public function __construct() {
        $this->pdo = \getDBConnection();
        $this->orderModel = new Order($this->pdo);
        $this->productModel = new Product($this->pdo);
        $this->userModel = new User($this->pdo);
    }

    public function index() {
        $orders = $this->orderModel->all();
        $products = $this->productModel->all(); 
        
        $customers = $this->userModel->getByRole('customer');

        require __DIR__ . '/../../resources/views/orders.php';
    }

    public function store() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');

        $customerName = trim($_POST['customer_name']);
        $status = $_POST['status'];
        $productIds = $_POST['product_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];

        $items = [];
        for ($i = 0; $i < count($productIds); $i++) {
            if (!empty($productIds[$i]) && !empty($quantities[$i]) && $quantities[$i] > 0) {
                $items[] = [
                    'product_id' => (int)$productIds[$i],
                    'quantity' => (int)$quantities[$i]
                ];
            }
        }

        if (empty($items)) {
            // FIX: redirect to orders.php
            redirect('orders.php', 'Order must contain at least one product.', 'error');
        }

        try {
            $this->orderModel->create($customerName, $status, $items);
            // FIX: redirect to orders.php
            redirect('orders.php', 'Order created successfully!');
        } catch (\Exception $e) {
            // FIX: redirect to orders.php
            redirect('orders.php', 'Order Failed: ' . $e->getMessage(), 'error');
        }
    }

    public function updateStatus() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');
        
        $id = (int)$_POST['id'];
        $status = $_POST['status'];

        $this->orderModel->updateStatus($id, $status);
        // FIX: redirect to orders.php
        redirect('orders.php', 'Order status updated.');
    }

    public function delete() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');
        
        $id = (int)$_POST['id'];
        $this->orderModel->delete($id);
        // FIX: redirect to orders.php
        redirect('orders.php', 'Order deleted.');
    }
}
?>