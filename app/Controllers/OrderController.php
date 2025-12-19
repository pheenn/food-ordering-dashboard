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
        validateCSRF();

        $customerName = trim($_POST['customer_name'] ?? '');
        $status = $_POST['status'] ?? 'pending';
        $productIds = $_POST['product_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];

        // Validate customer name
        if (empty($customerName)) {
            redirect('../../food-ordering-dashboard/public/orders.php', 'Customer name is required.', 'error');
        }

        // Validate status
        $validStatuses = ['pending', 'completed', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            redirect('../../food-ordering-dashboard/public/orders.php', 'Invalid order status.', 'error');
        }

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
            redirect('../../food-ordering-dashboard/public/orders.php', 'Order must contain at least one product.', 'error');
        }

        try {
            $this->orderModel->create($customerName, $status, $items);
            redirect('../../food-ordering-dashboard/public/orders.php', 'Order created successfully!');
        } catch (\Exception $e) {
            redirect('../../food-ordering-dashboard/public/orders.php', 'Order Failed: ' . $e->getMessage(), 'error');
        }
    }

    public function updateStatus() {
        validateCSRF();
        
        $id = (int)$_POST['id'];
        $status = $_POST['status'] ?? '';

        // Validate status
        $validStatuses = ['pending', 'completed', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            redirect('../../food-ordering-dashboard/public/orders.php', 'Invalid order status.', 'error');
        }

        $this->orderModel->updateStatus($id, $status);
        redirect('../../food-ordering-dashboard/public/orders.php', 'Order status updated.');
    }

    public function delete() {
        validateCSRF();
        
        $id = (int)$_POST['id'];
        $this->orderModel->delete($id);
        redirect('../../food-ordering-dashboard/public/orders.php', 'Order deleted.');
    }
}
?>