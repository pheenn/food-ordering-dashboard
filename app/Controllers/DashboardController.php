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

        // Allowed extensions
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        // Validate file
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception("File upload error.");
        }
        
        // Check file size (5MB max)
        if ($file['size'] > 5000000) {
            throw new \Exception("File too large (Max 5MB).");
        }

        // Validate MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedMimeTypes)) {
            throw new \Exception("Invalid file type. Only JPG, PNG, GIF, and WebP images are allowed.");
        }
        
        // Validate image
        $check = getimagesize($file['tmp_name']);
        if ($check === false) {
            throw new \Exception("File is not a valid image.");
        }

        // Validate extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions)) {
            throw new \Exception("Invalid file extension.");
        }

        // Generate unique filename
        $filename = uniqid('prod_') . '.' . $extension;
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $filename;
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
        validateCSRF();

        try {
            // Validate required fields
            $sku = trim($_POST['sku'] ?? '');
            $name = trim($_POST['name'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $price = $_POST['price'] ?? 0;
            $stock = $_POST['stock'] ?? 0;

            if (empty($sku) || empty($name) || empty($category)) {
                throw new \Exception("SKU, name, and category are required.");
            }

            if ($price < 0) {
                throw new \Exception("Price must be a positive number.");
            }

            if ($stock < 0) {
                throw new \Exception("Stock must be a non-negative number.");
            }

            $imageFilename = null;
            if (!empty($_FILES['image']['name'])) {
                $imageFilename = $this->uploadImage($_FILES['image']);
            }

            $data = [
                'sku' => $sku,
                'name' => $name,
                'category' => $category,
                'price' => (float)$price,
                'stock' => (int)$stock,
                'image_url' => $imageFilename 
            ];

            $this->productModel->create($data);
            redirect('../../food-ordering-dashboard/public/products.php', 'Product created successfully!');
        } catch (\Exception $e) {
            redirect('../../food-ordering-dashboard/public/products.php', 'Error: ' . $e->getMessage(), 'error');
        }
    }

    public function update() {
        validateCSRF();
        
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
        validateCSRF();
        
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