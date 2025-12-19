<?php
namespace App\Controllers;
use App\Models\Product;
use App\Models\Order;

class DashboardController {
    private $pdo;
    private $productModel;
    private $orderModel;

    public function __construct() {
        $this->pdo = \getDBConnection();
        $this->productModel = new Product($this->pdo);
        $this->orderModel = new Order($this->pdo);
    }

    // --- Helpers ---
    private function uploadImage($file) {
        $targetDir = __DIR__ . '/../../public/storage/products/';
        
        // Ensure dir exists
        if (!is_dir($targetDir)) mkdir($targetDir, 0775, true);

        // Generate unique name
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('prod_') . '.' . $extension;
        $targetFile = $targetDir . $filename;

        // Validation (Basic)
        $check = getimagesize($file['tmp_name']);
        if ($check === false) throw new \Exception("File is not an image.");
        if ($file['size'] > 5000000) throw new \Exception("File too large (Max 5MB).");

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $filename; // Return just the filename
        }
        throw new \Exception("Failed to upload image.");
    }

    // --- Views ---
    public function index() {
        $stats = [
            'products' => $this->productModel->count(),
            'orders' => $this->orderModel->countLast30Days(),
            'revenue' => $this->orderModel->totalRevenue(),
            'low_stock' => $this->productModel->lowStockCount()
        ];
        $recentOrders = $this->orderModel->recent(6);
        $salesData = $this->orderModel->getSalesData7Days();
        $chartLabels = []; $chartValues = [];
        // (Chart logic)...
         foreach ($salesData as $row) {
            $chartLabels[] = date('M d', strtotime($row['date']));
            $chartValues[] = (float)$row['total'];
        }
        require __DIR__ . '/../../resources/views/dashboard.php';
    }

    public function products() {
        $products = $this->productModel->all();
        require __DIR__ . '/../../resources/views/products.php';
    }

    public function logout() {
        session_destroy();
        redirect('../../food-ordering-dashboard/public/login.php', 'Logged out successfully');
    }

    // --- Actions ---

    public function store() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');

        try {
            $imageFilename = null;
            if (!empty($_FILES['image']['name'])) {
                $imageFilename = $this->uploadImage($_FILES['image']);
            }

            $data = [
                'sku' => trim($_POST['sku']),
                'name' => trim($_POST['name']),
                'category' => $_POST['category'],
                'price' => (float)$_POST['price'],
                'stock' => (int)$_POST['stock'],
                'image_url' => $imageFilename 
            ];

            $this->productModel->create($data);
            redirect('../../food-ordering-dashboard/public/products.php', 'Product created successfully!');
        } catch (\Exception $e) {
            redirect('../../food-ordering-dashboard/public/products.php', 'Error: ' . $e->getMessage(), 'error');
        }
    }

    public function update() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');
        
        $id = (int)$_POST['id'];
        $product = $this->productModel->find($id);
        
        if (!$product) redirect('../../food-ordering-dashboard/public/products.php', 'Product not found', 'error');

        try {
            $imageFilename = $product['image_url']; 

            if (!empty($_FILES['image']['name'])) {
                // Upload new
                $imageFilename = $this->uploadImage($_FILES['image']);
                
                if ($product['image_url'] && !filter_var($product['image_url'], FILTER_VALIDATE_URL)) {
                    $oldPath = __DIR__ . '/../../public/storage/products/' . $product['image_url'];
                    if (file_exists($oldPath)) unlink($oldPath);
                }
            }

            $data = [
                'sku' => trim($_POST['sku']),
                'name' => trim($_POST['name']),
                'category' => $_POST['category'],
                'price' => (float)$_POST['price'],
                'stock' => (int)$_POST['stock'],
                'image_url' => $imageFilename
            ];

            $this->productModel->update($id, $data);
            redirect('../../food-ordering-dashboard/public/products.php', 'Product updated successfully!');

        } catch (\Exception $e) {
            redirect('../../food-ordering-dashboard/public/products.php', 'Update failed: ' . $e->getMessage(), 'error');
        }
    }

    public function delete() {
        if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) die('Invalid CSRF');
        
        $id = (int)$_POST['id'];
        $product = $this->productModel->find($id);

        if ($product) {
            if ($product['image_url'] && !filter_var($product['image_url'], FILTER_VALIDATE_URL)) {
                $path = __DIR__ . '/../../public/storage/products/' . $product['image_url'];
                if (file_exists($path)) unlink($path);
            }
            $this->productModel->delete($id);
        }
        
        redirect('../../food-ordering-dashboard/public/products.php', 'Product deleted.');
    }
}