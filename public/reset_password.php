<?php
// Load Database Config
require_once __DIR__ . '/../app/Config/database.php';

try {
    $pdo = getDBConnection();

    // The password you want to use
    $newPassword = 'admin123';
    
    // Hash it securely
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Update the admin user (assuming username is 'admin')
    $sql = "UPDATE users SET password = :password WHERE username = 'admin'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':password' => $hashedPassword]);

    echo "<h1>Success!</h1>";
    echo "<p>Password for user <strong>'admin'</strong> has been reset to: <strong>$newPassword</strong></p>";
    echo "<p><a href='../../food-ordering-dashboard/public/login.php'>Go to Login Page</a></p>";

} catch (PDOException $e) {
    echo "<h1>Error</h1>";
    echo "Database Error: " . $e->getMessage();
}
?>