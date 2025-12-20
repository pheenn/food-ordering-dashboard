<?php
/**
 * ========================================
 * USER MODEL
 * ========================================
 * 
 * This Model handles all database operations for users.
 * Models are part of the MVC (Model-View-Controller) pattern.
 * 
 * Think of Models as the "database specialists" - they know how to:
 * - Fetch data from the database
 * - Save new data
 * - Update existing data
 * - Delete data
 * 
 * The User model specifically handles the "users" table.
 */

namespace App\Models;  // This class belongs to the App\Models namespace
use PDO;               // We'll use the PDO class for database queries

class User {
    
    // ===========================================
    // Properties (Class Variables)
    // ===========================================
    
    /**
     * @var PDO Database connection object
     * "private" means only this class can access it
     */
    private $pdo;

    // ===========================================
    // Constructor
    // ===========================================
    
    /**
     * Constructor - runs when you create a new User object
     * 
     * Example usage:
     *   $connection = getDBConnection();
     *   $userModel = new User($connection);
     * 
     * @param PDO $pdo Database connection
     */
    public function __construct($pdo) {
        // Save the database connection so all methods can use it
        $this->pdo = $pdo;
    }

    // ===========================================
    // Read Operations (Getting Data)
    // ===========================================

    // ===========================================
    // Read Operations (Getting Data)
    // ===========================================

    /**
     * Find a user by their username
     * 
     * This is typically used for login - we need to find the user
     * by their username, then check if the password is correct.
     * 
     * @param string $username The username to search for
     * @return array|false User data as array, or false if not found
     * 
     * Example:
     *   $user = $userModel->findByUsername('johndoe');
     *   if ($user) {
     *       echo "Found user: " . $user['name'];
     *   }
     */
    public function findByUsername($username) {
        // Step 1: Prepare the SQL query
        // We use :username as a placeholder (prevents SQL injection!)
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        
        // Step 2: Execute the query, replacing :username with the actual value
        $stmt->execute([':username' => $username]);
        
        // Step 3: Fetch one row from the results
        // Returns an array if found, or false if not found
        return $stmt->fetch();
    }

    /**
     * Find a user by their ID
     * 
     * @param int $id The user ID
     * @return array|false User data as array, or false if not found
     * 
     * Example:
     *   $user = $userModel->find(5);
     *   echo $user['name'];  // "John Doe"
     */
    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Get all users
     * 
     * Returns all users from the database, sorted by newest first.
     * 
     * @return array Array of user records
     * 
     * Example:
     *   $users = $userModel->all();
     *   foreach ($users as $user) {
     *       echo $user['name'] . "<br>";
     *   }
     */
    public function all() {
        // ORDER BY created_at DESC means: newest users first
        // DESC = Descending (10, 9, 8... or Z, Y, X...)
        $stmt = $this->pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        
        // fetchAll() returns ALL rows (not just one)
        return $stmt->fetchAll();
    }

    /**
     * Get users by their role
     * 
     * Roles might be: 'admin', 'manager', 'staff', etc.
     * 
     * @param string $role The role to filter by
     * @return array Array of users with that role
     * 
     * Example:
     *   $admins = $userModel->getByRole('admin');
     */
    public function getByRole($role) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE role = :role ORDER BY name ASC");
        $stmt->execute([':role' => $role]);
        return $stmt->fetchAll();
    }

    // ===========================================
    // Write Operations (Creating/Updating/Deleting)
    // ===========================================

    // ===========================================
    // Write Operations (Creating/Updating/Deleting)
    // ===========================================

    /**
     * Create a new user
     * 
     * Inserts a new user record into the database.
     * 
     * @param array $data User data (name, username, password, role)
     * @return bool True if successful, false otherwise
     * 
     * Example:
     *   $success = $userModel->create([
     *       'name' => 'John Doe',
     *       'username' => 'johndoe',
     *       'password' => password_hash('secret123', PASSWORD_DEFAULT),
     *       'role' => 'admin'
     *   ]);
     * 
     * IMPORTANT: Always hash passwords before storing!
     * NEVER store plain text passwords in the database!
     */
    public function create($data) {
        // SQL INSERT statement
        // This adds a new row to the users table
        $sql = "INSERT INTO users (name, username, password, role) VALUES (:name, :username, :password, :role)";
        
        // Prepare the statement
        $stmt = $this->pdo->prepare($sql);
        
        // Execute with the actual data
        // The placeholders (:name, :username, etc.) get replaced with values
        return $stmt->execute([
            ':name' => $data['name'],
            ':username' => $data['username'],
            ':password' => $data['password'],
            ':role' => $data['role']
        ]);
    }

    /**
     * Update an existing user
     * 
     * Updates user information. Can optionally update password.
     * 
     * @param int $id User ID to update
     * @param array $data New user data
     * @return bool True if successful, false otherwise
     * 
     * Example:
     *   $userModel->update(5, [
     *       'name' => 'John Smith',
     *       'username' => 'johnsmith',
     *       'role' => 'manager'
     *   ]);
     */
    public function update($id, $data) {
        // Build the UPDATE query
        // We start with the fields that are always updated
        $fields = "name = :name, username = :username, role = :role";
        
        // Build the parameters array
        $params = [
            ':id' => $id,
            ':name' => $data['name'],
            ':username' => $data['username'],
            ':role' => $data['role']
        ];

        // Only update password if a new one was provided
        // This allows updating user info WITHOUT changing the password
        if (!empty($data['password'])) {
            $fields .= ", password = :password";  // Add to query
            $params[':password'] = $data['password'];  // Add to parameters
        }

        // Final SQL query
        $sql = "UPDATE users SET $fields WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete a user
     * 
     * Permanently removes a user from the database.
     * ⚠️ WARNING: This cannot be undone!
     * 
     * @param int $id User ID to delete
     * @return bool True if successful, false otherwise
     * 
     * Example:
     *   $userModel->delete(5);  // Deletes user with ID 5
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    // ===========================================
    // Statistics & Utility Methods
    // ===========================================
    
    /**
     * Count total users
     * 
     * Returns the number of users in the database.
     * 
     * @return int Number of users
     * 
     * Example:
     *   $count = $userModel->count();
     *   echo "We have $count users!";
     */
    public function count() {
        // COUNT(*) counts all rows in the table
        // fetchColumn() returns just the number (not an array)
        return $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }
}