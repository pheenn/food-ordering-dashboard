<?php
/**
 * ========================================
 * DATABASE CONFIGURATION
 * ========================================
 * 
 * This file contains the function to connect to the MySQL database.
 * The database stores all our data: users, products, orders, etc.
 * 
 * Think of the database like a super-powered Excel spreadsheet:
 * - Each table is like a sheet (users, products, orders)
 * - Each row is a record (one user, one product, etc.)
 * - Each column is a field (name, email, price, etc.)
 */

/**
 * Get Database Connection
 * 
 * This function creates and returns a connection to the database.
 * We use PDO (PHP Data Objects) which is a safe way to interact with databases.
 * 
 * @return PDO The database connection object
 * @throws PDOException If connection fails
 */
function getDBConnection() {
    
    // ===========================================
    // Database Configuration Variables
    // ===========================================
    
    // Where is the database server?
    // '127.0.0.1' means localhost (same computer)
    $host = '127.0.0.1';
    
    // What is the database name?
    // This is the specific database we want to use
    $db   = 'food_dashboard';
    
    // What is the database username?
    // This is like your login username
    $user = 'root';
    
    // What is the database password?
    // This is like your login password
    // ⚠️ WARNING: In production, NEVER hardcode passwords!
    // Use environment variables instead
    $pass = '10282001birthday'; 
    
    // What character encoding should we use?
    // utf8mb4 supports all characters, including emojis! 😊
    $charset = 'utf8mb4';

    // ===========================================
    // Build the DSN (Data Source Name)
    // ===========================================
    // DSN is like a connection string or address
    // Format: "mysql:host=SERVER;dbname=DATABASE;charset=ENCODING"
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    
    // ===========================================
    // PDO Options (Configuration)
    // ===========================================
    $options = [
        // ERRMODE_EXCEPTION: If something goes wrong, throw an error
        // This lets us catch errors with try-catch blocks
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        
        // FETCH_ASSOC: Return results as associative arrays
        // Example: ['name' => 'John', 'email' => 'john@example.com']
        // (Instead of numeric arrays: [0 => 'John', 1 => 'john@example.com'])
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        
        // EMULATE_PREPARES = false: Use real prepared statements
        // This is more secure and prevents SQL injection attacks
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    // ===========================================
    // Try to Connect
    // ===========================================
    try {
        // Create a new PDO connection
        // If successful, return it so we can use it!
        return new PDO($dsn, $user, $pass, $options);
        
    } catch (\PDOException $e) {
        // If connection fails, throw the error
        // This will stop the script and show what went wrong
        // Common errors:
        // - "Access denied": Wrong username/password
        // - "Unknown database": Database doesn't exist
        // - "Can't connect": MySQL server isn't running
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}

/**
 * ===========================================
 * HOW TO USE THIS CONNECTION
 * ===========================================
 * 
 * Example 1: Get all users
 * --------------------------
 * $pdo = getDBConnection();
 * $stmt = $pdo->query("SELECT * FROM users");
 * $users = $stmt->fetchAll();
 * 
 * Example 2: Find one user by ID (safe way!)
 * --------------------------
 * $pdo = getDBConnection();
 * $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
 * $stmt->execute([':id' => 5]);
 * $user = $stmt->fetch();
 * 
 * Example 3: Insert a new user
 * --------------------------
 * $pdo = getDBConnection();
 * $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (:name, :email)");
 * $stmt->execute([
 *     ':name' => 'John Doe',
 *     ':email' => 'john@example.com'
 * ]);
 * 
 * Why use :placeholders?
 * --------------------------
 * Placeholders (:id, :name, :email) prevent SQL injection attacks!
 * 
 * ❌ BAD (Vulnerable to SQL injection):
 * $sql = "SELECT * FROM users WHERE id = " . $_GET['id'];
 * 
 * ✅ GOOD (Safe from SQL injection):
 * $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
 * $stmt->execute([':id' => $_GET['id']]);
 */