<?php
/**
 * ========================================
 * BOOT.PHP - Application Initialization
 * ========================================
 * 
 * This file runs FIRST before any page loads.
 * It sets up everything the application needs:
 * - Sessions (to keep users logged in)
 * - Autoloading (automatically load PHP classes)
 * - Database connection
 * - Helper functions
 * - Security features (CSRF tokens)
 * - Authentication middleware
 */

// ===========================================
// STEP 1: Setup Session Storage
// ===========================================
// Sessions allow us to remember who you are across different pages.
// We need a folder to store session data files.

$sessionPath = __DIR__ . '/sessions';  // __DIR__ means "this current folder"

// Check if the sessions folder exists
if (!file_exists($sessionPath)) {
    // Create the folder if it doesn't exist
    // 0777 means full permissions (read, write, execute)
    // true means create parent folders if needed
    mkdir($sessionPath, 0777, true);
}

// Tell PHP to save session files in our custom folder
session_save_path($sessionPath);

// ===========================================
// STEP 2: Start the Session
// ===========================================
// This creates or resumes a session for the current user.
// A session is like temporary memory that lasts while you browse the site.
// It stores things like: user ID, username, shopping cart, etc.
session_start();

// ===========================================
// STEP 3: Setup Autoloader
// ===========================================
// Autoloader automatically loads PHP classes when you use them.
// Without it, you'd have to manually include each class file!
//
// Example: When you write "new User()", PHP will:
// 1. Look for a class named "User"
// 2. Check if it's in the App\Models namespace
// 3. Convert it to a file path: app/Models/User.php
// 4. Load that file automatically

spl_autoload_register(function ($class) {
    // What namespace prefix are we looking for?
    $prefix = 'App\\';  // All our classes start with "App\"
    
    // Where is the base directory for our app?
    $base_dir = __DIR__ . '/../app/';  // Go up one folder, then into app/
    
    // How long is the prefix?
    $len = strlen($prefix);  // strlen counts characters
    
    // Does this class start with our prefix?
    // strncmp compares the first $len characters
    if (strncmp($prefix, $class, $len) !== 0) return;  // If not, skip it
    
    // Get the class name without the prefix
    // Example: "App\Models\User" becomes "Models\User"
    $relative_class = substr($class, $len);
    
    // Convert namespace separators (\) to directory separators (/)
    // Example: "Models\User" becomes "Models/User"
    // Then add .php extension: "Models/User.php"
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    // If the file exists, include it!
    if (file_exists($file)) require $file;
});

// ===========================================
// STEP 4: Load Database Configuration
// ===========================================
// This file contains the function to connect to the database.
// We need it to read/write data (users, products, orders, etc.)
require_once __DIR__ . '/../app/Config/database.php';

// ===========================================
// STEP 5: Helper Function for Redirecting
// ===========================================
// This function sends users to a different page.
// It can also show them a message (success or error).
//
// Example usage:
//   redirect('login.php', 'Login successful!', 'success');
//   redirect('products.php', 'Product not found', 'error');

function redirect($url, $message = null, $type = 'success') {
    // If there's a message, save it in the session
    // (So it can be displayed on the next page)
    if ($message) {
        $_SESSION['flash'] = [
            'message' => $message,  // The text to show
            'type' => $type         // 'success' or 'error' (for styling)
        ];
    }
    
    // IMPORTANT: Write session data to disk before redirecting!
    // Without this, the session data might be lost
    session_write_close(); 
    
    // Send a "Location" header to the browser
    // This tells the browser to go to a different page
    header("Location: " . $url);
    
    // Stop executing any more code
    exit;
}

// ===========================================
// STEP 6: Create CSRF Token (Security Feature)
// ===========================================
// CSRF = Cross-Site Request Forgery
// This is a type of attack where a hacker tricks you into submitting a form.
//
// How it works:
// 1. You log into our site
// 2. Hacker sends you a link to their malicious site
// 3. Their site tries to submit a form to OUR site
// 4. Without CSRF protection, the form would be processed!
//
// Solution: CSRF Token
// - Each user gets a random, secret token stored in their session
// - Every form includes this token
// - When the form is submitted, we check if the token matches
// - If it doesn't match or is missing → reject the request
//
// This ensures forms can ONLY be submitted from OUR website!

if (empty($_SESSION['csrf_token'])) {
    // Generate a random token (64 characters)
    // bin2hex converts random bytes to hexadecimal string
    // random_bytes(32) generates 32 random bytes
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ===========================================
// STEP 7: CSRF Validation Helper Function
// ===========================================
// This function checks if the CSRF token is valid.
// It should be called at the start of every form processing function.

function validateCSRF() {
    // Check if the token was submitted with the form
    // AND check if a token exists in the session
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token'])) {
        // Token is missing! Reject the request.
        http_response_code(403);  // 403 = Forbidden
        die('CSRF token validation failed. Please refresh the page and try again.');
    }
    
    // Compare the submitted token with the session token
    // hash_equals is a timing-attack-safe comparison function
    // (Regular == comparison can be exploited by hackers)
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        // Tokens don't match! This could be an attack.
        http_response_code(403);
        die('Invalid CSRF token. Please refresh the page and try again.');
    }
    
    // If we reach here, the token is valid! ✓
}

// ===========================================
// STEP 8: Authentication Middleware
// ===========================================
// Middleware = Code that runs BEFORE your page
// This checks if the user is logged in.
//
// How it works:
// 1. Get the current page name (e.g., "index.php")
// 2. Check if it's a "public" page (pages anyone can access)
// 3. If NOT public AND user is NOT logged in → redirect to login
// 4. If logged in OR page is public → allow access

// List of pages that DON'T require login
$publicPages = ['login.php', 'reset_password.php', 'check_session.php'];

// Get the current page filename
// $_SERVER['PHP_SELF'] = full path like "/food-ordering-dashboard/public/index.php"
// basename() extracts just the filename: "index.php"
$currentPage = basename($_SERVER['PHP_SELF']);

// Check if user is logged in by looking for user_id in session
// If NOT logged in AND current page is NOT in the public list
if (!isset($_SESSION['user_id']) && !in_array($currentPage, $publicPages)) {
    // Send them to the login page!
    redirect('../../food-ordering-dashboard/public/login.php');
}

// If we reach here, either:
// - User is logged in, OR
// - Page is public (like login.php)
// So we allow access! ✓
?>