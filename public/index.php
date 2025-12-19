<?php
// Load the boot file (which handles session & auth)
require_once 'boot.php';

use App\Controllers\DashboardController;

// Load Dashboard
$controller = new DashboardController();
$controller->index();
?>